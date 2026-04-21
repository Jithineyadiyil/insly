<?php

namespace App\Http\Controllers\Confirmation;

use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\DB;
use Auth;
use Mail;
use App;
use App\customer;
use App\policy;
use App\Http\Controllers\Controller;
use Session;
use Excel;

class ConfirmationController extends Controller {

    public function getTechnicalConfirmView() {
        /*         * *******************      CURRENT MONTH DATA                       ************************************************** */
        $previousConfirmFlag = false;
        $previousMonthData = array();

        $startMonth = date('Y-m-01');

        $endMonth = date('Y-m-t');

        $currentMonthDetails = $this->getRequestData($startMonth, $endMonth);
        /*         * *******************      CURRENT MONTH DATA END                      ************************************************** */
        /*         * *******************      PREVIOUS MONTH DATA                       ************************************************** */
        $previousstartMonth = date('Y-m-d', strtotime($startMonth . " -1 month"));

        $previousendMonth = date('Y-m-t', strtotime($previousstartMonth));

        $previousConfirmEntry = DB::table('production_policy_confirm')->where('confirmation_month', date('m', strtotime($previousstartMonth)))->where('confirmation_year', date('Y', strtotime($previousstartMonth)))->count();
        /*         * *******************      PREVIOUS MONTH DATA END                      ************************************************** */
        if ($previousConfirmEntry > 0) {
            $previousConfirmFlag = true;
        } else {
            $previousMonthData = $this->getRequestData($previousstartMonth, $previousendMonth);
        }

        $month = intval(date('m', strtotime($startMonth)));
        $year = date('Y', strtotime($startMonth));

        $enterCount = DB::table('production_policy_confirm')->where('confirmation_month', $month)->where('confirmation_year', $year)->count();

        $data = array('currentMonth' => $currentMonthDetails, 'previousMonth' => $previousMonthData, 'entryFlag' => $enterCount, 'previousflag' => $previousConfirmFlag);

        return view('Confirmation/technicalconfirmation', $data);
    }

    /**
     * 
     * @param Request $request
     */
    public function saveTechnicalConfirmDetails(Request $request) {


        if ($request->get('previousFlag') == 0) {
            $totalCount = $request->get('previous_totalCount');
            $sendtofinanceCount = $request->get('previous_sendtofinanceCount');
            $rejectedCount = $request->get('previous_rejectedCount');
            $completedCount = $request->get('previous_completedCount');
            $pendingCount = $request->get('previous_pendingCount');
            $monthDetails = $request->get('previous_confirm_date_detail');
            $month = intval(date('m', strtotime($monthDetails)));
            $year = date('Y', strtotime($monthDetails));
        } else {
            $totalCount = $request->get('totalCount');
            $sendtofinanceCount = $request->get('sendtofinanceCount');
            $rejectedCount = $request->get('rejectedCount');
            $completedCount = $request->get('completedCount');
            $pendingCount = $request->get('pendingCount');
            $monthDetails = $request->get('confirm_date_detail');
            $month = intval(date('m', strtotime($monthDetails)));
            $year = date('Y', strtotime($monthDetails));
        }
        $filename = $this->savePolicyConfirmationDocument($monthDetails);
        DB::table('production_policy_confirm')->insert(array('total_request' => $totalCount,
            'send_to_finance_count' => $sendtofinanceCount,
            'rejected_count' => $rejectedCount,
            'completed_count' => $completedCount,
            'pending_count' => $pendingCount,
            'approved_by' => Auth::user()->id,
            'confirmation_month' => $month,
            'confirmation_year' => $year,
            'approved_date' => date('Y-m-d'),
            'filename' => $filename));

        /*         * ******************************************************************  MAIL SENDING AREA ********************************************************************************* */
        $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
        $templatename = 'emails.productionconfirmation';
        $maidetails['to'] = "finance@dbroker.com.sa";
        $maidetails['name'] = 'Finance';
        $maidetails['subject'] = "Technical production confirmation- " . date('F-Y', strtotime($monthDetails)) . " by " . Auth::user()->name;
        $maidetails['cc_data'] = [$financeuser->email];
        $insideContent = "Technical department has confirmned the production of  " . date('F-Y', strtotime($monthDetails));

        $data = array('content' => $insideContent);

        sendDibEmail($maidetails, $data, $templatename);

        /*         * ******************************************************************  MAIL SENDING AREA ********************************************************************************* */

        return back()->with(['success' => 'Successfully confirm the production details of this month!!!!']);
    }

    /**
     * 
     * @return type
     */
    public function getConfirmationlist() {

        $currentYear = date('Y');
        $yearArray = array();
        for ($i = 2021; $i <= $currentYear; $i++) {
            $yearArray[$i] = $i;
        }
        $months = $this->getMonths();

        $confirmationEntries = DB::table('production_policy_confirm')->where('confirmation_year', $currentYear)->orderBy('confirmation_month')->get();

        $confirmArray = array();
        $filename = array();
        foreach ($confirmationEntries as $confirm) {
            $confirmArray[$confirm->confirmation_month] = $confirm->confirmation_year;
            $filename[$confirm->confirmation_month] = $confirm->filename;
        }

        $data = array('monthArray' => $months, 'yearArray' => $yearArray, 'selectedYear' => $currentYear, 'confirmationEntries' => $confirmArray, 'filename' => $filename);

        return view('Confirmation/technicalconfirmationlist', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getYearlyConfirmationlist(Request $request) {
        $year = $request->get('selectedYear');
        $months = $this->getMonths();
        $confirmationEntries = DB::table('production_policy_confirm')->where('confirmation_year', $year)->orderBy('confirmation_month')->get();
        $confirmArray = array();
        $filename = array();
        foreach ($confirmationEntries as $confirm) {
            $confirmArray[$confirm->confirmation_month] = $confirm->confirmation_year;
            $filename[$confirm->confirmation_month] = $confirm->filename;
        }
        $returnHTML = view('Confirmation/technicalconfirmationlisttemplate', array('confirmationEntries' => $confirmArray, 'monthArray' => $months, 'filename' => $filename))->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @return string
     */
    private function getMonths() {
        $months[1] = 'January';
        $months[2] = 'February';
        $months[3] = 'March';
        $months[4] = 'April';
        $months[5] = 'May';
        $months[6] = 'June';
        $months[7] = 'July';
        $months[8] = 'August';
        $months[9] = 'September';
        $months[10] = 'October';
        $months[11] = 'November';
        $months[12] = 'December';
        return $months;
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getConfirmationdetails(Request $request) {
        $year = $request->get('selectedYear');
        $month = $request->get('selectedMonth');
        $confirmationEntries = DB::table('production_policy_confirm as pc')->join('users as u', 'u.id', '=', 'pc.approved_by')->where('confirmation_year', $year)->where('confirmation_month', $month)->select('pc.*', 'u.name')->orderBy('confirmation_month')->first();
        $entries = array('totalCount' => $confirmationEntries->total_request, 'pendingCount' => $confirmationEntries->pending_count, 'sendtofinancecount' => $confirmationEntries->send_to_finance_count, 'rejectedCount' => $confirmationEntries->rejected_count, 'completedCount' => $confirmationEntries->completed_count, 'approvedBy' => $confirmationEntries->name, 'approvedDate' => date('d-m-Y', strtotime($confirmationEntries->approved_date)));
        return response()->json(array('status' => true, 'resultdata' => $entries));
    }

    /**
     * 
     * @param type $startMonth
     * @param type $endMonth
     * @return type
     */
    private function getRequestData($startMonth, $endMonth) {


        $closingdateStartTo = date('Y-m-d', strtotime($endMonth . " +5 day"));
        $pendingCount = DB::table('crm_main_table as ct')->leftJoin('policies as p', 'p.id', '=', 'ct.policy_id')->whereIn('ct.type', [1, 3])->where('ct.status', 6)->whereNull('p.id')->whereDate('ct.updated_date', '<=', $closingdateStartTo)->count();
        $sendFinanceCount = DB::table('crm_main_table as ct')->join('policies as p', function ($join) {
                    $join->on('p.crm_id', '=', 'ct.id');
                    $join->where('p.policy_status', '=', 1);
                })->whereIn('ct.type', [1, 3])->where('ct.status', 7)->whereDate('p.issue_date', '<=', $endMonth)->count();

        $rejectedCount = DB::table('crm_main_table as ct')->join('policies as p', function ($join) {
                    $join->on('p.id', '=', 'ct.policy_id');
                    $join->where('p.policy_status', '=', 6);
                })->whereIn('ct.type', [1, 3])->where('ct.status', 7)->whereDate('p.issue_date', '<=', $endMonth)->count();

        $completedCount = DB::table('crm_main_table')->where('status', 9)->whereIn('type', [1, 3])->where('closed_date', '>=', $startMonth)->where('closed_date', '<=', $endMonth)->count();
        $totalCount = $pendingCount + $sendFinanceCount + $completedCount + $rejectedCount;

        return array('createdCount' => $totalCount, 'pendingCount' => $pendingCount, 'sendFinanceCount' => $sendFinanceCount, 'rejectedCount' => $rejectedCount, 'completedCount' => $completedCount, 'dateFrom' => $startMonth);
    }

    /**
     * 
     * @param type $year
     * @param type $month
     * @param type $status
     * @return type
     */
    public function getRequestDetails($year, $month, $status) {

        $priorityArray = [0 => 'High', 1 => 'Medium', 2 => 'Low'];

        $startMonth = date($year . "-" . $month . "-01");
        $endMonth = date('Y-m-t', strtotime($startMonth));

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                ->leftJoin('users as mu', 'r.user_id', '=', 'mu.id')
                ->leftJoin('line_of_business as lb', 'lb.id', '=', 'r.crm_line_of_business')
                ->select('cs.title as statusString', 'r.*', 'du.name as assignedName', 'mu.name as salesperson', 'lb.title as lineofbusinesstitle', 'r.id as mainId', 'c.name as customerName', 't.*', 'rt.*', DB::raw("(case r.status when '0' then 'open' when '1' then 'under process' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote uploaded'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy uploaded'  when '8' then 'Rejected'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales' else 'Pending with client' end) AS oldstatusString"), "p.id as policyId", "p.policy_number");

        $quoteRequest->whereIn('r.type', [1, 3]);

        if ($status == 9) {//completed
            $quoteRequest->where('r.status', '=', $status)->whereDate('r.closed_date', '>=', $startMonth)->whereDate('r.closed_date', '<=', $endMonth);
        } else if ($status == 6) {//pending count
            $closingdateStartTo = date('Y-m-d', strtotime($endMonth . " +5 day"));
            $quoteRequest->where('r.status', 6)->whereDate('r.updated_date', '<=', $closingdateStartTo)->whereNull('p.id');
        } else if ($status == 1) {//send to finance
            $quoteRequest->where('p.policy_status', '=', 1)->where('r.status', 7)->whereDate('p.issue_date', '<=', $endMonth);
        } else if ($status == 2) {//rejected request
            $quoteRequest->where('p.policy_status', '=', 6)->where('r.status', 7)->whereDate('p.issue_date', '<=', $endMonth);
        }
//dd($quoteRequest->toSql(),$quoteRequest->getBindings());


        $quoteRequests = $quoteRequest->orderBy('c.updated_at', 'desc')->get();

        $data = array("title" => 'Customers',
            "requestData" => $quoteRequests,
            'notificationDetails' => array(),
            'priorityArray' => $priorityArray,
            'notificationCount' => array(),
        );

        return view('Dashboard/requestFilter', $data);
    }

    /**
     * 
     * @return type
     */
    public function getOperationConfirmView() {


        /*         * *******************      CURRENT MONTH DATA                       ************************************************** */
        $previousConfirmFlag = false;
        $previousMonthData = array();

        $startMonth = date('Y-m-01');

        $endMonth = date('Y-m-t');

        $currentMonthDetails = $this->getOperationRequestData($startMonth, $endMonth);
        /*         * *******************      CURRENT MONTH DATA END                      ************************************************** */
        /*         * *******************      PREVIOUS MONTH DATA                       ************************************************** */
        $previousstartMonth = date('Y-m-d', strtotime($startMonth . " -1 month"));

        $previousendMonth = date('Y-m-t', strtotime($previousstartMonth));

        $previousConfirmEntry = DB::table('production_endorsement_confirm')->where('confirmation_month', date('m', strtotime($previousstartMonth)))->where('confirmation_year', date('Y', strtotime($previousstartMonth)))->count();
        /*         * *******************      PREVIOUS MONTH DATA END                      ************************************************** */
        if ($previousConfirmEntry > 0) {
            $previousConfirmFlag = true;
        } else {
            $previousMonthData = $this->getOperationRequestData($previousstartMonth, $previousendMonth);
        }

        $month = intval(date('m', strtotime($startMonth)));
        $year = date('Y', strtotime($startMonth));

        $enterCount = DB::table('production_endorsement_confirm')->where('confirmation_month', $month)->where('confirmation_year', $year)->count();

        $data = array('currentMonth' => $currentMonthDetails, 'previousMonth' => $previousMonthData, 'entryFlag' => $enterCount, 'previousflag' => $previousConfirmFlag);

        return view('Confirmation/operationconfirmation', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveOperationConfirmDetails(Request $request) {


        if ($request->get('previousFlag') == 0) {
            $totalCount = $request->get('previous_totalCount');
            $sendtofinanceCount = $request->get('previous_sendtofinanceCount');
            $rejectedCount = $request->get('previous_rejectedCount');
            $completedCount = $request->get('previous_completedCount');
            $pendingCount = $request->get('previous_pendingCount');
            $monthDetails = $request->get('previous_confirm_date_detail');
            $month = intval(date('m', strtotime($monthDetails)));
            $year = date('Y', strtotime($monthDetails));
        } else {
            $totalCount = $request->get('totalCount');
            $sendtofinanceCount = $request->get('sendtofinanceCount');
            $rejectedCount = $request->get('rejectedCount');
            $completedCount = $request->get('completedCount');
            $pendingCount = $request->get('pendingCount');
            $monthDetails = $request->get('confirm_date_detail');
            $month = intval(date('m', strtotime($monthDetails)));
            $year = date('Y', strtotime($monthDetails));
        }
        $filename = $this->saveEndorsementConfirmationDocument($monthDetails);
        DB::table('production_endorsement_confirm')->insert(array('total_request' => $totalCount,
            'send_to_finance_count' => $sendtofinanceCount,
            'rejected_count' => $rejectedCount,
            'completed_count' => $completedCount,
            'pending_count' => $pendingCount,
            'approved_by' => Auth::user()->id,
            'confirmation_month' => $month,
            'confirmation_year' => $year,
            'approved_date' => date('Y-m-d'),
            'filename' => $filename));

        /*         * ******************************************************************  MAIL SENDING AREA ********************************************************************************* */
        $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
        $templatename = 'emails.productionconfirmation';
        $maidetails['to'] = "finance@dbroker.com.sa";
        $maidetails['name'] = 'Finance';
        $maidetails['subject'] = "Operation production confirmation - " . date('F-Y', strtotime($monthDetails)) . " by " . Auth::user()->name;
        $maidetails['cc_data'] = [$financeuser->email];
        $insideContent = "Operation department has confirmned the production of  " . date('F-Y', strtotime($monthDetails));

        $data = array('content' => $insideContent);

        sendDibEmail($maidetails, $data, $templatename);

        /*         * ******************************************************************  MAIL SENDING AREA ********************************************************************************* */

        return back()->with(['success' => 'Successfully confirm the production details of this month!!!!']);
    }

    /**
     * 
     * @return type
     */
    public function getOperationConfirmationlist() {



        $currentYear = date('Y');
        $yearArray = array();
        for ($i = 2021; $i <= $currentYear; $i++) {
            $yearArray[$i] = $i;
        }
        $months = $this->getMonths();

        $confirmationEntries = DB::table('production_endorsement_confirm')->where('confirmation_year', $currentYear)->orderBy('confirmation_month')->get();

        $confirmArray = array();
        $filename = array();
        foreach ($confirmationEntries as $confirm) {
            $confirmArray[$confirm->confirmation_month] = $confirm->confirmation_year;
            $filename[$confirm->confirmation_month] = $confirm->filename;
        }

        $data = array('monthArray' => $months, 'yearArray' => $yearArray, 'selectedYear' => $currentYear, 'confirmationEntries' => $confirmArray, 'filename' => $filename);

        return view('Confirmation/operationconfirmationlist', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getOperationYearlyConfirmationlist(Request $request) {
        $year = $request->get('selectedYear');
        $months = $this->getMonths();
        $confirmationEntries = DB::table('production_endorsement_confirm')->where('confirmation_year', $year)->orderBy('confirmation_month')->get();
        $confirmArray = array();
        $filename = array();
        foreach ($confirmationEntries as $confirm) {
            $confirmArray[$confirm->confirmation_month] = $confirm->confirmation_year;
            $filename[$confirm->confirmation_month] = $confirm->filename;
        }
        $returnHTML = view('Confirmation/operationconfirmationlisttemplate', array('confirmationEntries' => $confirmArray, 'monthArray' => $months, 'filename' => $filename))->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getOperationConfirmationdetails(Request $request) {
        $year = $request->get('selectedYear');
        $month = $request->get('selectedMonth');
        $confirmationEntries = DB::table('production_endorsement_confirm as pc')->join('users as u', 'u.id', '=', 'pc.approved_by')->where('confirmation_year', $year)->where('confirmation_month', $month)->select('pc.*', 'u.name')->orderBy('confirmation_month')->first();
        $entries = array('totalCount' => $confirmationEntries->total_request, 'pendingCount' => $confirmationEntries->pending_count, 'sendtofinancecount' => $confirmationEntries->send_to_finance_count, 'rejectedCount' => $confirmationEntries->rejected_count, 'completedCount' => $confirmationEntries->completed_count, 'approvedBy' => $confirmationEntries->name, 'approvedDate' => date('d-m-Y', strtotime($confirmationEntries->approved_date)));
        return response()->json(array('status' => true, 'resultdata' => $entries));
    }

    /**
     * 
     * @param type $startMonth
     * @param type $endMonth
     * @return type
     */
    private function getOperationRequestData($startMonth, $endMonth) {


        $closingdateStartTo = date('Y-m-d', strtotime($endMonth . " +5 day"));
        $pendingCount = DB::table('crm_endorsement as crd')->where('crd.delete_status', "=", 0)->whereIn('crd.type', [1, 3, 4, 9])->whereIn('crd.status', [1, 2, 4, 5])->whereDate('crd.created_at', '<=', $closingdateStartTo)->whereNotNull('crd.policy_id')->count();
        $sendFinanceCount = DB::table('crm_endorsement as crd')->join('policy_endorsement as pe', function ($join) {
                    $join->on('pe.endorsement_crm_id', '=', 'crd.id');
                    $join->where('pe.endorsement_status', '=', 1);
                })->whereIn('crd.type', [1, 3, 4, 9])->where('crd.delete_status', "=", 0)->where('crd.status', 3)->whereDate('pe.issue_date', '<=', $endMonth)->groupBy('crd.id')->get();

        $rejectedCount = DB::table('crm_endorsement as crd')->join('policy_endorsement as pe', function ($join) {
                    $join->on('pe.endorsement_crm_id', '=', 'crd.id');
                    $join->where('pe.endorsement_status', '=', 3);
                })->whereIn('crd.type', [1, 3, 4, 9])->where('crd.delete_status', "=", 0)->where('crd.status', 3)->whereDate('pe.issue_date', '<=', $endMonth)->groupBy('crd.id')->get();

        $completedCount = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('status', 10)->whereIn('type', [1, 3, 4, 9])->where('closed_date', '>=', $startMonth)->where('closed_date', '<=', $endMonth)->count();
        $totalCount = $pendingCount + count($sendFinanceCount) + $completedCount + count($rejectedCount);

        return array('createdCount' => $totalCount, 'pendingCount' => $pendingCount, 'sendFinanceCount' => count($sendFinanceCount), 'rejectedCount' => count($rejectedCount), 'completedCount' => $completedCount, 'dateFrom' => $startMonth);
    }

    /**
     * 
     * @param type $year
     * @param type $month
     * @param type $status
     * @return type
     */
    public function getOperationRequestDetails($year, $month, $status) {
        $startMonth = date($year . "-" . $month . "-01");
        $endMonth = date('Y-m-t', strtotime($startMonth));
        $closingdateStartTo = date('Y-m-d', strtotime($endMonth . " +5 day"));
        $endorsementQuery = DB::table('crm_endorsement as ecr')
                ->join('policies as p', function ($join) {
                    $join->on('ecr.policy_id', '=', 'p.id');
                    $join->whereIn('ecr.type', [1, 3, 4, 9]);
                })
                ->leftjoin('policy_endorsement as pe', function ($ljoin) {
                    $ljoin->on('pe.endorsement_crm_id', '=', 'ecr.id');
                })
                ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                ->leftJoin('users as su', 'su.id', '=', 'ecr.assign_to')
                ->where('ecr.delete_status', "=", 0)
                ->select('ecr.*', 'su.name as AssignName', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed with invoice' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' else 'Open'   end) AS statusString"), 'p.policy_number');

        if ($status != '') {

            if ($status == 0) {
                $endorsementQuery->whereIn('ecr.status', [1, 2, 4, 5])->whereDate('ecr.created_at', '<=', $closingdateStartTo);
            } else if ($status == 1) {
                $endorsementQuery->where('pe.endorsement_status', '=', 1)->where('ecr.status', 3)->whereDate('pe.issue_date', '<=', $endMonth);
            } else if ($status == 2) {
                $endorsementQuery->where('pe.endorsement_status', '=', 3)->where('ecr.status', 3)->whereDate('pe.issue_date', '<=', $endMonth);
            } else {
                $endorsementQuery->where('pe.endorsement_status', '=', 2)->where('ecr.status', 10)->where('ecr.closed_date', '>=', $startMonth)->where('ecr.closed_date', '<=', $endMonth);
            }
        }

        $endorsementRequest = $endorsementQuery->groupBy('ecr.id')->orderBy('ecr.updated_at')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => 0,
            'policycount' => 0,
            'customercount' => 0,
            'premium' => 0,
            'monthlyPremium' => 0,
            'customercountreport' => 0,
            'policycountreport' => 0,
            'quotecountreport' => 0,
            'notificationCount' => 0,
            "title" => 'Endorsement',
            'endorsementDetails' => $endorsementRequest,
            'assignUsers' => array()
        );
        return view('Dashboard/endorsementlist', $data);
    }

    /**
     * 
     * @param type $monthdetails
     * @return string
     */
    private function savePolicyConfirmationDocument($monthdetails) {
        $startDate = date('Y-m-01', strtotime($monthdetails));
        $endDate = date('Y-m-t', strtotime($monthdetails));
        $approveEndDate = date('Y-m-d', strtotime($endDate . " +5 day"));

        $policyproductionDetails = $policyDetails = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->leftJoin('crm_main_table as mt', 'policies.crm_id', '=', 'mt.id')
                        ->leftJoin('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('policies as pp', 'policies.previous_policy_id', '=', 'pp.id')
                        ->select('policies.*', 'pp.policy_number as previusPolicy', 'policy_product_details.*', 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(case policies.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), 'policies.policy_approved_date', 'policies.policy_approved_date', 'policies.total_premium', DB::raw('(select u.name from policy_commission pc join users u on u.id = pc.sales_person_id where pc.policy_id=policies.id and pc.distributor_type="sales person" limit 1) AS salesPerson'), 'policies.commision', 'policies.sales_commission', DB::raw("(case policies.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), 'policies.sales_person_flag')
                        ->where("policies.issue_date", ">=", $startDate)
                        ->where("policies.issue_date", "<=", $endDate)
                        ->where("policies.policy_approved_date", ">=", $startDate)
                        ->where("policies.policy_approved_date", "<=", $approveEndDate)
                        ->orderBy('policies.issue_date', 'asc')->get();
        $requestArray[] = array('Policy no:', 'Type', 'Product', 'Customer', 'Insurer', 'Inception date', 'End date', 'Issue date', 'Gross amount', 'Commission', 'Sales person', 'Sales commission', 'Approved date');

        foreach ($policyproductionDetails as $result) {
            $commission = ($result->commision > 0) ? $result->commision : 0;
            $requestArray [] = array(
                'Policy no:' => $result->policy_number,
                'Type' => $result->policyType,
                'Product' => $result->product_name,
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Inception date' => date('d-m-Y', strtotime($result->start_date)),
                'End date' => date('d-m-Y', strtotime($result->end_date)),
                'Issue date' => date('d-m-Y', strtotime($result->issue_date)),
                'Gross amount' => number_format(round(floatval($result->total_premium), 2), 2),
                'Commission' => $commission,
                'Sales person' => $result->salesPerson,
                'Sales commission' => $result->sales_commission,
                'Approved date' => date('d-m-Y', strtotime($result->policy_approved_date))
            );
        }
        $filename = 'policyproductiondata_' . date('FY', strtotime($monthdetails)) . date('dh');

        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Policies details');
            $excel->sheet('Policies', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', storage_path() . "/Confirmation/" . date("FY", strtotime($monthdetails)) . "/Policy/");

        return $filename;
    }

    /**
     * 
     * @param type $monthdetails
     * @return string
     */
    private function saveEndorsementConfirmationDocument($monthdetails) {
        $startDate = date('Y-m-01', strtotime($monthdetails));
        $endDate = date('Y-m-t', strtotime($monthdetails));
        $approveEndDate = date('Y-m-d', strtotime($endDate . " +5 day"));

        $endorsementDetails = DB::table('policy_endorsement as pe')
                ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('crm_endorsement as ce', 'ce.id', '=', 'pe.endorsement_crm_id')
                ->join('insurer_details as ind', 'ind.id', '=', 'p.insurer_id')
                ->select('pe.*', 'c.name as customerName', 'c.id as customerId', 'ind.insurer_name', 'p.policy_number', 'p.customer_id', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"))
                ->where("pe.approved_date", ">=", $startDate)
                ->where("pe.approved_date", "<=", $approveEndDate)
                ->where("pe.issue_date", ">=", $startDate)
                ->where("pe.issue_date", "<=", $endDate)
                ->orderBy('pe.issue_date', 'asc')
                ->get();

        $requestArray[] = array('Policy no:', 'Endorsement number', 'Type', 'Customer', 'Insurer', 'Issue date', 'Amount', 'Approved date');

        foreach ($endorsementDetails as $result) {

            $requestArray [] = array(
                'Policy no:' => $result->policy_number,
                'Endorsement number' => $result->endorsement_number,
                'Type' => $result->typeString,
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Issue date' => date('d-m-Y', strtotime($result->issue_date)),
                'Amount' => number_format(round(floatval($result->amount), 2), 2),
                'Approved date' => date('d-m-Y', strtotime($result->issue_date))
            );
        }
        $filename = 'endorsementproductiondata_' . date('FY', strtotime($monthdetails)) . date('dh');

        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Endorsement details');
            $excel->sheet('Endorsement', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', storage_path() . "/Confirmation/" . date("FY", strtotime($monthdetails)) . "/Endorsement/");

        return $filename;
    }

    /**
     * 
     * @param type $month
     * @param type $year
     * @param type $filename
     * @param type $type
     * @return type
     */
    public function downloadmonthlyproduction($month, $year, $filename, $type) {
        $startDate = date('Y-m-d', strtotime($year . "-" . $month . "-01"));
        $filePath = '';
        switch ($type) {
            case 1:
                $file = storage_path() . "/Confirmation/" . date("FY", strtotime($startDate)) . "/Policy/" . $filename . ".xlsx";
                $filename = $filename . ".xlsx";
                $filePath = storage_path($filename);
                break;
            case 2:
                $file = storage_path() . "/Confirmation/" . date("FY", strtotime($startDate)) . "/Endorsement/" . $filename . ".xlsx";
                $filename = $filename . ".xlsx";
                $filePath = storage_path($filename);
                break;
            case 3:
                $file = storage_path() . "/Paymentimport/" . date("dmY", strtotime($month)) . "/" . $filename;
                $filePath = storage_path($file);
                break;
        }

        if (file_exists($filePath)) {
             return Response::download($file, $filename, [], 'attachment');
        } else {
            return redirect()->back()->with('error', 'Requested file not found.');
        }

       
    }
}
