<?php

namespace App\Http\Controllers\Endorsement;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App;
use App\Mail\dpportalmail;
use Mail;
use App\customer;
use App\policy;
use App\PolicyInstallment;
use App\Http\Controllers\Controller;
use Session;
use File;
use Illuminate\Support\Facades\Date;
use App\Http\Classes\Balancesheet;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;
use App\EndorsementCrm;

/**
 * To handle the policy related data
 * CRM Request Types are
 * Addition ,   CCHI Activation, Claim approval/Settlement ,Deletion ,Downgrade ,Updated member list ,Plate No Amendment ,Card Replacment ,CCHI Upload Status List ,MC Certificate ,Name Amendment ,
  Card Printer Request ,Invoices Request ,Upgrade, REQUEST ,INQUIRY ,announcement ,REQUEST SIGN ,Others

 * 
 * 
 */
class EndorsementController extends Controller {

    public $customerId;
    public $customername;
    public $policyId;
    public $policynumber;
    public $endorsementcrmId;
    public $endorsementnum;

    /**
     * To get new policy add page 
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $quoteId
     * @return type
     */
    public function addEndorsement($crmId) {
        $crmrequestObj = App\EndorsementCrm::find($crmId);
        $type = 1;
        $relatedrequestcount = 0;
//check whether the request type is monthly invoice or not
        if ($crmrequestObj->type == 20) {
            $condition = $crmId . "##%";
            $crmrequestObj->type = ($crmrequestObj->monthly_invoice_type == 2) ? 3 : 1;
            $relatedrequestcount = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('related_request', 'LIKE', $condition)->count();
        }
        $template = 'Endorsement/addEndorsementForm';
        if ($crmrequestObj->type == 3) {
            $type = 3;
            $template = 'Endorsement/addEndorsementForm';
        } else if ($crmrequestObj->type == 4) {
            $type = 4;
            $template = 'Endorsement/addMultipleEndorsementForm';
        } else if ($crmrequestObj->type == 9) {
            $type = 9;
            $template = 'Endorsement/addMultipleEndorsementForm';
        } else {
            $type = 1;
            $template = 'Endorsement/addEndorsementForm';
        }
        $policyObj = policy::find($crmrequestObj->policy_id);

        $headTitle = 'Add an endorsement';
        $data = array('endorsementtype' => $type, 'policy_id' => $crmrequestObj->policy_id, 'headTitle' => $headTitle, 'endorsementVat' => $policyObj->tax, 'crmId' => $crmId, 'endorsementcount' => $relatedrequestcount);
        return view($template, $data);
    }

    /**
     * To save endorsement details
     * @param Request $request
     * @param type $policyId
     */
    public function saveEndorsementDetails(Request $request, $policyId) {

        $amount = 0;
        $vatAmount = 0;
        $totalAmount = 0;
        $crmId = $request->get('endorsement_crm_id', null);
        $additionalAmount = ($request->get('policy_endorsement_additional_amount', 0) != null) ? $request->get('policy_endorsement_additional_amount', 0) : 0;
        $premium = trim($request->get('policy_endorsement_premium') ?? '0');
        $actualAmount = str_replace(",", "", $premium);
        if ($actualAmount < 0) {
            $actualAmount = -1 * $actualAmount;
        }
        switch ($request->get('endorsement_type')) {
            case 1:case 9:
                $amount = $actualAmount;
                $totalAmount = floatval($additionalAmount) + floatval($amount);
                $vatAmount = ($totalAmount > 0) ? (1 * floatval(($totalAmount * $request->get('endorsement_tax')) / 100)) : 0;
                break;
            case 3:case 4:
                $amount = -1 * $actualAmount;
                $totalAmount = floatval($additionalAmount) + floatval($actualAmount);
                $vatAmount = ($totalAmount > 0) ? ((-1 * floatval(($actualAmount * $request->get('endorsement_tax')) / 100)) + floatval(($additionalAmount * $request->get('endorsement_tax')) / 100)) : 0;
                break;
        }
        $isExistCheck = $this->checkEndduplicate($policyId, $request->get('policy_endorsement_date_issue'), $request->get('policy_endorsement_no'), $request->get('endorsement_type'));
        if ($isExistCheck) {


            $vatDeatil['vat'] = ($totalAmount > 0) ? $request->get('endorsement_tax') : 0;
            $vatDeatil['vat_amount'] = $vatAmount;
            $insertArray = array("amount" => floatval($amount),
                'additional_amount' => $additionalAmount,
                "endorsement_number" => $request->get('policy_endorsement_no'),
                "endorsement_type" => $request->get('endorsement_type'),
                "start_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_date_start'))),
                "issue_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_date_issue'))),
                "due_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_due_date'))),
                "added_by" => Auth::user()->id,
                "created_at" => date('Y-m-d H:i:s'),
                "policy_id" => $policyId,
                "vat_percentage" => $vatDeatil['vat'],
                "vat_amount" => $vatDeatil['vat_amount'],
                "endorsement_count" => $request->get('policy_endorsement_count'),
                "endorsement_status" => 1,
                "endorsement_crm_id" => $crmId
            );
            $insertId = DB::table('policy_endorsement')->insertGetId($insertArray);
            $dueDate = $request->get('policy_endorsement_due_date');

//installment insert area
//find installment interval

            $whereArray[] = ['start_date', '<=', date('Y-m-d', strtotime($request->get('policy_endorsement_date_start')))];
            $whereArray[] = ['due_date', '>=', date('Y-m-d', strtotime($request->get('policy_endorsement_date_start')))];
            $whereArray[] = ['installment_type', '=', 1];
            $whereArray[] = ['policy_id', '=', $policyId];
            $intallmentData = DB::table('policy_intallment')->select('id', 'end_date', 'due_date', 'amount', 'collect_by')->where($whereArray)->first();
            $installmentId = $this->insertInstallmentEntry($intallmentData, $request->get('policy_endorsement_date_start'), $amount, $policyId, $insertId, $vatDeatil, $dueDate, $additionalAmount);
//Calculate commission
            if ($actualAmount >= 0) {
                $this->calculateEndorsementCommission($policyId, $installmentId, $amount);
            }

//Notification adding area
            $policydetails = DB::table('policies')->select('policy_number', 'customer_id')->where('id', $policyId)->first();
            $notificationArray['message'] = 'New endorsement was added against Policy:' . $policydetails->policy_number;
            $notificationArray['created_date'] = date('Y-m-d');
            $notificationArray['department'] = 'OPERATION';
            $notificationArray['message_type'] = 'endorsement';
            DB::table('notification_details')->insert($notificationArray);

//UPLOAD INVOICE DATA UNDER POLICY
            if ($request->hasFile('invoice_file')) {

                $this->endorsementInvoiceUpload($request, $request->get('policy_endorsement_no'), $policyId, $policydetails->customer_id, $insertId, $crmId, 'add');
            }

//SEND MAIL TO OPERATION 
            $overviewData = DB::table('crm_endorsement as ecr')
                            ->select('ecr.request_id', 'ecr.id', 'ecr.policy_id')
                            ->where('ecr.id', '=', $crmId)->first();
            $users = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_HEAD%")->orderBy('name')->first();

            $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id')->first();
            $url = route('overviewendorsement', ['endId' => $insertId]);
            $data = array('name' => 'Finance', 'link' => $url, 'endorsement_no' => $request->get('policy_endorsement_no'), 'username' => $financeuser->name, 'status' => 'Posted');
            $templatename = 'emails.endorsementpostnotification';
            $maidetails['to'] = 'finance@dbroker.com.sa';
            $maidetails['name'] = 'Finance';
            $maidetails['cc_data'][] = $financeuser->email;

            $maidetails['subject'] = "Endorsement " . $request->get('policy_endorsement_no') . " detail was posted to finance department";
            $this->send_email($maidetails, $data, $templatename);

//Update the status of crm request

            $crmrequestObj = App\EndorsementCrm::find($crmId);
            if ($crmrequestObj) {
                $oldStatus = $crmrequestObj->status;
                $crmrequestObj->status = 6;
                $crmrequestObj->updated_at = date('Y-m-d H:i:s');
                $crmrequestObj->endorsement_id = $insertId;
                $crmrequestObj->save();
                $statusArray = config("endorsement_crm_statusdetails");

                if ($oldStatus != 6) {
                    $logArray = array('crm_id' => $crmId, 'kind' => 'Crm request status was changed to ' . $statusArray[6] . ' and endorsement details are added', 'old_value' => $statusArray[$oldStatus], 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
                    DB::table('endorsement_crm_log')->insert($logArray);
                }
//Change the related request status to 'Complete – Waiting for Finance Approval' only if the request type is 'Monthly Invoice'
                if ($crmrequestObj->type == 20) {

                    $this->changerelatedrequeststatus($crmId, false, $insertId);
                }

                //Send email to the customer if the request is created by customer
                if ($crmrequestObj->creater->user_type == 'customer') {
                    $data['creatorname'] = $crmrequestObj->creater->name;
                    $data['Request_no'] = $crmrequestObj->request_id;
                    $data['link'] = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $crmId]);
                    $maidetails['to'] = $crmrequestObj->creater->email;
                    $maidetails['name'] = $crmrequestObj->creater->name;
                    $maidetails['subject'] = "Request {$crmrequestObj->request_id } Completed successfully ";
                    $maidetails['data'] = $data;
                    $maidetails['cc_data'] = array();
                    App\Http\Classes\Clientemail::clientnotifications('completed', $maidetails);
                }
            }
            Session::flash('success', 'Successfully added endorsement!!!!');
        } else {

            Session::flash('warning', 'Duplicate entry is found . Please cross check the data which you have entered !!!!');
        }


        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * To insert intallment entry
     * @param type $intallmentData
     * @param type $startDate
     * @param type $amount
     */
    private function insertInstallmentEntry($intallmentData, $startDate, $amount, $policyId, $insertId, $vatDeatil, $dueDate, $additionalAmount = 0) {
        $policyObj = policy::find($policyId);
        if (!empty($intallmentData)) {
            $insertArray = array("policy_id" => $policyId,
                "start_date" => date('Y-m-d', strtotime($startDate)),
                "end_date" => date('Y-m-d', strtotime($intallmentData->end_date)),
                "due_date" => date('Y-m-d', strtotime($dueDate)),
                "amount" => floatval($amount),
                "parent_id" => $intallmentData->id,
                "collect_by" => $intallmentData->collect_by,
                "installment_type" => 2,
                "endorsement_id" => $insertId,
                "vat_percentage" => $vatDeatil['vat'],
                "vat_amount" => $vatDeatil['vat_amount'],
                "additional_amount" => $additionalAmount
            );
        } else {
            $insertArray = array("policy_id" => $policyId,
                "start_date" => date('Y-m-d', strtotime($startDate)),
                "end_date" => date('Y-m-d', strtotime($policyObj->end_date)),
                "due_date" => date("Y-m-d", strtotime($dueDate)),
                "amount" => floatval($amount),
                "collect_by" => $policyObj->collection_type,
                "installment_type" => 2,
                "endorsement_id" => $insertId,
                "vat_percentage" => $vatDeatil['vat'],
                "vat_amount" => $vatDeatil['vat_amount'],
                "additional_amount" => $additionalAmount
            );
        }
        $newInstallmentId = DB::table('policy_intallment')->insertGetId($insertArray);

        $dateTime = date('Y-m-d H:i:s');
//Change in Endorsement amount value
//Endorsement Log
        $logArray = array("policy_id" => $policyId,
            "kind" => 'New Endorsement:Amount ' . $amount,
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => $dateTime);

        DB::table('policy_log')->insert($logArray);

        return $newInstallmentId;
    }

    /**
     * To list endorsement details
     * @param integer $policyId
     * @return type
     */
    public function listEndorsementDetails($policyId) {

        $endorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'pe.policy_id', '=', 'p.id')
                        ->join('users as u', 'u.id', '=', 'pe.added_by')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), DB::raw("(case pe.endorsement_status when 3 then 'Rejected' when 2 then 'Approved' when 1 then 'Waiting for approval' end) AS statusString"), 'p.end_date as expiryDate', 'u.name as createdby')
                        ->where('pe.policy_id', '=', $policyId)
                        ->orderBy('pe.created_at')->get();

        $data = array('endorsementDetails' => $endorsementDetails, "title" => 'Endorsements', 'policyId' => $policyId);

        $returnHTML = view('Endorsement/endorsementList', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To create endorsement details
     * @param integer $policyId
     * @return type
     */
    public function createEndorsementDetails($policyId) {
        $typeArray = [1 => 'Addition', 3 => 'Deletion', 4 => 'Downgrade', 9 => 'Upgrade'];
        $data = array('typeArray' => $typeArray, 'policy_id' => $policyId);
        $returnHTML = view('Endorsement/createendorsement', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param integer $policyId
     * @param integer $endorsementId
     * @return type
     */
    public function editEndorsementDetails($policyId, $endorsementId) {
        $endorsementDetails = DB::table('policy_endorsement as pe')->where('id', $endorsementId)->select('pe.*')->first();
        $typeArray = [1 => 'Addition', 3 => 'Deletion', 4 => 'Downgrade', 9 => 'Upgrade'];
        $data = array('typeArray' => $typeArray, 'policy_id' => $policyId, 'endorsementData' => $endorsementDetails, 'endorsementId' => $endorsementId);
        $returnHTML = view('Endorsement/createendorsement', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @param integer $policyId
     * @param integer $endorsementId
     * @return type
     */
    public function updateEndorsementDetails(Request $request, $policyId, $endorsementId) {
        $endorsementDetails = DB::table('policy_endorsement as pe')->where('pe.id', $endorsementId)->select('pe.*')->first();
        $oldEndorsementAmount = $endorsementDetails->amount;
        $dateTime = date('Y-m-d H:i:s');
        $amount = 0;
        $vatAmount = 0;
        $additionalAmount = ($request->get('policy_endorsement_additional_amount', 0) != null) ? $request->get('policy_endorsement_additional_amount', 0) : 0;
        $premium = trim($request->get('policy_endorsement_premium') ?? '0');
        $actualAmount = str_replace(",", "", $premium);
        if ($actualAmount < 0) {
            $actualAmount = -1 * $actualAmount;
        }
        switch ($request->get('endorsement_type')) {
            case 1:case 9:
                $amount = $actualAmount;
                $totalAmount = floatval($additionalAmount) + floatval($amount);
                $vatAmount = ($totalAmount > 0) ? (1 * floatval(($totalAmount * $request->get('endorsement_tax')) / 100)) : 0;
                break;
            case 3:case 4:
                $amount = -1 * $actualAmount;
                $totalAmount = floatval($additionalAmount) + floatval($actualAmount);
                $vatAmount = ($totalAmount > 0) ? ((-1 * floatval(($actualAmount * $request->get('endorsement_tax')) / 100)) + floatval(($additionalAmount * $request->get('endorsement_tax')) / 100)) : 0;
                break;
        }

        $vatDeatil['vat'] = ($actualAmount > 0) ? $request->get('endorsement_tax') : 0;
        $vatDeatil['vat_amount'] = $vatAmount;
        $dueDate = $request->get('policy_endorsement_due_date');

//Prevent duplicate entry
        $isExistCheck = $this->checkEndduplicate($policyId, $request->get('policy_endorsement_date_issue'), $request->get('policy_endorsement_no'), $request->get('endorsement_type'), $endorsementId);
        if ($isExistCheck) {
            $updateArray = array("amount" => floatval($amount),
                'additional_amount' => $additionalAmount,
                "endorsement_number" => $request->get('policy_endorsement_no'),
                "endorsement_type" => $request->get('endorsement_type'),
                "start_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_date_start'))),
                "issue_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_date_issue'))),
                "due_date" => date('Y-m-d', strtotime($request->get('policy_endorsement_due_date'))),
                "vat_percentage" => $vatDeatil['vat'],
                "vat_amount" => floatval($vatDeatil['vat_amount']),
                "endorsement_count" => $request->get('policy_endorsement_count'),
                "updated_date" => $dateTime,
                "endorsement_status" => 1,
                "updated_by" => Auth::user()->id
            );

            DB::table('policy_endorsement')->where('id', $endorsementId)->update($updateArray);

            /*             * ************************** Delete entry from balance sheet against these endorsement *************************************** */
            DB::table('customer_balance_sheet')->where('endorsement_id', $endorsementId)->delete();

            /*             * ************************** Delete entry from balance sheet against these endorsement *************************************** */


//Endorsement Log
            $logArray = array("policy_id" => $policyId,
                "kind" => 'Endorsementdata was updated: ' . $request->get('policy_endorsement_no'),
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => $dateTime);
            DB::table('policy_log')->insert($logArray);
//Policy endorsement amount update
//update installment entry
            DB::table('policy_intallment')->where('endorsement_id', $endorsementId)->delete();

            $whereArray[] = ['start_date', '<=', date('Y-m-d', strtotime($request->get('policy_endorsement_date_start')))];
            $whereArray[] = ['due_date', '>=', date('Y-m-d', strtotime($request->get('policy_endorsement_date_start')))];
            $whereArray[] = ['installment_type', '=', 1];
            $whereArray[] = ['policy_id', '=', $policyId];

            $intallmentData = DB::table('policy_intallment')->select('id', 'end_date', 'due_date', 'amount', 'collect_by')->where($whereArray)->first();
            $installmentId = $this->insertInstallmentEntry($intallmentData, $request->get('policy_endorsement_date_start'), $amount, $policyId, $endorsementId, $vatDeatil, $dueDate, $additionalAmount);
//Calculate commission
            if ($actualAmount >= 0) {
                $this->calculateEndorsementCommission($policyId, $installmentId, $amount);
            }
            return back()->with(['success' => 'Successfully update endorsement details!!!!', 'overviewtabselected' => 'crm']);
        } else {
            return back()->with(['warning' => 'Duplicate entry is found . Please cross check the data which you have entered !!!!', 'overviewtabselected' => 'crm']);
        }
    }

    /**
     * To delete endorsement amount
     * @param integer $policyId
     * @param integer $endorsementId
     * @return type
     */
    public function deleteEndorsement($policyId, $endorsementId) {
        $endorsementObj = DB::table('policy_endorsement')->select('*')->where('id', $endorsementId)->first();
        $amount = floatval($endorsementObj->amount);
        $endorsementNumber = $endorsementObj->endorsement_number;
        $dateTime = date('Y-m-d H:i:s');
        DB::table('policy_endorsement')->where('id', $endorsementId)->delete();

//Endorsement Log
        $logArray = array("policy_id" => $policyId,
            "kind" => 'Endorsementdata was deleted: ' . $endorsementNumber,
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => $dateTime);
        DB::table('policy_log')->insert($logArray);

//Policy endorsement amount update
        $policyObj = policy::find($policyId);
        $currentValue = $policyObj->endorsement_amount;
        $policyObj->endorsement_amount = floatval($currentValue) + floatval(-1 * $amount);
        $policyObj->updated_at = $dateTime;
        $policyObj->save();

//Remove installment data        

        Session::flash('success', 'Successfully deleted endorsement!!!!');
        return response()->json(array('success' => true));
    }

    /**
     * To calculate endorsement commission
     * @param type $policyId
     * @param type $endorsementId
     */
    private function calculateEndorsementCommission($policyId, $installmentId, $amount) {

        $policyCommissionDetails = DB::table('policy_commission')->select('*')->where('policy_id', '=', $policyId)->groupBy('sales_person_id')->orderBy('distributor_type', 'ASC')->get();
        $insertArray = [];
        $datetime = date('Y-m-d H:i:s');
        $diamondCommission = 0;
        $actualAmount = abs($amount);
        if (count($policyCommissionDetails) > 0) {

            foreach ($policyCommissionDetails as $commissionDetails) {
                if ($commissionDetails->commission_type == 0) {
                    $percentage = floatval($commissionDetails->percentage);
                    $commissionAmount = 0;
                    if ($actualAmount > 0) {
                        $commissionAmount = ($commissionDetails->distributor_type == 'diamond') ? floatval(($amount * $percentage) / 100) : floatval(($diamondCommission * $percentage) / 100);
                    }

                    if ($commissionDetails->distributor_type == 'diamond') {
                        $diamondCommission = $commissionAmount;
                    }

                    $insertArray[] = array("policy_id" => $policyId,
                        "distributor_type" => $commissionDetails->distributor_type,
                        "commission_type" => $commissionDetails->commission_type,
                        "percentage" => $percentage,
                        "amount" => $commissionAmount,
                        "added_date" => $datetime,
                        "sales_person_id" => $commissionDetails->sales_person_id,
                        "installment_id" => $installmentId
                    );
                }
            }

            if (count($insertArray) > 0) {
                DB::table('policy_commission')->insert($insertArray);
                $logArray[] = array("policy_id" => $policyId,
                    "kind" => 'New commission for endorsement is added',
                    "edited_by" => Auth::user()->id,
                    "oldvalue" => '',
                    "edited_at" => $datetime);

                DB::table('policy_log')->insert($logArray);
            }
        }
    }

    /**
     * To display all endorsement
     * @return type
     */
    public function viewAllEndorsementRequest() {

        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                        ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'u.name as userName', 's.title as statusString', 'p.policy_number')
                        ->where('ecr.status', '!=', 3)
                        ->where('ecr.delete_status', "=", 0)
                        ->orderBy('ecr.updated_at')->get();

        $data = array('endorsementDetails' => $endorsementRequest, "title" => 'Endorsement request');
        return view('Endorsement/endorsementrequestList', $data);
    }

    /**
     * 
     * @param integer $policyId
     * @return type
     */
    public function newEndorsementRequest() {

        $typeArray = config("endorsement_crm_typedetails");
        unset($typeArray[20]);
        $allCustomer = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')->where('p.policy_status', '2')->orderBy('c.name')->groupBy('c.id')->pluck('c.name', 'c.id')->toArray();
        $allPolicies = DB::table('policies')->where('policy_status', 2)->pluck('policy_number', 'id')->toArray();
        $data = array('typeArray' => $typeArray, 'allPolicies' => $allPolicies, 'customers' => $allCustomer);
        $returnHTML = view('Endorsement/createendorsementrequest', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save endorsement request
     * @param Request $request
     * @return type
     */
    public function saveEndorsementRequest(Request $request) {
        try {
            $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));
//Find account handler
            $accountHandler = DB::table('policies as p')
                            ->join('customers as c', "c.id", "=", "p.customer_id")
                            ->select("c.customer_management_user", 'c.id', 'c.name', 'c.policy_admin')
                            ->where('p.id', $request->get('request_policy'))->first();

            if ($accountHandler->customer_management_user > 0) {
                $userObj = DB::table('users')->select('email', 'id', 'name')->where('id', $accountHandler->customer_management_user)->orderBy('id')->first();
            } else {
                $userObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id')->first();
            }
            $policyadminsupervisor = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id', 'desc')->first();

            $processBy = !empty($accountHandler->policy_admin) ? $accountHandler->policy_admin : ((isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) ? $policyadminsupervisor->id : null);

            $processByDetails = [];
            $assignto = $userObj->id;
            if (in_array($request->get('request_type'), [11, 12, 22])) {
                $approvalOfficer = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_APPROVAL_OFFICER%")->orderBy('id')->first();

                if ($approvalOfficer) {

                    $processBy = (isset($approvalOfficer) && !empty($approvalOfficer->id)) ? $approvalOfficer->id : $processBy;

                    $processByDetails['email'] = $approvalOfficer->email;
                    $processByDetails['name'] = $approvalOfficer->name;
                    $userObj = $approvalOfficer;
                }
            }

            $insertArray = array('policy_id' => $request->get('request_policy'), 'description' => $request->get('request_comment'), 'type' => $request->get('request_type'), 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id, 'request_id' => $requestId, 'processed_by' => $processBy);
            if (in_array($request->get('request_type'), [11, 12, 22])) {
                $insertArray['assign_to'] = $assignto;
            } elseif ($accountHandler->customer_management_user > 0) {
                $insertArray['assign_to'] = $accountHandler->customer_management_user;
            } else {
                $insertArray['assign_to'] = Auth::user()->id;
            }

            if ($request->has('service_provider') && $request->get('request_type') == 12) {
                $insertArray['service_provider_name'] = trim($request->get('service_provider'));
            }
            if ($request->has('service_provided') && $request->get('request_type') == 12) {
                $insertArray['provided_service'] = trim($request->get('service_provided'));
            }

            if ($request->has('expected_premium')) {
                $insertArray['expected_premium'] = trim($request->get('expected_premium'));
            }


            if ($request->has('id_number') && $request->get('request_type') == 12) {
                $insertArray['national_id'] = trim($request->get('id_number'));
            }
            if ($request->has('mobile_number') && $request->get('request_type') == 12) {
                $insertArray['contact_number'] = trim($request->get('mobile_number'));
            }

            $insertId = DB::table('crm_endorsement')->insertGetId($insertArray);
            if ($insertId > 0 && $userObj) {
                /*                 * ********************************************************************* EMAIL SENDING AREA    ********************************************************************************************************************* */


                $customerId = $accountHandler->id;
                $url = route('overviewcustomerendorsementrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $insertId]);
                $customerUrl = route('customeroverview', ['customerId' => $customerId]);

                $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $userObj->name, 'customerurl' => $customerUrl, 'customername' => $accountHandler->name);

                $maidetails['to'] = $userObj->email;
                $maidetails['name'] = $userObj->name;
                $maidetails['subject'] = "Endorsement request no: " . $requestId . " was assigned";
                $maidetails['cc_data'] = [Auth::user()->email];
                if (isset($policyadminsupervisor) && isset($policyadminsupervisor->email)) {
                    $maidetails['cc_data'][] = $policyadminsupervisor->email;
                }
                $maidetails['template'] = 'emails.assignendorsementrequestnotification';
                $maidetails['data'] = $data;

                $job = (new SendEmailJob($maidetails))
                        ->delay(Carbon::now()->addMinutes(1));

                dispatch($job);

//SEND EMAIL TO PROCESSOR IF THE CONDITION IS SATISFIED
//            if ($processBy != null) {
//                $data = array('name' => $processByDetails['name'], 'link' => $url, 'Request_no' => $requestId, 'username' => $processByDetails['name'], 'customerurl' => $customerUrl, 'customername' => $accountHandler->name);
//                $processmaildetails['to'] = $processByDetails['email'];
//                $processmaildetails['name'] = $processByDetails['name'];
//                $processmaildetails['subject'] = "Endorsement Request no: " . $requestId . " has been assigned to you as the processor";
//                $processmaildetails['data'] = $data;
//                $processmaildetails['template'] = "emails.assignprocessorendorsementrequestnotification";
//
//                $job = (new SendEmailJob($processmaildetails))
//                        ->delay(Carbon::now()->addMinutes(1));
//
//                dispatch($job);
//            }
            }

            if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
                return redirect()->route('overviewcustomerendorsementrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $insertId])->with('success', 'Successfully created endorsement request!!!!');
            } else {
                return redirect()->route('overviewendorsementcrmrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $insertId])->with('success', 'Successfully created endorsement request!!!!');
            }
        } catch (\Exception $e) {
            \Log::error(
                    'Endorsement request creation error from the employee side' .
                    ': ' . $e->getMessage() .
                    ' line ' . $e->getLine()
            );

            return back()->with(['error' => 'Some error occurer !!!!']);
        }
    }

    /**
     * To delete endorsement request
     * @param integer $requestId
     * @return type
     */
    public function deleteEndorsementRequest(Request $request, $requestId) {

        $endRequest = DB:: table('crm_endorsement')->where('id', $requestId)->select('policy_id', 'request_id', 'type')->first();
        $typeArray = config("endorsement_crm_typedetails");
        $policyId = $endRequest->policy_id;
        $endorsementRequest = $endRequest->request_id;
        $datetime = date("Y-m-d H:i");
        $updateArray = array('delete_status' => 1, "updated_at" => $datetime);
        if ($request->has('reason')) {
            $updateArray['delete_reason'] = $request->get('reason');
        }

        DB::table('crm_endorsement')->where('id', $requestId)->update($updateArray);
        $endorsementType = $typeArray[$endRequest->type];
        $logArray = array("policy_id" => $policyId,
            "kind" => 'Endorsement request for ' . $endorsementType . ' has been deleted: ' . $endorsementRequest,
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => $datetime);
        DB::table('policy_log')->insert($logArray);

        Session::flash('success', 'Successfully deleted endorsement request!!!!');
        return response()->json(array('status' => true));
    }

    /**
     * To save endorsement request
     * @param Request $request
     * @return type
     */
    public function endorsementIssue(Request $request) {
        $dateObj = date("Y-m-d H:i");
        $updateArray = array("endorsement_status" => 2, "updated_date" => $dateObj, 'approved_date' => $dateObj, 'approved_by' => Auth::user()->id, 'updated_by' => Auth::user()->id);
        $endorsementCrmDetails = DB::table('policy_endorsement as pe')
                        ->join('crm_endorsement as en', 'en.id', '=', 'pe.endorsement_crm_id')->select('pe.endorsement_crm_id', 'en.type')->where('pe.id', $request->get('endorsement_id'))->first();

        DB::table('policy_endorsement')->where('id', $request->get('endorsement_id'))->update($updateArray);

        if ($endorsementCrmDetails && count(get_object_vars($endorsementCrmDetails)) > 0) {
            DB::table('crm_endorsement')->where('id', $endorsementCrmDetails->endorsement_crm_id)->update(array('status' => 10, 'updated_at' => $dateObj, 'closed_date' => date('Y-m-d')));
            $crmlogArray = array('crm_id' => $endorsementCrmDetails->endorsement_crm_id, 'kind' => 'Crm request status was changed to Close', 'old_value' => 'Completed – awaiting finance approval', 'updated_by' => Auth::user()->id, 'updated_at' => $dateObj);
            DB::table('endorsement_crm_log')->insert($crmlogArray);
            if ($endorsementCrmDetails->type == 20) {
                $this->changerelatedrequeststatus($endorsementCrmDetails->endorsement_crm_id, true);
            }
        }

//Endorsement Log
        $logArray = array("policy_id" => $request->get('endorsement_policy_id'),
            "kind" => 'Endorsement was issued: ' . $request->get('endorsement_number'),
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => $dateObj);
        DB::table('policy_log')->insert($logArray);

        /*         * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  ********************************************************************************** */
        try {
            DB::beginTransaction();
            $balancesheet = new Balancesheet();
            $balancesheet->endorsementDataUpdate($request->get('endorsement_id'));
            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            \Log::error('Balancesheet update error after endorsement issue: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
        }
        /*         * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  *********************************************************************************** */


        return back()->with(['success' => 'Successfully issued endorsement!']);
    }

    /**
     * 
     * @param type $request
     * @param type $policyId
     * @param type $customerId
     * @param type $endorsementId
     */
    private function endorsementInvoiceUpload($request, $endorsementNo, $policyId, $customerId, $endorsementId, $endcrmId, $etype = 'add') {
        if ($etype == 'add') {
            $files = $request->file('invoice_file');
        } else {
            $files = $request->file('invoice_file_delete');
        }

        $insertArray = [];
        $type = 11;
        $comment = "Endorsement invoice for " . $endorsementNo;
        $filename = [];
        $datetime = date('Y-m-d H:i');
        $destinationPath = 'uploads/' . $customerId . "/document/" . $policyId . "/";

        foreach ($files as $uploadedfile) {

            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "type" => $type,
                "comment" => $comment,
                "endorsement_id" => $endorsementId,
                "upload_by" => Auth::user()->id,
                "upload_at" => $datetime,
                "policy_id" => $policyId
            );
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
//insert log entry
            $logarray = array("crm_id" => $endcrmId,
                "kind" => "Endorsement invoice for " . $endorsementNo . " are uploaded: " . implode(',', $filename),
                "old_value" => '',
                "updated_by" => Auth::user()->id,
                "updated_at" => $datetime);

            DB::table('endorsement_crm_log')->insert($logarray);
        }
    }

    /**
     * 
     * @param type $endorsementId
     * @return type
     */
    public function overviewEndorsement($endorsementId) {
        $endorsementDetails = DB::table('policy_endorsement as pe')
                ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('insurer_details as ind', 'ind.id', '=', 'p.insurer_id')
                ->leftJoin('users  as au', 'au.id', '=', 'pe.approved_by')
                ->leftJoin('users  as ru', 'ru.id', '=', 'pe.updated_by')
                ->select('pe.*', 'c.name as customerName', 'c.id as customerId', 'ind.insurer_name', 'p.policy_number', 'p.customer_id', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), DB::raw("(case pe.endorsement_status when 2 then 'Approved' when 3 then 'Rejected' when 1 then 'Waiting for approval' end) AS statusString"), 'p.end_date as expiry_date', 'au.name as approvedBy', 'ru.name as rejectBy')
                ->where('pe.id', '=', $endorsementId)
                ->first();

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

            if ($endorsementDetails && !in_array($endorsementDetails->customerId, $subcompanyData)) {
                abort(403, 'Unauthorized access');
            }
        }


// dd($endorsementDetails);     

        $documentDetails = DB::table('dp_customer_document as doc')
                        ->leftJoin('users as u', 'u.id', '=', 'doc.upload_by')
                        ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'doc.type')
                        ->select('doc.*', 'u.name as uploadedBy', 'dt.title as docType', 'doc.id as docId')
                        ->where("doc.endorsement_id", $endorsementId)->orderBy('doc.id', 'desc')->get();
        $documentType = DB::table('dp_document_type')->distinct()->where('status', 1)->orderBy('id')->pluck('title', 'id')->toArray();
        $statusArray = [1 => 'Waiting for approve', 'Approved', 'Rejected'];
        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardEndorsementList'), 'title' => 'Endorsement');

        $data = array('overviewData' => $endorsementDetails, 'policyId' => $endorsementDetails->policy_id, 'overviewTab' => 'overview', 'documentType' => $documentType, 'statusArray' => $statusArray, 'documentDetails' => $documentDetails, 'breadcrumb' => $breadcrumbDetails);

        return view('Endorsement/overviewEndorsement', $data);
    }

    /**
     * To upload crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    public function uploadInvoice(Request $request, $endorsementId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $customerId = $request->get('customer_id');
        $policyId = $request->get('policy_id');
        $filename = [];
        $datetime = date('Y-m-d H:i');

        $endorsementNumber = DB::table('policy_endorsement')->where('id', $endorsementId)->select('endorsement_number')->first();

        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/document/" . $policyId . "/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
//$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "type" => $type,
                "comment" => $comment,
                "upload_by" => Auth::user()->id,
                "upload_at" => $datetime,
                "endorsement_id" => $endorsementId,
                "policy_id" => $policyId
            );
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
//insert log entry
            $logarray = array(
                "kind" => "Following invoice for endorsement(" . $endorsementNumber->endorsement_number . ") are uploaded: " . implode(',', $filename),
                "oldvalue" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => $datetime);

            DB::table('policy_log')->insert($logarray);

//Session::put('requestoverviewtabselected', 'document');
        }
        return back()->with(['success' => 'Successfully upload documents!', 'overviewtabselected' => 'document']);
    }

    /**
     * 
     * @param Request $request
     * @param type $endorsementId
     * @return type
     */
    public function updateEndorsementStatus(Request $request, $endorsementId) {


        $statusArray[1] = "Waiting for approval";
        $statusArray[2] = "Approved";
        $statusArray[3] = "Reject";
        $endorsementData = DB::table('policy_endorsement')->where('id', $endorsementId)->select('endorsement_status', 'endorsement_number', 'endorsement_crm_id')->first();
        $oldStatus = $endorsementData->endorsement_status;
        $endorsementNumber = $endorsementData->endorsement_number;
        $updateArray = array("endorsement_status" => $request->get('request_status'),
            "updated_date" => date('Y-m-d H:i:s'),
            "updated_by" => Auth::user()->id
        );
        if ($request->get('request_status') == 2) {
            $updateArray['approved_date'] = date('Y-m-d');
            $updateArray['approved_by'] = Auth::user()->id;
            /*             * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  ********************************************************************************** */
            $balancesheet = new Balancesheet();
            $balancesheet->endorsementDataUpdate($endorsementId);
            if ($endorsementData->endorsement_crm_id != '') {
                DB::table('crm_endorsement')->where('id', $endorsementData->endorsement_crm_id)->update(array('closed_date' => date('Y-m-d')));
            }


            /*             * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  *********************************************************************************** */
        } else {
            $updateArray['approved_date'] = null;
        }

        DB::table('policy_endorsement')->where('id', $endorsementId)->update($updateArray);
        $dateTime = date('Y-m-d H:i:s');
//Endorsement Log
        $logArray = array("policy_id" => $request->get("endorsementPolicyId"),
            "kind" => 'Endorsement(' . $endorsementNumber . ') status was changed to : ' . $statusArray[$request->get('request_status')],
            "edited_by" => Auth::user()->id,
            "oldvalue" => $statusArray[$oldStatus],
            "edited_at" => $dateTime);
        DB::table('policy_log')->insert($logArray);

        return back()->with(['success' => 'Successfully update endorsement status!!!!', 'overviewtabselected' => 'crm']);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function rejectEndorsement(Request $request) {

        $endorsementId = $request->get("reject_endorsement_id");
        $policyId = $request->get("reject_endorsement_policy_id");
        $endorsementData = DB::table('policy_endorsement')->where('id', $endorsementId)->select('endorsement_status', 'endorsement_number', 'added_by', 'id')->first();
        $policyData = DB::table('policies')->where('id', $policyId)->select('id', 'policy_number')->first();
        $endorsementNumber = $endorsementData->endorsement_number;
        $dateTime = date('Y-m-d H:i:s');
        $updateArray = array("endorsement_status" => 3,
            "updated_date" => $dateTime,
            "reject_reason" => $request->get("reject_reason"),
            "updated_by" => Auth::user()->id
        );
        DB::table('policy_endorsement')->where('id', $endorsementId)->update($updateArray);

//Endorsement Log
        $logArray = array("policy_id" => $policyId,
            "kind" => 'Endorsement(' . $endorsementNumber . ') status was changed to :Reject ',
            "edited_by" => Auth::user()->id,
            "oldvalue" => 'Waiting for approval',
            "edited_at" => $dateTime);
        DB::table('policy_log')->insert($logArray);

//Send mail to endorsement created person  
        $users = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('id', $endorsementData->added_by)->orderBy('id')->first();
        $endorsementUrl = route('overviewendorsement', ['endId' => $endorsementId]);
        $policyUrl = route('policyoverview', ['policyId' => $policyId]);
        $data = array('name' => $users->name, 'link' => $endorsementUrl, 'Request_no' => $endorsementNumber, 'username' => $users->name, 'policyUrl' => $policyUrl, 'policyNumber' => $policyData->policy_number, 'reason' => $request->get("reject_reason"));
        $templatename = 'emails.rejectedendorsementnotification';
        $maidetails['to'] = $users->email;
        $maidetails['name'] = $users->name;
        $maidetails['subject'] = "Endorsement number: " . $endorsementNumber . " was rejected by finance department";
        $this->send_email($maidetails, $data, $templatename);

        return back()->with(['success' => 'Successfully rejected endorsement !!!!']);
    }

    /**
     * To assign/processed by selected endorsement request to particular user
     * @param Request $request
     * @param type $requestId
     */
    public function assignEndorsementRequest(Request $request, $crmId) {
//$crmrequestObj = App\EndorsementCrm::find($crmId);
        $crmrequestObj = EndorsementCrm::query()
                ->with([
                    'policy' => function ($q) {
                        $q->select('id', 'policy_number', 'customer_id', 'product_id');
                    },
                    'assignee' => function ($q) {
                        $q->select('id', 'name', 'email');
                    },
                    'processor' => function ($q) {
                        $q->select('id', 'name', 'email');
                    },
                    'creater' => function ($q) {
                        $q->select('id', 'name', 'email');
                    },
                ])
                ->where('id', $crmId)
                ->first();

        $oldAssignValue = '';
        $requestNo = $crmrequestObj->request_id;
        $policyObj = $crmrequestObj->policy;

        $newAssignObj = App\User::find($request->get('operation_team'));
        $logmsg = '';
//        if($request->get('action_name') == 1) {
//          //assign
//            
//          if ($crmrequestObj->assign_to != null) {
//                $oldAssignObj = App\User::find($crmrequestObj->assign_to);
//                $oldAssignValue = $oldAssignObj->name;
//                //processed by 
//            } 
//            $crmrequestObj->assign_to = $request->get('operation_team');
//            $logmsg = 'The endorsement CRM request assigned to the account handler, ' . $newAssignObj->name;
//        } else {
//process by 

        if ($crmrequestObj->processed_by != null) {
            $oldAssignObj = $crmrequestObj->processor;
            $oldAssignValue = $oldAssignObj->name;
//processed by 
        }
        $crmrequestObj->processed_by = $request->get('operation_team');
        $logmsg = 'The endorsement CRM request has been  assigned to ' . $newAssignObj->name . " for processing";
// }





        $changeddate = date('Y-m-d H:i');

        $crmrequestObj->updated_at = $changeddate;
        $crmrequestObj->save();
        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $policyObj->customer_id)->first();
        $customerUrl = route('customeroverview', ['customerId' => $policyObj->customer_id]);

        $this->customerId = $policyObj->customer_id;
        $this->customername = $selectedCustomerDetails->name;
        $this->policyId = $policyObj->id;
        $this->policynumber = $policyObj->policy_number;
        $this->endorsementcrmId = $crmrequestObj->id;
        $this->endorsementnum = $crmrequestObj->request_id;
        if ($crmrequestObj->type == 17) {
            $this->autosetcustomermanagementusers($request->get('operation_team'));
        }

//log entry
        $logArray = array();

        $logArray[] = array('crm_id' => $crmId, 'kind' => $logmsg, 'old_value' => $oldAssignValue, 'updated_by' => Auth::user()->id, 'updated_at' => $changeddate);
        if (count($logArray) > 0) {
            DB::table('endorsement_crm_log')->insert($logArray);
        }

//MAIL send to assigned user

        $url = route('overviewendorsementcrmrequest', ['policyId' => $policyObj->id, 'requestId' => $crmId]);

        $data = array('name' => $newAssignObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $newAssignObj->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

        $templatename = 'emails.assignprocessorendorsementrequestnotification';
        $maidetails['to'] = $newAssignObj->email;
        $maidetails['name'] = $newAssignObj->name;
        $maidetails['subject'] = "Endorsement Request no: " . $requestNo . " has been assigned to you as the processor";
        $this->send_email($maidetails, $data, $templatename);

        return back()->with(['success' => 'Successfully select the processor of the endorsement request !!!!']);
    }

    /**
     * To assign selected endorsement request to particular user
     * @param Request $request
     * @param type $requestId
     */
    public function assignSalesRequest(Request $request, $crmId) {
        $crmrequestObj = App\crmMain::find($crmId);
        $requestNo = $crmrequestObj->crm_request_id;
        $oldAssignValue = '';
        if ($crmrequestObj->assigned_to != null) {
            $oldAssignObj = App\User::find($crmrequestObj->assigned_to);
            $oldAssignValue = $oldAssignObj->name;
        }
        $changeddate = date('Y-m-d H:i');
        $crmrequestObj->assigned_to = $request->get('technical_team');
        $crmrequestObj->updated_date = $changeddate;
        $customerId = $crmrequestObj->customer_id;
        $crmrequestObj->save();
//log entry
        $logArray = array();
        $newAssignObj = App\User::find($request->get('technical_team'));
        $logArray[] = array('crm_id' => $crmId, 'title' => 'Request assigned to ' . $newAssignObj->name, 'old_value' => $oldAssignValue, 'edited_by' => Auth::user()->id, 'edited_at' => $changeddate);
        if (count($logArray) > 0) {
            DB::table('crm_log')->insert($logArray);
        }
//MAIL send to assigned user
        $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('id', $request->get('technical_team'))->first();

        $url = route('crmrequestOverview', ['requestId' => $crmId]);
        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $customerId)->first();
        $customerUrl = route('customeroverview', ['customerId' => $customerId]);

        $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $users->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

        $templatename = 'emails.assignnotification';
        $maidetails['to'] = $users->email;
        $maidetails['name'] = $users->name;
        $maidetails['subject'] = "CRM Request no: " . $requestNo . " was assigned";
        $this->send_email($maidetails, $data, $templatename);

        return back()->with(['success' => 'Successfully assigned endorsement request !!!!']);
    }

    /**
     * 
     * @param type $users
     * @param type $crmId
     * @param type $message
     */
    private function sendMail($users, $overviewData, $message) {

//CRM DETAILS  

        $link = action('Policy\PolicyController@endorsementCrmRequestOverview', ['policyId' => $overviewData->policy_id, 'requestId' => $overviewData->id]);
        Mail::send('emails.incompleteendorsementtemplate', ['overviewdata' => $overviewData, 'link' => $link], function ($m) use ($users, $message) {
            $m->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            $m->to($users->email)->subject($message);
        });
    }

    /**
     * To send email
     * @param string $to
     * @param string $data
     */
    private function send_email($maildetails, $data, $template = null) {
//New quote request is raised
        $maildetails['template'] = $template;
        $maildetails['data'] = $data;

        $job = (new SendEmailJob($maildetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }

    /**
     * 
     * @param integer $policyId
     * @return type
     */
    public function addEndorsementRequest() {
        $typeArray = config("endorsement_crm_typedetails");
        unset($typeArray[20]);
        unset($typeArray[17]);
        $allCustomer = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')->whereIn('p.policy_status', [1, 2])->orderBy('c.name')->groupBy('c.id')->pluck('c.name', 'c.id')->toArray();
        $allPolicies = DB::table('policies')->where('policy_status', [1, 2])->pluck('policy_number', 'id')->toArray();
        $data = array('typeArray' => $typeArray, 'allPolicies' => $allPolicies, 'customers' => $allCustomer);

        return view('Endorsement/newendorsementrequest', $data)->render();
    }

    public function endorsementList($status = '') {


        $query = DB::table('policy_endorsement as pe')
                ->leftJoin('crm_endorsement as ecr', 'pe.endorsement_crm_id', '=', 'ecr.id')
                ->join('policies as p', 'pe.policy_id', '=', 'p.id')
                ->leftJoin('users as u', 'u.id', '=', 'pe.added_by')
                ->leftJoin('users as du', 'du.id', '=', 'ecr.assign_to')
                ->where('ecr.delete_status', "=", 0)
                ->select('pe.*', 'u.name as createdUser', 'du.name as assignedUser', DB::raw("(case ecr.status when 3 then 'Closed' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client'  else 'Open'   end) AS statusString"), 'p.policy_number', DB::raw("(case pe.endorsement_status when 2 then 'Approved' when 3 then 'Rejected' when 1 then 'Waiting for approval' end) AS endstatusString"), DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"));

        if ($status != '') {
            if ($status == 0) {
                $query->where('pe.endorsement_status', 1);
                $title = 'Awaiting Approval';
            } else if ($status == 1) {

                $query->where('pe.endorsement_status', 3);
                $title = 'Rejected endorsements';
            } else {
                $query->where('pe.endorsement_status', 2);
                $title = 'Approved endorsements';
            }
        } else {

            $query->where('pe.endorsement_status', 2);
        }

        if (in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles)) {
            
        } else if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {

            $query->whereRaw(
                    "(ecr.created_by = ? 
      OR ecr.assign_to = ? 
      OR pe.added_by = ? 
      OR u.roles LIKE ?)",
                    [
                        Auth::user()->id,
                        Auth::user()->id,
                        Auth::user()->id,
                        '%ROLE_ENDORSEMENT_OFFICERS%'
                    ]
            );
        } else {
            $query->whereRaw("(ecr.created_by=" . Auth::user()->id . "   OR ecr.assign_to =" . Auth::user()->id . " OR pe.added_by =" . Auth::user()->id . ")");
        }

        $endorsementDetails = $query->orderBy('pe.updated_date', 'desc')->get();

        return view('Endorsement/rejectedendorsementList', array('endorsementDetails' => $endorsementDetails, "title" => $title))->render();
    }

    public function saveMultipleEndorsementDetails(Request $request, $policyId) {

        $crmIds = $request->get('endorsement_crm_id', null);
        $premiumArray = $request->get('policy_endorsement_premium');
// 

        $taxArray = $request->get('endorsement_tax');
        $endorsementNoArray = $request->get('policy_endorsement_no');
        $endorsementTypeArray = $request->get('endorsement_type');
        $endorsementdateStartArray = $request->get('policy_endorsement_date_start');
        $endorsementDateissueArray = $request->get('policy_endorsement_date_issue');
        $endorsementDuedateArray = $request->get('policy_endorsement_due_date');
        $endorsementCountArray = $request->get('policy_endorsement_count');
        $additionalAmount = ($request->get('policy_endorsement_additional_amount', 0) != null) ? $request->get('policy_endorsement_additional_amount', 0) : 0;
        $createdAt = date('Y-m-d H:i:s');
        $duplicateArray = [];
        foreach ($crmIds as $key => $crmId) {

            $amount = 0;
            $vatAmount = 0;
            $totalAmount = 0;

            $premium = trim($premiumArray[$key] ?? '0');
            $actualAmount = str_replace(",", "", $premium);
            if ($actualAmount < 0) {
                $actualAmount = -1 * $actualAmount;
            }
            switch ($endorsementTypeArray[$key]) {
                case 1:case 9:
                    $amount = $actualAmount;
                    $totalAmount = floatval($additionalAmount) + floatval($amount);
                    $vatAmount = ($totalAmount > 0) ? (1 * floatval(($totalAmount * $taxArray[$key]) / 100)) : 0;
                    break;
                case 3:case 4:
                    $amount = -1 * $actualAmount;
                    $totalAmount = floatval($actualAmount);
                    $vatAmount = ($totalAmount > 0) ? ((-1 * floatval(($actualAmount * $taxArray[$key]) / 100)) ) : 0;
                    break;
            }


            $isExistCheck = $this->checkEndduplicate($policyId, $endorsementDateissueArray[$key], $endorsementNoArray[$key], $endorsementTypeArray[$key]);
            if ($isExistCheck) {

                $vatDeatil['vat'] = ($totalAmount > 0) ? $taxArray[$key] : 0;
                $vatDeatil['vat_amount'] = $vatAmount;
                $insertArray = array("amount" => floatval($amount),
                    'additional_amount' => $additionalAmount,
                    "endorsement_number" => $endorsementNoArray[$key],
                    "endorsement_type" => $endorsementTypeArray[$key],
                    "start_date" => date('Y-m-d', strtotime($endorsementdateStartArray[$key])),
                    "issue_date" => date('Y-m-d', strtotime($endorsementDateissueArray[$key])),
                    "due_date" => date('Y-m-d', strtotime($endorsementDuedateArray[$key])),
                    "added_by" => Auth::user()->id,
                    "created_at" => $createdAt,
                    "policy_id" => $policyId,
                    "vat_percentage" => $vatDeatil['vat'],
                    "vat_amount" => $vatDeatil['vat_amount'],
                    "endorsement_count" => $endorsementCountArray[$key],
                    "endorsement_status" => 1,
                    "endorsement_crm_id" => $crmId
                );
                $insertId = DB::table('policy_endorsement')->insertGetId($insertArray);
                $dueDate = $endorsementDuedateArray[$key];

//installment insert area
//find installment interval

                $whereArray[] = ['start_date', '<=', date('Y-m-d', strtotime($endorsementdateStartArray[$key]))];
                $whereArray[] = ['due_date', '>=', date('Y-m-d', strtotime($endorsementdateStartArray[$key]))];
                $whereArray[] = ['installment_type', '=', 1];
                $whereArray[] = ['policy_id', '=', $policyId];
                $intallmentData = DB::table('policy_intallment')->select('id', 'end_date', 'due_date', 'amount', 'collect_by')->where($whereArray)->first();
                $installmentId = $this->insertInstallmentEntry($intallmentData, $endorsementdateStartArray[$key], $amount, $policyId, $insertId, $vatDeatil, $dueDate, $additionalAmount);
//Calculate commission
                if ($actualAmount >= 0) {
                    $this->calculateEndorsementCommission($policyId, $installmentId, $amount);
                }
//Update the status of crm request

                $crmrequestObj = App\EndorsementCrm::find($crmId);
                if ($crmrequestObj) {
                    $oldStatus = $crmrequestObj->status;
                    $crmrequestObj->status = 6;
                    $crmrequestObj->updated_at = date('Y-m-d H:i:s');
                    $crmrequestObj->endorsement_id = $insertId;
                    $crmrequestObj->save();
                    $statusArray = config("endorsement_crm_statusdetails");

                    if ($oldStatus != 6) {
                        $logArray = array('crm_id' => $crmId, 'kind' => 'Crm request status was changed to ' . $statusArray[6] . ' and endorsement details are added', 'old_value' => $statusArray[$oldStatus], 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
                        DB::table('endorsement_crm_log')->insert($logArray);
                    }
//Change the related request status to 'Complete – Waiting for Finance Approval' only if the request type is 'Monthly Invoice'
                    if ($crmrequestObj->type == 20) {

                        $this->changerelatedrequeststatus($crmId, false, $insertId);
                    }
                }
//Notification adding area
                $policydetails = DB::table('policies')->select('policy_number', 'customer_id')->where('id', $policyId)->first();
                $notificationArray['message'] = 'New endorsement was added against Policy:' . $policydetails->policy_number;
                $notificationArray['created_date'] = date('Y-m-d');
                $notificationArray['department'] = 'OPERATION';
                $notificationArray['message_type'] = 'endorsement';
                DB::table('notification_details')->insert($notificationArray);

//UPLOAD INVOICE DATA UNDER POLICY
                if ($request->hasFile('invoice_file') && $endorsementTypeArray[$key] == 1) {

                    $this->endorsementInvoiceUpload($request, $endorsementNoArray[$key], $policyId, $policydetails->customer_id, $insertId, $crmId, 'add');
                } else if ($request->hasFile('invoice_file_delete') && $endorsementTypeArray[$key] == 3) {
                    $this->endorsementInvoiceUpload($request, $endorsementNoArray[$key], $policyId, $policydetails->customer_id, $insertId, $crmId, 'delete');
                }

//SEND MAIL TO OPERATION 
                $overviewData = DB::table('crm_endorsement as ecr')
                                ->select('ecr.request_id', 'ecr.id', 'ecr.policy_id')
                                ->where('ecr.id', '=', $crmId)->first();
                $users = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_HEAD%")->orderBy('name')->first();

//$this->sendMail($users, $overviewData ,'Verify insly entered flag of endorsement request:'.$overviewData->request_id);


                $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id')->first();
                $url = route('overviewendorsement', ['endId' => $insertId]);
                $data = array('name' => 'Finance', 'link' => $url, 'endorsement_no' => $endorsementNoArray[$key], 'username' => $financeuser->name, 'status' => 'Posted');
                $templatename = 'emails.endorsementpostnotification';
                $maidetails['to'] = 'finance@dbroker.com.sa';
                $maidetails['name'] = 'Finance';
                $maidetails['cc_data'][] = $financeuser->email;

                $maidetails['subject'] = "Endorsement " . $endorsementNoArray[$key] . " detail was posted to finance department";
                $this->send_email($maidetails, $data, $templatename);
            } else {
                $duplicateArray[] = $endorsementNoArray[$key];
            }
        }


        if (count($duplicateArray) > 0) {
            Session::flash('info', 'Following endorsement entry has prevented due to duplicate entry: ' . implode(", ", $duplicateArray) . ' !!!!');
        } else {
            Session::flash('success', 'Successfully added endorsement!!!!');
        }


        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * 
     * @param type $policyId
     * @param type $issuedateDate
     * @param type $endorseNum
     * @param type $endType
     * @return bool
     */
    private function checkEndduplicate($policyId, $issuedateDate, $endorseNum, $endType, $endorseId = null) {
        if ($endorseId > 0) {
            $checkEntry = DB::table('policy_endorsement')->where('policy_id', $policyId)->where('endorsement_number', '=', $endorseNum)->where('id', '!=', $endorseId)->count();
        } else {
            $checkEntry = DB::table('policy_endorsement')->where('policy_id', $policyId)->where('endorsement_number', '=', $endorseNum)->count();
        }


        return $checkEntry ? false : true;
    }

    /**
     * change the related request status and enter log
     * @param type $crmId
     */
    private function changerelatedrequeststatus($crmId, $approvestatus = false, $insertId = null) {
        $condition = $crmId . "##%";
        $statusArray = config("endorsement_crm_statusdetails");
        $updatedtime = date("Y-m-d H:i");
        $status = 6;
        $logdescription = 'Crm request status was changed to ' . $statusArray[$status] . ', and main monthly invoice details were added for finance approval';
        $updateArray['updated_at'] = $updatedtime;
        if ($approvestatus) {
            $status = 10;
            $updateArray['closed_date'] = date('Y-m-d');
            $logdescription = 'Crm request status was changed to ' . $statusArray[$status] . ' when the Finance Department approved the main monthly invoice request';
        } else {
            $updateArray['endorsement_id'] = $insertId;
        }
        $updateArray['status'] = $status;
        $relatedrequest = DB::table('crm_endorsement')->select('*')->where('delete_status', "=", 0)->where('related_request', 'LIKE', $condition)->get();
        DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('related_request', 'LIKE', $condition)->update($updateArray);
        $endorsementNumber = DB::table('policy_endorsement')->select('endorsement_number')->where('endorsement_crm_id', '=', $crmId)->first();
        $comment = " This request was closed because the related endorsement was approved by the finance department";
        if ($endorsementNumber && count(get_object_vars($endorsementNumber)) > 0) {
            $comment = "This request was closed because the related request, along with its invoice number (" . $endorsementNumber->endorsement_number . "), was approved by the finance department.";
        }
        foreach ($relatedrequest as $crmrequest) {
            $logArray = array('crm_id' => $crmrequest->id, 'kind' => $logdescription, 'old_value' => $statusArray[$crmrequest->status], 'updated_by' => Auth::user()->id, 'updated_at' => $updatedtime);
            DB::table('endorsement_crm_log')->insert($logArray);
// Add comment with endorsement number          
            if ($approvestatus) {
                $commentArray['request_id'] = $crmrequest->id;
                $commentArray['comments'] = $comment;
                $commentArray['created_at'] = $updatedtime;
                $commentArray['created_by'] = Auth::user()->id;
                DB::table('crm_endorsement_comments')->insert($commentArray);
            }
        }
    }

    /**
     * To assign client relation officer and policy admin of the new customer 
     * @param type $policyadminid
     */
    private function autosetcustomermanagementusers($policyadminid) {

//first check the customer has account handler, if not update customer data with new account handler and policy admin
        try {
            $accountHandlerdetails = DB::table('customers as c')->leftJoin('users as u', 'u.id', '=', 'c.customer_management_user')->where('c.id', $this->customerId)->where('u.status', '=', '1')->select('c.customer_management_user')->first();

            if ($accountHandlerdetails == null || empty($accountHandlerdetails->customer_management_user)) {
                $policyAdminmappingdata = DB::table('accoundhandler_mapping as ah')->join('users as u', 'u.id', '=', 'ah.account_handler')->where('ah.policy_admin', $policyadminid)->select('ah.account_handler', 'ah.policy_admin', 'u.name', 'u.email')->first();
                $date = date('Y-m-d H:i:s');
                if ($policyAdminmappingdata) {
                    $customerobj = customer::find($this->customerId);
                    $customerobj->customer_management_user = $policyAdminmappingdata->account_handler;
                    $customerobj->policy_admin = $policyAdminmappingdata->policy_admin;
                    $customerobj->updated_at = $date;
                    $customerobj->save();

                    //update all active announcement related to the customer with respective changes
                    DB::table('crm_endorsement as e')->join('policies as p', 'p.id', '=', 'e.policy_id')->where('p.customer_id', $this->customerId)->where('e.type', '=', 17)->whereIn('e.status', [1, 2])->update(array('e.assign_to' => $policyAdminmappingdata->account_handler, 'e.processed_by' => $policyAdminmappingdata->policy_admin, 'e.updated_at' => $date));

//log entry
                    $logarray[0] = array("customer_id" => $this->customerId,
                        "title" => "New client relation officer has been assigned:" . $policyAdminmappingdata->account_handler,
                        "old_value" => null,
                        "edited_by" => Auth::user()->id,
                        "updated_at" => $date
                    );
                    $logarray[1] = array("customer_id" => $this->customerId,
                        "title" => "New policy admin has been assigned:" . $policyAdminmappingdata->policy_admin,
                        "old_value" => null,
                        "edited_by" => Auth::user()->id,
                        "updated_at" => $date
                    );

                    $customerobj->logInsert('customer_log', $logarray);

// Reassign client relation officer of anouncement request
                    $crmrequestobj = App\EndorsementCrm::find($this->endorsementcrmId);
                    $oldVlaue = $crmrequestobj->assign_to;
                    $crmrequestobj->assign_to = $policyAdminmappingdata->account_handler;
                    $crmrequestobj->updated_at = $date;
                    $crmrequestobj->save();
//log entry
                    $logArray[] = array('crm_id' => $this->endorsementcrmId, 'kind' => "Request client relation officer has been assign to: " . $policyAdminmappingdata->account_handler, 'old_value' => $oldVlaue, 'updated_by' => Auth::user()->id, 'updated_at' => $date);
                    DB::table('endorsement_crm_log')->insert($logArray);
//email notification
                    $url = route('overviewendorsementcrmrequest', ['policyId' => $this->policyId, 'requestId' => $this->endorsementcrmId]);

                    $customerUrl = route('customeroverview', ['customerId' => $this->customerId]);

                    $data = array('name' => $policyAdminmappingdata->name, 'link' => $url, 'Request_no' => $this->endorsementnum, 'username' => $policyAdminmappingdata->name, 'customerurl' => $customerUrl, 'customername' => $this->customername);

                    $templatename = 'emails.assignprocessorendorsementrequestnotification';
                    $maidetails['to'] = $policyAdminmappingdata->email;
                    $maidetails['name'] = $policyAdminmappingdata->name;
                    $maidetails['subject'] = "Endorsement Request no: " . $this->endorsementnum . " has  assigned to you";
                    $this->send_email($maidetails, $data, $templatename);
                }
            }
        } catch (\Exception $ex) {
            \Log::error('Auto assign customer relation officer error: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
        }
    }
}
