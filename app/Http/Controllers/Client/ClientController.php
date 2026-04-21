<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Auth;
use App;
use Mail;
use App\Policyclaims;
use App\policyComplaint;
use App\User;
use App\Http\Controllers\Controller;
use Session;
use File;
use App\Http\Classes\RequestFiltter;
use Excel;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

/**
 * This controller handle all the client related actions for client module
 */
class ClientController extends Controller {

    public $customerId = 0;
    private $filepath;
    private $subcompanyData;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');
    }

    /**
     * 
     * @return type
     */
    public function index() {

        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
        //Request count
        $endorsementRequestDetails = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', function ($join) use ($subcompanyData) {
                            $join->on('p.id', '=', 'ecr.policy_id');
                            $join->where('ecr.type', '!=', 17);
                            $join->whereIn('p.customer_id', $subcompanyData);
                        })
                        ->where('ecr.delete_status', "=", 0)
                        ->select(DB::raw("count(ecr.id) as counts"), DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' when 11 then 'Approved' when 12 then 'Rejected' when 13 then 'Partially approved'  else 'Open'   end) AS statusString"), 'ecr.status')
                        ->groupBy('ecr.status')->orderBy('ecr.status');

        //complaint count
        $complaintDetails = DB::table('policy_complaints as pc')
                        ->join('customers as c', function ($join) use ($subcompanyData) {
                            $join->on('c.id', '=', 'pc.client_id');
                            $join->whereIn('pc.client_id', $subcompanyData);
                        })
                        ->select(DB::raw("count(pc.id) as counts"), DB::raw("(case pc.request_status when 1 then 'Open'  else 'Closed'   end) AS statusString"), 'pc.request_status')->groupBy('pc.request_status')->orderBy('pc.request_status');

        //claim count
        $allClaimDetails = DB::table('policy_claims as pc')
                        ->join('customers as c', function ($join) use ($subcompanyData) {
                            $join->on('pc.customer_id', '=', 'c.id');
                            $join->whereIn('pc.customer_id', $subcompanyData);
                        })
                        ->select(DB::raw("count(pc.id) as counts"), DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then '[Open] Under Process With Insurer' when 6 then '[Open] Repair Approval Sent to the client / Awaiting Repair Invoices from the client' when 7 then '[Closed] Partial Approval' when 8 then '[Closed] Claim settled' when 9 then '[Closed] Claim within excess' when 10 then '[Closed] Claim no longer pursued' when 11 then '[Closed] Late Submission' when 12 then '[Closed] Not Covered Under the Policy' when 13 then '[Closed] Not Covered - Policy Terms &amp; Conditions' end) AS statusString"), 'pc.status')
                        ->groupBy('pc.status')->orderBy('pc.status');

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $allClaimDetails->where('pc.created_by', Auth::user()->id);
            $complaintDetails->where('pc.created_by', Auth::user()->id)->orWhere('pc.handle_user', Auth::user()->id);
            $endorsementRequestDetails->where('ecr.created_by', Auth::user()->id);
        } else {
            
        }

        $claimCount = $allClaimDetails->get();
        $complaintCount = $complaintDetails->get();
        $endorsementCount = $endorsementRequestDetails->get();

        $countArray = $this->arrangeCountArray($claimCount, $complaintCount, $endorsementCount);
//dd( $countArray);

        $allPolicies = DB::table('policies as p')
                        ->join('customers as c', function ($join) use ($subcompanyData) {
                            $join->on('p.customer_id', '=', 'c.id');
                            $join->whereIn('p.customer_id', $subcompanyData);
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->join('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                        ->leftJoin('policy_product_details as pr', 'pr.policy_id', '=', 'p.id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                        ->select('p.*', DB::raw('DATE_FORMAT(p.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(p.end_date, "%d.%m.%Y") as endDate'), 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'ip.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = p.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' 
                                 end) AS statusString"))
                        ->orderBy('p.updated_at', 'desc')->get();

        return view('Client/dashboard', array('allpolicies' => $allPolicies, 'customerId' => $customerId, 'countDetails' => $countArray));
    }

    /**
     * 
     * @return type
     */
    public function claimlist() {
        $customerId = Auth::user()->customer_id;

        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

        $claimDetails = DB::table('policy_claims as pc')
                ->join('customers as c', function ($join) use ($subcompanyData) {
                    $join->on('pc.customer_id', '=', 'c.id');
                    $join->whereIn('pc.customer_id', $subcompanyData);
                })
                ->join('policies as p', 'p.id', '=', 'pc.policy_id')
                ->leftJoin('users as u', 'u.id', '=', 'pc.claim_handler')
                ->select('pc.*', 'p.policy_number', 'p.policy_type', DB::raw("(case p.policy_type when 1 then 'General' when 2 then 'Medical' when 3 then 'Motor' when 4 then 'Life' end) AS claimtypeString"), 'c.name as customerName', 'p.policy_number', 'c.id_code', 'c.customer_code', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('name',pci.name,'originalType', pci.claimant_type,'Idnumber',pci.id_number,'membershipNumber',pci.membership_number,'plateNumber',pci.plate_number,'chase Number',pci.chase_number,'certificateNumber',pci.certificate_number, 'type',(case pci.claimant_type when 1 then 'Policy holder' when 2 then 'Death claim' when 3 then 'Medical claim' when 4 then 'Motor claim' else 'Travel claim' end))),
  ']'
) AS list FROM policy_claimant_info pci
                                WHERE pci.claim_id = pc.id
                                GROUP BY pci.claim_id) as claimant"), 'u.name as claimHandler', DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then '[Open] Under Process With Insurer' when 6 then '[Open] Repair Approval Sent to the client / Awaiting Repair Invoices from the client' when 7 then '[Closed] Partial Approval' when 8 then '[Closed] Claim settled' when 9 then '[Closed] Claim within excess' when 10 then '[Closed] Claim no longer pursued' when 11 then '[Closed] Late Submission' when 12 then '[Closed] Not Covered Under the Policy' when 13 then '[Closed] Not Covered - Policy Terms &amp; Conditions' end) AS statusString"));

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $claimDetails->where('pc.created_by', Auth::user()->id);
        } else {
            
        }
        $allClaimDetails = $claimDetails->orderBy('pc.updated_date', 'desc')->get();

        $data = array("title" => 'Claims',
            'claimDetails' => $allClaimDetails, 'companyData' => $subcompanyData);

        return view('Client/listClaims', $data);
    }

    /**
     * 
     * @param type $status
     * @return type
     */
    public function complaintList($status = '') {
        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
        $complaintQuery = DB::table('policy_complaints as pc')
                ->join('customers as c', function ($join) use ($subcompanyData) {
                    $join->on('c.id', '=', 'pc.client_id');
                    $join->whereIn('pc.client_id', $subcompanyData);
                })
                ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                ->join('complaint_types as ct', 'pc.compliant_type', '=', 'ct.id')
                ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                ->select('pc.*', 'u.name as handleUser', 'us.name as userName', DB::raw("(case pc.request_status when 1 then 'Open'  else 'Closed'   end) AS statusString"), DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', 'ct.title_en AS complaintType', "c.name as clientName");

        if ($status != '') {
            if ($status == 1) {
                $complaintQuery->where('pc.request_status', 1);
            } else {
                $complaintQuery->where('pc.request_status', 2);
            }
        }

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $complaintQuery->where('pc.created_by', Auth::user()->id)->orWhere('pc.handle_user', Auth::user()->id);
        } else {
            
        }
        $allComplaintsDetails = $complaintQuery->orderBy('p.updated_at')->get();

        $data = array(
            "title" => 'Complaints',
            'complaintDetails' => $allComplaintsDetails
        );

        return view('Client/complaintlist', $data);
    }

    /**
     * To display crm request of a customer according to the status
     * @param string $status
     * @return type
     */
    public function listCustomerRequest($status = '') {

        $customerId = Auth::user()->customer_id;

        // collect all subcompany
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
        $endorsementQuery = DB::table('crm_endorsement as ecr')
                ->join('policies as p', function ($join) use ($subcompanyData) {
                    $join->on('p.id', '=', 'ecr.policy_id');
                    $join->where('ecr.type', '!=', 17);
                    $join->whereIn('p.customer_id', $subcompanyData);
                })
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                ->leftJoin('users as su', 'su.id', '=', 'ecr.assign_to')
                ->where('ecr.delete_status', "=", 0)
                ->select('ecr.*', 'su.name as AssignName', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' when 11 then 'Approved' when 12 then 'Rejected' when 13 then 'Partially approved'  else 'Open'   end) AS statusString"), 'p.policy_number', 'c.name as customerName');

        if ($status != '') {

            if ($status == 0) {
                $endorsementQuery->whereIn('ecr.status', [1, 2, 4, 5, 9]);
            } else {
                $endorsementQuery->whereIn('ecr.status', [3, 6, 7, 8, 10, 11, 12, 13]);
            }
        }


        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            $endorsementQuery->whereIn('p.customer_id', $subcompanyData);
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $endorsementQuery->where('ecr.created_by', Auth::user()->id);
            $endorsementQuery->whereIn('p.customer_id', $subcompanyData);
        } else {
            
        }

        $endorsementRequest = $endorsementQuery->orderBy('ecr.updated_at')->get();

        $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%CUSTOMER_OFFICER%")->orderBy('name')->pluck('name', 'id')->toArray();

        $data = array("title" => 'Dashboard',
            "title" => 'Endorsement',
            'endorsementDetails' => $endorsementRequest,
            'assignUsers' => $users
        );

        return view('Client/requestFilter', $data);
    }

    /**
     * To get policy details
     * @param integer $policyId
     * @return type
     */
    public function policyDetails($policyId) {


        $allowedRoles = [
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

        if (!array_intersect($allowedRoles, Auth::user()->roles)) {
            abort(403, 'Unauthorized access');
        }

        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

        $policyDetails = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->leftJoin('crm_main_table as mt', 'policies.crm_id', '=', 'mt.id')
                        ->leftJoin('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('policies as pp', 'policies.previous_policy_id', '=', 'pp.id')
                        ->select('policies.*', 'pp.policy_number as previusPolicy', 'policy_product_details.*', 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(case policies.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), 'mt.policy_schedule_flag')
                        ->where("policies.id", "=", $policyId)
                        ->orderBy('policies.updated_at', 'desc')->first();
        
        // Restrict individual users
        if ( $policyDetails &&  !in_array($policyDetails->customer_id,$subcompanyData)) {

            abort(403, 'Unauthorized access');
        }
        
        

        $whereArray[] = ["policy_commission.policy_id", "=", $policyId];
        $whereArray[] = ["policy_commission.distributor_type", "=", 'diamond'];

        //DOCUMENTS DETAILS


        $documentCount = DB::table('dp_customer_document as cd')
                        ->join('policies', 'policies.id', '=', 'cd.policy_id')
                        ->leftJoin('users', 'users.id', '=', 'cd.upload_by')
                        ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'cd.type')
                        ->where("policies.id", "=", $policyId)
                        ->where("cd.endorsement_crm_id", "=", null)
                        ->where("cd.claim_id", "=", null)
                        ->whereIn("dt.id", [10, 11, 13, 15])->count();

        $vatAmount = DB::table('policies as p')
                ->leftJoin('policy_intallment as im', 'p.id', '=', 'im.policy_id')
                ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                ->select(DB::raw("SUM(im.vat_amount) AS installmentVat"), "p.vat_amount as premiumVat")
                ->where("p.id", "=", $policyId)
                ->where(function ($query) {
                    $query->where('pe.endorsement_status', '=', 2)
                    ->orWhere('pe.endorsement_status', '=', null);
                })
                ->first();

        //INSTALLMENT DETAILS
        $installmentDetails = DB::table('policy_intallment as im')
                        ->join('policies', 'policies.id', '=', 'im.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select('im.*', DB::raw("(case collect_by when '1' then 'Broker' when '2' then 'Insurer' when '3' then 'Retailer' else 'Premium financier' end) AS collectionString"), 'pe.endorsement_number')
                        ->where("policies.id", "=", $policyId)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->orderBy('im.start_date', 'asc')->get();

        $endorsementCount = DB::table('policy_endorsement')->select('id')->where('policy_id', $policyId)->where('endorsement_status', 2)->count();

        $endorsementAmount = DB::table('policy_endorsement')->where('policy_id', $policyId)->where('endorsement_status', 2)->sum('amount');

        $claimCount = DB::table('policy_claims')->where('policy_id', $policyId)->count();

        $headTitle = 'Policy overview: ' . (empty($policyDetails->policy_number) ? '--- not issued ---' : $policyDetails->policy_number);
        $policyScheduleCount = DB::table('policy_schedule')->where('policy_id', $policyId)->count();
        $policyRequestCount = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('policy_id', $policyId)->count();

        $data = array('policyDetails' => $policyDetails, 'documentCount' => $documentCount, 'customerId' => $policyDetails->customer_id, 'installmentDetails' => $installmentDetails, 'headTitle' => $headTitle, 'overviewTab' => '', 'endorsementCount' => $endorsementCount, 'vatAmount' => $vatAmount, 'endorsementamount' => $endorsementAmount, 'policyscheduleCount' => $policyScheduleCount, 'claimCount' => $claimCount, 'policyrequestCount' => $policyRequestCount);

        return view('Client/policyoverview', $data);
    }

    /**
     * To list endorsement details
     * @param integer $policyId
     * @return type
     */
    public function listEndorsementDetails($policyId) {

        $endorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'pe.policy_id', '=', 'p.id')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), DB::raw("(case pe.endorsement_status when 3 then 'Rejected' when 2 then 'Approved' when 1 then 'Waiting for approval' end) AS statusString"), 'p.end_date as expiryDate')
                        ->where('pe.policy_id', '=', $policyId)
                        ->where('pe.endorsement_status', '=', 2)
                        ->orderBy('pe.created_at')->get();

        $data = array('endorsementDetails' => $endorsementDetails, "title" => 'Endorsements', 'policyId' => $policyId);

        $returnHTML = view('Client/endorsementList', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To set up endorsement creation form
     * @param integer $policyId
     * @return type
     */
    public function endorsementRequest($policyId) {
        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' when 11 then 'Approved' when 12 then 'Rejected' when 13 then 'Partially approved'  else 'Open'   end) AS statusString"))
                        ->where('ecr.delete_status', "=", 0)
                        ->where('ecr.policy_id', '=', $policyId)->orderBy('ecr.updated_at');
        if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $endorsementRequest->where('ecr.created_by', Auth::user()->id);
        } else {
            
        }

        $requestDetails = $endorsementRequest->get();

        $data = array('endorsementDetails' => $requestDetails, "title" => 'Endorsement request', 'policyId' => $policyId);

        $returnHTML = view('Client/endorsementrequestList', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To display the endorsement crm request details
     * @param integer $policyId
     * @param integer $requestId
     * @return type
     */
    public function endorsementCrmRequestOverview($policyId, $requestId) {
        $allowedRoles = [
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

        if (!array_intersect($allowedRoles, Auth::user()->roles)) {
            abort(403, 'Unauthorized access');
        }

        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();


        $overviewData = DB::table('crm_endorsement as ecr')
                        ->join('policies as po', 'po.id', '=', 'ecr.policy_id')
                        ->join('customers as c', 'po.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->leftJoin('users as su', 'su.id', '=', 'ecr.assign_to')
                        ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                        ->select('ecr.*', 'c.name as customerName', 'c.id as customerId', 'su.id as assignedId', 'su.name as AssignName', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' when 11 then 'Approved' when 12 then 'Rejected' when 13 then 'Partially approved'  else 'Open'   end) AS statusString"), 'po.policy_number', 'po.customer_id', 'u.user_type as userType', 'pu.id as processBy', DB::raw("(case approved_status when 1 then 'Approved' when 0 then 'Not approved' else ''  end) AS aprroveString"))
                        ->where('ecr.delete_status', "=", 0)
                        ->where('ecr.id', '=', $requestId)->first();
        
        // Restrict individual users
        if (!in_array($overviewData->customerId,$subcompanyData)) {

            abort(403, 'Unauthorized access');
        }

        $typeArray = config("endorsement_crm_typedetails");

        $statusArray = config('endorsement_crm_statusdetails');

        if ($overviewData->type == 17) {
            unset($statusArray[4]);
            unset($statusArray[5]);
        } else if (in_array($overviewData->type, [1, 3, 4, 9])) {
            $statusArray[7] = 'Completed by client request';
            $statusArray[9] = 'Awaiting Invoice';
        } else if ($overviewData->type == 18) {
            unset($statusArray[3]);
            unset($statusArray[10]);
            $statusArray[11] = 'Approved';
            $statusArray[12] = 'Rejected';
            $statusArray[13] = 'Partially approved';
        }


        $logDetails = DB::table('endorsement_crm_log as log')
                ->leftJoin('users as u', 'u.id', '=', 'log.updated_by')
                ->select('log.*', 'u.name as userName')
                ->where('log.crm_id', '=', $requestId)
                ->where(function ($query) {
            $query->where('u.user_type', '=', 'customer')
            ->orWhere('u.user_type', '=', 'user');
        });

        if (!empty($overviewData->processBy)) {
            $logDetails->where('log.updated_by', "!=", $overviewData->processBy);
        }
        $logDetails = $logDetails->orderBy('log.id', 'desc')->get();

        $whereArray[] = ['doc.endorsement_crm_id', '=', $requestId];
        $whereArray[] = ['doc.policy_id', '=', $policyId];
        $documentDetails = DB::table('dp_customer_document as doc')
                        ->leftJoin('users as u', 'u.id', '=', 'doc.upload_by')
                        ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'doc.type')
                        ->select('doc.*', 'u.name as uploadedBy', 'dt.title as docType', 'doc.id as docId')
                        ->whereRaw(" doc.policy_id=? and (doc.endorsement_crm_id =? or doc.endorsement_id = (select id from policy_endorsement where endorsement_crm_id=?))", [$policyId, $requestId, $requestId])->orderBy('doc.id', 'desc')->get();
        $documentType = DB::table('dp_document_type')->distinct()->orderBy('id')->pluck('title', 'id')->toArray();

        $commentsDetails = DB::table('crm_endorsement_comments as c')
                ->join('users as u', 'u.id', '=', 'c.created_by')
                ->select('c.*', 'u.name as createdBy')
                ->where('c.request_id', '=', $requestId)
                ->where(function ($query) {
            $query->where('u.user_type', '=', 'customer')
            ->orWhere('u.user_type', '=', 'user');
        });

//        if (!empty($overviewData->processBy)) {
//            $commentsDetails->where(function ($query) {
//                $query->where('u.roles', 'like', "%ROLE_ACCOUNT_HANDLER%")
//                        ->orWhere('u.user_type', '=', "customer");
//            });
//        }

        $commentsDetails = $commentsDetails->orderBy('c.created_at', 'desc')->get();

        //only allowed to see the communication between assignee and customer

        $relatedWhere[] = ['policy_id', '=', $policyId];
        $relatedWhere[] = ['status', '!=', 3];
        $relatedWhere[] = ['id', '!=', $requestId];

        $relatedRequests = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where($relatedWhere)->pluck('request_id', 'id')->toArray();
        $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%CUSTOMER_OFFICER%")->where('id', '!=', Auth::user()->id)->orderBy('name')->pluck('name', 'id')->toArray();

        //Endorsement details
        $endorsementDetails = DB::table('policy_endorsement')->select('*', DB::raw("(case endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw("(case endorsement_status when 3 then 'Rejected' when 2 then 'Approved' when 1 then 'Waiting for approval' end) AS statusString"))->where('endorsement_crm_id', $requestId)->get();
        $breadcrumbDetails = array('url' => action('Client\ClientController@listCustomerRequest', ['status' => 0]), 'title' => 'Endorsement request');

        $data = array('overviewData' => $overviewData, 'policyId' => $policyId, 'requestId' => $requestId, 'typeArray' => $typeArray, 'overviewTab' => 'overview', 'statusArray' => $statusArray, 'logData' => $logDetails, 'documentDetails' => $documentDetails, 'documentType' => $documentType, 'breadcrumb' => $breadcrumbDetails, 'commentDetails' => $commentsDetails, 'relatedrequests' => $relatedRequests, 'assignUsers' => $users, 'endorsementDetails' => $endorsementDetails);

        return view('Client/overviewendorsementrequest', $data);
    }

    /**
     * To assign selected endorsement request to particular user
     * @param Request $request
     * @param type $requestId
     */
    public function assignEndorsementRequestOwner(Request $request, $crmId) {
        $crmrequestObj = App\EndorsementCrm::find($crmId);
        $oldAssignValue = '';
        if ($crmrequestObj->assign_to != null) {
            $oldAssignObj = App\User::find($crmrequestObj->created_by);
            $oldAssignValue = $oldAssignObj->name;
        }
        $changeddate = date('Y-m-d H:i');
        $crmrequestObj->created_by = $request->get('operation_team');
        $crmrequestObj->updated_at = $changeddate;
        $crmrequestObj->save();
        //log entry
        $logArray = array();
        $newAssignObj = App\User::find($request->get('operation_team'));
        $logArray[] = array('crm_id' => $crmId, 'kind' => 'Crm request created person changed to ' . $newAssignObj->name, 'old_value' => $oldAssignValue, 'updated_by' => Auth::user()->id, 'updated_at' => $changeddate);
        if (count($logArray) > 0) {
            DB::table('endorsement_crm_log')->insert($logArray);
        }
        return back()->with(['success' => 'Successfully assigned endorsement request !!!!']);
    }

    /**
     * 
     * @param type $customerId
     * @return type
     */
    public function createrequest($customerId) {

        $activePolicies = DB::table('policies as p')
                        ->join('customers as c', function ($join) use ($customerId) {
                            $join->on('p.customer_id', '=', 'c.id');
                            $join->where('p.customer_id', $customerId);
                            $join->whereIn('p.policy_status', [2]);
                        })->where('p.customer_id', $customerId)->pluck('p.policy_number', 'p.id')->toArray();
        if (Auth::user()->customer_id == 2644) {
            $requestType = array('endorsement' => 'Policy request', 'claim' => 'Claims');
            $typeArray = [18 => 'Submission'];
        } else {
            $requestType = array('endorsement' => 'Endorsement request', 'claim' => 'Claims', 'complaint' => 'Complaint');
            $typeArray = config("endorsement_crm_typedetails");
            unset($typeArray[20]);
        }

        // collect all subcompany
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.name', 'c.id')->toArray();

        $complaintType = \App\complaintType::where('is_active', 1)->pluck('title_en', 'id');
        $data = array('policies' => $activePolicies, 'customer' => $customerId, 'requestType' => $requestType, 'endorsementType' => $typeArray, 'complaintType' => $complaintType, 'companydata' => $subcompanyData);

        return view('Client/addRequest', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $customerId
     */
    public function saverequestData(Request $request, $customerId) {

        $requestType = $request->get('request_type');
        if ($request->get('request_companyId') != '' && $request->get('request_companyId') != 0) {
            $customerId = $request->get('request_companyId');
        }
        $customerobj = App\customer::find($customerId);

        if ($requestType == 'endorsement') {
            //save endorsement particular client
            $crmId = $this->saveEndorsementRequestData($request, $customerId);
            if (is_int($crmId) && $crmId > 0) {

                return redirect()->route('overviewcustomerendorsementrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $crmId])->with('success', 'Successfully created endorsement request!');
            } else {
                return back()->with(['error' => 'Some error occurer !!!!']);
            }
        } else if ($requestType == 'claim') {
            //save claim of a particular client
            $claimId = $this->saveClaimData($request, $customerId);
            //Send email to customer
            if ($claimId > 0) {

                $data = array();
                $data['customername'] = $customerobj->name;
                $data['url'] = route('overviewclaim', $claimId);
                $data['claimno'] = $claimId;
                $data['createduser'] = Auth::user()->name;
                $maildetails['data'] = $data;

                $maildetails['to'] = Auth::user()->email;
                $maildetails['name'] = Auth::user()->name;
                $maildetails['subject'] = "Claim Acknowledgment – {$claimId}";
                if ($customerobj->customerrelationofficer) {
                    $maildetails['cc_data'][] = $customerobj->customerrelationofficer->email;
                }

                \App\Http\Classes\Clientemail::clientnotifications('newclaim', $maildetails);
            }

            return redirect()->route('overviewclaim', $claimId)->with('success', 'Successfully created claim request!');
        } else {
            //save complaint of a particular customer
            $complaintId = $this->saveComplaintData($request, $customerId);
            //send email to customer


            if ($complaintId > 0) {

                $data = array();
                $data['customername'] = $customerobj->name;
                $data['url'] = route('complaintoverview', $complaintId);
                $data['complaintno'] = $complaintId;
                $data['createduser'] = Auth::user()->name;
                $maildetails['data'] = $data;

                $maildetails['to'] = Auth::user()->email;
                $maildetails['name'] = Auth::user()->name;
                $maildetails['subject'] = "Complaint Acknowledgment – {$complaintId}";
                $maildetails['cc_data'] = [
                    'diamondquality@dbroker.com.sa'
                ];
                $operationmanagerObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
                if ($operationmanagerObj && !empty($operationmanagerObj->email)) {
                    $maildetails['cc_data'][] = $operationmanagerObj->email;
                }

                $policyadminsupervisor = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id', 'desc')->first();

                if ($policyadminsupervisor && !empty($policyadminsupervisor->email)) {
                    $maildetails['cc_data'][] = $policyadminsupervisor->email;
                }

                if ($customerobj->customerrelationofficer) {
                    $maildetails['cc_data'][] = $customerobj->customerrelationofficer->email;
                }

                \App\Http\Classes\Clientemail::clientnotifications('newcomplaint', $maildetails);
            }
            return redirect()->route('complaintoverview', $complaintId)->with('success', 'Successfully created complaint request!');
        }
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function saveEndorsementRequestData($request, $customerId) {

        try {
            $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));
            //check the customer has assigned to a account handler
            $operationmanagerObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            $accountHandler = DB::table('customers')->select('customer_management_user', 'name', 'policy_admin')->where('id', $customerId)->first();

            if ($accountHandler->customer_management_user > 0) {
                $userObj = User::find($accountHandler->customer_management_user);
            } else {
                $userObj = User::where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('id')->first();
            }
            $policyadminsupervisor = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id', 'desc')->first();

            $roles = $userObj->roles;

            $processBy = (isset($accountHandler) && !empty($accountHandler->policy_admin)) ?
                    $accountHandler->policy_admin :
                    ( (isset($policyadminsupervisor) && !empty($policyadminsupervisor->id)) ? $policyadminsupervisor->id : null);

            $processByDetails = [];
            $assignto = $userObj ? $userObj->id : null;
            if (in_array($request->get('endorsement_type'), [12, 22])) {
                $approvalOfficer = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_APPROVAL_OFFICER%")->orderBy('id')->first();
                if ($approvalOfficer) {
                    $processBy = (isset($approvalOfficer) && !empty($approvalOfficer->id)) ? $approvalOfficer->id : ((isset($policyadminsupervisor) && !empty($policyadminsupervisor->id)) ? $policyadminsupervisor->id : null);
                    $processByDetails['email'] = $approvalOfficer->email;
                    $processByDetails['name'] = $approvalOfficer->name;
                    $processBy = $approvalOfficer->id;
                    $userObj = $approvalOfficer;
                }
            } else if (in_array('ROLE_ENDORSEMENT_OFFICERS', $roles)) {
                $processBy = $userObj->id;
            }


            $insertArray = array('policy_id' => $request->get('request_policy'), 'description' => $request->get('request_comment'), 'type' => $request->get('endorsement_type'), 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'request_id' => $requestId, 'created_by' => Auth::user()->id, 'assign_to' => $assignto, 'endorsement_name' => $request->get('request_name'), 'processed_by' => $processBy);

            if ($request->has('service_provider') && $request->get('endorsement_type') == 12) {
                $insertArray['service_provider_name'] = trim($request->get('service_provider'));
            }
            if ($request->has('service_provided') && $request->get('endorsement_type') == 12) {
                $insertArray['provided_service'] = trim($request->get('service_provided'));
            }

            if ($request->has('id_number') && $request->get('endorsement_type') == 12) {
                $insertArray['national_id'] = trim($request->get('id_number'));
            }
            if ($request->has('mobile_number') && $request->get('endorsement_type') == 12) {
                $insertArray['contact_number'] = trim($request->get('mobile_number'));
            }
            if ($request->has('expected_premium') && in_array($request->get('endorsement_type'), [1, 3, 4, 9])) {
                $insertArray['expected_premium'] = trim($request->get('expected_premium'));
            }


            $crmtId = DB::table('crm_endorsement')->insertGetId($insertArray);

            if ($request->hasFile('endorsement_document_file')) {
                //upload documents
                $this->uploadEndorsementDocument($request, $crmtId, $customerId);
            }

            if ($request->hasFile('loan_file')) {
                //upload documents
                $this->uploadCreditlifeEndorsementDocument($request, $crmtId, $customerId, $request->file('loan_file'));
            }

            if ($request->hasFile('nationalid_file')) {
                //upload documents
                $this->uploadCreditlifeEndorsementDocument($request, $crmtId, $customerId, $request->file('nationalid_file'));
            }

            if ($request->hasFile('health_document_file')) {
                //upload documents
                $this->uploadCreditlifeEndorsementDocument($request, $crmtId, $customerId, $request->file('health_document_file'));
            }
            /*             * ********************************************************************* EMAIL SENDING AREA    ********************************************************************************************************************* */

            $url = route('overviewcustomerendorsementrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $crmtId]);

            $customerUrl = route('customeroverview', ['customerId' => $customerId]);
            $data = array();
            $maildetails = array();
            if ($userObj) {
                $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $userObj->name, 'customerurl' => $customerUrl, 'customername' => $accountHandler->name);

                $templatename = 'emails.assignendorsementrequestnotification';
                $maildetails['to'] = $userObj->email;
                $maildetails['name'] = $userObj->name;
                $maildetails['subject'] = "Endorsement CRM request no: " . $requestId . " was assigned";

                $maildetails['cc_data'][] = Auth::user()->email;
                if ($operationmanagerObj) {
                    $maildetails['cc_data'][] = $operationmanagerObj->email;
                }
                $maildetails['template'] = $templatename;
                $maildetails['data'] = $data;

                $job = (new SendEmailJob($maildetails))
                        ->delay(Carbon::now()->addMinutes(1));

                dispatch($job);
            }
            //Email to customer 

            $data['name'] = Auth::user()->name;
            $data['createduser'] = Auth::user()->name;
            $maildetails['to'] = Auth::user()->email;
            $maildetails['name'] = Auth::user()->name;
            $maildetails['subject'] = "Request for Acknowledgment";
            $maildetails['cc_data'] = array();
            $maildetails['data'] = $data;
            App\Http\Classes\Clientemail::clientnotifications('newendorsement', $maildetails);
            return $crmtId;
        } catch (\Exception $e) {

            \Log::error(
                    'Endorsement request creation error from the client side' .
                    ': ' . $e->getMessage() . " File:" . $e->getFile() .
                    ' line: ' . $e->getLine()
            );
            return false;
        }




        //Mail send to processor if exist
//        if ($processBy != null) {
//            $data = array('name' => $processByDetails['name'], 'link' => $url, 'Request_no' => $requestId, 'username' => $processByDetails['name'], 'customerurl' => $customerUrl, 'customername' => $accountHandler->name);
//            $processmaildetails['to'] = $processByDetails['email'];
//            $processmaildetails['name'] = $processByDetails['name'];
//            $processmaildetails['subject'] = "Endorsement Request no: " . $requestId . " has been assigned to you as the processor";
//            $processmaildetails['data'] = $data;
//            $processmaildetails['template'] = "emails.assignprocessorendorsementrequestnotification";
//
//            $job = (new SendEmailJob($processmaildetails))
//                    ->delay(Carbon::now()->addMinutes(1));
//
//            dispatch($job);
//        }
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function saveClaimData($request, $customerId) {
        $policyclaimObj = new Policyclaims();
        $dateObj = date('Y-m-d H:i:s');
        $policyclaimObj->customer_id = $customerId;
        $policyclaimObj->policy_id = $request->get('request_policy');
        $policyclaimObj->created_date = $dateObj;
        $policyclaimObj->created_by = Auth::user()->id;
        $incidentDate = $request->get('claim_date_incident');
        $policyclaimObj->incident_date = date('Y-m-d H:i', strtotime($incidentDate));
        $policyclaimObj->submitted_broker_date = date('Y-m-d');
        $policyclaimObj->location = $request->get('claim_location');
        $policyclaimObj->insurance_claim_number = $request->get('claim_insurace_claimnumber');
        $policyclaimObj->status = 14;

        $approvalOfficer = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_APPROVAL_OFFICER%")->orderBy('id')->first();
        if ($approvalOfficer) {
            $policyclaimObj->claim_handler = $approvalOfficer->id;
        }

        $policyclaimObj->save();
        $claimId = $policyclaimObj->getKey();
        if ($request->hasFile('document_file')) {
            $this->uploadClaimDocument($request, $claimId, $customerId);
        }

        //Mail send to processor if exist
        $customerDetails = DB::table('customers')
                        ->select('id', 'name')
                        ->where('id', $customerId)->first();
        $userObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
        if ($userObj) {
            $url = route('overviewclaim', ['claimId' => $claimId]);
            $customerUrl = route('customeroverview', ['customerId' => $customerId]);

            $data = array('name' => $userObj->name, 'link' => $url, 'Claim_no' => $claimId, 'username' => $userObj->name, 'customerurl' => $customerUrl, 'customername' => $customerDetails->name);
            $processmaildetails['to'] = $userObj->email;
            $processmaildetails['name'] = $userObj->name;
            $processmaildetails['subject'] = "New claim request " . $claimId . " for the client: " . $customerDetails->name . " has created";
            $processmaildetails['data'] = $data;
            $processmaildetails['template'] = "emails.claimcreatednotification";
            if ($approvalOfficer) {
                $processmaildetails["cc_data"] = [$approvalOfficer->email];
            }
            $job = (new SendEmailJob($processmaildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
        }


        return $claimId;
    }

    /**
     * 
     * @param type $request
     * @param type $customerId
     */
    private function saveComplaintData($request, $customerId) {
        $dateobj = date('Y-m-d H:i:s');
        $policyComplaintObj = new policyComplaint();
        $policyComplaintObj->client_id = $customerId;
        $policyComplaintObj->policy_id = $request->get('request_policy');
        $policyComplaintObj->compliant_type = $request->get('complaint_type');
        $policyComplaintObj->requested_date = date('Y-m-d');
        $policyComplaintObj->bill_amount = $request->get('complaint_bill_amount');
        $policyComplaintObj->approve_amount = $request->get('complaint_approve_amount');
        $policyComplaintObj->remarks = $request->get('complaint_remarks');
        $policyComplaintObj->created_by = Auth::user()->id;
        $policyComplaintObj->created_at = $dateobj;
        $policyComplaintObj->updated_at = $dateobj;
        $policyComplaintObj->save();
        $complaintId = $policyComplaintObj->getKey();
        //complaint_log
        DB::table('complaint_log')->insert(array('complaint_id' => $complaintId, 'kind' => "New complaint {$complaintId} has created by " . Auth::user()->name, 'entered_date' => $dateobj, 'edited_by' => Auth::user()->id));
        DB::table('complaints_sla')->insert(array('complaint_id' => $complaintId, 'new_status' => 1, 'entry_time' => $dateobj));

        return $complaintId;
    }

    /**
     * To upload crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    private function uploadEndorsementDocument($request, $requestId, $customerId) {
        $files = $request->file('endorsement_document_file');
        $insertArray = [];
        $policyId = $request->get('request_policy');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/document/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "type" => 2,
                "comment" => '',
                "upload_by" => isset(Auth::user()->id) ? Auth::user()->id : 8,
                "upload_at" => $datetime,
                "endorsement_crm_id" => $requestId,
                "policy_id" => $policyId
            );
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray);
        }
    }

    /**
     * To upload crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    private function uploadClaimDocument($request, $claimId, $customerId) {

        $files = $request->file('document_file');
        $insertArray = [];
        $policyId = $request->get('request_policy');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/document/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "type" => 2,
                "comment" => '',
                "upload_by" => Auth::user()->id,
                "upload_at" => $datetime,
                "claim_id" => $claimId,
                "policy_id" => $policyId
            );
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logArray['claim_id'] = $claimId;
            $logArray['kind'] = "Following documents are uploaded: " . implode(',', $filename);
            $logArray['old_value'] = '';
            $logArray['entered_date'] = $datetime;
            $logArray['edited_by'] = Auth::user()->id;
            DB::table('claim_log')->insert($logArray);
        }
    }

    /**
     * 
     * @return type
     */
    public function getPolicyDetails() {
        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

        //get all policy detail of the particular 
        $allPolicies = DB::table('policies as p')
                        ->join('customers as c', function ($join) use ($subcompanyData) {
                            $join->on('p.customer_id', '=', 'c.id');
                            $join->whereIn('p.customer_id', $subcompanyData);
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->join('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                        ->leftJoin('policy_product_details as pr', 'pr.policy_id', '=', 'p.id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                        ->select('p.*', DB::raw('DATE_FORMAT(p.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(p.end_date, "%d.%m.%Y") as endDate'), 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'ip.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = p.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' 
                                 end) AS statusString"))
                        ->orderBy('p.updated_at', 'desc')->get();

        return view('Client/policyList', array('allpolicies' => $allPolicies, 'customerId' => $customerId));
    }

    /**
     * 
     * @param type $claimCount
     * @param type $complaintCount
     * @param type $endorsementCount
     * @return type
     */
    private function arrangeCountArray($claimCount, $complaintCount, $endorsementCount) {
        $countDetailArray = array('claim' => array('active' => 0, 'closed' => 0), 'complaint' => array('active' => 0, 'closed' => 0), 'request' => array('active' => 0, 'closed' => 0));

        foreach ($claimCount as $claimnumber) {
            if (in_array($claimnumber->status, [7, 8, 9, 10, 11, 12, 13])) {
                $countDetailArray['claim']['closed'] = $countDetailArray['claim']['closed'] + $claimnumber->counts;
            } else {
                //active
                $countDetailArray['claim']['active'] = $countDetailArray['claim']['active'] + $claimnumber->counts;
            }
        }

        foreach ($complaintCount as $complaintnumber) {
            if ($complaintnumber->request_status == 1) {
                //open 
                $countDetailArray['complaint']['active'] = $countDetailArray['complaint']['active'] + $complaintnumber->counts;
            } else {
                //active
                $countDetailArray['complaint']['closed'] = $countDetailArray['complaint']['closed'] + $complaintnumber->counts;
            }
        }

        foreach ($endorsementCount as $endorsementnumber) {


            if (in_array($endorsementnumber->status, [3, 10, 6, 7, 8])) {
                //closed
                $countDetailArray['request']['closed'] = $countDetailArray['request']['closed'] + $endorsementnumber->counts;
            } else {
                //active
                $countDetailArray['request']['active'] = $countDetailArray['request']['active'] + $endorsementnumber->counts;
            }
        }

        return $countDetailArray;
    }

    /**
     * Profile detail of a particular company user.
     * @param type $clientId
     */
    public function profileDetails($clientId) {
        $customerDetailObj = DB::table('customers as c')
                ->leftJoin('customer_address as ca', function ($join) {
                    $join->on('ca.customer_id', '=', 'c.id');
                })
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                ->where('c.id', $clientId)
                ->select('c.*', 'ca.*', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson');

        $customerDetails = $customerDetailObj->first();

        return view('Client/profile', array('details' => $customerDetails, 'customerId' => $clientId));
    }

    /**
     * 
     * @param type $clientId
     * @return type
     */
    public function clientUsers($clientId) {
        $userDetails = DB::table('users')
                        ->where('customer_id', $clientId)
                        ->where('id', '!=', Auth::user()->id)
                        ->select('*')->get();

        return view('Client/userlist', array('details' => $userDetails, 'customerId' => $clientId));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function userdelete(Request $request) {
        DB::table('users')
                ->where('id', $request->get('docId'))
                ->update(array('status' => '0'));

        return response()->json(array('success' => true));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function activateUser(Request $request) {
        DB::table('users')
                ->where('id', '=', $request->get('docId'))
                ->update(array('status' => '1'));

        return response()->json(array('success' => true));
    }

    public function userAddform() {


        return view('Client/addUserForm');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveUserData(Request $request) {
        $this->validate(request(), [
            'name' => 'required',
            'email' => 'required|email',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (User::whereEmail($value)->count() > 0) {
                        $fail($attribute . ' is already used.');
                    }
                },
            ],
            'password' => 'required|confirmed|min:8',
            'role' => 'required|string|in:CUSTOMER_MANAGER,CUSTOMER_OFFICER',
        ]);

        $role = array($request->get('role'));

        $user = new User();
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->password = Hash::make($request->get('password'));
        $user->remember_token = str_random(10);
        $user->roles = $role;
        $user->user_type = 'customer';
        $user->customer_id = Auth::user()->customer_id;
        $user->created_at = date('Y-m-d H:i:s');
        $user->save();
        $user->id;
        if ($user->id > 0) {
            //send mail to user
            $templatename = 'emails.usercreationnotification';
            $maildetails['to'] = $request->get('email');
            $maildetails['name'] = $request->get('name');
            $data['name'] = $request->get('name');
            $data['username'] = $request->get('email');
            $data['pass'] = $request->get('password');
            $maildetails['subject'] = "Credential details of Diamond broker system";
            $this->send_email($maildetails, $data, $templatename);
        }

        return redirect()->route('listusers', Auth::user()->customer_id)->with('success', 'Successfully created new user!');
    }

    /**
     * Mail sending function
     * @param type $maildetails
     * @param type $data
     * @param type $template
     */
    private function send_email($maildetails, $data, $template = null) {
        //New quote request is raised

        if ($maildetails['to'] == 'operationperson@dbroker.com.sa') {
            $maildetails['to'] = env('OPERATION');
        } else if ($maildetails['to'] == 'technicalperson@dbroker.com.sa') {
            $maildetails['to'] = env('TECHNICAL');
        } else if ($maildetails['to'] == 'salesperson@dbroker.com.sa') {
            $maildetails['to'] = env('SALES');
        }

        Mail::send($template, $data, function ($message) use ($maildetails) {
            $message->to($maildetails['to'], $maildetails['name'])->subject
                    ($maildetails['subject']);
            $message->getHeaders()->addTextHeader('charset', 'utf-8');
            if (array_key_exists("cc_data", $maildetails) && $maildetails['cc_data'] != '') {
                $message->cc($maildetails['cc_data']);
            }

            if (array_key_exists("attach", $maildetails) && count($maildetails['attach']) > 0) {
                foreach ($maildetails['attach'] as $key => $attachfile) {
                    $message->attach($attachfile['filename'], [
                        'as' => $attachfile['as'],
                        'mime' => $attachfile['mime'],
                    ]);
                }
            }


            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            if (array_key_exists("replyto", $maildetails) && $maildetails['replyto'] != '') {
                $message->replyTo('diamondoperations@dbroker.com.sa', 'Diamond Insuarance Broker');
            }
        });
    }

    /**
     * To upload crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    private function uploadCreditlifeEndorsementDocument($request, $requestId, $customerId, $fieldname) {
        $uploadedfile = $fieldname;

        $policyId = $request->get('request_policy');
        $filename = [];
        $datetime = date('Y-m-d H:i');

        $destinationPath = 'uploads/' . $customerId . "/document/";
        $path_parts = pathinfo($uploadedfile->getClientOriginalName());
        //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
        $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        $filename[] = $newfilename;
        $uploadedfile->move($destinationPath, $newfilename);
        $insertArray = array("customer_id" => $customerId,
            "file_name" => $newfilename,
            "type" => 2,
            "comment" => '',
            "upload_by" => Auth::user()->id,
            "upload_at" => $datetime,
            "endorsement_crm_id" => $requestId,
            "policy_id" => $policyId
        );
        DB::table('dp_customer_document')->insert($insertArray);
    }

    /**
     * 
     * @param type $status
     * @return type
     */
    public function claimFilter($status = 14) {

        $customerId = Auth::user()->customer_id;

        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

        $claimDetails = DB::table('policy_claims as pc')
                ->join('customers as c', function ($join) use ($subcompanyData) {
                    $join->on('pc.customer_id', '=', 'c.id');
                    $join->whereIn('pc.customer_id', $subcompanyData);
                })
                ->join('policies as p', 'p.id', '=', 'pc.policy_id')
                ->leftJoin('users as u', 'u.id', '=', 'pc.claim_handler')
                ->select('pc.*', 'c.name as customerName', 'p.policy_number', 'p.policy_type', DB::raw("(case p.policy_type when 1 then 'General' when 2 then 'Medical' when 3 then 'Motor' when 4 then 'Life' end) AS claimtypeString"), 'c.id_code', 'c.customer_code', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('name',pci.name,'originalType', pci.claimant_type,'Idnumber',pci.id_number,'membershipNumber',pci.membership_number,'plateNumber',pci.plate_number,'chase Number',pci.chase_number,'certificateNumber',pci.certificate_number, 'type',(case pci.claimant_type when 1 then 'Policy holder' when 2 then 'Death claim' when 3 then 'Medical claim' when 4 then 'Motor claim' else 'Travel claim' end))),
  ']'
) AS list FROM policy_claimant_info pci
                                WHERE pci.claim_id = pc.id
                                GROUP BY pci.claim_id) as claimant"), 'u.name as claimHandler', DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then '[Open] Under Process With Insurer' when 6 then '[Open] Repair Approval Sent to the client / Awaiting Repair Invoices from the client' when 7 then '[Closed] Partial Approval' when 8 then '[Closed] Claim settled' when 9 then '[Closed] Claim within excess' when 10 then '[Closed] Claim no longer pursued' when 11 then '[Closed] Late Submission' when 12 then '[Closed] Not Covered Under the Policy' when 13 then '[Closed] Not Covered - Policy Terms &amp; Conditions'  when 14 then '[Open] New' when 15 then '[Closed] claim settled from client Ex - gratia' end) AS statusString"));

        if ($status == 1) {
            $claimDetails->where('pc.status', '<=', 6);
        } else if ($status == 2) {
            $claimDetails->whereIn('pc.status', [7, 8, 9, 10, 11, 12, 13, 15]);
        } else {
            $claimDetails->where('pc.status', '=', 14);
        }

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $claimDetails->where('pc.created_by', Auth::user()->id);
        } else {
            
        }
        $allClaimDetails = $claimDetails->orderBy('pc.updated_date', 'desc')->get();

        $data = array("title" => 'Claims',
            'claimDetails' => $allClaimDetails, 'companyData' => $subcompanyData);

        return view('Client/listClaims', $data);
    }

    /**
     * 
     * @return type
     */
    public function createuserform() {

        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        return view('Client/createUserForm', array('customerDetails' => $customerDetails));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveCustomeruserData(Request $request) {
        $this->validate(request(), [
            'customer_select' => 'required|exists:customers,id',
            'name' => 'required',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (User::whereEmail($value)->count() > 0) {
                        $fail($attribute . ' is already used.');
                    }
                },
            ],
            'mobile' => 'nullable|digits_between:10,12',
            'role' => 'required|string|in:CUSTOMER_MANAGER,CUSTOMER_OFFICER',
        ]);

        $role = array($request->get('role'));

        $user = new User();
        $password = $user->generateRandomPassword(8);
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->password = Hash::make($password);
        $user->remember_token = str_random(10);
        $user->mobile = $request->mobile ?: null;
        $user->roles = $role;
        $user->user_type = 'customer';
        $user->customer_id = $request->get('customer_select');
        $user->created_at = date('Y-m-d H:i:s');
        $user->save();
        $user->id;
        $filedata = array();

        try {
            DB::beginTransaction();

            if ($user->id > 0) {
                //send mail to user
                $templatename = 'emails.clientusercreationnotification';
                $maildetails['to'] = $request->get('email');
                $maildetails['name'] = $request->get('name');
                $data['name'] = $request->get('name');
                $data['username'] = $request->get('email');
                $data['pass'] = $password;
                $maildetails['subject'] = "Credential details of Diamond broker system";
                $tutorialfile = public_path() . "/Tutorial/Eservices.pdf";
                $filedata[0]['filename'] = $tutorialfile;
                $filedata[0]['mime'] = File::mimeType($tutorialfile);
                $filedata[0]['as'] = "Eservices.pdf";
                $maildetails['attach'] = $filedata;
                $operationManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
                if ($operationManager && count(get_object_vars($operationManager)) > 0) {
                    $maildetails['cc'][] = $operationManager->email;
                }

                $maildetails['cc_data'][] = 'diamondoperations@dbroker.com.sa';
                $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';

                //Renewal request creation mail send area
                $this->send_email($maildetails, $data, $templatename);
            }
            DB::commit();
            return redirect()->route('adduser')->with('success', 'Successfully created new user!');
        } catch (Exception $e) {

            DB::rollBack();
            return redirect()->route('adduser')->with('error', 'Error occur!');
        }
    }

    /**
     * Form for endorsement request without login
     * @param type $customerId
     * @return type
     */
    public function createrequestform($customerId) {
        $activePolicies = array();
        $typeArray = array();
        if ($customerId != '' && $customerId != 0 && ctype_digit($customerId)) {
            $activePolicies = DB::table('policies as p')
                            ->join('customers as c', function ($join) use ($customerId) {
                                $join->on('p.customer_id', '=', 'c.id');
                                $join->where('p.customer_id', $customerId);
                                $join->whereIn('p.policy_status', [2]);
                            })->where('p.customer_id', $customerId)->pluck('p.policy_number', 'p.id')->toArray();

            $typeArray = config("endorsement_crm_typedetails");
            unset($typeArray[20]);
        }

        $data = array('policies' => $activePolicies, 'customer' => $customerId, 'endorsementType' => $typeArray);

        return view('Client/createendorsementrequest', $data);
    }

    /**
     * Save client endorsement request with out login
     * @param Request $request
     * @return type
     */
    public function saveclientendorsementrequest(Request $request) {
        //$requestId = substr("ER-" . uniqid(date("Ymdhi")), 0, -12);
        $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));
        //check the customer has assigned to a account handler
        $customerId = $request->get('request_companyId');
        $accountHandler = DB::table('customers')->select('*')->where('id', $customerId)->first();

        if (count(get_object_vars($accountHandler)) > 0 && $accountHandler->customer_management_user > 0) {
            $userObj = DB::table('users')->select('email', 'id', 'name')->where('id', $accountHandler->customer_management_user)->orderBy('id')->first();
        } else {
            $userObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->where('department', 'like', "%operation%")->orderBy('id')->first();
        }


        $insertArray = array('policy_id' => $request->get('request_policy'),
            'description' => $request->get('request_comment'),
            'type' => $request->get('endorsement_type'),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'request_id' => $requestId,
            'created_by' => $userObj->id,
            'assign_to' => $userObj->id,
            'endorsement_name' => $request->get('request_name')
        );

        $crmtId = DB::table('crm_endorsement')->insertGetId($insertArray);

        if ($request->hasFile('endorsement_document_file') && $crmtId > 0) {
            //upload documents
            $this->uploadEndorsementDocument($request, $crmtId, $customerId);
        }


        $url = route('overviewcustomerendorsementrequest', ['policyId' => $request->get('request_policy'), 'requestId' => $crmtId]);
        $customerUrl = route('customeroverview', ['customerId' => $customerId]);

        $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $userObj->name, 'customerurl' => $customerUrl, 'customername' => $accountHandler->name);

        $templatename = 'emails.assignendorsementrequestnotification';
        $maidetails['to'] = $userObj->email;
        $maidetails['name'] = $userObj->name;
        $maidetails['subject'] = "Endorsement request no: " . $requestId . " was assigned";

        $maidetails['cc_data'] = ['m.almubarak@dbroker.com.sa'];

        sendDibEmail($maidetails, $data, $templatename);
        return back()->with(['success' => 'Successfully created endorsement request !!!!']);
    }

    /**
     * 
     * @return type
     */
    public function createemployeeform() {

        $departmentArray = array(1 => 'Sales', 2 => 'Technical', 3 => 'Operation', 4 => 'Finance', 5 => 'Quality');
        $roleArray = array(1 => 'Officer', 2 => 'Manager', 3 => 'Lead', 4 => 'Head');

        return view('Client/createEmployeeForm', array('departmentDetails' => $departmentArray, 'rolearray' => $roleArray));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveEmployeeData(Request $request) {
        $this->validate(request(), [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (User::whereEmail($value)->count() > 0) {
                        $fail($attribute . ' is already used.');
                    }
                },
            ],
            'mobile' => 'nullable|digits_between:10,12',
            'branch' => 'required|array|in:1,2',
            'role' => 'required|string|in:EMPLOYEE_MANAGER,EMPLOYEE_OFFICER,EMPLOYEE_HEAD,EMPLOYEE_LEAD,EMPLOYEE_SUPERVISOR,EMPLOYEE_ENDORSEMENT_OFFICER,EMPLOYEE_APPROVAL_OFFICER,EMPLOYEE_ACCOUNT_HANDLER,EMPLOYEE_ENDORSEMENT_SUPERVISOR',
        ]);

        $role = array($request->get('role'));
        $branch = $request->get('branch');

        switch ($request->get('employee_department')) {

            case 1:
                if ($role[0] == 'EMPLOYEE_MANAGER') {
                    $role = ['ROLE_SALES', 'ROLE_SALES_MANAGER'];
                } else if ($role[0] == 'EMPLOYEE_HEAD') {
                    $role = ['ROLE_SALES', 'ROLE_SALES_HEAD'];
                } else if ($role[0] == 'EMPLOYEE_LEAD') {
                    $role = ['ROLE_SALES', 'ROLE_SALES_LEAD'];
                } else {
                    $role = ['ROLE_SALES'];
                }

                $department = 'sales';
                break;
            case 2:
                if ($role[0] == 'EMPLOYEE_MANAGER') {
                    $role = ['ROLE_TECHNICAL_MANAGER', 'ROLE_TECHNICAL'];
                } else if ($role[0] == 'EMPLOYEE_HEAD') {
                    $role = ['ROLE_TECHNICAL', 'ROLE_TECHNICAL_HEAD'];
                } else if ($role[0] == 'EMPLOYEE_LEAD') {
                    $role = ['ROLE_TECHNICAL', 'ROLE_TECHNICAL_LEAD'];
                } else {
                    $role = ['ROLE_TECHNICAL'];
                }
                $department = 'technical';
                break;
            case 3:
                if ($role[0] == 'EMPLOYEE_MANAGER') {
                    $role = ["ROLE_OPERATION", "ROLE_OPERATION_MANAGER"];
                } else if ($role[0] == 'EMPLOYEE_HEAD') {
                    $role = ["ROLE_OPERATION", "ROLE_OPERATION_HEAD"];
                } else if ($role[0] == 'EMPLOYEE_LEAD') {
                    $role = ["ROLE_OPERATION", "ROLE_OPERATION_LEAD"];
                } else if ($role[0] == 'EMPLOYEE_SUPERVISOR') {
                    $role = ["ROLE_OPERATION", "ROLE_OPERATION_LEAD"];
                } else if ($role[0] == 'EMPLOYEE_ENDORSEMENT_OFFICER') {
                    $role = ["ROLE_OPERATION", "ROLE_ENDORSEMENT_OFFICERS"];
                } else if ($role[0] == 'EMPLOYEE_APPROVAL_OFFICER') {
                    $role = ["ROLE_OPERATION", "ROLE_APPROVAL_OFFICER"];
                } else if ($role[0] == 'EMPLOYEE_ENDORSEMENT_SUPERVISOR') {
                    $role = ["ROLE_OPERATION", "ROLE_ENDORSEMENT_SUPERVISOR"];
                } else if ($role[0] == 'EMPLOYEE_ACCOUNT_HANDLER') {
                    $role = ["ROLE_OPERATION", "ROLE_ACCOUNT_HANDLER"];
                } else {
                    $role = ["ROLE_OPERATION"];
                }
                $department = 'operation';
                break;
            case 4:
                if ($role[0] == 'EMPLOYEE_MANAGER') {
                    $role = ["ROLE_FINANCE_MANAGER", "ROLE_FINANCE", "ROLE_FINANCE_ENDORSEMENT_SUPERVISOR"];
                } else if ($role[0] == 'EMPLOYEE_HEAD') {
                    $role = ["ROLE_FINANCE", "ROLE_FINANCE_SUPERVISOR"];
                } else if ($role[0] == 'EMPLOYEE_LEAD') {
                    $role = ["ROLE_FINANCE", "ROLE_FINANCE_ADMIN"];
                } else if ($role[0] == 'EMPLOYEE_ENDORSEMENT_OFFICER') {
                    $role = ["ROLE_FINANCE", "ROLE_FINANCE_ENDORSEMENT_OFFICER"];
                } else {
                    $role = ["ROLE_FINANCE"];
                }
                $department = 'finance';
                break;
            case 5:
                if ($role[0] == 'EMPLOYEE_MANAGER') {
                    $role = ["ROLE_QUALITY_MANAGER", "ROLE_QUALITY"];
                } else if ($role[0] == 'EMPLOYEE_HEAD') {
                    $role = ["ROLE_QUALITY_OFFICER", "ROLE_QUALITY"];
                } else if ($role[0] == 'EMPLOYEE_LEAD') {
                    $role = ["ROLE_QUALITY_OFFICER", "ROLE_QUALITY"];
                } else {
                    $role = ["ROLE_QUALITY_OFFICER", "ROLE_QUALITY"];
                }
                $department = 'quality';
                break;
        }
        $user = new User();
        $password = $user->generateRandomPassword(8);
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->password = Hash::make($password);
        $user->remember_token = str_random(10);
        $user->roles = $role;
        $user->mobile = $request->mobile ?: null;
        $user->user_type = 'user';
        $user->department = $department;
        $user->office_flag = implode(",", $branch);
        $user->created_at = date('Y-m-d H:i:s');
        $user->save();
        $user->id;

        try {
            DB::beginTransaction();

            if ($user->id > 0) {
                //send mail to user

                $templatename = 'emails.employeecreationnotification';
                $maildetails['to'] = $request->get('email');
                $maildetails['name'] = $request->get('name');
                $data['name'] = $request->get('name');
                $data['username'] = $request->get('email');
                $data['pass'] = $password;
                $maildetails['subject'] = "Credential details of Diamond broker system";
                $maildetails['cc_data'][] = 'j.varkey@dbroker.com.sa';

                //Renewal request creation mail send area

                $this->send_email($maildetails, $data, $templatename);
            }
            DB::commit();
            return redirect()->route('addemployee')->with('success', 'Successfully created new employee credentials!');
        } catch (Exception $e) {

            DB::rollBack();
            return redirect()->route('addemployee')->with('error', 'Error occur!');
        }
    }

    /**
     * 
     * @return type
     */
    public function getSurveyreportform() {
        Session::forget('customersurveyFilterCondition_' . Auth::user()->id);

        return view('Reports/customersurveysend');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getSurveydetails(Request $request) {
        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getCustomersurveysendReport($request);
        $form['startdate'] = $request->get('startDate');
        $form['enddate'] = $request->get('endDate');

        $data = array("sendDetails" => $filteredResult, 'formData' => $form);

        return view('Reports/customersurveysend', $data);
    }

    /**
     * 
     * @return type
     */
    public function exportSurveydetails() {
        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getCustomersurveysendReport($request, true);

        $requestArray[] = array('Client name', 'Email', 'Policy number', 'Request number', 'Product', 'Mobile/Phone', 'Survey type', 'Send date');
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Client name' => $result->customer_name,
                'Email' => $result->email,
                'Policy number' => $result->policy_number,
                'Request number' => $result->request_number,
                'Product' => $result->product_name,
                'Mobile/Phone' => $result->mobile_number,
                'Survey type' => $result->survey_type,
                'Send date' => date('d-m-Y H:i', strtotime($result->send_date))
            );
        }
        $filename = 'Customersurveysendreport_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Survey send details');
            $excel->sheet('Details', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }
}
