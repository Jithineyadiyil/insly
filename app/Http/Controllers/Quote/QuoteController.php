<?php

namespace App\Http\Controllers\Quote;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App;
//use App\Mail\dpportalmail;
use Mail;
use App\customer;
use App\Dpibquoterequest;
use App\crmMain;
use App\crmTask;
use App\crmRequest;
use App\Customercrmdocuments;
use App\Http\Controllers\Controller;
use Session;
use Barryvdh\DomPDF\Facade as PDF;
use File;
use Illuminate\Support\Facades\Input;
use Excel;
use Illuminate\Support\Facades\Storage;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

//'open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client','under issuance'
class QuoteController extends Controller {

    /**
     * Create customer page
     * @return type
     */
    public function quoterequestList($customerId) {
        $quoteRequestObj = new Dpibquoterequest();
        $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13];
//        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
//            $statusArray = [0,1,2, 3, 4, 5, 6,10,11,12];
//        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles)) {
//            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12];
//        } else {
//            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10,11,12];
//        }

        $quoteRequestDetails = $quoteRequestObj->getQuoterequestList($customerId, $statusArray);

        $documentcount = count(DB::table('dp_customer_document')->where('customer_id', '=', $customerId)->get());
        $data = array('requestData' => $quoteRequestDetails, 'customerId' => $customerId, 'documentCount' => $documentcount);
        $returnHTML = view('quote/requestlist', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get quote request form
     * @param integer $customerId
     * @return type
     */
    public function getquoterequestForm($customerId) {
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $selectedCustomer = DB::table('customers')->select('*')->where('id', $customerId)->first();
        $lineofbusiness = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('category')->select('product_name', 'id', 'category')->get();
        $lineofbusinessArray = [];

        foreach ($lineofbusiness as $business) {
            $lineofbusinessArray[$business->category][$business->id] = $business->product_name;
        }
        $salesPersonArray = [];

        $salesPersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->select('name', 'id', 'department')->get();
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();
        foreach ($salesPersons as $person) {
            if ($person->department == 'sales') {
                $salesPersonArray[$person->id] = $person->name;
            } else {
                $salesPersonArray[$person->id] = $person->name;
            }
        }

        $insurer = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('insurer_name')->select('insurer_name', 'id')->get();

        $data = array('customerId' => $customerId, 'customerDetails' => $customerDetails, 'userDetails' => $users, 'lineofbusiness' => $lineofbusinessArray, 'salesperson' => $salesPersonArray, 'selectedcustomer' => $selectedCustomer, 'insurer' => $insurer, 'assignedby' => $assignedby);
        $returnHTML = view('quote/requestaddform', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save crm request details
     * @param Request $request
     * @param integer $customerId
     * @return type
     */
    public function savecrmrequestForm(Request $request, $customerId) {


        if ($request->get('customer_select') > 0) {
            //$requestId = substr("CRM-" . uniqid(date("Ymdhis")), 0, -13);

            $requestId = "CRM-" . round(microtime(true) * 1000);

            if ($request->has('activePolicyList') && $request->get('crm_type') == 3 && $request->get('activePolicyList') != '') {

                $requestDetails = DB::table('crm_main_table')->select('id')->where('renewal_policy_id', '=', $request->get('activePolicyList'))->first();
                if ($requestDetails && count(get_object_vars($requestDetails)) > 0) {
                    return redirect()->route('crmrequestOverview', $requestDetails->id)->with(['success' => 'Renewal request for this policy is already exist !!!!', 'overviewtabselected' => 'crm']);
                }
            }

            $customerUrl = route('customeroverview', ['customerId' => $request->get('customer_select')]);
            $crmMainObj = new crmMain();
            $crmMainObj->customer_id = $request->get('customer_select');
            $crmMainObj->crm_request_id = $requestId;
            $salesPersonArray = [];
            if ($request->has('user_select') && $request->get('user_select') != '') {
                $crmMainObj->assigned_to = $request->get('user_select');
            } else {
                $crmMainObj->assigned_to = Auth::user()->id;
            }
            $salesPersons = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->select('name', 'id', 'department')->get();
            foreach ($salesPersons as $person) {
                if ($person->department == 'sales') {
                    $salesPersonArray[] = $person->id;
                }
            }
            //New area
            if ($request->has('loss_ratio_check')) {
                $crmMainObj->loss_ratio_collect_from_insurer_flag = 'Yes';
            } else {
                $crmMainObj->loss_ratio_collect_from_insurer_flag = 'No';
            }
            if ($request->has('memberlist_ratio_check')) {
                $crmMainObj->employee_collect_from_insurer_flag = 'Yes';
            } else {
                $crmMainObj->employee_collect_from_insurer_flag = 'No';
            }
            //New area end

            $crmMainObj->bor_status = $request->get('request_bor_type');
            $crmMainObj->time_flag = $request->get('request_timed_bor');

            if ($request->has('customer_sales_person') && $request->get('customer_sales_person') != '') {
                //$crmMainObj->policy_sales_person = $request->get('customer_sales_person');
                $matchedSaleperson = array_intersect($salesPersonArray, $request->get('customer_sales_person'));
                if (count($matchedSaleperson) > 0) {

                    $crmMainObj->crm_sales_channel = 1;
                } else {
                    $crmMainObj->crm_sales_channel = 2;
                }
            }
            $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
            $ccArray = array();
            $salesHead = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            if (count($usersCC) > 0 && !in_array('ROLE_SALES_LEAD', Auth::user()->roles) && !in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && !in_array('ROLE_SALES_SENIOR', Auth::user()->roles)) {

                foreach ($usersCC as $key => $ccdata) {
                    if ($key == 0 && $request->get('request_no_of_object') > 5) {
                        $crmMainObj->assigned_to = $ccdata->id;
                    } else if ($key == 0 && $request->get('request_no_of_object') < 5 && $salesHead && $request->get('crm_type') == 1) {
                        $crmMainObj->assigned_to = $salesHead->id;
                        $ccArray[] = $salesHead->email;
                    } else {
                        
                    }
                    $ccArray[] = $ccdata->email;
                }
            }




            $crmMainObj->user_id = Auth::user()->id;
            $crmMainObj->status = 0;
            $crmMainObj->crm_line_of_business = $request->get('crm_lob_type');

            $crmMainObj->crm_product = $request->get('request_lineof_business');

            $crmMainObj->type = $request->get('crm_type');
            $crmMainObj->priority = $request->get('crm_priority');
            $crmMainObj->created_date = date('Y-m-d H:i');
            if ($request->has('customer_sales_assignby')) {
                $crmMainObj->assigned_by = ($request->get('customer_sales_assignby') !== '') ? $request->get('customer_sales_assignby') : null;
            }

            if ($request->has('notification_start_date')) {
                $crmMainObj->notification_start_date = date('Y-m-d', strtotime($request->get('notification_start_date')));
            } else {
                $crmMainObj->notification_start_date = date('Y-m-d', strtotime('+10 days'));
            }

            if ($request->has('activePolicyList') && $request->get('crm_type') == 3 && $request->get('activePolicyList') != '') {
                $crmMainObj->renewal_policy_id = $request->get('activePolicyList');
            }
            if ($request->has('request_policy_expiry')) {
                $crmMainObj->policy_expiry_date = ($request->get('request_policy_expiry') !== '') ? date('Y-m-d', strtotime($request->get('request_policy_expiry'))) : null;
            }

            $crmMainObj->expect_premium = $request->get('request_premium');
            $crmMainObj->no_of_objects = $request->get('request_no_of_object');

            $crmMainObj->updated_date = date('Y-m-d H:i');
            $selectedcustomer = ($customerId <= 0) ? $request->get('customer_select') : $customerId;
            $crmMainObj->save();
            $this->customerupdatedate($selectedcustomer, array("updated_at" => date('Y-m-d H:i')));
            $crmMainId = $crmMainObj->getKey();
            if ($request->has('customer_sales_person') && $request->get('customer_sales_person') != '' && $crmMainId > 0) {
                $this->addSaleperson($crmMainId, $request->get('customer_sales_person'));
            }

            //Save other data
            if ($request->get('crm_type') == 0) {
                $this->saveCrmTaskDetails($request, $crmMainId);
                $message = "Successfully add crm task";
            } else if ($request->get('crm_type') == 3) {
                $this->saveCrmRequestDetails($request, $crmMainId);
                $message = "Successfully added renewal request";
            } else {
                $this->saveCrmRequestDetails($request, $crmMainId);
                $message = "Successfully added sales request";
            }

            /*             * ********************************************* PREFERED INSURER DATA ENTRY ********************************************************************************** */

            $selectedInsurer = [];
            if ($request->has('request_insurer') && $request->get('request_insurer') != '') {
                $selectedInsurer = $request->get('request_insurer');
            }

            if (count($selectedInsurer) > 0) {
                $insertInsurer = [];
                foreach ($selectedInsurer as $insurer) {
                    $insertInsurer[] = array('crm_id' => $crmMainId, 'insurer_id' => $insurer);
                }
                DB::table('crm_prefered_company')->insert($insertInsurer);
            }

            /*             * ********************************************* PREFERED INSURER DATA ENTRY ********************************************************************************** */

//GET SALES MANAGER DETAILS
            if (!in_array('ROLE_SALES_LEAD', Auth::user()->roles) && !in_array('ROLE_SALES_MANAGER', Auth::user()->roles)) {
                $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();

                if ($users) {

                    $url = route('customeroverview', ['customerId' => $request->get('customer_select')]);
                    $customerUrl = $url;
                    $userObj = DB::table('users')->find($request->get('user_select'));
                    $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $userObj->name);
                    $templatename = 'emails.notification';
                    $maidetails['to'] = $users->email;
                    $maidetails['name'] = $users->name;
                    $maidetails['subject'] = "New quote request is raised CRM no: " . $requestId;
                    $maidetails['cc_data'] = $ccArray;
                    $this->send_email($maidetails, $data, $templatename);
                }
            }
            //here file is upload and request assigned to technical department and status changed to technical review
            $fileuploadFlag = false;
            if ($request->hasFile('document_file')) {

                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId);

                $fileuploadFlag = true;
            }

            //CR
            if ($request->hasFile('cr_file')) {
                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId, false, 'cr_file', ' CR document');
                $fileuploadFlag = true;
            }
            //BOR
            if ($request->hasFile('bor_file')) {
                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId, false, 'bor_file', 'BOR document');
                $fileuploadFlag = true;
            }
            //NATIONAL ADDRESS
            if ($request->hasFile('nationaladdress_file')) {
                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId, false, 'nationaladdress_file', 'National address');
                $fileuploadFlag = true;
            }
            //LOSSRATIO
            if ($request->hasFile('lossratio_file')) {
                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId, false, 'lossratio_file', 'Loss ratio');
                $fileuploadFlag = true;
            }
            //EMPLOYEE FILE
            if ($request->hasFile('employee_file')) {
                $this->uploadRequestDoc($request, $selectedcustomer, $crmMainId, false, 'employee_file', 'Employee list');
                $fileuploadFlag = true;
            }
            if ($fileuploadFlag) {
                $url = route('crmrequestOverview', ['requestId' => $crmMainId]);

                //SEND MAIL TO TECHNICAL LEAD
                $userObj = App\User::where('id', Auth::user()->id)
                        ->first();
                $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $request->get('customer_select'))->first();
                $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
                if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                    $updatesArray['technical_reporting_date'] = date('Y-m-d H:i');
                    $updatesArray['status'] = 2;
                    $updatesArray['assigned_to'] = Auth::user()->id;
                    $updatesArray['date_of_technical_approach'] = date('Y-m-d');
                    DB::table('crm_main_table')->where('id', $crmMainId)->update($updatesArray);
                    $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $users->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

                    $templatename = 'emails.assignnotification';
                    $maidetails['to'] = $users->email;
                    $maidetails['name'] = $users->name;
                    $maidetails['subject'] = "CRM Request no: " . $requestId . " was assigned";
                    $this->send_email($maidetails, $data, $templatename);
                }

                if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                    DB::table('crm_main_table')->where('id', $crmMainId)->update(array('status' => 2, 'date_of_technical_approach' => date('Y-m-d'), 'assigned_to' => Auth::user()->id));
                }
            }
            return redirect()->route('crmrequestOverview', $crmMainId)->with(['success' => $message, 'overviewtabselected' => 'crm']);
        } else {

            return redirect()->route('newrequest', 0)->with(['error' => "Form submission error occured!!!!!!!!!!!!"]);
        }
    }

    /**
     * To update crm request data
     * @param Request $request
     * @param integer $customerId
     * @param integer $requestId
     * @return type
     */
    public function updatecrmRequest(Request $request, $customerId, $requestId) {
        //
        $crmMainObj = App\crmMain::with('salesPeople')->find($requestId);
        $createdUser = $crmMainObj->user_id;
        $editTime = date('Y-m-d H:i');
        $status = ($request->get('hiddenType') == 0) ? $request->get('request_status_task') : $request->get('request_status_request');
        $url = route('crmrequestOverview', ['requestId' => $requestId]);
        $requestNo = $crmMainObj->crm_request_id;
        $userObj = App\User::where('id', $createdUser)
                ->first();
        $salesPersonArray = [];

        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();

        $crmMainObj->bor_status = $request->get('request_bor_type');
        $crmMainObj->time_flag = $request->get('request_timed_bor');

        //SEND NOTIFICATION MAIL TO CREATED USER


        /*         * *****     START HERE ********************** */
        $crmMainObj->customer_id = $request->get('customer_select');
        $salesPersons = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->select('name', 'id', 'department')->get();

        foreach ($salesPersons as $person) {
            if ($person->department == 'sales') {
                $salesPersonArray[] = $person->id;
            }
        }

        if ($request->has('customer_sales_person') && $request->get('customer_sales_person') != '') {

            $matchedSaleperson = array_intersect($salesPersonArray, $request->get('customer_sales_person'));
            if (count($matchedSaleperson) > 0) {

                $crmMainObj->crm_sales_channel = 1;
            } else {
                $crmMainObj->crm_sales_channel = 2;
            }
        }

        if ($request->has('customer_sales_assignby')) {
            $crmMainObj->assigned_by = ($request->get('customer_sales_assignby') !== '') ? $request->get('customer_sales_assignby') : null;
        }

        $crmMainObj->crm_product = $request->get('request_lineof_business');
        $crmMainObj->crm_line_of_business = $request->get('crm_lob_type');

        if ($request->has('notification_start_date')) {
            $crmMainObj->notification_start_date = date('Y-m-d', strtotime($request->get('notification_start_date')));
        }

        if ($request->has('activePolicyList') && $request->get('crm_type') == 3 && $request->has('activePolicyList') != '') {
            $crmMainObj->renewal_policy_id = $request->get('activePolicyList');
        }
        if ($request->has('request_policy_expiry')) {
            $crmMainObj->policy_expiry_date = ($request->get('request_policy_expiry') !== '') ? date('Y-m-d', strtotime($request->get('request_policy_expiry'))) : null;
        }

        $crmMainObj->expect_premium = $request->get('request_premium');
        $crmMainObj->no_of_objects = $request->get('request_no_of_object');

        $crmRequestObj = App\crmRequest::where('crm_id', $requestId)->first();
        if ($crmRequestObj && count(get_object_vars($crmRequestObj)) > 0) {
            $crmRequestObj->description = $request->get('request_description');
        } else {
            $crmRequestObj = new crmRequest();
            $crmRequestObj->crm_id = $requestId;
            $crmRequestObj->description = $request->get('request_description');
        }

        $crmRequestObj->save();

        if ($request->has('customer_sales_person') && $request->get('customer_sales_person') != '') {
            $existingSaleperson = $crmMainObj->salesPeople()->get();
            DB::table('crm_request_saleperson')->where('crm_id', $requestId)->delete();
            $this->addSaleperson($requestId, $request->get('customer_sales_person'));
            $newSalepersonArray = DB::table('crm_request_saleperson')->where('crm_id', $requestId)->pluck('salesperson_id')->toArray();
            $oldArray = array();
            if (count($existingSaleperson) > 0) {

                foreach ($existingSaleperson as $oldsaleperson) {
                    $oldArray[] = $oldsaleperson->id;
                }
            }

            sort($oldArray);
            sort($newSalepersonArray);

            $changedsalesperson = array_diff($oldArray, $newSalepersonArray);
            $changedsalesperson2 = array_diff($newSalepersonArray, $oldArray);

// Check both ways to be fully sure they match
            if (count($changedsalesperson) > 0 || count($changedsalesperson2) > 0) {
                //Enter old saleperson details
                $logarray = array("crm_id" => $requestId,
                    "title" => 'Salesperson data for the request has been edited',
                    "edited_by" => Auth::user()->id,
                    "edited_at" => $editTime,
                    "edited_json_value" => json_encode($oldArray));
                $customerObj = new customer();
                $customerObj->logInsert('crm_log', $logarray);
            }
        }


        /*         * ****************   END HERE                    **************************** */



        if ($status == 8) {

            $crmMainObj->reject_reason = $request->get('reject_reason');
            //SEND MAIL TO SALES LEAD

            $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            if ($crmMainObj->type == 1) {
                $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
            } else {
                $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
            }

            $ccArray = array();
            if (count($usersCC) > 0) {
                foreach ($usersCC as $ccdata) {
                    $ccArray[] = $ccdata->email;
                }
                $maidetails['cc_data'] = $ccArray;
            }

            $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();

            //SEND NOTIFICATION MAIL TO CREATED USER

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " status was changed";

            $this->send_email($maidetails, $data, $templatename);
        } else if ($status == 9 || $status == 10) {

            $crmMainObj->comments = $request->get('close_comment');
        } else if ($status == 5) {

            $crmMainObj->revise_reason = $request->get('close_comment');
        } else if ($status == 2) {

            $crmMainObj->technical_reporting_date = date('Y-m-d', strtotime($editTime));
            //SEND MAIL TO TECHNICAL LEAD
            $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
            $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $request->get('customer_select'))->first();
            $customerUrl = route('customeroverview', ['customerId' => $request->get('customer_select')]);
            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $users->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.assignnotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " was assigned";
            $this->send_email($maidetails, $data, $templatename);
        }

        if ($crmMainObj->isDirty()) {
            $dirtvalue = json_encode($crmMainObj->getDirty());
            $crmMainObj->updated_date = date('Y-m-d H:i');
            $crmMainObj->save();

            $logarray = array("crm_id" => $requestId,
                "title" => 'Request data was edited',
                "edited_by" => Auth::user()->id,
                "edited_at" => $editTime,
                "edited_json_value" => $dirtvalue);
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }



        if ($request->get('hiddenType') == 0) {
            $this->updateTaskDetails($request, $customerId, $requestId);
            $title = "Successfully update task details!";
        } else if ($request->get('hiddenType') == 3) {
            $this->updateTaskDetails($request, $customerId, $requestId);
            $title = "Successfully update renewal details!";
        } else {
            $this->updateRequestDetails($request, $customerId, $requestId);
            $title = "Successfully update request details!";
        }


        return back()->with(['success' => $title, 'overviewtabselected' => 'crm']);
    }

    /**
     * To get quote request edit form
     * @param integer $customerId
     * @param integer $requestId
     * @return type
     */
    public function getquoterequestEditForm($customerId, $requestId) {
        $quoteRequestObj = new Dpibquoterequest();
        $quoteRequestDetails = $quoteRequestObj->quoteRequestDetail($requestId);
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $selectedCustomer = DB::table('customers')->select('*')->where('id', $customerId)->first();

        $lineofbusiness = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('category')->select('product_name', 'id', 'category')->get();
        $lineofbusinessArray = [];

        foreach ($lineofbusiness as $business) {
            $lineofbusinessArray[$business->category][$business->id] = $business->product_name;
        }
        $salesPersonArray = [];

        $salesPersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->select('name', 'id', 'department')->get();
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();

        foreach ($salesPersons as $person) {
            $salesPersonArray[$person->id] = $person->name;
        }
        //request salesperson details

        $requestSalesperson = DB::table('crm_request_saleperson')->where('crm_id', $requestId)->pluck('salesperson_id')->toArray();
        $insurer = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('insurer_name')->pluck('insurer_name', 'id')->toArray();

        $data = array('customerId' => $customerId, 'customerDetails' => $customerDetails, 'userDetails' => $users, 'requestDetails' => $quoteRequestDetails, 'requestId' => $requestId, 'lineofbusiness' => $lineofbusinessArray, 'salesperson' => $salesPersonArray, 'selectedcustomer' => $selectedCustomer, 'requestsaleperson' => $requestSalesperson, 'assignedby' => $assignedby);

        $returnHTML = view('quote/requestaddform', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get crm request overview page
     * @param integer $requestId
     * @return type
     */
    public function requestOverView($requestId) {
        $quoteRequestObj = new Dpibquoterequest();
        $quoteRequestDetail = $quoteRequestObj->quoteRequestDetail($requestId);
        $requestLogDetails = $quoteRequestObj->quoteRequestLogDetail($requestId);
        //all quote details
        $uploadedQuotes = $quoteRequestObj->uploadedQuotes($requestId);

        $data = array('requestDetail' => $quoteRequestDetail, 'logDetails' => $requestLogDetails);
        $returnHTML = view('quote/requestoverview', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To send email
     * @param string $to
     * @param string $data
     */
    private function send_email($maidetails, $data, $template = null) {
        //New quote request is raised

        $maidetails['template'] = $template;
        $maidetails['data'] = $data;

        $job = (new SendEmailJob($maidetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }

    /**
     * To save crm details
     * @param object $request
     * @param integer $crmMainId
     */
    private function saveCrmTaskDetails($request, $crmMainId) {

        $crmTaskObj = new crmTask();
        $crmTaskObj->crm_main_id = $crmMainId;
        $crmTaskObj->reminder = $request->get('prop_reminder', 0);
        $crmTaskObj->subject = $request->get('request_subject');
        $crmTaskObj->attendees = $request->get('request_attendees');

        $crmTaskObj->location = $request->get('request_location');
        $crmTaskObj->requsted_date = date('Y-m-d H:i');
        $crmTaskObj->repeat_flag = $request->get('prop_repeat_flag');
        if ($request->get('prop_repeat_flag') == 1 && $request->get('prop_repeat_date') != null) {
            $crmTaskObj->repeat_date = date("Y-m-d", strtotime($request->get('prop_repeat_date')));
        }

        $crmTaskObj->save();
    }

    /**
     * To save crm request details
     * @param Object $request
     * @param integer $crmMainId
     */
    private function saveCrmRequestDetails($request, $crmMainId) {

        $crmRequestObj = new crmRequest();
        $crmRequestObj->crm_id = $crmMainId;
        $crmRequestObj->description = $request->get('request_description');
        $crmRequestObj->save();
    }

    /**
     * To update task detals
     * @param object $request
     * @param integer $customerId
     * @param integer $requestId
     */
    private function updateTaskDetails($request, $customerId, $requestId) {
        $updatesArray = array(
            'reminder' => $request->get('user_select'),
            'subject' => $request->get('request_subject'),
            'attendees' => $request->get('request_attendees'),
            'location' => $request->get('request_location'),
            'repeat_flag' => $request->get('prop_repeat_flag'),
            'reminder' => $request->get('prop_reminder')
        );
        if ($request->get('prop_repeat_flag') == 1) {
            $updatesArray['repeat_date'] = ($request->get('prop_repeat_date') != null) ? date("Y-m-d", strtotime($request->get('prop_repeat_date'))) : null;
        } else {
            $updatesArray['repeat_date'] = null;
        }

        DB::table('crm_task_table')->where('crm_main_id', $requestId)
                ->update($updatesArray);
    }

    /**
     * To update request details
     * @param object $request
     * @param integer $customerId
     * @param integer $requestId
     */
    private function updateRequestDetails($request, $customerId, $requestId) {
        $updatesArray = array(
            'description' => $request->get('request_description')
        );
        DB::table('crm_request_table')->where('crm_id', $requestId)
                ->update($updatesArray);
    }

    /**
     * To get crm overview details
     * @param integer $requestId
     * @return type
     */
    public function crmOverviewDetails($requestId) {

        $crmRequestObj = new Dpibquoterequest();
        $crmDetails = $crmRequestObj->quoteRequestDetail($requestId);
        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

            if ($crmDetails && !in_array($crmDetails->customerId, $subcompanyData)) {
                abort(403, 'Unauthorized access');
            }
        }
        

        $documentcount = count(DB::table('customer_crm_documents')->where('crm_id', '=', $requestId)->where('document_type', '<>', 8)->get());

        $quotes = DB::table('quote as q')
                ->join('insurer_details as ind', 'ind.id', '=', 'q.company_id')
                ->leftJoin('policies as p', 'p.id', '=', 'q.policy_id')
                ->select('q.*', 'ind.insurer_name', 'q.id as mainId', 'p.policy_number')
                ->where('q.crm_id', '=', $requestId);
        $brokingslipCount = DB::table('broking_slip_info')->where('crm_id', '=', $requestId)->count();

        $commentsDetails = DB::table('crm_request_comments as c')
                        ->join('users as u', 'u.id', '=', 'c.created_by')
                        ->select('c.*', 'u.name as createdBy','u.user_type','u.department')
                        ->where('c.request_id', '=', $requestId)
                        ->orderBy('c.created_at', 'desc')->get();

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $quoteData = $quotes->orderBy('q.created_at', 'desc')->get();
        } else {
            $quoteData = $quotes->where('q.display_flag', 1)->orderBy('q.created_at', 'desc')->get();
        }


        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@salesCrmList'), 'title' => 'Requests');
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL%")->orderBy('name')->pluck('name', 'id')->toArray();
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@salesCrmList'), 'title' => 'Requests');
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles)) {
            $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION%")->orderBy('name')->pluck('name', 'id')->toArray();
            $breadcrumbDetails = array('url' => action('Renewal\RenewalController@renewalrequestList'), 'title' => 'Requests');
        } else {
            $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%ROLE_SALES%")->orderBy('name')->pluck('name', 'id')->toArray();
        }

        $insurerfullDetails = $this->insurerQuoteDetails($requestId);
        $insurerQuoteDetails = $insurerfullDetails['quotesDetails'];
        $preferedInsurer = $insurerfullDetails['preferedInsurer'];

        // Comparison document details
        $comparisondocDetails = DB::table('customer_crm_documents as cd')
                        ->leftJoin('users as u', 'cd.uploaded_by', '=', 'u.id')
                        ->select('cd.*', 'u.name as uploadedBy', 'cd.id as mainId')
                        ->where('cd.crm_id', '=', $requestId)->where('cd.document_type', '=', 8)->orderBy('cd.uploaded_at', 'desc')->get();

        //Policy details
        $policyDetails = DB::table('crm_main_table as r')
                ->join('customers as c', 'c.id', '=', 'r.customer_id')
                ->join('policies as p', 'p.id', '=', 'r.policy_id')
                ->join('insurer_details as ind', 'ind.id', '=', 'p.insurer_id')
                ->where('r.id', $requestId)
                ->select('p.*', 'ind.insurer_name', 'c.name as customerName', DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' end) AS statusString"))
                ->get();

        if (Session::get('requestoverviewtabselected') != '') {
            $overviewTab = Session::get('requestoverviewtabselected');
        } else {
            $overviewTab = 'overview';
            Session::put('requestoverviewtabselected', 'overview');
        }

        $statusArray = displayStausButton($crmDetails->status, $crmDetails->user_id);

        $emailmembers = $this->getMaillist();
        $reciepientDetails = $this->getSavedMailreciepient($requestId);
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->whereNotIn('id', $preferedInsurer)->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $allquotes = DB::table('quote as q')
                        ->join('insurer_details as ind', 'ind.id', '=', 'q.company_id')
                        ->join(DB::raw('(SELECT max(id) as maxId,max(quote_number) FROM `quote`  GROUP BY crm_id,company_id) as
               TotalCatches'),
                                function ($join) {
                                    $join->on('TotalCatches.maxId', '=', 'q.id');
                                })
                        ->select('q.*', 'ind.insurer_name', 'q.id as mainId', 'p.policy_number')
                        ->where('q.crm_id', '=', $requestId)->orderBy('q.created_at', 'desc')->select('q.id', 'ind.insurer_name', 'quote_amount')->groupBy('q.quote_number', 'q.crm_id', 'q.company_id')->get();
//         dd($allquotes->toSql(),$allquotes->getBindings());
        $quoteselectionArray = [];
        foreach ($allquotes as $quoteDetails) {
            $quoteselectionArray[$quoteDetails->id] = $quoteDetails->insurer_name . "<span class='text-cyan'> (" . number_format($quoteDetails->quote_amount, 2) . "</span>)";
        }





        $slaDetails = DB::table('crm_request_sla as m')
    ->select(
        'm.new_status',
        'm.entry_time',

        DB::raw("(
            CASE m.new_status
                WHEN '0' THEN 'New'
                WHEN '1' THEN 'Under process'
                WHEN '2' THEN 'Technical review'
                WHEN '3' THEN 'Document approved'
                WHEN '4' THEN 'Quote uploaded'
                WHEN '5' THEN 'Revise quotation'
                WHEN '6' THEN 'Firm order recieved'
                WHEN '7' THEN 'Policy uploaded'
                WHEN '8' THEN 'Rejected'
                WHEN '9' THEN 'Completed'
                WHEN '10' THEN 'Lost'
                WHEN '11' THEN 'Pending with sales'
                WHEN '12' THEN 'Pending with client'
                ELSE 'Under issuance'
            END
        ) AS newstatusString"),

        /* ✅ Business-day SLA */
        DB::raw("
        FLOOR(
            (
                CASE
                    -- SAME BUSINESS DAY
                    WHEN (
                        SELECT is_business_day
                        FROM calendar
                        WHERE d = DATE(m.entry_time)
                        LIMIT 1
                    ) = 1
                    AND DATE(m.entry_time) = DATE(
                        CASE
                            WHEN (
                                SELECT t1.entry_time
                                FROM crm_request_sla t1
                                WHERE t1.crm_req_id = m.crm_req_id
                                  AND t1.id > m.id
                                ORDER BY t1.id ASC
                                LIMIT 1
                            ) IS NOT NULL
                            THEN (
                                SELECT t1.entry_time
                                FROM crm_request_sla t1
                                WHERE t1.crm_req_id = m.crm_req_id
                                  AND t1.id > m.id
                                ORDER BY t1.id ASC
                                LIMIT 1
                            )
                            WHEN m.new_status IN (7,9,10)
                            THEN m.entry_time
                            ELSE NOW()
                        END
                    )
                    THEN TIMESTAMPDIFF(
                        HOUR,
                        m.entry_time,
                        CASE
                            WHEN (
                                SELECT t1.entry_time
                                FROM crm_request_sla t1
                                WHERE t1.crm_req_id = m.crm_req_id
                                  AND t1.id > m.id
                                ORDER BY t1.id ASC
                                LIMIT 1
                            ) IS NOT NULL
                            THEN (
                                SELECT t1.entry_time
                                FROM crm_request_sla t1
                                WHERE t1.crm_req_id = m.crm_req_id
                                  AND t1.id > m.id
                                ORDER BY t1.id ASC
                                LIMIT 1
                            )
                            WHEN m.new_status IN (7,9,10)
                            THEN m.entry_time
                            ELSE NOW()
                        END
                    )

                    -- MULTIPLE BUSINESS DAYS
                    ELSE (
                        (
                            SELECT COUNT(*) * 24
                            FROM calendar c
                            WHERE c.is_business_day = 1
                              AND c.d > DATE(m.entry_time)
                              AND c.d < DATE(
                                    CASE
                                        WHEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        ) IS NOT NULL
                                        THEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        )
                                        WHEN m.new_status IN (7,9,10)
                                        THEN m.entry_time
                                        ELSE NOW()
                                    END
                              )
                        )
                        +
                        CASE
                            WHEN (
                                SELECT is_business_day
                                FROM calendar
                                WHERE d = DATE(m.entry_time)
                                LIMIT 1
                            ) = 1
                            THEN (24 - HOUR(m.entry_time))
                            ELSE 0
                        END
                        +
                        CASE
                            WHEN (
                                SELECT is_business_day
                                FROM calendar
                                WHERE d = DATE(
                                    CASE
                                        WHEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        ) IS NOT NULL
                                        THEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        )
                                        WHEN m.new_status IN (7,9,10)
                                        THEN m.entry_time
                                        ELSE NOW()
                                    END
                                )
                                LIMIT 1
                            ) = 1
                            THEN HOUR(
                                CASE
                                    WHEN (
                                        SELECT t1.entry_time
                                        FROM crm_request_sla t1
                                        WHERE t1.crm_req_id = m.crm_req_id
                                          AND t1.id > m.id
                                        ORDER BY t1.id ASC
                                        LIMIT 1
                                    ) IS NOT NULL
                                    THEN (
                                        SELECT t1.entry_time
                                        FROM crm_request_sla t1
                                        WHERE t1.crm_req_id = m.crm_req_id
                                          AND t1.id > m.id
                                        ORDER BY t1.id ASC
                                        LIMIT 1
                                    )
                                    WHEN m.new_status IN (7,9,10)
                                    THEN m.entry_time
                                    ELSE NOW()
                                END
                            )
                            ELSE 0
                        END
                    )
                END
            ) / 24
        ) AS diff_business_days
        "),

        /* ✅ Exit time (final, correct) */
        DB::raw("
        CASE
            WHEN (
                SELECT t1.entry_time
                FROM crm_request_sla t1
                WHERE t1.crm_req_id = m.crm_req_id
                  AND t1.id > m.id
                ORDER BY t1.id ASC
                LIMIT 1
            ) IS NOT NULL
            THEN (
                SELECT t1.entry_time
                FROM crm_request_sla t1
                WHERE t1.crm_req_id = m.crm_req_id
                  AND t1.id > m.id
                ORDER BY t1.id ASC
                LIMIT 1
            )
            WHEN m.new_status IN (7,9,10)
            THEN m.entry_time
            ELSE NOW()
        END AS exit_time
        ")
    )
    ->where('m.crm_req_id', $requestId)
    ->orderBy('m.id', 'asc')
    ->get();

        
        

  $slaPerRow = DB::table('crm_request_sla as m')
    ->select(
        DB::raw("
        FLOOR(
            (
                (
                    CASE
                        -- SAME BUSINESS DAY
                        WHEN (
                            SELECT is_business_day
                            FROM calendar
                            WHERE d = DATE(m.entry_time)
                            LIMIT 1
                        ) = 1
                        AND DATE(m.entry_time) = DATE(
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )
                        THEN TIMESTAMPDIFF(
                            HOUR,
                            m.entry_time,
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )

                        -- MULTIPLE BUSINESS DAYS
                        ELSE (
                            (
                                SELECT COUNT(*) * 24
                                FROM calendar c
                                WHERE c.is_business_day = 1
                                  AND c.d > DATE(m.entry_time)
                                  AND c.d < DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                  )
                            )
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(m.entry_time)
                                    LIMIT 1
                                ) = 1
                                THEN (24 - HOUR(m.entry_time))
                                ELSE 0
                            END
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                    )
                                    LIMIT 1
                                ) = 1
                                THEN HOUR(
                                    CASE
                                        WHEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        ) IS NOT NULL
                                        THEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        )
                                        WHEN m.new_status IN (7,9,10)
                                        THEN m.entry_time
                                        ELSE NOW()
                                    END
                                )
                                ELSE 0
                            END
                        )
                    END
                ) / 24
            )
        ) AS sla_days
        ")
    )
    ->where('m.crm_req_id', $requestId)
    ->whereIn('m.new_status', [2,3,4,5,6,7,9,13,15]);


        /* FINAL: single-row SUM */
        $technicalSla = DB::query()
                ->fromSub($slaPerRow, 'x')
                ->select(DB::raw('SUM(x.sla_days) AS totaldays'))
                ->first();
        
        

        $slaPerRow = DB::table('crm_request_sla as m')
    ->select(
        DB::raw("
        FLOOR(
            (
                (
                    CASE
                        -- SAME BUSINESS DAY
                        WHEN (
                            SELECT is_business_day
                            FROM calendar
                            WHERE d = DATE(m.entry_time)
                            LIMIT 1
                        ) = 1
                        AND DATE(m.entry_time) = DATE(
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )
                        THEN TIMESTAMPDIFF(
                            HOUR,
                            m.entry_time,
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )

                        -- MULTIPLE BUSINESS DAYS
                        ELSE (
                            (
                                SELECT COUNT(*) * 24
                                FROM calendar c
                                WHERE c.is_business_day = 1
                                  AND c.d > DATE(m.entry_time)
                                  AND c.d < DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                  )
                            )
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(m.entry_time)
                                    LIMIT 1
                                ) = 1
                                THEN (24 - HOUR(m.entry_time))
                                ELSE 0
                            END
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                    )
                                    LIMIT 1
                                ) = 1
                                THEN HOUR(
                                    CASE
                                        WHEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        ) IS NOT NULL
                                        THEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        )
                                        WHEN m.new_status IN (7,9,10)
                                        THEN m.entry_time
                                        ELSE NOW()
                                    END
                                )
                                ELSE 0
                            END
                        )
                    END
                ) / 24
            )
        ) AS sla_days
        ")
    )
    ->where('m.crm_req_id', $requestId)
    ->whereIn('m.new_status', [0,1,8,11,12,10]);

        $salesSla = DB::query()
                ->fromSub($slaPerRow, 'x')
                ->select(DB::raw('SUM(x.sla_days) AS totaldays'))
                ->first();


        $data = array('crmDetails' => $crmDetails, 'docCount' => $documentcount, 'quotes' => $quoteData, 'comparisonfiles' => $comparisondocDetails, 'brokingslipCount' => $brokingslipCount, 'overviewTab' => $overviewTab, 'breadcrumb' => $breadcrumbDetails, 'commentDetails' => $commentsDetails, 'insuranceCompany' => $insuranceCompany, 'assignUsers' => $users, 'policyDetails' => $policyDetails, 'statusArray' => $statusArray, 'maillist' => $emailmembers, 'reciepientDetails' => $reciepientDetails, 'insquoteDetails' => $insurerQuoteDetails, 'preferedInsurer' => $preferedInsurer, 'selectedInsurer' => $insurerfullDetails["selectedInsurer"], 'quoteselection' => $quoteselectionArray, 'slaDetails' => $slaDetails, 'technicalsla' => $technicalSla, 'salessla' => $salesSla);
        return view('Request/requestoverview', $data);
    }

    /**
     * To get crm log details
     * @param integer $requestId
     * @return type
     */
    public function crmLogDetails($requestId) {
        $crmmainObj = new crmMain();
        $logData = $crmmainObj->crmRequestLogDetail($requestId);
        $data = array('logdata' => $logData);
        $returnHTML = view('Request/logData', $data)->render();
        Session::put('customercrmoverviewtabselected', 'log');

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get rendered document data html
     * @param  integer $customerId
     * @return json
     */
    public function customerCrmDocumentDetails($customerId, $crmId) {
        $customerDocObj = new Customercrmdocuments();
        $documentDetails = $customerDocObj->documentData($crmId);
        $data = array('documentData' => $documentDetails, 'crmId' => $crmId, 'customerId' => $customerId);
        $returnHTML = view('Request/crmDocumentData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get crm document form
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function customerCrmDocumentForm($customerId, $crmId) {
        $documentType = DB::table('dp_document_type')->distinct()->where('status', 1)->orderBy('title')->pluck('title', 'id')->toArray();
        $data = array('customerId' => $customerId, 'documentType' => $documentType, 'crmId' => $crmId);
        $returnHTML = view('Request/addDocument', $data)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    /**
     * To save the document detail and log data
     * @param Request $request
     * @param integer $customerId
     * @return type
     */
    public function customerCrmDocumentSave(Request $request, $customerId, $crmId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/document/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('YmdHis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "filename" => $newfilename,
                "document_type" => $type,
                "comment" => $comment,
                "uploaded_by" => Auth::user()->id,
                "uploaded_at" => $datetime,
                "crm_id" => $crmId
            );
        }
        $customerObj = new customer();
        if (count($insertArray) > 0) {

            DB::table('customer_crm_documents')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "title" => "Following documents are uploaded: " . implode(',', $filename),
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => $datetime);

            $customerObj->logInsert('crm_log', $logarray);

            if ($type == 7) {
                //update crm status

                $crmObj = App\crmMain::where('id', $crmId)
                                ->where('customer_id', $customerId)->first();
                $oldStatus = $crmObj->status;
                $crmObj->status = 4;
                $crmObj->updated_date = $datetime;
                $crmObj->save();

                //INSERT QUOTE DETAILS UNDER QUOTE TABLE
                // Log insertion
                $statusArray = config('crm_statusdetails');

                $logarray = array("crm_id" => $crmId,
                    "title" => "Status was changed to: " . $statusArray[4],
                    "old_value" => $statusArray[$oldStatus],
                    "edited_by" => Auth::user()->id,
                    "edited_at" => $datetime);

                $customerObj->logInsert('crm_log', $logarray);
            }
            Session::put('requestoverviewtabselected', 'document');
        }
        return back()->with(['success' => 'Successfully upload documents!', 'overviewtabselected' => 'document']);
    }

    /**
     * To delete document data
     * @param Request $request
     * @param integer $customerId
     * @return json
     */
    public function customerCrmDocumentDelete(Request $request, $customerId, $crmId) {
        $whereArray[] = ['id', '=', $request->get('docId')];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentDetails = DB::table('customer_crm_documents')->where($whereArray)->pluck('filename')->toArray();

        if ($documentDetails && count($documentDetails) > 0) {
            DB::table('customer_crm_documents')->where($whereArray)->delete();
            $destinationPath = 'uploads/' . $customerId . "/document/" . $documentDetails[0];
            if (file_exists($destinationPath)) {
                unlink($destinationPath);
            }

            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "title" => "Document '" . $documentDetails[0] . "' was deleted",
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => date('Y-m-d H:i'));
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }

        Session::put('requestoverviewtabselected', 'document');

        Session::flash('success', 'Successfully deleted document');
        return response()->json(array('success' => true));
    }

    /**
     * To get the document edit form
     * @param  integer $customerId
     * @param  integer $documentId
     * @return json
     */
    public function customercrmdocumentEdit(Request $request, $customerId, $crmId) {
        $whereArray[] = ['id', '=', $request->get('docId')];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentType = DB::table('dp_document_type')->distinct()->orderBy('id')->pluck('title', 'id')->toArray();
        $documentDetails = DB::table('customer_crm_documents')->where($whereArray)->get()->first();
        $data = array('documentdata' => $documentDetails, 'customerId' => $customerId, 'documentId' => $request->get('docId'), 'documentType' => $documentType, 'crmId' => $crmId);
        $returnHTML = view('Request/editDocument', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update document data
     * @param  Request $request
     * @param  integer $customerId
     * @param  integer $documentId
     * @return json
     */
    public function customercrmdocumentDataEdit(Request $request, $customerId, $crmId) {
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $documentId = $request->get('documentId');
        $datetime = date('Y-m-d H:i');
        $documentObj = App\Customercrmdocuments::where('id', $documentId)
                        ->where('customer_id', $customerId)->first();

        $logarray = [];
        if ($documentObj->document_type != $type && $type != '') {
            //document type changed
            $documentTypeObj = App\Documenttype::where('id', $type)->first();
            $documentOldTypeObj = ($documentObj->document_type != '') ? App\Documenttype::where('id', $documentObj->document_type)->first() : '';
            $dataArray = [$crmId, "'" . $documentObj->filename . "' document's type was changed to " . $documentTypeObj->title, (($documentOldTypeObj != '') ? $documentOldTypeObj->title : ''), $datetime];
            $logarray[] = $this->logarrayCreation($dataArray);
        }
        if ($documentObj->comment != $comment && $comment != '') {
            $dataArray = [$crmId, "'" . $documentObj->filename . "' document's comment was changed to " . $comment, $documentObj->comment, $datetime];
            $logarray[] = $this->logarrayCreation($dataArray);
        }

        $documentObj->document_type = $request->get('documenttype_oid');
        $documentObj->comment = $request->get('document_comment');
        $documentObj->save();

        //insert log entry
        if (count($logarray) > 0) {
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }
        Session::put('requestoverviewtabselected', 'document');
        Session::flash('success', 'Successfully update document data');
        return response()->json(array('status' => true));
    }

    /**
     * To create log insert array
     * @param array $dataArray
     * @return type
     */
    private function logarrayCreation($dataArray) {

        $logarray = array("crm_id" => $dataArray[0],
            "title" => $dataArray[1],
            "old_value" => $dataArray[2],
            "edited_by" => Auth::user()->id,
            "edited_at" => $dataArray[3]);

        return $logarray;
    }

    /**
     * Create edit status form
     * @param Integer $customerId
     * @param Integer $crmId
     * @param Integer $type
     * @param String $status
     * @return type
     */
    public function customerCrmStatusChangeForm($customerId, $crmId, $type, $status) {
        if ($type == 0) {
            $statusArray = array('0' => 'New', '9' => 'Completed');
        } else {
            //$statusArray = array('0' => 'New', '2' => 'Technical review', '3' => 'Approved submissions', '4' => 'Quote uploaded', '5' => 'Revise quotation', '6' => 'Firm order recieved', '7' => 'Policy uploaded', '8' => 'Reject', '9' => 'Completed', '10' => 'Lost', '11' => 'Pending with sales', '12' => 'Pending with client');
            $statusArray = config('crm_statusdetails');
        }

        $data = array('customerId' => $customerId, 'crmId' => $crmId, 'status' => $status, 'statusArray' => $statusArray);
        $returnHTML = view('Request/editStatusForm', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     *
     * @param Request $request
     * @param type $customerId
     * @param type $crmId
     * @return type
     */
    public function customerCrmStatusUpdate(Request $request, $customerId, $crmId) {
        $crmObj = App\crmMain::where('id', $crmId)
                        ->where('customer_id', $customerId)->first();

        $oldStatus = $crmObj->status;
        $requestNo = $crmObj->crm_request_id;
        $editTime = date('Y-m-d H:i');
        $createdUser = $crmObj->user_id;
        $crmObj->status = $request->get('crm_status');
        $crmObj->updated_date = $editTime;
        $userObj = App\User::where('id', $createdUser)
                ->first();
        $url = route('crmrequestOverview', ['requestId' => $crmId]);
        $cc_data = $this->getMailReciepient($crmId);
        $ccArray = array();
        $ccsalesperson = $this->findSalesperson($crmId, $crmObj->user_id);
        //fetch assigned by details
        if ($crmObj->assigned_by != '' && $crmObj->assigned_by != null) {
            $assigneduseremail = DB::table('users')->select('email')->where('id', $crmObj->assigned_by)->first();
            if ($assigneduseremail->email != null) {
                $ccArray[] = $assigneduseremail->email;
            }
        }

        if ($crmObj->type == 1) {
            $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
        } else {
            $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
        }
        if (count($usersCC) > 0) {
            foreach ($usersCC as $ccdata) {
                $ccArray[] = $ccdata->email;
            }
        }
        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();

        if ($userObj->office_flag == 2) {
            $jeddahManager = $this->jeddahManager();
            if (count($jeddahManager) > 0) {
                $ccArray[] = $jeddahManager['email'];
            }
        }

        $status = $request->get('crm_status');

        if ($request->get('crm_status') == '3') {
            $crmObj->date_of_technical_approach = date('Y-m-d');
        }

        if ($request->get('crm_status') == '7') {
            //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client'];

            $statusArray = config('crm_statusdetails');
            $data = array('customerId' => 1, 'crmId' => 1, 'status' => 1, 'statusArray' => $statusArray, 'customername' => $selectedCustomerDetails->name);

            $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " status changed";
            $combined_cc = array_merge($cc_data, $ccArray);
            if (in_array($maidetails['to'], $combined_cc)) {
                $duplicateEmailkey = array_search($maidetails['to'], $combined_cc);
                array_splice($combined_cc, $duplicateEmailkey, 1);
            }

            $maidetails['cc_data'] = array_values(
                    array_filter(array_unique($combined_cc))
            );

            $this->send_email($maidetails, $data, $templatename);
            //$returnHTML = view('Policy/addPolicyForm', $data)->render();
            //return response()->json(array('status' => true, 'content' => $returnHTML));
        }

        if ($request->get('crm_status') == '5') {
            $crmObj->revise_reason = $request->get('crm_comment');
            $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();

            //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];
            $statusArray = config('crm_statusdetails');
            //SEND MAIL TO TECHNICAL LEAD
            $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();
            $customerUrl = route('customeroverview', ['customerId' => $customerId]);

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';

            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " has assigned";
            $this->send_email($maidetails, $data, $templatename);
        } else if ($request->get('crm_status') == '8') {
            $crmObj->reject_reason = $request->get('crm_comment');
            //SEND MAIL TO SALES LEAD
            //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];

            $statusArray = config('crm_statusdetails');

            $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';
            if ($crmObj->type == 3) {
                $maidetails['to'] = $userObj->email;
                $maidetails['name'] = $userObj->name;
            } else {
                $maidetails['to'] = $users->email;
                $maidetails['name'] = $users->name;
            }

            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " status changed";
            $created_user = DB::table('crm_main_table as cr')->join('users as u', 'cr.user_id', '=', 'u.id')->where('cr.id', $crmId)->pluck('u.email')->toArray();

            //array_push($cc_data,$created_user);
            $combined_cc = array_merge($created_user, $cc_data, $ccArray, $ccsalesperson);

            if (in_array($maidetails['to'], $combined_cc)) {
                $duplicateEmailkey = array_search($maidetails['to'], $combined_cc);
                array_splice($combined_cc, $duplicateEmailkey, 1);
            }

            $maidetails['cc_data'] = array_values(
                    array_filter(array_unique($combined_cc))
            );

            $this->send_email($maidetails, $data, $templatename);
        } else if ($request->get('crm_status') == '10') {
            $crmObj->comments = $request->get('crm_comment');
            $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
            array_push($ccArray, $users->email);
        } else if ($request->get('crm_status') == 2) {

            if ($oldStatus < 2) {
                if ($crmObj->crm_product == 22) {
                    $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_SME_LEAD%")->orderBy('id')->first();
                } else {
                    $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_LEAD%")->orderBy('id')->first();
                }
            } else {
                $users = DB::table('users')->select('email', 'name', 'id')->where('id', $crmObj->assigned_to)->first();
            }
            if (count(get_object_vars($users)) <= 0) {
                $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
            }
            $crmObj->assigned_to = $users->id;
            $crmObj->technical_reporting_date = date('Y-m-d', strtotime($editTime));
            $statusArray = config('crm_statusdetails');
            //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];
            //SEND MAIL TO TECHNICAL LEAD

            $customerUrl = route('customeroverview', ['customerId' => $customerId]);

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $users->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.assignnotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['cc_data'] = [env('TECHNICAL')];
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " has assigned";

            $this->send_email($maidetails, $data, $templatename);
        } else if ($request->get('crm_status') == 6) {
            $crmObj->comments = $request->get('crm_comment');
            if ($request->hasFile('document_file')) {
                $this->uploadRequestDoc($request, $customerId, $crmId);
            }
            if ($request->has('selected_quotation')) {
                $quotationId = $request->get('selected_quotation');
                DB::table('quote')->where('id', $quotationId)->update(array('selection_flag' => 1, 'updated_at' => $editTime));

                //update expected premium
                $expectedpremiumdetails = DB::table('quote')->where('id', $quotationId)->select('quote_amount')->first();
                if ($expectedpremiumdetails && count(get_object_vars($expectedpremiumdetails)) > 0) {
                    $crmObj->expect_premium = $expectedpremiumdetails->quote_amount;
                }
            }


            $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();

            //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];
            $statusArray = config('crm_statusdetails');
            //SEND MAIL TO TECHNICAL LEAD

            $customerUrl = route('customeroverview', ['customerId' => $customerId]);

            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';

            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " has assigned";
            $this->send_email($maidetails, $data, $templatename);
        }

        $crmObj->save();

        //$statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];
        $statusArray = config('crm_statusdetails');
        $logarray = array("crm_id" => $crmId,
            "title" => 'Request status was changed to ' . $statusArray[$status],
            "edited_by" => Auth::user()->id,
            "old_value" => $statusArray[$oldStatus],
            "edited_at" => $editTime);
        $customerObj = new customer();

        $customerObj->logInsert('crm_log', $logarray);

        //SEND NOTIFICATION MAIL TO CREATED USER
        $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
        $templatename = 'emails.statuschangenotification';
        $maidetails['to'] = $userObj->email;
        $maidetails['name'] = $userObj->name;
        $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " status changed";
        $mergedArr = array_merge($cc_data, $ccArray, $ccsalesperson);
        if (in_array($maidetails['to'], $mergedArr)) {
            $duplicateEmailkey = array_search($maidetails['to'], $mergedArr);
            array_splice($mergedArr, $duplicateEmailkey, 1);
        }

        $maidetails['cc_data'] = array_values(
                array_filter(array_unique($mergedArr))
        );

        $this->send_email($maidetails, $data, $templatename);

        return back()->with(['success' => 'Successfully updated request status!!', 'overviewtabselected' => 'document']);
    }

    /**
     * Broking slip generation main form
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function brokenslipMainForm($customerId, $crmId) {
        //insurance company
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        //type
        $insuranceProduct = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('id')->pluck('product_name', 'id')->toArray();

        $data = array('customerId' => $customerId, 'crmId' => $crmId, 'insuranceCompany' => $insuranceCompany, 'insuranceProduct' => $insuranceProduct);
        $returnHTML = view('Brokenslip/mainpage', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * Generate broking slip category form according to the product
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function brokenslipSubfields(Request $request, $customerId, $crmId) {

        $product = $request->get('product');

        if ($product == 2) {
            $returnHTML = view('Brokenslip/cglform')->render();
        } else if ($product == 8) {
            $returnHTML = view('Brokenslip/fgform')->render();
        } else if ($product == 11) {
            $returnHTML = view('Brokenslip/medicalform')->render();
        } else if ($product == 24) {
            $returnHTML = view('Brokenslip/mocform')->render();
        } else if ($product == 26) {
            $returnHTML = view('Brokenslip/motortplform')->render();
        } else if ($product == 9) {
            $returnHTML = view('Brokenslip/landintransitform')->render();
        } else if ($product == 25) {
            $returnHTML = view('Brokenslip/motorcompform')->render();
        } else if ($product == 6) {
            $returnHTML = view('Brokenslip/finalform')->render();
        } else if ($product == 35) {
            $returnHTML = view('Brokenslip/parform')->render();
        } else if ($product == 10) {
            $returnHTML = view('Brokenslip/grouplifeform')->render();
        } else if ($product == 22) {
            $returnHTML = view('Brokenslip/medicalform')->render();
        } else {
            $returnHTML = '';
        }


        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * Generate broking slip pdf according to the pdf type
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function generateBrokingSlip(Request $request, $customerId, $crmId) {


        $product = $request->get('insurance_product');
        $data = [];
        $startName = "MOC";
        $template = 'Pdfslip/moctpl';
        if ($product == 24) {
            $startName = 'MOC';
            //$formData = $this->generateMocData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/moctpl';
        } else if ($product == 2) {
            $startName = 'CGL';
            //$formData = $this->generateCglData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/cgltpl';
        } else if ($product == 9) {
            $startName = 'LANDINTRANSIT';
            //$formData = $this->generateMocData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/landintransittpl';
        } else if ($product == 8) {
            $startName = 'FG';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/fgtpl';
        } else if ($product == 25) {
            $startName = 'MOTORFLEET';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/motorcomptpl';
        } else if ($product == 6) {
            $startName = 'FINAL';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/finaltpl';
        } else if ($product == 35) {
            $startName = 'PAR';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/partpl';
        } else if ($product == 10) {
            $startName = 'GROUPLIFE';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/grouplifetpl';
        } else if ($product == 26) {
            $startName = 'MOTORTPL';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/motortpl';
        } else if ($product == 22 || $product == 11) {
            $startName = 'MEDICAL';
            //$formData = $this->generateFgData($request);
            $formData = $this->generateTplData($request);
            $data = ['formdata' => $formData];
            $template = 'Pdfslip/medicaltpl';
        }
        File::isDirectory('uploads/brokingslip/' . $customerId . '/' . $crmId) or File::makeDirectory('uploads/brokingslip/' . $customerId . '/' . $crmId, 0777, true, true);
        $uploadDate = date('Y-m-d H:i:s');
        $brokingslipData = [];
        $logArray = [];

        foreach ($request->get('insurance_company') as $company) {
            $filename = $startName . "_" . $company . '_' . date('Ymdhis') . '.pdf';

            PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])->loadView($template, $data)->setPaper('a4', 'portrait')->save('uploads/brokingslip/' . $customerId . '/' . $crmId . '/' . $filename);
            // Save broking slip file to document

            $brokingslipData[] = array('crm_id' => $crmId,
                'file_name' => $filename,
                'created_date' => $uploadDate,
                'updated_date' => $uploadDate,
                'customer_id' => $customerId,
                'company_id' => $company,
                'status' => 0,
                'product_id' => $product,
                'form_data' => json_encode($formData),
                'uploaded_by' => Auth::user()->id
            );

            $logArray[] = array("crm_id" => $crmId,
                "title" => 'Broken slip was generated . File: ' . $filename,
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => $uploadDate);
        }
        //insert log entry
        if (count($brokingslipData) > 0) {
            DB::table('broking_slip_info')->insert($brokingslipData);
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logArray);
        }

        return back()->with(['success' => 'Successfully generated broking slip!', 'overviewtabselected' => 'document']);
    }

    /**
     * Generate array for save data
     * @param object $formData
     * @return type
     */
    private function generateTplData($formData) {
        $pdfArray = [];
        $pdfArray['insurer'] = $formData->get('insurer');
        $pdfArray['insured'] = $formData->get('insurer');
        $pdfArray['business_activities'] = $formData->get('business_activities');
        $pdfArray['period_of_insurance'] = $formData->get('period_date');
        $pdfArray['coverage'] = $formData->get('coverage');
        $pdfArray['interest'] = $formData->get('interest');
        $pdfArray['voyage'] = $formData->get('voyage');
        $pdfArray['conveyance'] = $formData->get('conveyance');
        $pdfArray['single_carrying_limit'] = $formData->get('single_carrying_limit');
        $pdfArray['estimated_annual_turnover'] = $formData->get('estimated_annual_turnover');
        $pdfArray['basis_of_valuation'] = $formData->get('basis_of_valuation');
        $pdfArray['target_rate'] = $formData->get('target_rate');
        $pdfArray['deductible'] = $formData->get('deductible');
        $pdfArray['brokerage_commission'] = $formData->get('commission');
        $pdfArray['declaration_basis'] = $formData->get('declaration_basis', '');
        $pdfArray['payment_basis'] = $formData->get('payment_basis', '');
        $pdfArray['conditions'] = $formData->get('condition');

        //Second part

        $pdfArray['type'] = $formData->get('MOC');

        $pdfArray['occupancy'] = $formData->get('occupancy');
        $pdfArray['territorial_limit'] = $formData->get('territorial_limit');
        $pdfArray['applicable_law'] = $formData->get('applicable_law');
        $pdfArray['liability_limit'] = $formData->get('liability_limit');

        // Third part

        $pdfArray['forms'] = $formData->get('forms');
        $pdfArray['max_limit'] = $formData->get('max_limit');
        $pdfArray['deductable'] = $formData->get('deductable');
        $pdfArray['rate'] = $formData->get('rate', '');
        $pdfArray['deprication'] = $formData->get('deprication');
        $pdfArray['form_tsi'] = $formData->get('form_tsi');
        $pdfArray['sum_insured'] = $formData->get('sum_insured');
        // fourth

        $pdfArray['benefits'] = $formData->get('benefits');
        $pdfArray['minimum_age'] = $formData->get('minimum_age');
        $pdfArray['maximum_age'] = $formData->get('maximum_age');
        $pdfArray['total_members'] = $formData->get('total_members');
        $pdfArray['free_cover_limit'] = $formData->get('free_cover_limit');
        $pdfArray['total_sum_insured'] = $formData->get('total_sum_insured');
        $pdfArray['target_anual_rate'] = $formData->get('target_anual_rate');
        $pdfArray['imagepath'] = '';
        if ($formData->hasFile('company_logo')) {
            $files = $formData->file('company_logo');
            $destinationPath = 'uploads/logos/';
            $path_parts = pathinfo($files->getClientOriginalName());
            //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            File::isDirectory('uploads/logos') or File::makeDirectory('uploads/logos', 0777, true, true);
            $files->move($destinationPath, $newfilename);
            $pdfArray['imagepath'] = "/" . $destinationPath . $newfilename;
        }

        $pdfArray['product_details'] = $formData->get('product_details');
        $pdfArray['brokerage_info'] = $formData->get('brokerage_info');

        return $pdfArray;
    }

    private function generateCglData($formData) {
        $pdfArray = [];
        $pdfArray['insurer'] = $formData->get('insurer');
        $pdfArray['type'] = $formData->get('MOC');
        $pdfArray['insured'] = $formData->get('insurer');
        $pdfArray['business_activities'] = $formData->get('business_activities');
        $pdfArray['period_of_insurance'] = $formData->get('period_date');
        $pdfArray['coverage'] = $formData->get('coverage');
        $pdfArray['occupancy'] = $formData->get('occupancy');
        $pdfArray['territorial_limit'] = $formData->get('territorial_limit');
        $pdfArray['applicable_law'] = $formData->get('applicable_law');
        $pdfArray['liability_limit'] = $formData->get('liability_limit');
        $pdfArray['deductible'] = $formData->get('estimated_annual_turnover');
        $pdfArray['brokerage_commission'] = $formData->get('commission');
        $pdfArray['conditions'] = $formData->get('condition');
        return $pdfArray;
    }

    private function generateFgData($formData) {
        $pdfArray = [];
        $pdfArray['insurer'] = $formData->get('insurer');
        $pdfArray['forms'] = $formData->get('forms');
        $pdfArray['business_activities'] = $formData->get('business_activities');
        $pdfArray['period_of_insurance'] = $formData->get('period_date');
        $pdfArray['coverage'] = $formData->get('coverage');
        $pdfArray['interest'] = $formData->get('interest');
        $pdfArray['territorial_limit'] = $formData->get('territorial_limit');
        $pdfArray['applicable_law'] = $formData->get('applicable_law');
        $pdfArray['max_limit'] = $formData->get('max_limit');
        $pdfArray['deductible'] = $formData->get('deductable');
        $pdfArray['brokerage_commission'] = $formData->get('commission');
        $pdfArray['rate'] = $formData->get('rate', '');
        $pdfArray['conditions'] = $formData->get('condition');
        $pdfArray['deprication'] = $formData->get('deprication');
        $pdfArray['form_tsi'] = $formData->get('form_tsi');
        return $pdfArray;
    }

    /**
     * To view broking slip pdf data
     * @param integer $customerId
     * @param integer $crmId
     * @param string $filename
     * @return type
     */
    public function viewFiles($customerId, $type = 'document', $crmId = 0, $filename) {

        $file = '';
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ];

        switch ($type) {
            case 'brokingslip':
                $file = public_path() . "/uploads/brokingslip/" . $customerId . "/" . $crmId . "/" . $filename;
                break;
            case 'quote':
                $file = public_path() . "/uploads/" . $customerId . "/Quotes/" . $filename;
                break;
            case 'comparison':
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $filename;
                $headers['Content-Type'] = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                break;
            case 'mprquote':
                $file = public_path() . "/uploads/" . $customerId . "/malpractisedoc/Quotes/" . $filename;
                $headers['Content-Type'] = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                break;
            default:
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $crmId . "/" . $filename;
                break;
        }

        return response()->file($file, $headers);
    }

    /**
     * To delete broking slip pdf
     * @param integer $customerId
     * @param integer $crmId
     * @param string $filename
     * @param integer $docId
     * @return type
     */
    public function deleteBrokingSlip($customerId, $crmId, $filename, $docId) {
        $file = "uploads/brokingslip/" . $customerId . "/" . $crmId . "/" . $filename;
        unlink($file);
        $whereArray[] = ['id', '=', $docId];
        $whereArray[] = ['customer_id', '=', $customerId];
        DB::table('broking_slip_info')->where($whereArray)->delete();
        $logArray = array("crm_id" => $crmId,
            "title" => 'Broken slip was deleted ',
            "edited_by" => Auth::user()->id,
            "old_value" => '',
            "edited_at" => date('Y-m-d H:i'));
        DB::table('crm_log')->insert($logArray);
        Session::flash('success', 'Successfully delete broking slip!');

        return response()->json(array('status' => true));
    }

    /**
     * To create send mail form
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $docId
     * @return type
     */
    public function senBrokingSlipForm($customerId, $crmId, $docId) {
        $data['customerId'] = $customerId;
        $data['crmId'] = $crmId;
        $data['docId'] = $docId;
        $returnHTML = view('Brokenslip/sendmailpopup', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To send mail to specified mail ids
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $docId
     * @return type
     */
    public function sendMailDocument(Request $request, $customerId, $type = 'document', $crmId = 0, $id) {

        $user_data = array();
        $title = '';
        switch ($type) {
            case 'brokingslip':
                $user_data = $this->getBrokingSlipDetailsArray($request, $customerId, $id, $crmId);
                $title = "Broking slip was send. File" . $user_data['file'];
                break;
            case 'quote':
                $user_data = $this->getQuoteDetailsArray($request, $customerId, $id);
                $title = "Quote was send. File" . $user_data['file'];
                break;
            case 'comparison':
                $user_data = $this->getComparisonDetailsArray($request, $customerId, $id);
                $title = "Comparison file was send. File" . $user_data['file'];
                break;
            default:

                break;
        }
        $user_data['mimetype'] = File::mimeType($user_data['filename']);

        if (file_exists($user_data['filename'])) {

            Mail::send('emails.brokesliptemplate', ['maildata' => $user_data], function ($m) use ($user_data) {
                $m->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                $m->to($user_data['to_data'], $user_data['to_data'])->subject($user_data['subject']);
                if ($user_data['cc_data'] != '') {
                    $m->cc($user_data['cc_data']);
                }

                $m->attach($user_data['filename'], [
                    'as' => $user_data['viewname'],
                    'mime' => $user_data['mimetype'],
                ]);
            });
            // check for failures
            if (Mail::failures() && $type == 'brokingslip') {
                $updatesArray = array(
                    'sendmail_flag' => 2
                );
                DB::table('broking_slip_info')->where('id', $id)
                        ->update($updatesArray);
            } else if ($type == 'brokingslip') {

                $updatesArray = array(
                    'sendmail_flag' => 1
                );
                DB::table('broking_slip_info')->where('id', $id)
                        ->update($updatesArray);

                //broking slip send date saved against the request
                DB::table('crm_main_table')->where('id', $id)
                        ->update(array('broking_slip_send_date' => date('Y-m-d')));
            }

            $logArray = array("crm_id" => $crmId,
                "title" => $title,
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => date('Y-m-d H:i'));
            DB::table('crm_log')->insert($logArray);

            return back()->with(['success' => 'successfully send mail', 'overviewtabselected' => 'brokingslip']);
        } else {
            return back()->with(['error' => 'Mail sending is failed', 'overviewtabselected' => 'brokingslip']);
        }
    }

    /**
     * To get rendered document data html
     * @param  integer $customerId
     * @return json
     */
    public function brokingSlipDetails($customerId, $crmId) {
        $customerDocObj = new Customercrmdocuments();
        $brokingslipDetails = $customerDocObj->brokingslipData($crmId);
        //insurance company
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        //type
        $insuranceProduct = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('id')->pluck('product_name', 'id')->toArray();
        $data = array('brokingslipData' => $brokingslipDetails, 'crmId' => $crmId, 'customerId' => $customerId, 'insuranceCompany' => $insuranceCompany, 'insuranceProduct' => $insuranceProduct);
        $returnHTML = view('Brokenslip/brokingslipList', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To create quotes
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function createQuotes(Request $request, $customerId, $crmId) {
        $files = $request->file('quote_file');

        $insertArray = [];
        $comment = $request->get('quote_comment');
        $companyId = $request->get('companyId');
        $brokingId = $request->get('brkId', 0);

        $datetime = date('Y-m-d H:i');
        File::isDirectory('uploads/' . $customerId . "/Quotes/") or File::makeDirectory('uploads/' . $customerId . "/Quotes/", 0777, true, true);
        $filename = [];
        $customerObj = new customer();

        $checkalreadyExist = DB::table('quote')->select('quote_number')->where('crm_id', $crmId)->where('company_id', $companyId)->orderBy('id', 'desc')->first();
        $quoteNumber = 1;
        if ($checkalreadyExist) {
            $quoteNumber = $checkalreadyExist->quote_number + 1;
        }
        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/Quotes/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
            // $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);

            $insertArray = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "crm_id" => $crmId,
                "additional_desc" => $comment,
                "upload_by" => Auth::user()->id,
                "updated_at" => $datetime,
                "created_at" => $datetime,
                "company_id" => $companyId,
                "customer_id" => $customerId,
                "quote_amount" => floatval($request->get('quote_amount')),
                "quote_number" => $quoteNumber
            );

            $quoteId = DB::table('quote')->insertGetId($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "title" => "Quote is uploaded : " . implode(',', $filename),
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => $datetime);

            $customerObj->logInsert('crm_log', $logarray);
            DB::table('broking_slip_info')->where('id', $brokingId)
                    ->update(array('status' => 1, 'quotes_id' => $quoteId));
        }

        $lowestPremiumAmount = DB::table('quote as q')->select('q.quote_amount as minPremium')->where('crm_id', $crmId)->whereRaw("quote_number= (select max(quote_number) from quote where company_id=q.company_id and crm_id=q.crm_id)")->groupBy('q.company_id')->orderBy('q.quote_amount', 'asc')->first();

        DB::table('crm_main_table')->where('id', $crmId)->update(array('expect_premium' => $lowestPremiumAmount->minPremium));

        return back()->with(['success' => 'successfully uploaded quote', 'overviewtabselected' => 'brokingslip']);
    }

    /**
     * To get quote upload form
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $brkId
     * @return type
     */
    public function quoteUploadForm($customerId, $crmId, $brkId) {

        $brokingObj = DB::table('broking_slip_info')->where('id', $brkId)->pluck('company_id')->toArray();
        $data = array('customerId' => $customerId, 'companyId' => $brokingObj[0], 'crmId' => $crmId, 'brokingId' => $brkId);
        $returnHTML = view('Quote/addQuote', $data)->render();
        return response()->json(array('success' => true, 'content' => $returnHTML));
    }

    /**
     * To get broking slip detail array
     * @param Object $request
     * @param integer $customerId
     * @param integer $brkId
     * @param integer $crmId
     * @return string
     */
    private function getBrokingSlipDetailsArray($request, $customerId, $brkId, $crmId = 0) {
        $whereArray[] = ['id', '=', $brkId];
        $whereArray[] = ['customer_id', '=', $customerId];
        $user_data = array();
        $documentDetails = DB::table('broking_slip_info')->where($whereArray)->pluck('file_name')->toArray();
        $filename = "uploads/brokingslip/" . $customerId . "/" . $crmId . "/" . $documentDetails[0];
        $user_data['to_data'] = $request->get('to_data');
        $user_data['cc_data'] = $request->get('cc_data');
        $user_data['subject'] = $request->get('subject');
        $user_data['message'] = $request->get('message');
        $user_data['filename'] = $filename;
        $user_data['viewname'] = 'Brokingslip.pdf';
        $user_data['file'] = $documentDetails[0];
        return $user_data;
    }

    /**
     * To get quote detail array
     * @param Object $request
     * @param integer $customerId
     * @param integer $Id
     * @return string
     */
    private function getQuoteDetailsArray($request, $customerId, $Id) {
        $whereArray[] = ['id', '=', $Id];
        $whereArray[] = ['customer_id', '=', $customerId];
        $user_data = array();
        $quoteDetails = DB::table('quote')->where($whereArray)->pluck('file_name')->toArray();
        $filename = "uploads/" . $customerId . "/Quotes/" . $quoteDetails[0];
        $user_data['to_data'] = $request->get('to_data');
        $user_data['cc_data'] = $request->get('cc_data');
        $user_data['subject'] = $request->get('subject');
        $user_data['message'] = $request->get('message');
        $user_data['filename'] = $filename;
        $user_data['file'] = $quoteDetails[0];
        $user_data['viewname'] = 'Quote.pdf';

        return $user_data;
    }

    /**
     * To get quote sending pop up form
     * @param type $customerId
     * @param type $crmId
     * @param type $docId
     * @return type
     */
    public function sendQuoteForm($customerId, $crmId, $docId, $type = 'quote') {
        $data['customerId'] = $customerId;
        $data['crmId'] = $crmId;
        $data['docId'] = $docId;
        $data['type'] = $type;
        $returnHTML = view('quote/sendmailpopup', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To create comparison details array
     * @param type $request
     * @param type $customerId
     * @param type $Id
     * @return type
     */
    private function getComparisonDetailsArray($request, $customerId, $Id) {
        $whereArray[] = ['id', '=', $Id];
        $whereArray[] = ['customer_id', '=', $customerId];
        $whereArray[] = ['document_type', '=', 8];
        $user_data = array();
        $comparisonfileDetails = DB::table('customer_crm_documents')->where($whereArray)->pluck('filename')->toArray();
        $filename = "uploads/" . $customerId . "/document/" . $comparisonfileDetails[0];
        $user_data['to_data'] = $request->get('to_data');
        $user_data['cc_data'] = $request->get('cc_data');
        $user_data['subject'] = $request->get('subject');
        $user_data['message'] = $request->get('message');
        $user_data['filename'] = $filename;
        $user_data['file'] = $comparisonfileDetails[0];
        $user_data['viewname'] = $comparisonfileDetails[0];

        return $user_data;
    }

    /**
     * To get insurance doc send form
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $quoteId
     * @return type
     */
    public function getIssuanceDocSendForm($customerId, $crmId, $quoteId) {

        $data = array('customerId' => $customerId, 'crmId' => $crmId, 'quoteId' => $quoteId);
        $returnHTML = view('Quote/senddocumentpopup', $data)->render();
        return response()->json(array('success' => true, 'content' => $returnHTML));
    }

    /**
     *
     * @param type $customerId
     * @param type $crmId
     * @param type $docId
     * @return type
     */
    public function displayQuote($customerId, $crmId, $docId) {

        $flag = Input::get("displayflag");
        DB::table('quote')->where('crm_id', $crmId)->update(array('display_flag' => $flag));

        if ($flag == 1) {

            DB::table('crm_main_table')->where('id', $crmId)
                    ->update(array('status' => 4));

            $requestDetails = DB::table('crm_main_table as r')
                    ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                    ->leftJoin('users as u', 'r.user_id', '=', 'u.id')
                    ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                    ->where('r.id', $crmId)
                    ->select('r.*', 'du.email as assignUseremail', 'u.email', 'du.name as assignedName', "u.name as userName", "r.id as mainId")
                    ->first();
            $notificationArray['message'] = 'New quotes was upload against Request No:' . $requestDetails->crm_request_id;
            $notificationArray['created_date'] = date('Y-m-d');
            $notificationArray['department'] = 'SALES';
            $notificationArray['message_type'] = 'quote';
            DB::table('notification_details')->insert($notificationArray);

            $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();
            //SEND NOTIFICATION MAIL TO CREATED USER
            //mail send to the sales department
            $url = route('crmrequestOverview', ['requestId' => $requestDetails->mainId]);
            $maildetails['to'] = $requestDetails->email;
            $maildetails['name'] = $requestDetails->userName;
            $data = array('name' => $requestDetails->userName, 'link' => $url, 'Request_no' => $requestDetails->crm_request_id, 'username' => $requestDetails->userName, 'status' => 'Quote uploaded', 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';

            $maildetails['subject'] = "CRM Request no: " . $requestDetails->crm_request_id . " of the customer " . $selectedCustomerDetails->name . " has been updated with quote";
            $data['requestId'] = $requestDetails->crm_request_id;
            $maildetails['cc_data'][] = env('SALES');
            $this->send_email($maildetails, $data, $templatename);
        }


        Session::flash('success', 'Successfully changed display flag of quote');
        return response()->json(array('success' => true, 'content' => ''));
    }

    /**
     * Comparison doc creation form
     * @return type
     */
    public function createComparisondoc($customerId, $crmId) {
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'insurer_name')->toArray();
        $categoryClasses = ['VVIP', 'VIP', 'Class A', 'Class B', 'Class C'];
        $categoryClassVisiblityArray = array('VVIP' => 'VVIP', 'VIP' => 'VIP', 'Class A' => 'Class A', 'Class B' => 'Class B', 'Class C' => 'Class C');

        $data = array('insuranceCompany' => $insuranceCompany, 'categoryclasses' => $categoryClasses, 'customerId' => $customerId, 'crmId' => $crmId, 'classvisibilityArray' => $categoryClassVisiblityArray);

        return view('comparison/comparisonform', $data);
    }

    /**
     * Generate comparison list excel file
     * @param Request $request
     */
    public function createComparisonpdf(Request $request, $customerId, $crmId) {

        $countDetails = $request->get('countDetails');
        $premiumDetails = $request->get('premium');
        $companyDetails = $request->get('company');
        $classDetails = $request->get('insurance_classes');
        $extrabenefit = $request->get('extrabenefit');
        $tableData = array();

        $benefitComparisonArray = $this->benefitcomparisondata($companyDetails, $classDetails, $extrabenefit);
        $benefitarray = $benefitComparisonArray['benefits'];
        $classbenefits = $benefitComparisonArray['classbenefit'];

        if (count($companyDetails) !== null) {
            $categoryArray = array_keys($premiumDetails['employee'][0]);
            $memberTypes = array_keys($premiumDetails);
            $totalCategoryCountDetails = array();
            $totalCategoryPremiumDetails = array();
            $grandTotalMember = array();
            $grandTotalPremium = array();

            foreach ($companyDetails as $key => $company) {
                $iCount = 0;
                $requestArray = array();
                $categoryCount = array();
                $categoryTotalPremium = array();
                $requestArray[$iCount] = ['CLASS'];
                $grandTotalWithoutVat = 0;
                $grandTotalCount = 0;
                $secondRawArray = array();
                $secondRawArray[] = 'RELATION';
// CATEGORY CREATION AREA
                foreach ($categoryArray as $newcat) {
                    array_push($requestArray[$iCount], $newcat);
                    array_push($secondRawArray, 'MEMBERS', 'A.PREMIUM', 'T.PREMIUM');
                }


                $iCount++;

                $requestArray[$iCount] = $secondRawArray;
                $iCount++;
                $jCount = $iCount;

                foreach ($memberTypes as $mkey => $membertype) {
                    $requestArray [$jCount]['CLASS'] = strtoupper($membertype);
                    $totalPremium = 0;
                    $totalMember = 0;

                    foreach ($categoryArray as $category) {

                        if (isset($categoryCount[$category])) {
                            $categoryCount[$category] = $categoryCount[$category] + $countDetails[$membertype][$category];

                            $categoryTotalPremium[$category] = $categoryTotalPremium[$category] + floatval($countDetails[$membertype][$category] * $premiumDetails[$membertype][$key][$category]);
                        } else {
                            $categoryCount[$category] = $countDetails[$membertype][$category];

                            $categoryTotalPremium[$category] = floatval($countDetails[$membertype][$category] * $premiumDetails[$membertype][$key][$category]);
                        }



                        $requestArray[$jCount]['MEMBERS_' . $category] = $countDetails[$membertype][$category];

                        $totalMember += floatval($countDetails[$membertype][$category]);
                        $totalPremium += floatval($countDetails[$membertype][$category] * $premiumDetails[$membertype][$key][$category]);

                        $requestArray[$jCount]['A.PREMIUM_' . $category] = "SAR " . floatval($premiumDetails[$membertype][$key][$category]);
                        $requestArray[$jCount]['T.PREMIUM_' . $category] = "SAR " . floatval($countDetails[$membertype][$category] * $premiumDetails[$membertype][$key][$category]);
                    }
                    $requestArray[$jCount]['TOTAL MEMBER'] = $totalMember;
                    $requestArray[$jCount]['TOTAL PREMIUM'] = "SAR " . $totalPremium;

                    $grandTotalWithoutVat += $totalPremium;
                    $grandTotalCount += $totalMember;

                    $jCount = $jCount + 1;
                }


                $totalCategoryCountDetails[$key] = $categoryCount;
                $totalCategoryPremiumDetails[$key] = $categoryTotalPremium;

                $grandTotalMember[$key] = $grandTotalCount;
                $grandTotalPremium[$key] = $grandTotalWithoutVat;

                $tableData[$key] = $requestArray;
            }
        }



        $data = array('requestDatas' => $tableData, 'companyDetails' => $companyDetails, 'totalCategoryCountDetails' => $totalCategoryCountDetails, 'totalCategoryPremiumDetails' => $totalCategoryPremiumDetails, 'grandTotalPremium' => $grandTotalPremium, 'grandTotalMember' => $grandTotalMember, 'classarray' => $classDetails, 'benefitcomparisonArray' => $benefitarray, 'classbenefits' => $classbenefits);
        $filename_part1 = 'comparisonlist_' . date('Ymdhis');
        $filename = $filename_part1 . ".xlsx";
        Excel::create($filename_part1, function ($excel) use ($data) {

            $excel->sheet('Comparison', function ($sheet) use ($data) {
                $passingData = $data;
                $sheet->loadView('comparisonExcel/sheet_1', $passingData);
                $columnArray[1] = ["E", "F"];
                $columnArray[2] = ["H", "I"];
                $columnArray[3] = ["K", "L"];
                $columnArray[4] = ["N", "O"];
                $columnArray[5] = ["Q", "R"];

                $selectedColumn = $columnArray[count($data['classarray'])];

                $sheet->setAutoSize(true);
                $sheet->setWidth($selectedColumn[0], 30);
                $sheet->setWidth($selectedColumn[1], 30);
            });

            $excel->sheet('SUMMARY', function ($sheet) use ($data) {
                $argumentData = $data;
                $sheet->loadView('comparisonExcel/sheet_2', $argumentData);
            });

            $excel->sheet('Benefit', function ($sheet) use ($data) {
                $argumentData = $data;
                $sheet->loadView('comparisonExcel/sheet_3', $argumentData);
            });
        })->store('xlsx', "uploads/" . $customerId . "/document");

        //store('xlsx', storage_path("uploads/" . $customerId . "/document"));
#Store and export
        //->download('xlsx')
        $insertArray = array("customer_id" => $customerId,
            "filename" => $filename,
            "document_type" => 8,
            "comment" => null,
            "uploaded_by" => Auth::user()->id,
            "uploaded_at" => date('Y-m-d H:i'),
            "crm_id" => $crmId
        );
        DB::table('customer_crm_documents')->insert($insertArray);

        return redirect()->route('crmrequestOverview', $crmId)->with('success', 'Successfully created comparison file!');

#
//return view('comparisonExcel/sheet_1',  $requestArray);


        exit;
    }

    /**
     *
     * @param Request $request
     * @param type $customerId
     * @param type $crmId
     * @return type
     */
    public function changepolicyscheduleFlag(Request $request, $customerId, $crmId) {
        $crmObj = App\crmMain::where('id', $crmId)
                        ->where('customer_id', $customerId)->first();

        $editTime = date('Y-m-d H:i');
        $crmObj->policy_schedule_flag = $request->get('scheduleflag');
        $crmObj->updated_date = $editTime;
        $crmObj->policy_schedule_reason = $request->get('document_comment', null);

        $crmObj->save();
        $changeString = ' No';
        if ($request->get('scheduleflag') == 0) {
            $changeString = ' Yes';
        }
        $logarray = array("crm_id" => $crmId,
            "title" => 'Policy schedule flag was changed to  ' . $changeString,
            "edited_by" => Auth::user()->id,
            "old_value" => '',
            "edited_at" => $editTime);
        $customerObj = new customer();

        $customerObj->logInsert('crm_log', $logarray);
        Session::flash('success', 'Successfully changed policy schedule flag!!');

        return response()->json(array('status' => true));
    }

    /**
     *
     * @param Request $request
     * @param type $customerId
     * @param type $crmId
     */
    public function uploadbrokingSlip(Request $request, $customerId, $crmId) {
        //FILE UPLOAD AREA
        $file = $request->file('broking_slip_file');
        $crmDetails = DB::table('crm_main_table')->select('crm_product')->where('id', $crmId)->first();
        $product = $crmDetails->crm_product;
        File::isDirectory('uploads/brokingslip/' . $customerId . '/' . $crmId) or File::makeDirectory('uploads/brokingslip/' . $customerId . '/' . $crmId, 0777, true, true);
        $destinationPath = 'uploads/brokingslip/' . $customerId . '/' . $crmId . '/';
        $path_parts = pathinfo($file->getClientOriginalName());
        // $newfilename = $path_parts['filename'] . '.' . $path_parts['extension'];
        $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
        $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        $filename = $newfilename;
        $file->move($destinationPath, $newfilename);

        $uploadDate = date('Y-m-d H:i:s');
        $brokingslipData = [];
        $logArray = [];
        $company = $request->get('insurance_company');

        // Save broking slip file to document

        $brokingslipData[] = array('crm_id' => $crmId,
            'file_name' => $filename,
            'created_date' => $uploadDate,
            'updated_date' => $uploadDate,
            'customer_id' => $customerId,
            'company_id' => $company,
            'status' => 0,
            'product_id' => $product,
            'form_data' => null,
            'uploaded_by' => Auth::user()->id
        );

        $logArray[] = array("crm_id" => $crmId,
            "title" => 'Broken slip was uploaded . File: ' . $filename,
            "edited_by" => Auth::user()->id,
            "old_value" => '',
            "edited_at" => $uploadDate);

        //insert log entry
        if (count($brokingslipData) > 0) {
            DB::table('broking_slip_info')->insert($brokingslipData);
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logArray);
        }
        return back()->with(['success' => 'Successfully upload broking slip!', 'overviewtabselected' => 'document']);
    }

    /**
     * Create status array according to the department
     */
    private function getStatusArray($status = 0, $createdUser) {

        if ($status == 0 && Auth::user()->id == $createdUser && (!in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && !in_array('ROLE_SALES_LEAD', Auth::user()->roles) && !in_array('ROLE_SALES_SENIOR', Auth::user()->roles))) {
            $statusArray = array('5' => 'Revise quotation', '6' => 'Firm order recieved', '10' => 'Lost', '12' => 'Pending with client');
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles)) {
            $statusArray = array('2' => 'Send to technical', '5' => 'Revise quotation', '6' => 'Firm order recieved', '10' => 'Lost', '12' => 'Pending with client');
        } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
            $statusArray = array('3' => 'Approve', '6' => 'Firm order recieved', '8' => 'Reject', '10' => 'Lost', '11' => 'Pending with sales', '12' => 'Pending with client', '13' => 'Under Issuance');
        } else if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $statusArray = array('3' => 'Approve', '6' => 'Firm order recieved', '8' => 'Reject', '11' => 'Pending with sales', '12' => 'Pending with client', '13' => 'Under Issuance');
        } else if (in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $statusArray = array('2' => 'Send to technical', '5' => 'Revise quotation', '6' => 'Firm order recieved', '10' => 'Lost');
        } else {
            $statusArray = array();
        }
        unset($statusArray[$status]);

        return $statusArray;
    }

    /**
     *
     * @return type
     */
    private function getMaillist() {

        $users = DB::table('users')->distinct('email')->where('status', '1')->where('user_type', 'user')->orderBy('name')->pluck('name', 'id')->toArray();

        return $users;
    }

    /**
     *
     * @param Request $request
     * @param type $crmId
     * @return type
     */
    public function addReciepient(Request $request, $crmId) {

        $reciepients = $request->get('email_team');
        $insertArray = [];
        $datetime = date('Y-m-d H:i');
        //crm_request_email_receipient
        foreach ($reciepients as $reciepient) {
            $insertArray[] = array("request_id" => $crmId,
                "reciepient_id" => $reciepient,
                "created_date" => $datetime,
            );
        }

        if (count($insertArray) > 0) {
            DB::table('crm_request_email_receipient')->where('request_id', $crmId)->delete();
            DB::table('crm_request_email_receipient')->insert($insertArray);
            //log entry
            $logarray = array("crm_id" => $crmId,
                "title" => 'Email reciepient entry was changed ',
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => $datetime);

            DB::table('crm_log')->insert($logarray);
        }

        return back()->with(['success' => 'Successfully enter mail reciepient details', 'overviewtabselected' => 'document']);
    }

    /**
     *
     * @param type $crmId
     * @return type
     */
    private function getSavedMailreciepient($crmId) {
        $savedReciepient['ids'] = DB::table('crm_request_email_receipient')->where('request_id', $crmId)->pluck('reciepient_id')->toArray();
        $savedReciepient['details'] = DB::table('crm_request_email_receipient as er')->join('users as u', 'er.reciepient_id', '=', 'u.id')->select('*')->where('request_id', $crmId)->get();

        return $savedReciepient;
    }

    /**
     *
     * @param type $requestId
     * @return array
     */
    private function getMailReciepient($requestId) {

        $cc_data = DB::table('crm_request_email_receipient as er')->join('users as u', 'er.reciepient_id', '=', 'u.id')->where('request_id', $requestId)->pluck('u.email')->toArray();

        return $cc_data;
    }

    /**
     *
     * @param type $request
     * @param type $customerId
     * @param type $crmId
     */
    private function uploadRequestDoc($request, $customerId, $crmId, $filenameflag = true, $filename = "document_file", $comment = '') {
        if ($filenameflag) {
            $files = $request->file('document_file');
        } else {
            $files = $request->file($filename);
        }


        $insertArray = [];
        $type = 4;
        $filename = [];
        $datetime = date('Y-m-d H:i');
        $destinationPath = 'uploads/' . $customerId . "/document/";
        if (is_array($files) && count($files) >= 1) {

            foreach ($files as $uploadedfile) {

                $path_parts = pathinfo($uploadedfile->getClientOriginalName());
                $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
                $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
                $filename[] = $newfilename;
                $uploadedfile->move($destinationPath, $newfilename);
                $insertArray[] = array("customer_id" => $customerId,
                    "filename" => $newfilename,
                    "document_type" => $type,
                    "comment" => $comment,
                    "uploaded_by" => Auth::user()->id,
                    "uploaded_at" => $datetime,
                    "crm_id" => $crmId
                );
            }
        } else {

            $path_parts = pathinfo($files->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $files->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "filename" => $newfilename,
                "document_type" => $type,
                "comment" => $comment,
                "uploaded_by" => Auth::user()->id,
                "uploaded_at" => $datetime,
                "crm_id" => $crmId
            );
        }

        $customerObj = new customer();
        if (count($insertArray) > 0) {
            DB::table('customer_crm_documents')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "title" => "Following documents are uploaded: " . implode(',', $filename),
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => $datetime);

            $customerObj->logInsert('crm_log', $logarray);
        }
    }

    /**
     *
     * @param type $customerId
     * @param type $crmId
     * @param type $quoteId
     * @return type
     */
    public function deleteQuote($customerId, $crmId, $quoteId) {
        $whereArray[] = ['id', '=', $quoteId];
        $whereArray[] = ['crm_id', '=', $crmId];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentDetails = DB::table('quote')->where($whereArray)->pluck('file_name')->toArray();
        if ($documentDetails && count($documentDetails) > 0) {
            DB::table('quote')->where($whereArray)->delete();
            $destinationPath = 'uploads/' . $customerId . "/Quotes/" . $documentDetails[0];
            if (file_exists($destinationPath)) {
                unlink($destinationPath);
            }
            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "title" => "Quote '" . $documentDetails[0] . "' was deleted",
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => date('Y-m-d H:i'));
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }
        Session::put('requestoverviewtabselected', 'quote');
        Session::flash('success', 'Successfully deleted quote');
        return response()->json(array('success' => true));
    }

    /**
     *
     * @param type $requestId
     * @return type
     */
    private function insurerQuoteDetails($requestId) {

        $preferedInsurerdetails = DB::table('crm_main_table as mt')
                        ->join('crm_prefered_company as pc', function ($ljoin) use ($requestId) {
                            $ljoin->on('mt.id', '=', 'pc.crm_id');
                            $ljoin->where('pc.crm_id', $requestId);
                        })
                        ->join('insurer_details as ind', 'ind.id', '=', 'pc.insurer_id')->orderBy('ind.insurer_name', 'asc')->select('ind.insurer_name', 'ind.id', 'pc.id as entryId')->get();
        $quoteArray = [];
        $insuranceIds = [];
        $selectedInsurerDetails = [];
        foreach ($preferedInsurerdetails as $key => $insurer) {
            $quoteArray[$insurer->id] = array('brokingslips' => array(), 'quotes' => array(), 'name' => $insurer->insurer_name, 'insurerId' => $insurer->id, 'entryId' => $insurer->entryId);
            $brokingSlips = DB::table('broking_slip_info')->where('company_id', $insurer->id)->where('crm_id', $requestId)->orderBy('updated_date', 'desc')->get();
            $quotes = DB::table('quote as qt')->leftJoin('policies as p', 'p.id', '=', 'qt.policy_id')->select('qt.id', 'qt.updated_at', 'qt.policy_id', 'p.policy_number', 'qt.display_flag', 'qt.file_name', 'qt.quote_amount', 'qt.quote_number', 'qt.selection_flag')->where('qt.company_id', $insurer->id)->where('qt.crm_id', $requestId)->orderBy('qt.updated_at', 'desc')->get();
            $quoteArray[$insurer->id]['brokingslips'] = $this->brokingSliparrayFormat($brokingSlips);
            $quoteArray[$insurer->id]['quotes'] = $this->quotearrayFormat($quotes, $quoteArray, $insurer->id);
            $insuranceIds[$insurer->id] = $insurer->id;
            $selectedInsurerDetails[$insurer->id] = $insurer->insurer_name;
        }
        return array('quotesDetails' => $quoteArray, 'preferedInsurer' => $insuranceIds, 'selectedInsurer' => $selectedInsurerDetails);
    }

    /**
     * Function to create broking slip array
     * @param type $brokingSlips
     * @return type
     */
    private function brokingSliparrayFormat($brokingSlips) {
        $details = array();
        foreach ($brokingSlips as $brokingSlip) {
            $details[$brokingSlip->id]['filename'] = $brokingSlip->file_name;
            $details[$brokingSlip->id]['updated_date'] = $brokingSlip->updated_date;
            $details[$brokingSlip->id]['brokingid'] = $brokingSlip->id;
            $details[$brokingSlip->id]['quote_id'] = $brokingSlip->quotes_id;
        }
        return $details;
    }

    /**
     *
     * @param type $quotes
     * @param string $quoteArray
     * @param type $key
     * @return type
     */
    private function quotearrayFormat($quotes, &$quoteArray, $key) {
        $details = array();
        foreach ($quotes as $quote) {
            $details[$quote->id]['filename'] = $quote->file_name;
            $details[$quote->id]['updated_at'] = $quote->updated_at;
            $details[$quote->id]['quote_id'] = $quote->id;
            $details[$quote->id]['policy_id'] = $quote->policy_id;
            $details[$quote->id]['policy_number'] = $quote->policy_number;
            $details[$quote->id]['display_flag'] = $quote->display_flag;
            $details[$quote->id]['amount'] = $quote->quote_amount;
            $details[$quote->id]['number'] = $quote->quote_number;
            $details[$quote->id]['flag'] = $quote->selection_flag;

            if (!isset($quoteArray[$key]['amount']) && $quote->quote_amount > 0) {
                $quoteArray[$key]['amount'] = ($quote->quote_amount > 0) ? $quote->quote_amount : 0;
            }
            if ($quote->policy_id != null) {
                $quoteArray[$key]['status'] = 'policyupload';
            }
        }
        return $details;
    }

    /**
     *
     * @param Request $request
     * @param type $customerId
     * @param type $crmId
     */
    public function editPreferedInsurer(Request $request, $customerId, $crmId) {
        $selectedInsurer = [];

        if ($request->has('prefered_insurance_company') && $request->get('prefered_insurance_company') != '') {
            $selectedInsurer = $request->get('prefered_insurance_company');
        }

        if (count($selectedInsurer) > 0) {
            $insertInsurer = [];
            foreach ($selectedInsurer as $insurer) {
                $insertInsurer[] = array('crm_id' => $crmId, 'insurer_id' => $insurer);
            }
            DB::table('crm_prefered_company')->insert($insertInsurer);

            $logarray = array("crm_id" => $crmId,
                "title" => 'Prefered insurer list has been updated',
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => date('Y-m-d H:i'));
            $customerObj = new customer();

            $customerObj->logInsert('crm_log', $logarray);
        }
        return back()->with(['success' => 'Successfully update prefered insurer list', 'overviewtabselected' => 'document']);
    }

    /**
     *
     * @param type $crmId
     * @param type $preferedId
     * @return type
     */
    public function deletePreferedInsurer($crmId, $preferedId) {

        if ($preferedId > 0) {
            $prefinsDetails = DB::table('crm_prefered_company')->where('id', $preferedId)->first();
            $insuranceCompany = DB::table('insurer_details')->where('id', $prefinsDetails->insurer_id)->first();
            DB::table('crm_prefered_company')->where('id', $preferedId)->delete();
            $logarray = array("crm_id" => $crmId,
                "title" => 'Prefered insurer has been deleted :' . $insuranceCompany->insurer_name,
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => date('Y-m-d H:i'));
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }
        return response()->json(array('success' => true));
    }

    /**
     *
     * @param type $crmMainId
     * @param type $salepersons
     */
    public function addSaleperson($crmMainId, $salepersons) {
        $insertArray = array();
        $date = date('Y-m-d H:i');
        foreach ($salepersons as $key => $person) {
            $insertArray[$key]['crm_id'] = $crmMainId;
            $insertArray[$key]['salesperson_id'] = $person;
            $insertArray[$key]['created_date'] = $date;
        }
        if (count($insertArray) > 0) {
            DB::table('crm_request_saleperson')->insert($insertArray);
        }
    }

    /**
     *
     * @param type $createdUser
     * @return type
     */
    private function findSalesperson($crmId, $createdUser) {
        $salespersonArray = [];
        $salespersonDetails = DB::table('crm_main_table as cr')->join('crm_request_saleperson as crp', 'cr.id', '=', 'crp.crm_id')->join('users as u', 'crp.salesperson_id', '=', 'u.id')->where('cr.id', $crmId)->where('crp.salesperson_id', '!=', $createdUser)->whereNotNull('u.email')->select('u.email')->get();
        foreach ($salespersonDetails as $salesperson) {
            $salespersonArray[] = $salesperson->email;
        }

        return $salespersonArray;
    }

    /**
     *
     * @param Request $request
     * @param type $requestId
     * @return type
     */
    public function saveunderissuanceStatus(Request $request, $requestId) {

        if ($request->get('selected_quotation') != '') {
            $editTime = date('Y-m-d H:i');
            $quotationId = $request->get('selected_quotation');
            DB::table('quote')->where('id', $quotationId)->update(array('selection_flag' => 1, 'updated_at' => $editTime));
            $crmObj = App\crmMain::where('id', $requestId)
                    ->first();
            $crmId = $crmObj->id;

            $oldStatus = $crmObj->status;
            $customerId = $crmObj->customer_id;
            $requestNo = $crmObj->crm_request_id;

            $createdUser = $crmObj->user_id;
            $crmObj->status = 13;
            $crmObj->updated_date = $editTime;

            //update expected premium
            $expectedpremiumdetails = DB::table('quote')->where('id', $quotationId)->select('quote_amount')->first();
            if ($expectedpremiumdetails && count(get_object_vars($expectedpremiumdetails)) > 0) {
                $crmObj->expect_premium = $expectedpremiumdetails->quote_amount;
            }
            $userObj = App\User::where('id', $createdUser)
                    ->first();
            $url = route('crmrequestOverview', ['requestId' => $crmId]);
            $cc_data = $this->getMailReciepient($crmId);
            $ccArray = array();

            if ($crmObj->type == 1) {
                $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
            } else {
                $usersCC = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
            }

            if (count($usersCC) > 0) {
                foreach ($usersCC as $ccdata) {
                    $ccArray[] = $ccdata->email;
                }
            }

            if ($userObj->office_flag == 2) {
                $jeddahManager = $this->jeddahManager();
                if (count($jeddahManager) > 0) {
                    $ccArray[] = $jeddahManager['email'];
                }
            }

            $status = 13;
            $statusArray = ['open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'firm order recieved', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client', 'under issuance'];
            //SEND MAIL TO TECHNICAL LEAD

            $crmObj->save();

            $logarray = array("crm_id" => $crmId,
                "title" => 'Request status was changed to ' . $statusArray[$status] . ' and marked customer approved quotes',
                "edited_by" => Auth::user()->id,
                "old_value" => $statusArray[$oldStatus],
                "edited_at" => $editTime);
            $customerObj = new customer();

            $customerObj->logInsert('crm_log', $logarray);

            $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();

            //SEND NOTIFICATION MAIL TO CREATED USER
            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$status], 'customername' => $selectedCustomerDetails->name);
            $templatename = 'emails.statuschangenotification';
            $maidetails['to'] = $userObj->email;
            $maidetails['name'] = $userObj->name;
            $maidetails['subject'] = "CRM Request no: " . $requestNo . " of the customer " . $selectedCustomerDetails->name . " status changed";
            $ccsalesperson = $this->findSalesperson($crmId, $crmObj->user_id);
            $created_user = DB::table('crm_main_table as cr')->join('users as u', 'cr.user_id', '=', 'u.id')->where('cr.id', $crmId)->pluck('u.email')->toArray();
            $combined_cc = array_merge($created_user, $cc_data, $ccArray, $ccsalesperson);
            $maidetails['cc_data'] = $combined_cc;

            $this->send_email($maidetails, $data, $templatename);
            return back()->with(['success' => 'Successfully updated request status!!', 'overviewtabselected' => 'document']);
        } else {
            return back()->with(['error' => 'Quotation has not been  selected!!!!', 'overviewtabselected' => 'document']);
        }
    }

    /**
     * 
     * @param type $companyDetails
     * @param type $selectedinsuranceClass
     * @param type $additionalField
     * @return array
     */
    private function benefitcomparisondata($companyDetails, $selectedinsuranceClass = array(), $additionalbenefittexts = array()) {

        $descriptionArray = array();
        $descriptionArray['VVIP'][0] = ["Annual Limit", "Network", "Room Type", "Co-Insurance", "Dental Limit", "Optical Limit", "Maternity Limit"];
        $descriptionArray['VVIP'][1] = ["حد التغطية السنوي", "الشبكة الطبية", "درجة التنويم", "نسبة التحمل", "حد التغطية الأسنان", "حد تغطية البصريات", "حد الولادة"];
        $descriptionArray['VIP'][0] = ["Annual Limit", "Network", "Room Type", "Co-Insurance", "Dental Limit", "Optical Limit", "Maternity Limit"];
        $descriptionArray['VIP'][1] = ["حد التغطية السنوي", "الشبكة الطبية", "درجة التنويم", "نسبة التحمل", "حد التغطية الأسنان", "حد تغطية البصريات", "حد الولادة"];

        $descriptionArray['Class A'][0] = ["Annual Limit", "Network", "Room Type", "Co-Insurance", "Dental Limit", "Optical Limit", "Maternity Limit"];
        $descriptionArray['Class A'][1] = ["حد التغطية السنوي", "الشبكة الطبية", "درجة التنويم", "نسبة التحمل", "حد التغطية الأسنان", "حد تغطية البصريات", "حد الولادة"];
        $descriptionArray['Class B'][0] = ["Annual Limit", "Network", "Room Type", "Co-Insurance", "Dental Limit", "Optical Limit", "Maternity Limit"];
        $descriptionArray['Class B'][1] = ["حد التغطية السنوي", "الشبكة الطبية", "درجة التنويم", "نسبة التحمل", "حد التغطية الأسنان", "حد تغطية البصريات", "حد الولادة"];

        $descriptionArray['Class C'][0] = ["Annual Limit", "Network", "Room Type", "Co-Insurance", "Dental Limit", "Optical Limit", "Maternity Limit"];
        $descriptionArray['Class C'][1] = ["حد التغطية السنوي", "الشبكة الطبية", "درجة التنويم", "نسبة التحمل", "حد التغطية الأسنان", "حد تغطية البصريات", "حد الولادة"];

        if (is_array($additionalbenefittexts) && count($additionalbenefittexts) > 0) {
            foreach ($additionalbenefittexts as $key => $benefittext) {

                foreach ($benefittext as $text) {

                    if ($key == 'en') {
                        $descriptionArray['VVIP'][0][] = $text;
                        $descriptionArray['VIP'][0][] = $text;
                        $descriptionArray['Class A'][0][] = $text;
                        $descriptionArray['Class B'][0][] = $text;
                        $descriptionArray['Class C'][0][] = $text;
                    } else {
                        $descriptionArray['VVIP'][1][] = $text;
                        $descriptionArray['VIP'][1][] = $text;
                        $descriptionArray['Class A'][1][] = $text;
                        $descriptionArray['Class B'][1][] = $text;
                        $descriptionArray['Class C'][1][] = $text;
                    }
                }
            }
        }



        $comparison = array();
        $headingArray = ['Class', 'TABLE OF BENEFITS', 'جدول المنافع', 'No. of Lives'];

        foreach ($companyDetails as $company) {
            array_push($headingArray, $company);
        }
        array_push($comparison, $headingArray);

        foreach ($selectedinsuranceClass as $class) {
            $loopingArray = $descriptionArray[$class][0];
            foreach ($loopingArray as $key => $loop) {
                $insertArray = array();
                $insertArray[] = $class;
                $insertArray[] = $loop;
                $insertArray[] = $descriptionArray[$class][1][$key];
                $insertArray[] = 0;
                foreach ($companyDetails as $company) {
                    $insertArray[] = $company;
                }

                array_push($comparison, $insertArray);
            }
        }

        return array('benefits' => $comparison, 'classbenefit' => $descriptionArray);
    }
}
