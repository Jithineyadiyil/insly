<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\DB;
use Auth;
use Mail;
use App;
use App\customer;
use App\customer_address;
use App\contact_person;
use App\customerComment;
use App\customerDocument;
use App\crmMain;
use App\Http\Controllers\Controller;
use Session;
use File;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use App\Customeremail;

class CustomerController extends Controller {

    /**
     * Create customer page
     * @return type
     */
    public function addcustomer() {
        //collect user details
//        $users = DB::table('users')->distinct()->where('status', '1')->get();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $technicalPersons = DB::table('users')->distinct()->where('status', '1')->where('department', 'technical')->orderBy('name')->pluck('name', 'id')->toArray();

        $channelDetails = array('' => '--- not set ---', 'direct' => 'Direct', 'sales' => 'Sales');
        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@leadsDetails'), 'title' => 'Leads');
        $provinceDetails = DB::table('dib_cities')->distinct('province')->orderBy('province')->pluck('province', 'province')->toArray();
        $cityDetails = cityDetails();
        $headTitle = 'Create Lead';
        $data = array('users' => $users, 'usergroup' => $userGroup, "title" => 'Çreate customer', 'headTitle' => $headTitle, 'breadcrumb' => $breadcrumbDetails, 'channelDetails' => $channelDetails, 'technicalhanler' => $technicalPersons);
        return view('customer/createcustomer', $data);
    }

    /**
     * 
     * @param Request $request
     */
    public function savecustomer(Request $request) {

        //server side validation
        $validator = $this->validate($request, [
            'customer_email' => 'required|email',
        ]);
        $customerId = $this->saveBasicData($request);

        if ($customerId > 0) {
            return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully created lead!');
        } else {
            return back()->with('info', 'CR Number is already exist!. For further details please contact with sales manager');
        }

        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully created lead!');
        //return redirect()->route('dashboard')->with('success', 'Successfully created lead!');
        //return back()->with('success', 'Successfully create customer data!');
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function saveBasicData($request, $customerId = 0) {
        $newflag = true;
        if ($customerId > 0) {
            $newflag = false;
            $customerObj = customer::find($customerId);
            $this->findBasicChangedValues($customerObj, $request, $customerId);
        } else {
            $customerObj = new customer();
            $customercrexist = (trim($request->get('customer_idcode')) != '') ? $this->checkCustomerCrexist($request->get('customer_idcode')) : 0;
            if ($customercrexist > 0) {
                return 0;
            }
        }

        $customerObj->name = $request->get('customer_name');
        if ($customerId == 0) {
            $requestId = substr("CL-" . uniqid(date("Ymdhi")), 0, -12);
            $customerObj->accountNo = $requestId;
        }

        $customerObj->email = $request->get('customer_email');
        $customerObj->phone = $request->get('customer_phone');
        $customerObj->mobile = $request->get('customer_mobile');
        $customerObj->type = $request->get('customer_type');
        $customerObj->gender = $request->get('customer_gender');
        $customerObj->customer_code = $request->get('customer_idcode');
        $customerObj->fax = $request->get('customer_fax');
        $customerObj->id_code = $request->get('customer_idcode');

        $customerObj->add_contact_person_flag = ($request->get('addperson') != null) ? $request->get('addperson') : '0';

        $customerObj->website = $request->get('customer_url');
        $customerObj->prefered_communication_type = $request->get('customer_preferredcommunicationchannel', 'email');

        $customerObj->customer_group = $request->get('customergroup_oid');
        //Accounting info area
        $customerObj->consolidate_invoice = $request->get('prop_invoice_consolidatedinvoices', 0);
        $customerObj->bank_acc_info = $request->get('customer_bankaccount');
        $customerObj->invoice_email = $request->get('customer_email_invoice');

        $customerObj->channel = $request->get('customer_channel', 'direct');
        $customerObj->technical_handler = $request->get('customer_technical_handler');
        if ($customerId == 0) {
            $customerObj->created_user = Auth::user()->id;
            $customerObj->approve_status = 1;
        }
        if ($request->has('customer_sales_person')) {
            $customerObj->sales_person = $request->get('customer_sales_person');
        }

        $customerObj->created_at = $request->get('customer_created_date');

        if ($customerObj->sales_person == null) {
            $customerObj->sales_person = Auth::user()->id;
        }


        if ($request->has('broker_person_oid')) {
            $customerObj->customer_management_user = $request->get('broker_person_oid');
        }

        if ($request->has('customer_assignedby')) {
            $customerObj->customer_assignedby = $request->get('customer_assignedby');
        }
        if ($request->has('policy_admin')) {
            $customerObj->policy_admin = $request->get('policy_admin', null);
        }

        if ($request->has('customer_category')) {
            $customerObj->customer_category = $request->get('customer_category', null);
        }



        if ($request->has('customer_city')) {
            // $customerObj->city = $request->get('customer_city', 'Riyadh');  
            $customerObj->city_id = $request->get('customer_city', 13);
        }
        if ($request->has('inception_date') && $request->get('inception_date') != '') {
            $customerObj->policy_inception_date = date('Y-m-d', strtotime($request->get('inception_date')));
        }
        if ($request->has('request_lineof_business')) {
            $customerObj->current_lob = $request->get('request_lineof_business', null);
        }
        if ($request->has('policy_insurer')) {
            $customerObj->current_insurer = $request->get('policy_insurer', null);
        }
        if ($request->has('current_premium')) {
            $customerObj->current_premium = $request->get('current_premium', null);
        }
        if ($request->has('no_of_object')) {
            $customerObj->current_object_count = $request->get('no_of_object', null);
        }

        if ($request->has('data_source')) {
            $customerObj->source = $request->get('data_source', null);
        }
        $dirtyflag = false;
        if ($customerObj->isDirty() && !$newflag) {
            $dirty = $customerObj->getDirty();
            $dirtyflag = true;
        }

        $customerObj->save();
        $customerId = $customerObj->getKey();
        if ($dirtyflag) {
            //enter log data into database 
            $logarray = array();
            $logarray[0] = array("customer_id" => $customerId,
                "title" => "Customer basic detail has been updated",
                "old_value" => null,
                "edited_by" => Auth::user()->id,
                "updated_at" => date('Y-m-d H:i'),
                "changed_value_array" => json_encode($dirty));
            $customerObj->logInsert('customer_log', $logarray);
        }


        //address saving area
        if ($request->has('addaddress_address_building_no') && $request->get('addaddress_address_building_no') != '') {
            $this->addAddressData($customerObj, $request, $customerId);
        }
        //Contact person detail of the client
        if ($request->has('addperson_name') && $request->get('addperson_name') != '') {
            $this->addContactPersonInfo($customerObj, $request, $customerId);
        }
        //add related customer
        if ($request->has('related_customer_id') && $request->get('related_customer_id') != '') {
            $this->addCustomerConnection($request, $customerId);
        }

        //Mail sending area
        $userCEO = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_VICE_CEO%")->orderBy('id')->first();

        if ($userCEO && count(get_object_vars($userCEO)) > 0 && $newflag) {
            $url = route('customeroverview', ['customerId' => $customerId]);
            $customerUrl = $url;

            if ($request->has('customer_assignedby') && $request->get('customer_assignedby') != null) {
                $userObj = DB::table('users')->find($request->get('customer_assignedby'));
                $maildetails['cc_data'][] = $userObj->email;
            } else if ($request->get('customer_sales_person') != null) {
                $userObj = DB::table('users')->find($request->get('customer_sales_person'));
                $maildetails['cc_data'][] = $userObj->email;
            }


            $data = array('companyname' => $request->get('customer_name'), 'link' => $customerUrl, 'username' => $userCEO->name, 'createduser' => Auth::user()->name);
            $templatename = 'emails.leadnotification';
            $maildetails['to'] = $userCEO->email;
            $maildetails['name'] = $userCEO->name;
            $maildetails['subject'] = "A new lead " . $request->get('customer_name') . " has created";

            $this->send_dpibemail($maildetails, $data, $templatename);
        }
//Mail sending area end


        return $customerId;
    }

    /**
     * To save address data of a customer
     * @param type $customerObj
     * @param type $request
     */
    private function addAddressData($customerObj, $request, $customerId = 0, $addressId = 0) {
        if ($addressId > 0) {
            $customerAddressDetails = DB::table('customer_address')->where('id', $addressId)->first();
        } else {
            $customerAddressDetails = DB::table('customer_address')->where('customer_id', $customerId)->first();
        }


        $newaddressArray = ($customerAddressDetails !== null) ? json_decode(json_encode($customerAddressDetails), true) : array();
        if (count($newaddressArray) > 0) {

//            Address detail Log entries
            $this->findAddressChangedValues($customerAddressDetails, $request, $customerId);
            $addressId = $customerAddressDetails->id;
            DB::table('customer_address')->where('id', $addressId)
                    ->update(array('customer_id' => $customerObj->getKey(),
                        'address_type' => json_encode($request->get('addaddress_address_type')),
                        'building_no' => $request->get('addaddress_address_building_no'),
                        'street_name' => $request->get('addaddress_address_street'),
                        'district_name' => $request->get('addaddress_address_district'),
                        'city_name' => $request->get('addaddress_address_city'),
                        'zip_code' => $request->get('addaddress_address_zipcode'),
                        'additional_no' => $request->get('addaddress_address_additional_no'),
                        'unit_no' => $request->get('addaddress_address_unit_no'),
                        'modifies_at' => date('Y-m-d H:i')
                            )
            );
        } else {


            $customerAddress = new customer_address();
            $customerAddress->customer_id = $customerObj->getKey();
            $customerAddress->address_type = json_encode($request->get('addaddress_address_type'));
            $customerAddress->building_no = $request->get('addaddress_address_building_no');
            $customerAddress->street_name = $request->get('addaddress_address_street');
            $customerAddress->district_name = $request->get('addaddress_address_district');
            $customerAddress->city_name = $request->get('addaddress_address_city');
            $customerAddress->zip_code = $request->get('addaddress_address_zipcode');
            $customerAddress->additional_no = $request->get('addaddress_address_additional_no');
            $customerAddress->unit_no = $request->get('addaddress_address_unit_no');
            $customerAddress->save();
        }
    }

    /**
     * Add contact person details against customer id
     * @param type $customerObj
     * @param type $request
     */
    private function addContactPersonInfo($customerObj, $request, $customerId = 0, $contactId = 0) {

        if ($contactId > 0) {
            $contactAddressDetails = DB::table('customer_contact_person_info')->where('id', $contactId)->first();
        } else {
            $contactAddressDetails = DB::table('customer_contact_person_info')->where('customer_id', $customerId)->first();
        }



        $newaddressArray = ($contactAddressDetails !== null) ? json_decode(json_encode($contactAddressDetails), true) : array();

        if (count($newaddressArray) > 0) {
//            Contact person info log entries
            $this->findContactpersonChangedValues($contactAddressDetails, $request, $customerId);
            $contactId = $contactAddressDetails->id;
            DB::table('customer_contact_person_info')->where('id', $contactId)
                    ->update(array(
                        'person_name' => $request->get('addperson_name'),
                        'person_title' => $request->get('addperson_title'),
                        'email' => $request->get('addperson_email'),
                        'mobile_phone' => $request->get('addperson_mobile'),
                        'phone' => $request->get('addperson_phone'),
                        'person_gender' => $request->get('contactperson_gender'),
                        'contact_person_id_code' => $request->get('addperson_idcode'),
                        'updated_date' => date('Y-m-d H:i')
                            )
            );
        } else {
            $contactPersonDetail = new contact_person();
            $contactPersonDetail->customer_id = $customerObj->getKey();
            $contactPersonDetail->person_name = $request->get('addperson_name');
            $contactPersonDetail->person_title = ($request->has('addperson_title')) ? $request->get('addperson_title') : '';
            $contactPersonDetail->email = $request->get('addperson_email');
            $contactPersonDetail->mobile_phone = $request->get('addperson_mobile');
            $contactPersonDetail->phone = ($request->has('addperson_phone')) ? $request->get('addperson_phone') : '';
            $contactPersonDetail->contact_person_id_code = ($request->has('addperson_idcode')) ? $request->get('addperson_idcode') : '';
            $contactPersonDetail->person_gender = ($request->get('contactperson_gender1') != '') ? $request->get('contactperson_gender1') : 'male';
            $contactPersonDetail->added_date = date('Y-m-d H:i:s');
            $contactPersonDetail->save();
        }
    }

    /**
     * For edit customer data
     * @param type $customerId
     * @return type
     */
    public function editCustomerData($customerId) {
        $customerObj = new customer();
        $customerDetails = $customerObj->getCustomerDetails($customerId);

        //collect user details
        $users = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'operation')->where('roles', 'like', "%ROLE_ACCOUNT_HANDLER%")->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $technicalPersons = DB::table('users')->distinct()->where('status', '1')->where('department', 'technical')->orderBy('name')->pluck('name', 'id')->toArray();
        $channelDetails = array('' => '--- not set ---', 'direct' => 'Direct', 'sales' => 'Sales');
        $salesPersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->pluck('name', 'id')->toArray();
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();
        $policyadmins = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'operation')->where('roles', 'like', "%ROLE_ENDORSEMENT_OFFICERS%")->orderBy('name')->pluck('name', 'id')->toArray();

        $policyCount = DB::table('policies')
                ->select('id')
                ->where('customer_id', '=', $customerId)
                ->whereNotNull('policy_number')
                ->count();
        if ($policyCount > 0) {
            $breadcrumb = array('url' => action('Dashboard\DashboardController@customerList'), 'title' => 'Customers');
            $headTitle = 'Edit customer';
        } else {
            $breadcrumb = array('url' => action('Dashboard\DashboardController@leadsDetails'), 'title' => 'Leads');
            $headTitle = 'Edit lead';
        }
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        $provinceDetails = DB::table('dib_cities')->distinct('province')->orderBy('province')->pluck('province', 'province')->toArray();
        $cityDetails = cityDetails();
        $sourceDetails = array('' => '--- not set ---', 'visit' => 'Visit', 'call' => 'Call');

        $customercategory = array('' => '--- not set ---', 'Small' => 'Small', 'Medium' => 'Medium', 'Large' => 'Large', 'Key account' => 'Key account');

        $data = array('customers' => $customerDetails,
            'users' => $users,
            'usergroup' => $userGroup,
            "title" => 'Edit customer',
            "headTitle" => $headTitle,
            'breadcrumb' => $breadcrumb,
            'channelDetails' => $channelDetails,
            'technicalhanler' => $technicalPersons,
            'salesperson' => $salesPersons,
            'lineofbusiness' => $lineofbusiness,
            'insurancecompany' => $insuranceCompany,
            'provinceDetails' => $provinceDetails,
            'cityDetails' => $cityDetails,
            'assignedby' => $assignedby,
            'sourcedetails' => $sourceDetails,
            'policyadmins' => $policyadmins,
            'customercategory' => $customercategory
        );

        return view('customer/editcustomer', $data);
    }

    /**
     * To update customer data
     * @param type $customerId
     * @param Request $request
     * @return type
     */
    public function updateCustomerData($customerId, Request $request) {
        $this->saveBasicData($request, $customerId);

        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully update customer data!');
        //return back()->with('success', 'Successfully update customer data!');
    }

    /**
     * Custermer listing view
     * @return type
     */
    public function listCustomerDetails() {

        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        return view('customer/listcustomer', array("title" => 'Customers', 'users' => $users, 'usergroup' => $userGroup));
    }

    /**
     * To get the customer listing data
     * @return type
     */
    public function getCustomerListingData($type = 'all') {
        $customerObj = new customer();
        $individualFlag = false;
        $officeflag = Auth::user()->getOfficeFlag();
        $jeddahDataflag = false;
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {
                $jeddahDataflag = true;
            }
        } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
            $individualFlag = true;
        } else {
            $individualFlag = true;
        }

        if ($type == 'leads') {
            $customerDetailObj = DB::table('customers as c')
                    ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                    ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                    ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                    ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                    ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                    ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                    ->select('c.*', 'ca.*', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson', 'c.created_at as createdDate');

            if ($individualFlag) {

                $customerDetailObj->whereRaw("(c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . ")");
            }
            if ($jeddahDataflag) {

                $customerDetailObj->whereRaw(" (c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . " OR cu.office_flag like 2 OR su.office_flag like 2)");
            }
            $customerDetailObj->whereRaw("((select count(id) from policies where  customer_id=c.id ) <=0)");
            $customerDetails = $customerDetailObj->where('c.company_status', 1)->orderBy('c.updated_at', 'desc')->groupby('c.id')->get();
        } else if ($type == 'customers') {


            $customerDetailObj = DB::table('customers as c')
                    ->join('policies as p', 'p.customer_id', '=', 'c.id')
                    ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                    ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                    ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                    ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                    ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                    ->select('c.*', 'ca.*', 'p.id as policyId', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson', 'c.created_at as createdDate');
            if ($individualFlag) {
                $customerDetailObj->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id);
            }
            if ($jeddahDataflag) {
                $customerDetailObj->where('su.office_flag', 'like', "2")->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id)->orWhere('cu.office_flag', 'like', "2");
            }
            $customerDetails = $customerDetailObj->where('c.company_status', 1)->orderBy('c.updated_at', 'desc')->groupby('c.id')->get();
        } else {
            $customerDetails = $customerObj->getAllCustomerDetails($individualFlag, $jeddahDataflag);
        }

        $Response = array('iTotalRecords' => count($customerDetails), 'iTotalDisplayRecords' => count($customerDetails), 'aaData' => $customerDetails);

        return response()->json($Response);
    }

    /**
     * To get the customer column setting data
     * @return type
     */
    public function getColumnSettingData() {

        $returnHTML = view('customer/customerColumnSetting')->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    /**
     * To collect the data of customer
     * @param type $customerId
     * @return type
     */
    public function overviewCustomerData(Request $request, $customerId) {
        $customerObj = new customer();

        $customerDetails = $customerObj->getCustomerDetails($customerId);
        $customers = Customer::with(['crmemails' => function ($query) {
                        $query->where('status', 1);
                    }])->where('id', $customerId)->first();
        $allowedRoles = [
            'ROLE_OPERATION',
            'ROLE_SALES',
            'ROLE_TECHNICAL',
            'ROLE_FINANCE',
            'ROLE_QUALITY',
            'ROLE_MANAGEMENT',
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

        if (!array_intersect($allowedRoles, Auth::user()->roles)) {
            abort(403, 'Unauthorized access');
        }

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
            if ($customerDetails && !in_array($customerDetails->customId, $subcompanyData)) {

                abort(403, 'Unauthorized access');
            }
        }

        // Manager / elevated roles
        $fullAccessRoles = [
            'ROLE_SALES_MANAGER',
            'ROLE_QUALITY',
            'ROLE_FINANCE',
            'ROLE_TECHNICAL',
            'ROLE_SALES_HEAD',
            'ROLE_SALES_LEAD',
            'ROLE_OPERATION_MANAGER',
            'ROLE_OPERATION_HEAD',
            'ROLE_MANAGEMENT',
            'ROLE_OPERATION',
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

// If user has ANY of these → full access
        $isIndividual = empty(array_intersect($fullAccessRoles, Auth::user()->roles));

// Restrict individual users
        if ($isIndividual && $customers->created_user != Auth::user()->id && $customers->sales_person != Auth::user()->id) {

            abort(403, 'Unauthorized access');
        }



        // Customer notes data
        $customerNoteObj = new customerComment();
        if ($request->session()->has('overviewtabselected') && Session::get('overviewtabselected') != '') {
            $overviewTab = Session::get('overviewtabselected');
        } else {
            $overviewTab = 'overview';
            Session::put('overviewtabselected', 'overview');
        }
        $documentcount = count(DB::table('dp_customer_document')->where('customer_id', '=', $customerId)->get());

        $commentDetails = $customerNoteObj->getCustomerNote($customerId);
        $contactPersonDetails = App\contact_person::where('customer_id', $customerId)->get();
        $addressDetails = App\customer_address::where('customer_id', $customerId)->get();
        $quoteRequestDetails = App\Dpibquoterequest::where('customer_id', $customerId)->count();
        $customerRelationDetails = DB::table('customers_connection as cn')
                        ->join('customers as cs', 'cn.related_customer_id', '=', 'cs.id')
                        ->select('cn.*', 'cs.*', 'cn.id as mainId')
                        ->where('cn.customer_id', '=', $customerId)->get();
        $policyCount = DB::table('policies')
                ->select('id')
                ->where('customer_id', '=', $customerId)
                ->whereIn('policy_status', [2, 4, 5])
                ->whereNotNull('policy_number')
                ->count();
        $quoteCount = DB::table('quote as qt')
                        ->join('customers as cs', 'qt.customer_id', '=', 'cs.id')
                        ->select('qt.id')
                        ->where('qt.customer_id', '=', $customerId)->count();
        $policyAmountDetails['active'] = $this->activePolicyDetails($customerId);
        $policyAmountDetails['all'] = $this->calculatePolicyAmount($customerId);

        $customerVatDetails = $this->customerPolicyVatDetails($customerId);
        //Collect user details
        $userDetails = DB::table('users')
                        ->where('customer_id', $customerId)
                        ->select('*')->get();

        $customerflag = false;
        if ($policyCount > 0) {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@customerList'), 'title' => 'Customers');
            $customerflag = true;
        } else {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@leadsDetails'), 'title' => 'Leads');
        }

//        Customer related activity data

        $eventDetails = $this->userEventData($customerId);
        $insurerDetails = DB::table('insurer_details')->where('status', '1')->orderBy('insurer_name', 'asc')->pluck('insurer_name', 'id')->toArray();

        $customerRequests = DB::table('crm_main_table')->where('customer_id', $customerId)->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13])->orderBy('created_date', 'asc')->pluck('crm_request_id', 'id')->toArray();
        //Customerwise active endorsement list
        $customerEndorse = DB::table('crm_endorsement as crm')->join('policies as p', 'p.id', '=', 'crm.policy_id')->where('p.customer_id', $customerId)->whereIn('crm.status', [1, 2, 4, 5, 12])->where('crm.delete_status', "=", 0)->orderBy('crm.created_at')->pluck('crm.request_id', 'crm.id')->toArray();
        //customerwise active claim list
        $customerwiseClaims = DB::table('policy_claims')->where('customer_id', $customerId)->whereIn('status', [1, 2, 3, 4, 5, 6])->orderBy('id')->pluck('id as claimId', 'id')->toArray();

        $employeeList = DB::table('users')->where('department', Auth::user()->department)->where('status', '1')->where('id', '!=', Auth::user()->id)->orderBy('name')->pluck('name', 'id')->toArray();

//        Customer related activity data
        $renewalOfficer = DB::table('users')->select('name')->where('status', '1')->where('roles', 'like', "%ROLE_RENEWAL_OFFICER%")->where('department', 'like', "%operation%")->orderBy('id')->first();
        $renewalOfficerName = ($renewalOfficer) ? $renewalOfficer->name : env('RENEWAL_CREATED_NAME');
        //active account handlers list
        $customerofficerList = DB::table('users')->where('status', '1')
                        ->where('department', 'like', "%operation%")
                        ->where(function ($q) {
                            $q->where('roles', 'like', "%ROLE_ACCOUNT_HANDLER%")
                            ->orWhere('roles', 'like', "%ROLE_OPERATION_SUPERVISER%");
                        })
                        ->orderBy('name')->pluck('name', 'id')->toArray();
        //active policy admin list
        $policyadminList = DB::table('users')->where('status', '1')
                        ->where('department', 'like', "%operation%")
                        ->where(function ($q) {
                            $q->where('roles', 'like', "%ROLE_ENDORSEMENT_OFFICERS%")
                            ->orWhere('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%");
                        })
                        ->orderBy('name')->pluck('name', 'id')->toArray();

        $data = array('customers' => $customerDetails,
            'notes' => $commentDetails,
            'title' => 'Customer overview',
            'overviewTab' => $overviewTab,
            'documentcount' => $documentcount,
            'contactpersonDetails' => $contactPersonDetails,
            'addressDetails' => $addressDetails,
            'requestData' => $quoteRequestDetails,
            'customerRelationdetails' => $customerRelationDetails,
            'policyCount' => $policyCount,
            'quoteCount' => $quoteCount,
            'policyAmountDetails' => $policyAmountDetails,
            'vatDetails' => $customerVatDetails,
            'breadcrumb' => $breadcrumbDetails,
            'details' => $userDetails,
            'eventdetails' => $eventDetails,
            'insurer' => $insurerDetails,
            'requestDetails' => $customerRequests,
            "endorsementReqDetails" => $customerEndorse,
            'claimDetails' => $customerwiseClaims,
            'employees' => $employeeList,
            'customerflag' => $customerflag,
            'renewalofficer' => $renewalOfficerName,
            'officerslist' => $customerofficerList,
            'policyadminList' => $policyadminList,
            'customerdetails' => $customers
        );

        return view('customer/customeroverview', $data);
    }

    /**
     * To add a new note against customer
     * @param type $customerId
     * @param Request $request
     * @return type
     */
    public function noteAdd($customerId, Request $request) {
        $note = $request->get('note');
        $customerNote = new customerComment();
        $customerNote->customer_id = $customerId;
        $customerNote->comment = $note;
        $customerNote->save();
        $commentId = $customerNote->getKey();
        if ($commentId > 0) {
            $status = 'success';
            $this->sendNotification($customerId, $customerNote->comment);
            //UPDATE CUSTOMER UPDATED DATE
            $this->customerupdatedate($customerId, array("updated_at" => date('Y-m-d H:i')));
        } else {
            $status = "false";
        }
        $Response = array('status' => $status);

        return response()->json($Response);
    }

    /**
     * To get custom filter data
     * @param Request $request
     * @return type
     */
    public function customerFilter(Request $request) {
        $formData = $request->get('formData');
        $createdFormArray = $this->createFormArray($formData);
        $customerObj = new customer();
        $customerObj->officeflag = Auth::user()->getOfficeFlag();

        $customerDetails = $customerObj->getFilteredCustomer($createdFormArray);

        $Response = array('iTotalRecords' => count($customerDetails), 'iTotalDisplayRecords' => count($customerDetails), 'aaData' => $customerDetails);

        return response()->json($Response);
    }

    /**
     * To manipulate form array
     * @param array $serializedArray
     * @return type
     */
    private function createFormArray($serializedArray) {
        $newFormArray = [];
        if (count($serializedArray) > 0) {
            foreach ($serializedArray as $formdata) {
                $newFormArray[$formdata['name']] = $formdata['value'];
            }
        }

        return $newFormArray;
    }

    /**
     * To find the log change of contact person details
     * @param array    $resultArray
     * @param object   $request
     * @param integer  $customerId
     */
    private function findContactpersonChangedValues($resultArray, $request, $customerId) {

        $logarray = [];
        $loggedUser = Auth::user()->id;
        $date = date('Y-m-d H:i');
        $i = 0;

        if ($resultArray->person_name != $request->get('addperson_name')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person name was changed to {$request->get('addperson_name')}", "{$resultArray->person_name}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->person_title != $request->get('addperson_title')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person title was changed to {$request->get('addperson_title')}", "{$resultArray->person_title}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->email != $request->get('addperson_email')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person email was changed to {$request->get('addperson_email')}", "{$resultArray->email }", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->mobile_phone != $request->get('addperson_mobile')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person mobile number was changed to {$request->get('addperson_mobile')}", "{$resultArray->mobile_phone}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->phone != $request->get('addperson_phone')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person phone number was changed to {$request->get('addperson_phone')}", "{$resultArray->phone}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->contact_person_id_code != $request->get('addperson_idcode')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Contatct person id code was changed to {$request->get('addperson_idcode')}", "{$resultArray->contact_person_id_code}", $loggedUser, "{$date}"));
            $i++;
        }
        if (count($logarray) > 0) {
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);
        }
    }

    /**
     * To create insert array
     * @param array $detailArray
     * @return type
     */
    private function createLogInsertValue($detailArray) {
        $logarray = array("customer_id" => $detailArray[0],
            "title" => $detailArray[1],
            "old_value" => $detailArray[2],
            "edited_by" => $detailArray[3],
            "updated_at" => $detailArray[4]);

        return $logarray;
    }

    /**
     * To find the log values of address field
     * @param array  $resultArray query result
     * @param Object $request 
     * @param int $customerId
     */
    private function findAddressChangedValues($resultArray, $request, $customerId) {

        $logarray = [];
        $loggedUser = Auth::user()->id;
        $date = date('Y-m-d H:i');
        $i = 0;

        if ($resultArray->address_type != $request->get('addaddress_address_type')) {
            $data = json_encode($request->get('addaddress_address_type'));
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Address type was changed to {$data}", "{$resultArray->address_type}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->building_no != $request->get('addaddress_address_building_no')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Building number was changed to {$request->get('addaddress_address_building_no')}", "{$resultArray->building_no}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->street_name != $request->get('addaddress_address_street')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Street detail was changed to {$request->get('addaddress_address_street')}", "{$resultArray->street_name }", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->district_name != $request->get('addaddress_address_district')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "District detail was changed to {$request->get('addaddress_address_district')}", "{$resultArray->district_name}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->city_name != $request->get('addaddress_address_city')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "City detail was changed to {$request->get('addaddress_address_city')}", "{$resultArray->city_name}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->zip_code != $request->get('addaddress_address_zipcode')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Zip code detail was changed to {$request->get('addaddress_address_zipcode')}", "{$resultArray->zip_code}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->additional_no != $request->get('addaddress_address_additional_no')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Additional number detail was changed to {$request->get('addaddress_address_additional_no')}", "{$resultArray->additional_no}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($resultArray->unit_no != $request->get('addaddress_address_unit_no')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Unit number detail was changed to {$request->get('addaddress_address_unit_no')}", "{$resultArray->unit_no}", $loggedUser, "{$date}"));
            $i++;
        }
        if (count($logarray) > 0) {
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);
        }
    }

    /**
     * To find and insert customer basic values
     * @param array     $resultArray
     * @param Object    $request
     * @param Integer   $customerId
     */
    private function findBasicChangedValues($customerObj, $request, $customerId) {
        $logarray = [];
        $loggedUser = Auth::user()->id;
        $date = date('Y-m-d H:i');
        $i = 0;

        if ($customerObj->name != $request->get('customer_name')) {
            $data = $request->get('customer_name');
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer name was changed to {$data}", "{$customerObj->name}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->email != $request->get('customer_email')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer email was changed to {$request->get('customer_email')}", "{$customerObj->email}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->phone != $request->get('customer_phone')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer phone was changed to {$request->get('customer_phone')}", "{$customerObj->phone }", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->mobile != $request->get('customer_mobile')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer mobile number  was changed to {$request->get('customer_mobile')}", "{$customerObj->mobile}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->type != $request->get('customer_type')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer type was changed to {$request->get('customer_type')}", "{$customerObj->type}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->gender != $request->get('customer_gender')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer gender was changed to {$request->get('customer_gender')}", "{$customerObj->gender}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->customer_code != $request->get('customer_idcode')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer id code has been changed to {$request->get('customer_idcode')}", "{$customerObj->customer_code}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->fax != $request->get('customer_fax')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer fax number has been changed to {$request->get('customer_fax')}", "{$customerObj->fax}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->id_code != $request->get('customer_customercode')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer code has been changed to {$request->get('customer_customercode')}", "{$customerObj->id_code}", $loggedUser, "{$date}"));
            $i++;
        }

        if ($customerObj->website != $request->get('website')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer website detail has been changed to {$request->get('website')}", "{$customerObj->website}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->prefered_communication_type != $request->get('customer_preferredcommunicationchannel')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Preferd communication has been changed to {$request->get('customer_preferredcommunicationchannel')}", "{$customerObj->prefered_communication_type}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->customer_management_user != $request->get('broker_person_oid')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer relation officer has been changed to {$request->get('broker_person_oid')}", "{$customerObj->customer_management_user}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->policy_admin != $request->get('policy_admin')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Policy admin has been changed to {$request->get('policy_admin')}", "{$customerObj->policy_admin}", $loggedUser, "{$date}"));
            $i++;
        }

        if ($request->has('customer_sales_person') && $customerObj->sales_person != $request->get('customer_sales_person')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer saleperson has been changed to {$request->get('customer_sales_person')}", "{$customerObj->sales_person}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($customerObj->channel != $request->get('customer_channel')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer sale channel has been changed to '{$request->get('customer_channel')}'", "{$customerObj->channel}", $loggedUser, "{$date}"));
            $i++;
        }


        if ($request->has('customer_assignedby') && $customerObj->assigned_by != $request->get('customer_assignedby')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer assigned person has been changed to {$request->get('customer_assignedby')}", "{$customerObj->assigned_by}", $loggedUser, "{$date}"));
            $i++;
        }
        if ($request->has('customer_category') && $customerObj->customer_category != $request->get('customer_category')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer category has been changed to {$request->get('customer_category')}", "{$customerObj->customer_category}", $loggedUser, "{$date}"));
            $i++;
        }




        if ($customerObj->customer_group != $request->get('customergroup_oid')) {
            $logarray[$i] = $this->createLogInsertValue(array($customerId, "Customer group has been changed to {$request->get('customergroup_oid')}", "{$customerObj->customer_group}", $loggedUser, "{$date}"));
            $i++;
        }
        if (count($logarray) > 0) {
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);
        }
    }

    /**
     * To get rendered  log data html
     * @param  integer $customerId
     * @return json
     */
    public function logData($customerId) {
        $customerObj = new customer();
        $logData = $customerObj->logData($customerId);
        $data = array('logdata' => $logData);
        $returnHTML = view('customer/logData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get rendered document data html 
     * @param  integer $customerId
     * @return json
     */
    public function documentData($customerId) {
        $customerDocObj = new customerDocument();
        $documentDetails = $customerDocObj->documentData($customerId);
        $data = array('documentData' => $documentDetails, 'customerId' => $customerId);
        $returnHTML = view('customer/documentData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get the rendered document html
     * @param integer $customerId
     * @return json
     */
    public function documentForm($customerId) {
        $documentType = DB::table('dp_document_type')->distinct()->where('status', 1)->orderBy('title')->pluck('title', 'id')->toArray();
        $data = array('customerId' => $customerId, 'documentType' => $documentType);
        $returnHTML = view('customer/addDocument', $data)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    /**
     * To save the document detail and log data
     * @param Request $request
     * @param integer $customerId
     * @return type
     */
    public function documentDetailSave(Request $request, $customerId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $policyId = $request->get('policy_id', null);
        $filename = [];
        $datetime = date('Y-m-d H:i');
        if ($policyId > 0 && $policyId != null) {
            File::isDirectory('uploads/' . $customerId . "/document/" . $policyId . "/") or File::makeDirectory('uploads/' . $customerId . "/document/" . $policyId . "/", 0777, true, true);
        } else {
            File::isDirectory('uploads/' . $customerId . "/document/") or File::makeDirectory('uploads/' . $customerId . "/document/", 0777, true, true);
        }

        foreach ($files as $uploadedfile) {
            if ($policyId > 0 && $policyId != null) {
                $destinationPath = 'uploads/' . $customerId . "/document/" . $policyId . "/";
            } else {
                $destinationPath = 'uploads/' . $customerId . "/document/";
            }

            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            // $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "type" => $type,
                "comment" => $comment,
                "upload_by" => Auth::user()->id,
                "upload_at" => $datetime,
                "policy_id" => $policyId
            );
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("customer_id" => $customerId,
                "title" => "Following documents are uploaded: " . implode(',', $filename),
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "updated_at" => $datetime);
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);
        }
        $message = ($policyId != null || $policyId > 0) ? 'Successfully upload policy documents!' : 'Successfully upload customer documents!';
        Session::put('policyoverviewtabselected', 'document');

        return back()->with(['success' => 'Successfully upload customer documents!', 'policyoverviewtabselected' => 'document']);
    }

    /**
     * To delete document data 
     * @param Request $request
     * @param integer $customerId
     * @return json
     */
    public function documentDelete(Request $request, $customerId) {
        $whereArray[] = ['id', '=', $request->get('docId')];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentDetails = DB::table('dp_customer_document')->where($whereArray)->pluck('file_name')->toArray();
        if (count($documentDetails) > 0) {
            DB::table('dp_customer_document')->where($whereArray)->delete();

            //insert log entry

            $logarray = array("customer_id" => $customerId,
                "title" => "Document '" . $documentDetails[0] . "' was deleted",
                "old_value" => '',
                "edited_by" => Auth::user()->id,
                "updated_at" => date('Y-m-d H:i'));
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);

            Session::flash('success', 'Successfully deleted document');
        } else {
            Session::flash('Error', 'Something went wrong');
        }

        return response()->json(array('success' => true));
    }

    /**
     * To get the document edit form
     * @param  integer $customerId
     * @param  integer $documentId
     * @return json
     */
    public function documentEdit($customerId, $documentId) {
        $whereArray[] = ['id', '=', $documentId];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentType = DB::table('dp_document_type')->distinct()->orderBy('id')->pluck('title', 'id')->toArray();
        $documentDetails = DB::table('dp_customer_document')->where($whereArray)->get()->first();
        $data = array('documentdata' => $documentDetails, 'customerId' => $customerId, 'documentId' => $documentId, 'documentType' => $documentType);
        $returnHTML = view('customer/editDocument', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update document data
     * @param  Request $request
     * @param  integer $customerId
     * @param  integer $documentId
     * @return json
     */
    public function documentDataEdit(Request $request, $customerId, $documentId) {
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        $documentObj = customerDocument::where('id', $documentId)
                        ->where('customer_id', $customerId)->first();

        $logarray = [];
        if ($documentObj->type != $type && $type != '') {
            //document type changed 
            $documentTypeObj = App\Documenttype::where('id', $type)->first();
            $documentOldTypeObj = ($documentObj->type != '') ? App\Documenttype::where('id', $documentObj->type)->first() : '';
            $dataArray = [$customerId, "'" . $documentObj->file_name . "' document's type was changed to " . $documentTypeObj->title, (($documentOldTypeObj != '') ? $documentOldTypeObj->title : ''), $datetime];
            $logarray[] = $this->logarrayCreation($dataArray);
        }
        if ($documentObj->comment != $comment && $comment != '') {
            $dataArray = [$customerId, "'" . $documentObj->file_name . "' document's comment was changed to " . $comment, $documentObj->comment, $datetime];
            $logarray[] = $this->logarrayCreation($dataArray);
        }

        $documentObj->type = $request->get('documenttype_oid');
        $documentObj->comment = $request->get('document_comment');
        $documentObj->save();

        //insert log entry
        if (count($logarray) > 0) {
            $customerObj = new customer();
            $customerObj->logInsert('customer_log', $logarray);
        }

        Session::flash('success', 'Successfully updated document data');
        return response()->json(array('status' => true));
    }

    /**
     * To create log insert array
     * @param array $dataArray
     * @return type
     */
    private function logarrayCreation($dataArray) {

        $logarray = array("customer_id" => $dataArray[0],
            "title" => $dataArray[1],
            "old_value" => $dataArray[2],
            "edited_by" => Auth::user()->id,
            "updated_at" => $dataArray[3]);

        return $logarray;
    }

    /**
     * Add new contact person details
     * @param integer $customerId
     * @return type
     */
    public function addContactPerson($customerId) {
        $data = array('customerId' => $customerId);
        $returnHTML = view('customer/addcontactperson', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save contact person info
     * @param Request $request
     * @param integer $customerId
     * @return type
     */
    public function saveContactPerson(Request $request, $customerId) {
        //Contact person detail of the client
        $customerObj = customer::find($customerId);
        $this->addContactPersonInfo($customerObj, $request, $customerId);

        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully add contact details!');
    }

    /**
     * To render edit contact person info html
     * @param integer $customerId
     * @param integer $contactId
     * @return type
     */
    public function editContactPerson($customerId, $contactId) {

        $contactPersonDetails = App\contact_person::where('id', $contactId)->get()->first();
        $data = array('customerId' => $customerId, 'contactId' => $contactId, 'contactperson' => $contactPersonDetails);
        $returnHTML = view('customer/addcontactperson', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update contact person details
     * @param Request $request
     * @param integer $customerId
     * @param integer $contactId
     * @return type
     */
    public function updatecontactPerson(Request $request, $customerId, $contactId) {
        $customerObj = customer::find($customerId);
        $this->addContactPersonInfo($customerObj, $request, $customerId, $contactId);

        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully edit contact details!');
    }

    /**
     * To render delete html
     * @param integer $customerId
     * @param integer $contactId
     * @return type
     */
    public function deleteContatctPersonConfirm($customerId, $contactId) {
        $data = array('customerId' => $customerId, 'contactId' => $contactId);
        $returnHTML = view('customer/deletecontactperson', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To delete contact person info
     * @param type $customerId
     * @param type $contactId
     * @return type
     */
    public function deleteContatctPerson($customerId, $contactId) {
        DB::table('customer_contact_person_info')->where('id', '=', $contactId)->delete();
        $logarray = array("customer_id" => $customerId,
            "title" => 'Delete contact person',
            "old_value" => null,
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        $customerObj = new customer();
        $customerObj->logInsert('customer_log', $logarray);
        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully delete contact details!');
    }

    public function addcustomerAddress($customerId) {
        $data = array('customerId' => $customerId);
        $returnHTML = view('customer/addcustomeraddress', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    public function saveContactAddress(Request $request, $customerId) {
        //Contact person detail of the client
        $customerObj = customer::find($customerId);
        $this->addAddressData($customerObj, $request, $customerId);
        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully add address details!');
    }

    /**
     * To render delete html
     * @param integer $customerId
     * @param integer $addressId
     * @return type
     */
    public function deleteContatctAddressConfirm($customerId, $addressId) {
        $data = array('customerId' => $customerId, 'addressId' => $addressId);
        $returnHTML = view('customer/deletecontactaddress', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To delete contact address info
     * @param type $customerId
     * @param type $addressId
     * @return type
     */
    public function deletecontactAddress($customerId, $addressId) {
        DB::table('customer_address')->where('id', '=', $addressId)->delete();
        $logarray = array("customer_id" => $customerId,
            "title" => 'Delete contact address',
            "old_value" => null,
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        $customerObj = new customer();
        $customerObj->logInsert('customer_log', $logarray);
        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully delete contact address!');
    }

    /**
     * To render edit contact person info html
     * @param integer $customerId
     * @param integer $addressId
     * @return type
     */
    public function editContactAddress($customerId, $addressId) {

        $contactPersonDetails = App\customer_address::where('id', $addressId)->get()->first();
        $data = array('customerId' => $customerId, 'addressId' => $addressId, 'customers' => $contactPersonDetails);
        $returnHTML = view('customer/addcustomeraddress', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update contact address details
     * @param Request $request
     * @param integer $customerId
     * @param integer $addressId
     * @return type
     */
    public function updatecontactAddress(Request $request, $customerId, $addressId) {
        $customerObj = customer::find($customerId);
        $this->addAddressData($customerObj, $request, $customerId, $addressId);

        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully edit contact address details!');
    }

    /**
     * To download customer uploaded files
     * @param integer $customerId
     * @param string $filename
     * @return type
     */
    public function getCustomerDownload($customerId, $policyId = 0, $filename) {
        //PDF file is stored under project/public/download/info.pdf
        if (!auth()->check()) {
            abort(403);
        }
        try {
            if ($policyId > 0) {
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $policyId . "/" . $filename;
                if (!is_file($file)) {
                    throw new FileNotFoundException($file);
                }
            } else {
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $filename;
                if (!is_file($file)) {
                    throw new FileNotFoundException($file);
                }
            }
        } catch (Exception $e) {

            if ($e instanceof \Illuminate\Contracts\Filesystem\FileNotFoundException) {
                abort(404);
            }
            return parent::render($request, $exception);
        }

        $headers = array(
            'Content-Type: application/pdf',
        );
        return Response::download($file, $filename, [], 'attachment');
    }

    /**
     * To download files
     * @param integer $customerId
     * @param integer $type
     * @param integer $crmId
     * @param string  $filename
     * @return type
     */
    public function getFileDownload(Request $request, $customerId, $type = 'upload', $crmId = 0, $filename, $policyId) {
        $file = '';

        switch ($type) {
            case 'brokingslip':
                $file = public_path() . "/uploads/brokingslip/" . $customerId . "/" . $crmId . "/" . $filename;
                break;
            case 'quote':
                $file = public_path() . "/uploads/" . $customerId . "/Quotes/" . $filename;
                break;
            case 'comparison':
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $filename;
                break;
            case 'invoice':

                $file = public_path() . "/uploads/Invoice/" . $customerId . "/" . $policyId . "/" . $filename;
                break;
            case 'payment':

                $file = public_path() . "/uploads/" . $customerId . "/payments/" . $filename;
                break;
            case 'maldoc':
                $file = public_path() . "/uploads/" . $customerId . "/malpractisedoc/" . $filename;
                break;
            case 'malquote':
                $file = public_path() . "/uploads/" . $customerId . "/malpractisedoc/Quotes/" . $filename;
                break;
            default:
                $file = public_path() . "/uploads/" . $customerId . "/document/" . $crmId . "/" . $filename;
                break;
        }

        return Response::download($file, $filename, [], 'attachment');
    }

    /**
     * To get customer quotes details
     * @param integer $customerId
     * @return type
     */
    public function customerquoteDetails($customerId) {
        $quoteData = DB::table('quote')
                        ->join('broking_slip_info', 'broking_slip_info.quotes_id', '=', 'quote.id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'quote.company_id')
                        ->join('insurance_product', 'insurance_product.id', '=', 'broking_slip_info.product_id')
                        ->leftJoin('users as u', 'quote.upload_by', '=', 'u.id')
                        ->select('quote.*', 'insurer_details.insurer_name', 'quote.id as mainId', 'insurance_product.product_name', 'u.name as uploadedBy')
                        ->where('quote.customer_id', '=', $customerId)->orderBy('quote.created_at', 'desc')->get();

        $data = array('quoteData' => $quoteData);
        $returnHTML = view('customer/listquotes', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * TO get comparison upload form
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function comparisonUploadForm($customerId, $crmId) {
        $data = array('customerId' => $customerId, 'crmId' => $crmId);
        $returnHTML = view('quote/addcomparisonDoc', $data)->render();
        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    /**
     * To send issuance document
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $quoteId
     * @return type
     */
    public function sendIssuanceMailDocument(Request $request, $customerId, $crmId, $quoteId) {

        // save file details
        $files = $request->file('quote_related_file');
        $datetime = date("Y-m-d H:i");
        $filename = [];
        File::isDirectory('uploads/' . $customerId . "/document/") or File::makeDirectory('uploads/' . $customerId . "/document/", 0777, true, true);
        $attachments = [];
        $insertArray = [];
        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/document/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            // $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];

            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);

            $insertArray[] = array("customer_id" => $customerId,
                "filename" => $newfilename,
                "document_type" => 9,
                "comment" => '',
                "uploaded_by" => Auth::user()->id,
                "uploaded_at" => $datetime,
                "crm_id" => $crmId
            );

            $attachments[] = array('as' => $newfilename, 'mime' => File::mimeType($destinationPath . $newfilename), 'filename' => $destinationPath . $newfilename);
        }


        $user_data['to_data'] = $request->get('to_data');
        $user_data['cc_data'] = $request->get('cc_data');
        $user_data['subject'] = $request->get('subject');
        $user_data['message'] = $request->get('message');
        $user_data['attach'] = $attachments;

        // send mail to the address

        if (count($user_data['attach']) > 0) {

            Mail::send('emails.brokesliptemplate', ['maildata' => $user_data], function ($m) use ($user_data) {
                $m->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
                $m->to($user_data['to_data'], $user_data['to_data'])->subject($user_data['subject']);
                if ($user_data['cc_data'] != '') {
                    $m->cc($user_data['cc_data']);
                }
                if (count($user_data['attach']) > 0) {
                    foreach ($user_data['attach'] as $attachfile) {
                        $m->attach($attachfile['filename'], [
                            'as' => $attachfile['as'],
                            'mime' => $attachfile['mime'],
                        ]);
                    }
                }
            });

            DB::table('customer_crm_documents')->insert($insertArray);

            $logArray = array("crm_id" => $crmId,
                "title" => 'Issuance document was send',
                "edited_by" => Auth::user()->id,
                "old_value" => '',
                "edited_at" => $datetime);
            DB::table('crm_log')->insert($logArray);

            $updatesArray = array(
                'send_file_flag' => 1
            );
            DB::table('quote')->where('id', $quoteId)
                    ->update($updatesArray);

            return back()->with(['success' => 'successfully send issuance documents', 'overviewtabselected' => 'quote']);
        } else {
            return back()->with(['error' => 'Mail sending is failed', 'overviewtabselected' => 'quote']);
        }
    }

    /**
     * To search customer
     * @param Request $request
     * @return type
     */
    public function searchCustomer(Request $request, $type = 'customer') {

        $searchValue = $request->get('search');
        $customerDetails = [];
        if (trim($searchValue) != '') {
            $customerInfo = DB::table('customers')
                    ->where('name', 'like', "%$searchValue%");
            if ($type == 'customer') {
                $customerInfo->where('policy_flag', '=', 1);
            } else if ($type == "leads") {
                $customerInfo->where('policy_flag', '=', 0);
            }

            $customerDetails = $customerInfo->where('company_status', 1)->select('id', 'name', 'customer_assignedby', 'sales_person', 'channel')->get();
        }

        return response()->json($customerDetails);
    }

    /**
     * To get customer connection form
     * @param integer $customerId
     * @return type
     */
    public function getcustomerconnectionForm($customerId) {
        $wherearray[] = ['status', '=', '1'];
        $wherearray[] = ['id', '!=', $customerId];

        $allCustomers = DB::table('customers')->distinct()->where($wherearray)->orderBy('id')->pluck('name', 'id')->toArray();
        $data = array('customerId' => $customerId, 'allCustomers' => $allCustomers);
        $returnHTML = view('customer/customerconnectionform', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save customer connection details
     * @param Request $request
     * @param integer $customerId
     * @return type
     */
    public function savecustomerconnectionDetails(Request $request, $customerId) {
        $this->addCustomerConnection($request, $customerId);
        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully add related customer details!');
    }

    /**
     * TO get customer connection details
     * @param integer $customerId
     * @param integer $connectionid
     * @return type
     */
    public function getcustomerconnectionDetails($customerId, $connectionid) {
        $whereArray[] = ['cn.customer_id', '=', $customerId];
        $whereArray[] = ['cn.id', '=', $connectionid];
        $customerRelationDetails = DB::table('customers_connection as cn')
                        ->join('customers as cs', 'cn.related_customer_id', '=', 'cs.id')
                        ->select('cn.*', 'cs.*', 'cn.id as mainId')
                        ->where($whereArray)->first();
        $data = array('customerId' => $customerId, 'connectionid' => $connectionid, 'customerdetails' => $customerRelationDetails);
        $returnHTML = view('customer/editcustomerconnectionform', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update connection details
     * @param Request $request
     * @param integer $customerId
     * @param integer $connectionid
     * @return type
     */
    public function updateConnectionDetails(Request $request, $customerId, $connectionid) {
        $connectionObj = App\CustomersConnection::find($connectionid);
        $connectionObj->relation_type = $request->get('customer_relation_type');
        $connectionObj->description = $request->get('customer_relation_description');
        $connectionObj->save();
        $logarray = array("customer_id" => $customerId,
            "title" => 'Customer relation detail was updated ',
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        DB::table('customer_log')->insert($logarray);
        return redirect()->route('customeroverview', $customerId)->with('success', 'Successfully update related customer details!');
    }

    /**
     * To delete connection 
     * @param integer $customerId
     * @param integer $connectionid
     * @return type
     */
    public function deleteConnection($customerId, $connectionid) {
        $connectionObj = App\CustomersConnection::find($connectionid)->delete();
        Session::flash('success', 'Successfully deleted connetion data');
        $loggedUser = Auth::user()->id;
        $date = date('Y-m-d H:i');
        $logarray = array("customer_id" => $customerId,
            "title" => 'Customer relation deleted ',
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        DB::table('customer_log')->insert($logarray);
        return response()->json(array('success' => true));
    }

    /**
     * To update flag details
     * @param integer $type
     * @param integer $id
     * @param integer $flag
     * @return type
     */
    public function UpdateFlagDetails($type = 'brokingslip', $id, $flag) {
        $requestObj = crmMain::find($id);
        $newFlag = ($flag == 1) ? 0 : 1;
        if ($type == 'brokingslip') {
            $requestObj->broking_slip_notification_flag = $newFlag;
        } else {
            $requestObj->quotes_notification_flag = $newFlag;
        }
        $title = ($type == 'brokingslip') ? 'Broking slip notification flag was changed' : 'Quote notification flag was changed';
        $requestObj->save();
        if ($type != 'brokingslip') {
            DB::table('broking_slip_info')->where('crm_id', $id)->update(['reminder_flag' => $newFlag]);
        }

        $logarray = array("crm_id" => $id,
            "title" => $title,
            "edited_by" => Auth::user()->id,
            "old_value" => $flag,
            "edited_at" => date('Y-m-d H:i'));

        DB::table('crm_log')->insert($logarray);
        Session::flash('success', $title);

        return response()->json(array('success' => true));
    }

    /**
     * To change the notification flag of broken slip
     * @param Request $request
     * @return type
     */
    public function changeNotificationFlag(Request $request) {
        $formValues = $request->get('formValues');
        $logArray = [];
        $whereArray = [];
        $editedTime = date('Y-m-d H:i:s');
        foreach ($formValues as $values) {
            foreach ($values as $key => $iterateValue) {
                if ($key == 'name') {
                    $nameArray = explode("_", $iterateValue);
                    $logArray[] = array("crm_id" => $nameArray[1],
                        "title" => "Ouote notification flag was changed",
                        "old_value" => 0,
                        "edited_by" => Auth::user()->id,
                        "edited_at" => $editedTime);
                } else {
                    $whereArray[] = ['id', $iterateValue];
                }
            }
        }
        if (count($whereArray) > 0) {
            DB::table('broking_slip_info')->where($whereArray)->update(['reminder_flag' => 0]);
            DB::table('crm_log')->insert($logArray);
        }
        Session::flash('success', 'Successfully updated notification flag!!!!');

        return response()->json(array('success' => true));
    }

    /**
     * To list all issued policy detail of a customer
     * @param type $customerId
     * @return type
     */
    public function getPolicylistingData($customerId) {

        $allPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Post policy' when 2 then 'Policy issued'  when  4 then 'Expired' when 5 then 'Renewed' end) AS statusString"))
                        ->where("policies.customer_id", $customerId)
                        ->whereIn('policies.policy_status', [2, 4, 5])
                        ->orderBy('policies.updated_at', 'desc')->get();

        $returnHTML = view('customer/policyList', array('allpolicies' => $allPolicies, 'customerId' => $customerId))->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To calculate policy amount of a customer
     * @param integer $customerId
     * @return type
     */
    private function calculatePolicyAmount($customerId) {
        $whereCondition[] = ["p.customer_id", '=', $customerId];
        $whereCondition[] = ["p.policy_status", '>=', 2];
        $allPolicies = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->join('policy_intallment as ins', 'p.id', '=', 'ins.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'ins.endorsement_id')
                        ->select(DB::raw('(select SUM(dins.amount) from policy_intallment as dins join policies as dp on dp.id =dins.policy_id where dp.customer_id=' . $customerId . ' and dins.installment_type=1 and dp.policy_status >=2) as grossAmount'), DB::raw('(select SUM(dins.amount) from policy_intallment as dins join policies as dp on dp.id =dins.policy_id where dp.customer_id=' . $customerId . ' and dins.installment_type=2 and dp.policy_status >=2) as endorsementAmount'), DB::raw("SUM(((ins.amount)/100 )* p.commision) as commision"), DB::raw("SUM(p.additional_amount) as additionAmount"))
                        ->where($whereCondition)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->whereNotNull('p.policy_number')
                        ->orderBy('p.updated_at', 'desc')
                        ->groupBy('p.customer_id')->first();

        return $allPolicies;
    }

    /**
     * To calculate the active policy amount of the customer
     * @param integer $customerId
     * @return type
     */
    private function activePolicyDetails($customerId) {
        $whereCondition[] = ["p.customer_id", '=', $customerId];
        $whereCondition[] = ["p.policy_status", '=', 2];
        $activePolicies = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->join('policy_intallment as ins', 'p.id', '=', 'ins.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'ins.endorsement_id')
                        ->select(DB::raw('(select SUM(dins.amount) from policy_intallment as dins join policies as dp on dp.id =dins.policy_id where dp.customer_id=' . $customerId . ' and dins.installment_type=1 and dp.policy_status =2) as grossAmount'), DB::raw('(select SUM(dins.amount) from policy_intallment as dins join policies as dp on dp.id =dins.policy_id where dp.customer_id=' . $customerId . ' and dins.installment_type=2 and dp.policy_status =2) as endorsementAmount'), DB::raw("SUM(((ins.amount)/100 )* p.commision) as commision"), DB::raw("SUM(p.additional_amount) as additionAmount"))
                        ->where($whereCondition)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->whereNotNull('p.policy_number')
                        ->orderBy('p.updated_at', 'desc')
                        ->groupBy('p.customer_id')->first();

//            echo "<pre>";
//            print_r($activePolicies);exit;

        return $activePolicies;
    }

    /**
     * To calculate customer policy vat amount
     * @param integer $customerId
     * @return type
     */
    private function customerPolicyVatDetails($customerId) {
        $vatAmountDetails = array("active" => 0,
            "all" => 0);
        $vatAmountDetails["all"] = DB::table('policies as p')
                        ->leftJoin('policy_intallment as im', 'p.id', '=', 'im.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select(DB::raw("SUM(im.vat_amount) AS installmentVat"), DB::raw(" (select SUM(vat_amount) from policies p1 where p1.customer_id=$customerId group by p1.customer_id)  AS premiumVat"))
                        ->where("p.customer_id", "=", $customerId)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->groupBy("p.customer_id")->first();

        $whereCondition[] = ["policies.customer_id", '=', $customerId];
        $whereCondition[] = ["policies.policy_status", '=', 1];

        $vatAmountDetails["active"] = DB::table('policies as p')
                        ->leftJoin('policy_intallment as im', 'p.id', '=', 'im.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select(DB::raw("SUM(im.vat_amount) AS installmentVat"), DB::raw("(select SUM(vat_amount) from policies p1 where p1.customer_id=$customerId and p1.policy_status=1)  AS premiumVat"))
                        ->where("p.customer_id", "=", $customerId)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->groupBy("p.customer_id")->first();

        return $vatAmountDetails;
    }

    /**
     * To calculate customer policy vat amount
     * @param integer $customerId
     * @return type
     */
    public function searchUser(Request $request) {

        $searchValue = $request->get('username');
        $userDetails = [];
        $activeflag = ($request->has('activeflag')) ? $request->get('activeflag', 0) : 0;

        if (trim($searchValue) != '' && $activeflag == 0) {
            $userInfo = DB::table('users')
                    ->where('name', 'like', "%$searchValue%")
                    ->where('user_type', '=', "user");
            $userDetails = $userInfo->select('id', 'name')->get();
        } else {

            $userInfo = DB::table('users')
                    ->where('name', 'like', "%$searchValue%")
                    ->where('user_type', '=', "user")
                    ->where('status', '=', '1')
                    ->whereNotIn('id', [4, 8, 9, 10]);
            $userDetails = $userInfo->select('id', 'name')->get();
        }

        return response()->json($userDetails);
    }

    /**
     * To remove the CRM request of the particular customer
     * @param type $customerId
     * @param type $crmId
     * @return type
     */
    public function removeCrmRequest($customerId, $crmId) {

        $requestDetails = DB::table('crm_main_table')->where('id', $crmId)->pluck('crm_request_id')->toArray();

        DB::table('crm_main_table')->where('id', $crmId)->delete();

        //insert log entry
        $logarray = array("customer_id" => $customerId,
            "title" => "Crm request no: '" . $requestDetails[0] . "' was deleted",
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        $customerObj = new customer();
        $customerObj->logInsert('customer_log', $logarray);

        Session::flash('success', 'Successfully deleted CRM');
        return response()->json(array('status' => true));
    }

    /**
     * Create customer page
     * @return type
     */
    public function addLeads() {
        //collect user details
//        $users = DB::table('users')->distinct()->where('status', '1')->get();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $salesPersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->pluck('name', 'id')->toArray();
        $customerDetails = DB::table('customers')->orderBy('name')->pluck('name', 'id')->toArray();

        $channelDetails = array('' => '--- not set ---', 'direct' => 'Direct', 'sales' => 'Sales');
        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@leadsDetails'), 'title' => 'Leads');
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $provinceDetails = DB::table('dib_cities')->distinct('province')->orderBy('province')->pluck('province', 'province')->toArray();
        $cityDetails = cityDetails();
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();
        $sourceDetails = array('' => '--- not set ---', 'visit' => 'Visit', 'call' => 'Call');
        $headTitle = 'Create Lead';
        $data = array('users' => $users, 'usergroup' => $userGroup, "title" => 'Çreate customer', 'headTitle' => $headTitle, 'breadcrumb' => $breadcrumbDetails, 'channelDetails' => $channelDetails, 'salesperson' => $salesPersons, 'customerDetails' => $customerDetails, 'lineofbusiness' => $lineofbusiness, 'insurancecompany' => $insuranceCompany, 'provinceDetails' => $provinceDetails, 'cityDetails' => $cityDetails, 'assignedby' => $assignedby, 'sourcedetails' => $sourceDetails);

        return view('customer/createlead', $data);
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function addCustomerConnection($request, $customerId) {
        $insertArray['customer_id'] = $customerId;
        $insertArray['related_customer_id'] = $request->get('related_customer_id');
        $insertArray['relation_type'] = $request->get('customer_relation_type');
        $insertArray['description'] = $request->get('customer_relation_description');
        DB::table('customers_connection')->insert($insertArray);
        $logarray = array("customer_id" => $customerId,
            "title" => 'Customer relation detail was added ',
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        DB::table('customer_log')->insert($logarray);
    }

    /**
     * 
     * @param type $customerId
     * @return type
     */
    public function newRequest($customerId) {
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $selectedCustomer = DB::table('customers')->select('*')->where('id', $customerId)->first();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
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

        return view('customer/requestaddform', $data);
    }

    /**
     * 
     * @param type $customerId
     * @param type $comment
     */
    public function sendNotification($customerId, $comment) {
        $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id')->first();

        $usersObj = DB::table('users')->select('email', 'name')->where('status', '1')->where(function ($q) {
                    $q->where('roles', 'like', '%ROLE_QUALITY_OFFICER%')
                            ->orWhere('roles', 'like', '%ROLE_SALES_LEAD%');
                })->orderBy('id')->get();

        $selectedCustomerDetails = DB::table('customers as c')->leftJoin('users as u', 'u.id', '=', 'c.sales_person')->select('c.name', 'u.name as saleperson', 'u.email as salespersonemail')->where('c.id', $customerId)->first();

        $customerUrl = route('customeroverview', ['customerId' => $customerId]);
        $data = array('name' => $users->name, 'customerName' => $selectedCustomerDetails->name, 'username' => $users->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);
        $templatename = 'emails.customernoteaddnotification';
        $maildetails['to'] = Auth::user()->email;
        $maildetails['name'] = Auth::user()->name;
        $maildetails['subject'] = "New note has been added under the customer: " . $selectedCustomerDetails->name;
        $maildetails['cc_data'][] = $users->email;
        if ($selectedCustomerDetails->salespersonemail != '') {
            $maildetails['cc_data'][] = $selectedCustomerDetails->salespersonemail;
        }
        if (count($usersObj) > 0) {
            foreach ($usersObj as $salesmanager) {
                $maildetails['cc_data'][] = $salesmanager->email;
            }
        }

        send_notification_email($maildetails, $data, $templatename);
    }

    /**
     * 
     * @param type $formdata
     * @return type
     */
    private function userEventData($customerId) {


        $query = DB::table('dib_activity as at')
                ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                ->leftJoin('crm_main_table as cm', 'cm.id', '=', 'at.crm_request_id')
                ->leftJoin('crm_endorsement as ce', 'ce.id', '=', 'at.crm_endorsement_id')
                ->leftJoin('users as u', 'u.id', '=', 'at.created_by')
                ->select('at.*', 'c.id as customerId', 'u.name as userName', 'c.name as customername', 'ce.request_id as endReq', 'cm.crm_request_id as crmReq', 'ins.insurer_name as insurername', DB::raw("(case at.activity_type when 1 then 'Meeting' when 2 then 'Visit' when 2 then 'Call'  when  4 then 'Task'  end) AS activitytypestring"));

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) {
            
        } else {

            $query->where('at.created_by', Auth::user()->id);
        }



        $allEventsInthemonth = $query->where('at.customer_id', $customerId)->orderBy('at.event_start_date', 'asc')->get();

        return $allEventsInthemonth;
    }

    /**
     * Create customer page
     * @return type
     */
    public function addNewLeads($id) {

        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $salesPersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->pluck('name', 'id')->toArray();
        $customerDetails = DB::table('customers')->orderBy('name')->pluck('name', 'id')->toArray();

        $channelDetails = array('' => '--- not set ---', 'direct' => 'Direct', 'sales' => 'Sales');
        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@leadsDetails'), 'title' => 'Leads');
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $headTitle = '';
        $data = array('users' => $users, 'usergroup' => $userGroup, "title" => 'Çreate customer', 'headTitle' => $headTitle, 'breadcrumb' => $breadcrumbDetails, 'channelDetails' => $channelDetails, 'salesperson' => $salesPersons, 'customerDetails' => $customerDetails, 'lineofbusiness' => $lineofbusiness, 'insurancecompany' => $insuranceCompany, 'saleperson' => $id);

        return view('customer/createnewlead', $data);
    }

    /**
     * 
     * @param Request $request
     */
    public function saveLead(Request $request) {

        //server side validation
        $validator = $this->validate($request, [
            'customer_email' => 'required|email',
        ]);
        $customerId = $this->saveBasicLeadData($request);

        if ($customerId > 0) {
            return back()->with('success', 'Thank you for the request. We will get back to you as soon as possible!');
        } else {
            return back()->with('info', 'CR Number is already exist!. For further details please contact with sales manager');
        }

        //return redirect()->route('dashboard')->with('success', 'Successfully created lead!');
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function saveBasicLeadData($request, $customerId = 0) {

        if ($customerId > 0) {
            $customerObj = customer::find($customerId);
            $this->findBasicChangedValues($customerObj, $request, $customerId);
        } else {
            $customerObj = new customer();
            $customercrexist = (trim($request->get('customer_idcode')) != '') ? $this->checkCustomerCrexist($request->get('customer_idcode')) : 0;
            if ($customercrexist > 0) {
                return 0;
            }
        }

        $customerObj->name = $request->get('customer_name');
        if ($customerId == 0) {
            $requestId = substr("CL-" . uniqid(date("Ymdhi")), 0, -12);
            $customerObj->accountNo = $requestId;
        }

        $customerObj->email = $request->get('customer_email');
        $customerObj->phone = $request->get('customer_mobile');
        $customerObj->mobile = $request->get('customer_mobile');
        $customerObj->type = $request->get('customer_type');
        $customerObj->gender = $request->get('customer_gender');
        $customerObj->customer_code = $request->get('customer_idcode');
        $customerObj->fax = $request->get('customer_fax');
        $customerObj->id_code = $request->get('customer_idcode');

        $customerObj->add_contact_person_flag = ($request->get('addperson') != null) ? $request->get('addperson') : '0';

        $customerObj->website = $request->get('customer_url');
        $customerObj->prefered_communication_type = $request->get('customer_preferredcommunicationchannel', 'email');
        $customerObj->customer_management_user = $request->get('broker_person_oid');
        $customerObj->customer_group = 'Event';
        //Accounting info area
        $customerObj->consolidate_invoice = $request->get('prop_invoice_consolidatedinvoices', 0);
        $customerObj->bank_acc_info = $request->get('customer_bankaccount');
        $customerObj->invoice_email = $request->get('customer_email_invoice');

        $customerObj->channel = $request->get('customer_channel', 'direct');
        $customerObj->technical_handler = $request->get('customer_technical_handler');
        if ($customerId == 0) {
            $customerObj->created_user = 4;
        }

        $customerObj->sales_person = $request->get('customer_sales_person', 146);
        $customerObj->created_at = $request->get('customer_created_date');

        if ($request->has('customer_city')) {
            $customerObj->city = $request->get('customer_city', 'Riyadh');
        }
        if ($request->has('inception_date') && $request->get('inception_date') != '') {
            $customerObj->policy_inception_date = date('Y-m-d', strtotime($request->get('inception_date')));
        }
        if ($request->has('request_lineof_business')) {
            $customerObj->current_lob = $request->get('request_lineof_business', null);
        }
        if ($request->has('policy_insurer')) {
            $customerObj->current_insurer = $request->get('policy_insurer', null);
        }
        if ($request->has('current_premium')) {
            $customerObj->current_premium = $request->get('current_premium', null);
        }
        if ($request->has('no_of_object')) {
            $customerObj->current_object_count = $request->get('no_of_object', null);
        }

        $customerObj->save();
        $customerId = $customerObj->getKey();

        //address saving area
        if ($request->has('addaddress_address_building_no') && $request->get('addaddress_address_building_no') != '') {
            $this->addAddressData($customerObj, $request, $customerId);
        }
        //Contact person detail of the client
        if ($request->has('addperson_name') && $request->get('addperson_name') != '') {
            $this->addContactPersonInfo($customerObj, $request, $customerId);
        }
        //add related customer
        if ($request->has('related_customer_id') && $request->get('related_customer_id') != '') {
            $this->addCustomerConnection($request, $customerId);
        }


        return $customerId;
    }

    /**
     * For check the cr number is exist or not
     * @param type $customercrnumber
     * @return type
     */
    private function checkCustomerCrexist($customercrnumber) {

        $customerdetails = DB::table('customers')->select('id')->where('customer_code', '=', $customercrnumber)->orWhere('id_code', '=', $customercrnumber)->first();
        $customerId = 0;
        if ($customerdetails && count(get_object_vars($customerdetails)) > 0) {
            $customerId = $customerdetails->id;
        }
        return $customerId;
    }

    /**
     * Function to fetch active and inactive leads
     * @param type $type
     * @return type
     */
    public function getLeadData(Request $request, $type = 'active') {
        $customerObj = new customer();
        $individualFlag = false;
        $officeflag = Auth::user()->getOfficeFlag();
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $jeddahDataflag = false;
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {
                $jeddahDataflag = true;
            }
        } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
            $individualFlag = true;
        } else {
            $individualFlag = true;
        }

        if ($type == 'active') {
            $customerDetailObj = DB::table('customers as c')
                    ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                    ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                    ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                    ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                    ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                    ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                    ->select('c.*', 'ca.*', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson', 'c.created_at as createdDate');

            if ($individualFlag) {

                $customerDetailObj->whereRaw("(c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . ")");
            }
            if ($jeddahDataflag) {

                $customerDetailObj->whereRaw(" (c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . " OR cu.office_flag like 2 OR su.office_flag like 2)");
            }
            $customerDetailObj->whereRaw("((select count(id) from policies where  customer_id=c.id ) <=0)");
            $customerDetailObj->where('c.company_status', 1);
        } else {


            $customerDetailObj = DB::table('customers as c')
                    ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                    ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                    ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                    ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                    ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                    ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                    ->select('c.*', 'ca.*', 'p.id as policyId', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson', 'c.created_at as createdDate');

            if ($individualFlag) {

                $customerDetailObj->whereRaw("(c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . ")");
            }
            if ($jeddahDataflag) {

                $customerDetailObj->whereRaw(" (c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . " OR cu.office_flag like 2 OR su.office_flag like 2)");
            }
            $customerDetailObj->whereRaw("((select count(id) from policies where  customer_id=c.id ) <=0)");

            $customerDetailObj->where('c.company_status', 0);
        }

        if ($startdate != '' && $enddate != '') {
            $customerDetailObj->whereBetween('c.created_at', [$startdate . ' 00:00', $enddate . ' 23:59']);
        }


        $customerDetails = $customerDetailObj->orderBy('c.updated_at', 'desc')->groupby('c.id')->get();

        $Response = array('iTotalRecords' => count($customerDetails), 'iTotalDisplayRecords' => count($customerDetails), 'aaData' => $customerDetails);

        return response()->json($Response);
    }

    /**
     * Function to update the status of the leads
     * @param Request $request
     * @return type
     */
    public function changeLeadStatus(Request $request) {
        $leadId = $request->get('lead');
        $updateddatetime = date('Y-m-d H:i');
        $logarray = array();
        try {
            if ($leadId > 0) {
                $customerObj = customer::find($leadId);
                $url = route('customeroverview', ['customerId' => $leadId]);
                $userDetails = DB::table("customers as c")
                                ->join('users as u', "u.id", "=", "c.created_user")
                                ->leftJoin('users as su', "su.id", "=", "c.sales_person")
                                ->leftJoin('users as au', "au.id", "=", "c.customer_assignedby")
                                ->select('u.name as createduser', 'u.email as createdemail', 'su.name as saleperson', 'su.email as salepersonemail', 'au.name as assignedperson', 'au.email as assignedemail')
                                ->where('c.id', $leadId)->first();

                $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
                $mailflag = true;
                if ($userDetails && count(get_object_vars($userDetails)) > 0) {

                    $maildetails['to'] = $userDetails->createdemail;
                    $maildetails['name'] = $userDetails->createduser;
                    $mailarray[] = $userDetails->createdemail;
                    if ($userDetails->salepersonemail != '' && !in_array($userDetails->salepersonemail, $mailarray)) {
                        $maildetails['cc_data'][] = $userDetails->salepersonemail;
                        $mailarray[] = $userDetails->salepersonemail;
                    }

                    if ($userDetails->assignedemail != '' && !in_array($userDetails->assignedemail, $mailarray)) {
                        $maildetails['cc_data'][] = $userDetails->assignedemail;
                        $mailarray[] = $userDetails->assignedemail;
                    }

                    if ($users && count(get_object_vars($users)) > 0 && !in_array($users->email, $mailarray)) {
                        $maildetails['cc_data'][] = $users->email;
                        $mailarray[] = $users->email;
                    }
                } elseif ($users && count(get_object_vars($users)) > 0) {
                    $maildetails['to'] = $users->email;
                    $maildetails['name'] = $users->name;
                } else {
                    $mailflag = false;
                }


                switch ($request->get("actionvalue")) {

                    case 1:
                        /*                         * ****************************************************************** APPROVE LEAD *********************************************************************************************** */
                        DB::table('customers')->where('id', $leadId)->update(array('company_status' => 0, 'approve_status' => 0, 'approved_by' => Auth::user()->id, 'updated_at' => $updateddatetime));
                        Session::flash('success', 'Successfully approved the status change !!!!');
                        $message = 'Approved the status change of the lead  <a href="' . $url . '" >' . $customerObj->name . '</a> to "lost"  by ' . Auth::user()->name;

                        $data = array('companyname' => $customerObj->name, 'link' => $url, 'updateduser' => Auth::user()->name, 'username' => $userDetails->createduser, 'messagetext' => $message);
                        $maildetails['subject'] = $customerObj->name . " details has approved ";
                        $templatename = 'emails.leadstatuschangenotification';
                        $logarray[] = $this->createLogInsertValue(array($leadId, "Approved the status change by " . Auth::user()->name, Auth::user()->name, Auth::user()->id, "{$updateddatetime}"));
                        break;
                    case 2:
                        /*                         * ****************************************************************** ACTIVATE LEAD *********************************************************************************************** */
                        DB::table('customers')->where('id', $leadId)->update(array('company_status' => 1, 'approve_status' => 1, 'approved_by' => Auth::user()->id, 'updated_at' => $updateddatetime));
                        Session::flash('success', 'Successfully activated the lead !!!!');
                        $message = 'Lead <a href="' . $url . '" >' . $customerObj->name . '</a> has activated by ' . Auth::user()->name . ' for further process';
                        $data = array('companyname' => $customerObj->name, 'link' => $url, 'updateduser' => Auth::user()->name, 'username' => $userDetails->createduser, 'messagetext' => $message);
                        $templatename = 'emails.leadstatuschangenotification';
                        $maildetails['subject'] = $customerObj->name . "  has activated ";
                        $logarray[] = $this->createLogInsertValue(array($leadId, "Lead  has activated by " . Auth::user()->name, Auth::user()->name, Auth::user()->id, "{$updateddatetime}"));
                        break;
                    case 3:
                        /*                         * ****************************************************************** INACTIVATE LEAD *********************************************************************************************** */
                        DB::table('customers')->where('id', $leadId)->update(array('company_status' => 0, 'approve_status' => 0, 'approved_by' => Auth::user()->id, 'updated_at' => $updateddatetime));
                        Session::flash('success', 'Successfully inactivated the lead !!!!');
                        $message = 'Lead <a href="' . $url . '" >' . $customerObj->name . '</a> has inactivated by ' . Auth::user()->name;
                        $data = array('companyname' => $customerObj->name, 'link' => $url, 'updateduser' => Auth::user()->name, 'username' => $userDetails->createduser, 'messagetext' => $message);
                        $templatename = 'emails.leadstatuschangenotification';
                        $maildetails['subject'] = $customerObj->name . "  has inactivated ";
                        $logarray[] = $this->createLogInsertValue(array($leadId, "Lead status was changed to lost by " . Auth::user()->name, Auth::user()->name, Auth::user()->id, "{$updateddatetime}"));
                        break;
                    case 4:
                        /*                         * ****************************************************************** LOST  *********************************************************************************************** */
                        DB::table('customers')->where('id', $leadId)->update(array('company_status' => 1, 'approve_status' => 0, 'updated_at' => $updateddatetime));
                        Session::flash('success', 'Successfully send status change approval of the lead !!!!');
                        $userCEO = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_VICE_CEO%")->orderBy('id')->first();
                        if ($userCEO && count(get_object_vars($userCEO)) > 0) {
                            $maildetails['cc_data'][] = $maildetails['to'];
                            $maildetails['to'] = $userCEO->email;
                            $maildetails['name'] = $userCEO->name;
                        }
                        $message = 'Status of the lead <a href="' . $url . '" >' . $customerObj->name . '</a> has changed to lost by ' . Auth::user()->name . ". Please verify the details";
                        $data = array('companyname' => $customerObj->name, 'link' => $url, 'updateduser' => Auth::user()->name, 'username' => $userDetails->createduser, 'messagetext' => $message);
                        $templatename = 'emails.leadstatuschangenotification';
                        $maildetails['subject'] = "Lead " . $customerObj->name . "  has lost ";
                        $logarray[] = $this->createLogInsertValue(array($leadId, "Lead status was changed to lost by " . Auth::user()->name, Auth::user()->name, Auth::user()->id, "{$updateddatetime}"));
                        break;
                }
                $customerObj->logInsert('customer_log', $logarray);

                $Response = array('status' => true);

                // dd($maildetails);
                if ($mailflag) {
                    $this->send_dpibemail($maildetails, $data, $templatename);
                }
            } else {
                $Response = array('status' => false);

                \Log::info('ifelse error-');
                Session::flash('error', 'Status changing process was failed!!!!');
            }
        } catch (\Exception $e) {
            $Response = array('status' => false);

            \Log::info('updated policy-' . json_encode($e->getMessage()));
            Session::flash('error', 'Status changing process was failed!!!!');
        }


        return response()->json($Response);
    }

    /**
     * 
     * @return type
     */
    public function gethandlecustomer() {

        return view('customer/selfhandlecustomer');
    }

    /**
     * To get the customer listing data
     * @return type
     */
    public function getSelfhandlecustomerData() {


        $customerDetailObj = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                ->select('c.*', 'p.id as policyId', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'u.name as accounthandler', 'c.name as customerName', 'su.name as saleperson', 'c.created_at as createdDate');

        $customerDetailObj->where('c.customer_management_user', '=', Auth::user()->id);

        $customerDetails = $customerDetailObj->orderBy('c.updated_at', 'desc')->groupby('c.id')->get();

        $Response = array('iTotalRecords' => count($customerDetails), 'iTotalDisplayRecords' => count($customerDetails), 'aaData' => $customerDetails);

        return response()->json($Response);
    }

    /**
     * 
     * @param Request $request
     */
    public function editCustomermanagemetusers(Request $request) {
        $customerId = $request->get('customer_id');
        $datetime = date("Y-m-d H:i:s");
        $loggedUser = Auth::user()->id;
        $dirtyflag = false;
        $message = '';
        if ($customerId > 0) {
            $customerObj = customer::find($customerId);
            if ($request->get('management_type') == 1) {
                //customer relation officer 
                $customerObj->customer_management_user = $request->get('customer_officer');
                $customerObj->updated_at = $datetime;
                $message = "Successfully updated the customer relation officer";
                $logarray[] = $this->createLogInsertValue(array($customerId, "Customer relation officer has been changed to {$request->get('customer_officer')}", "{$customerObj->customer_management_user}", $loggedUser, "{$datetime}"));
            } else {
                //policy admin    
                $customerObj->policy_admin = $request->get('policy_admin');
                $customerObj->updated_at = $datetime;
                $message = "Successfully updated the policy admin";
                $logarray[] = $this->createLogInsertValue(array($customerId, "Customer policy admin has been changed to {$request->get('policy_admin')}", "{$customerObj->policy_admin}", $loggedUser, "{$datetime}"));
            }
            if ($customerObj->isDirty()) {

                $dirtyflag = true;
            }
            $customerObj->save();
            if ($dirtyflag) {
                $customerObj->logInsert('customer_log', $logarray);
            }
        }

        return back()->with('success', $message);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function updatecustomeremails(Request $request, $id) {
        $validated = $request->validate([
            'contact_email' => 'required|email',
            'email_type' => 'required|in:operation,renewal,finance',
            'customer_id' => 'required|exists:customers,id',
                ], [
            'contact_email.required' => 'Email is required',
            'contact_email.email' => 'Enter a valid email',
            'email_type.required' => 'Type is required',
            'email_type.in' => 'Invalid type selected',
        ]);

        $email = Customeremail::findOrFail($request->customeremail_id);
        $oldemail = $email->email;
        $oldtype = $email->type;
        $dirtyflag = false;
        if ($email->isDirty()) {

            $dirtyflag = true;
        }

        // Fill new values
        $email->fill([
            'email' => $request->contact_email,
            'type' => $request->email_type,
        ]);

        if ($email->isDirty()) {

            $email->edited_by = auth()->id();
            $email->save();

            $customerObj = Customer::find($request->customer_id);

            $logarray = [
                "customer_id" => $request->customer_id,
                "title" => "Email updated: '" . $request->contact_email . "'",
                "old_value" => $oldemail . ", " . $oldtype,
                "edited_by" => auth()->id(),
                "updated_at" => now()
            ];

            $customerObj->logInsert('customer_log', $logarray);
        }


        Session::flash('success', 'Email updated successfully');

        return response()->json([
                    'success' => true,
                    'message' => 'Email updated successfully'
        ]);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function addcustomeremails(Request $request, $id) {
        $validated = $request->validate([
            'contact_email' => 'required|email',
            'email_type' => 'required|in:operation,renewal,finance',
            'customer_id' => 'required|exists:customers,id',
                ], [
            'contact_email.required' => 'Email is required',
            'contact_email.email' => 'Enter a valid email',
            'email_type.required' => 'Type is required',
            'email_type.in' => 'Invalid type selected',
        ]);

        // Save logic
        Customeremail::create([
            'customer_id' => $request->customer_id,
            'email' => $request->contact_email,
            'type' => $request->email_type,
            'created_by' => auth()->id(),
        ]);

        $customerObj = customer::find($id);
        $logarray = array("customer_id" => $id,
            "title" => "Email added: '" . $request->contact_email,
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        $customerObj->logInsert('customer_log', $logarray);
        Session::flash('success', 'Email added successfully');
        return response()->json([
                    'success' => true,
                    'message' => 'Email added successfully'
        ]);
    }

    /**
     * 
     * @param type $id
     * @return type
     */
    public function deleteCustomerEmail($id) {
        $email = Customeremail::findOrFail($id);
        $customerId = $email->customer_id;
        $customerObj = customer::find($customerId);
        $deletedemail = $email->email;
        $email->delete();

        $logarray = array("customer_id" => $customerId,
            "title" => "Email deleted: '" . $deletedemail . "'",
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        $customerObj->logInsert('customer_log', $logarray);
        Session::flash('success', 'Email deleted successfully');

        return response()->json([
                    'success' => true,
                    'message' => 'Email deleted successfully'
        ]);
    }
}
