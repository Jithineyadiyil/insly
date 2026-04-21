<?php

namespace App\Http\Controllers\Publicdashboard;

use App\Http\Controllers\Controller;
use App\Http\Classes\Salesanalysis;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Description of targetController
 *
 * @author j.mani
 */
class PublicdashboardController extends Controller {

    public $startmonth;
    public $endmonth;
    public $year;

    public function __construct() {
        $now = Carbon::now();
        $now->setWeekStartsAt(0);
        $now->setWeekEndsAt(6);
        $monthStartDate = $now->startOfWeek()->format('Y-m-d H:i');
        $monthEndDate = $now->endOfWeek()->format('Y-m-d H:i');

        $this->startmonth = date('n', strtotime($monthStartDate));
        $this->endmonth = date('n', strtotime($monthEndDate));
        $this->year = date('Y', strtotime($monthStartDate));
    }

    /**
     * 
     * @return type
     */
    public function salesdashboardborData() {

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $this->startmonth;
        $salesAnalysis->endmonth = $this->endmonth;
        $salesAnalysis->year = $this->year;
        $salesAnalysis->adminFlag = true;
        $allTargetDetails = $salesAnalysis->targetDetails();

        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }

        $countArray = [];
        $yearstartDate = date_create(date("Y-01-01") . " 00:00:00");
        $yearendDate = date_create(date("Y-12-31") . "23:59:00");

        $lostArray = array(1 => 0, 3 => 0);
        $rejectedArray = array(1 => 0, 3 => 0);
        $completedArray = array(1 => 0, 3 => 0);
        $underissuanceArray = array(1 => 0, 3 => 0);
        $pendingwithtechArray = array(1 => 0, 3 => 0);
        $newArray = array(1 => 0, 3 => 0);

        $newDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['0', '1'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();
        foreach ($newDetails as $newCount) {
            if ($newCount->type == 1) {
                $newArray[1] = $newCount->count;
            } else {
                $newArray[3] = $newCount->count;
            }
        }
        $countArray['new'] = $newArray;

        $lostDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['10'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();
        foreach ($lostDetails as $lostCount) {
            if ($lostCount->type == 1) {
                $lostArray[1] = $lostCount->count;
            } else {
                $lostArray[3] = $lostCount->count;
            }
        }
        $countArray['lost'] = $lostArray;
        $rejectDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['8'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();
        foreach ($rejectDetails as $rejectCount) {
            if ($rejectCount->type == 1) {
                $rejectedArray[1] = $rejectCount->count;
            } else {
                $rejectedArray[3] = $rejectCount->count;
            }
        }
        $countArray['rejected'] = $rejectedArray;

        $completeDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['8'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();
        foreach ($completeDetails as $completCount) {
            if ($completCount->type == 1) {
                $completedArray[1] = $completCount->count;
            } else {
                $completedArray[3] = $completCount->count;
            }
        }
        $countArray['completed'] = $completedArray;

        $underissuanceDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['11', '12'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();

        foreach ($underissuanceDetails as $issuanceCount) {
            if ($issuanceCount->type == 1) {
                $underissuanceArray[1] = $issuanceCount->count;
            } else {
                $underissuanceArray[3] = $issuanceCount->count;
            }
        }
        $countArray['underissuance'] = $underissuanceArray;

        $pendingDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['2', '3', '4', '5', '6'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->groupBy('r.type')->select(DB::raw("count(id) as count"), 'r.type')->get();

        foreach ($pendingDetails as $pendingCount) {
            if ($pendingCount->type == 1) {
                $pendingwithtechArray[1] = $pendingCount->count;
            } else {
                $pendingwithtechArray[3] = $pendingCount->count;
            }
        }
        $countArray['pendingwithtechnical'] = $pendingwithtechArray;

        $totalRequestDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('count(id) as reqCount'), 'r.type')->groupBy('r.type')->get();
        $countArray['tnew'] = 0;
        $countArray['trenewal'] = 0;
        foreach ($totalRequestDetails as $details) {
            if ($details->type == 1) {
                $countArray['tnew'] = $details->reqCount;
            } else {
                $countArray['trenewal'] = $details->reqCount;
            }
        }




        $targetDetails = $this->getSalesCollection(true);
        $countArray['target'] = $targetDetails['target'];
        $countArray['achieved'] = $targetDetails['achieved'];
        $countArray['requestDetails'] = $this->getRequestDetails();

        $data = array('monthlypremiumDetails' => $allTargetDetails['premiumtargetDetails'], 'monthlyBorDetails' => $allTargetDetails['borDetails'], 'salespersonArray' => $allTargetDetails['salepersonArray'], 'bargraphArray' => $allTargetDetails['bargraphPremiumArray'], 'borbargraph' => $allTargetDetails['bargraphborcount'], 'totalDetails' => $allTargetDetails['totalDetails'], 'totalBorDetails' => $allTargetDetails['totalBorDetails'], 'totalSalesAnalysis' => $allTargetDetails['totalSalesAnalysis'], 'totalBorAnalysis' => $allTargetDetails['totalBorAnalysis'], 'countDetails' => $countArray);
        return view('Publicdashboard/salesdashboardbor', $data);
    }

    /**
     * 
     * @return type
     */
    public function salesdashboardborData_dup() {

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $this->startmonth;
        $salesAnalysis->endmonth = $this->endmonth;
        $salesAnalysis->year = $this->year;
        $salesAnalysis->adminFlag = true;
        $allTargetDetails = $salesAnalysis->targetDetails();

        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }

        $countArray = [];
        //$countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1,3])->whereIn('r.status', ['0', '1', '2', '3', '4', '5', '6', '11', '12', '13'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['completed'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['7', '9'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['open'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['0', '1'])->where('r.created_date', '>=', $startDate)->count();
        $countArray['rejected'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->where('r.status', '=', 8)->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['2', '3', '4', '5', '6', '11', '12', '13'])->count();

        $targetDetails = $this->getSalesCollection();
        $countArray['target'] = $targetDetails['target'];
        $countArray['achieved'] = $targetDetails['achieved'];
        $countArray['requestDetails'] = $this->getRequestDetails();

        $data = array('monthlypremiumDetails' => $allTargetDetails['premiumtargetDetails'], 'monthlyBorDetails' => $allTargetDetails['borDetails'], 'salespersonArray' => $allTargetDetails['salepersonArray'], 'bargraphArray' => $allTargetDetails['bargraphPremiumArray'], 'borbargraph' => $allTargetDetails['bargraphborcount'], 'totalDetails' => $allTargetDetails['totalDetails'], 'totalBorDetails' => $allTargetDetails['totalBorDetails'], 'totalSalesAnalysis' => $allTargetDetails['totalSalesAnalysis'], 'totalBorAnalysis' => $allTargetDetails['totalBorAnalysis'], 'countDetails' => $countArray);
        return view('Publicdashboard/salesdashboardbor', $data);
    }

    /**
     * 
     * @return type
     */
    public function salesdashboardpremiumData() {

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $this->startmonth;
        $salesAnalysis->endmonth = $this->endmonth;
        $salesAnalysis->year = $this->year;
        $salesAnalysis->adminFlag = true;
        $allTargetDetails = $salesAnalysis->targetDetails();

        $data = array('monthlypremiumDetails' => $allTargetDetails['premiumtargetDetails'], 'monthlyBorDetails' => $allTargetDetails['borDetails'], 'salespersonArray' => $allTargetDetails['salepersonArray'], 'bargraphArray' => $allTargetDetails['bargraphPremiumArray'], 'borbargraph' => $allTargetDetails['bargraphborcount'], 'totalDetails' => $allTargetDetails['totalDetails'], 'totalBorDetails' => $allTargetDetails['totalBorDetails'], 'totalSalesAnalysis' => $allTargetDetails['totalSalesAnalysis'], 'totalBorAnalysis' => $allTargetDetails['totalBorAnalysis']);
        return view('Publicdashboard/salesdashboardpremium', $data);
    }

    public function salesrequestcountData() {
        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }

        $countArray = [];
        //$countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1,3])->whereIn('r.status', ['0', '1', '2', '3', '4', '5', '6', '11', '12', '13'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['completed'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['7', '9'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['open'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['0', '1'])->where('r.created_date', '>=', $startDate)->count();
        $countArray['rejected'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->where('r.status', '=', 8)->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['2', '3', '4', '5', '6', '11', '12', '13'])->count();
        $targetDetails = $this->getSalesCollection();
        $countArray['target'] = $targetDetails['target'];
        $countArray['achieved'] = $targetDetails['achieved'];
        $countArray['requestDetails'] = $this->getRequestDetails();

        $data = array('countDetails' => $countArray);
        return view('Publicdashboard/salesdashboardrequest', $data);
    }

    /**
     * 
     * @return type
     */
    private function getSalesCollection($endDate = false) {
        $startDate = date_create(date("Y-01-01") . " 00:00:00");
        if ($endDate) {
            $endDate = date_create(date("Y-m-t") . "23:59:00");
        } else {
            $endDate = date_create(date("Y-12-31") . "23:59:00");
        }


        $startMonth = date_format($startDate, 'n');
        $endMonth = date_format($endDate, 'n');
        $achievedAmount = 0;
        $targetAmount = 0;

        $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'))->whereBetween('month', [$startMonth, $endMonth])->where('year', $this->year)->first();

        if ($targetDetails && count(get_object_vars($targetDetails)) > 0) {
            $targetAmount += $targetDetails->amount;
        }

        $policyDetails = DB::table('policies as p')
                        ->select(\DB::raw('sum(p.gross_amount) as premiumAmount'))
                        ->whereIn('p.policy_status', [2])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->first();

        if ($policyDetails && count(get_object_vars($policyDetails)) > 0) {

            $achievedAmount += $policyDetails->premiumAmount;
        }


        $lifecategoryPolicies = getCreditlifepolicy($startDate, $endDate);

        if ($lifecategoryPolicies && count(get_object_vars($lifecategoryPolicies)) > 0) {


            $achievedAmount += $lifecategoryPolicies->premiumAmount;
        }


        $endorsementDetails = DB::table('policy_intallment as im')
                        ->join('policy_endorsement as pe', function ($ejoin) {
                            $ejoin->on('pe.id', '=', 'im.endorsement_id');
                            $ejoin->where('pe.endorsement_status', 2);
                            $ejoin->where('im.installment_type', '=', 2);
                        })
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->join('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->select(DB::raw('sum(pe.amount) as premiumAmount'))
                        ->where('pe.issue_date', '>=', $startDate)->where('pe.issue_date', '<=', $endDate)->first();

        if ($endorsementDetails && count(get_object_vars($endorsementDetails)) > 0) {
            $achievedAmount += $endorsementDetails->premiumAmount;
        }

        return array('achieved' => $achievedAmount, 'target' => $targetAmount);
    }

    /**
     * 
     * @return type
     */
    private function getRequestDetails() {

        $quoteSqlObj = DB::table('crm_main_table as r')
                        ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                        ->join('crm_request_saleperson as crs', 'r.id', '=', 'crs.crm_id')
                        ->join('users as mu', 'mu.id', '=', 'crs.salesperson_id')
                        ->join('quote as q', 'r.id', '=', 'q.crm_id')
                        ->join('users as u', 'u.id', '=', 'r.assigned_to')
                        ->where('r.status', '=', 4)
                        ->where('mu.department', '=', 'sales')
                        ->select('cs.title as statusString', 'r.*', 'r.id as mainId', DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle"), 'u.name as assigned', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote uploaded'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy uploaded'  when '8' then 'Rejected'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales' when '12' then 'Pending with client' else 'Under issuance' end) AS oldstatusString"), DB::raw("max(q.created_at) as uploadeddate"), DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as salesperson"))->groupBy('r.id')->orderBy('q.created_at', 'desc')
                        ->limit(12)->get();

        return $quoteSqlObj;
    }

    public function technicalboard() {
        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }
        $yearstartDate = date_create(date("Y-01-01") . " 00:00:00");
        $yearendDate = date_create(date("Y-12-31") . "23:59:00");

        $countArray = [];
        //$countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1,3])->whereIn('r.status', ['0', '1', '2', '3', '4', '5', '6', '11', '12', '13'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['technicalreview'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->where('r.status', '=', 2)->count();
        $countArray['pendingwithtechnical'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['3', '5'])->count();
        $countArray['pendingwithsales'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['11', '12'])->count();
        $countArray['underissuance'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['13'])->count();
        $countArray['lost'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['10'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->count();
        $countArray['rejected'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['8'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->count();
        $countArray['completed'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['9'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->count();
        $countArray['quoteuploaded'] = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['4'])->count();

        $countArray['technicalreviewsla'] = $this->calculateSla(2, $startDate, $endDate, true, true);
        $approvesladetails = \DB::table('crm_main_table as mt')
                        ->select(DB::raw('avg(DATEDIFF(mt.date_of_technical_approach,mt.technical_reporting_date) + 1) as avg_time'))
                        ->where('mt.status', '=', 3)->where('mt.technical_reporting_date', '>=', $yearstartDate)->where('mt.technical_reporting_date', '<=', $yearendDate)->first();

        $countArray['pendingwithtechnicalsla'] = $approvesladetails->avg_time;
        $countArray['pendingwithsalessla'] = $this->calculateSla(11, $startDate, $endDate, true, true) + $this->calculateSla(12, $startDate, $endDate, true, true);
        $countArray['underissuancesla'] = $this->calculateSla(13, $startDate, $endDate, false, true);
        $rejectedsladetails = \DB::table('crm_main_table as mt')
                        ->join('crm_request_sla as sla', function ($ejoin) {
                            $ejoin->on('mt.id', '=', 'sla.crm_req_id');
                            $ejoin->where('sla.new_status', '=', 8);
                        })
                        ->select(DB::raw('avg(DATEDIFF(sla.entry_time,mt.technical_reporting_date) + 1) as avg_time'))
                        ->where('mt.status', '=', 8)->where('sla.new_status', '=', 8)->where('mt.technical_reporting_date', '>=', $yearstartDate)->where('mt.technical_reporting_date', '<=', $yearendDate)->first();
        $countArray['rejectedsla'] = $rejectedsladetails->avg_time;
        $quotesladetails = \DB::table('crm_main_table as mt')
                        ->join('crm_request_sla as sla', function ($ejoin) {
                            $ejoin->on('mt.id', '=', 'sla.crm_req_id');
                            $ejoin->where('sla.new_status', '=', 4);
                        })
                        ->select(DB::raw('avg(DATEDIFF(sla.entry_time,mt.date_of_technical_approach) + 1) as avg_time'))
                        ->where('mt.status', '=', 4)->where('mt.technical_reporting_date', '>=', $yearstartDate)->where('mt.technical_reporting_date', '<=', $yearendDate)->first();

        $countArray['quotesla'] = $quotesladetails->avg_time;

        $lostsladetails = \DB::table('crm_main_table as mt')
                        ->join('crm_request_sla as sla', function ($ejoin) {
                            $ejoin->on('mt.id', '=', 'sla.crm_req_id');
                            $ejoin->where('sla.new_status', '=', 10);
                        })
                        ->select(DB::raw('avg(DATEDIFF(sla.entry_time, mt.date_of_technical_approach) + 1) as avg_time'))
                        ->where('mt.status', '=', 10)->where('sla.new_status', '=', 10)->where('mt.technical_reporting_date', '>=', $yearstartDate)->where('mt.technical_reporting_date', '<=', $yearendDate)->first();

        $countArray['lostsla'] = $lostsladetails->avg_time;

        $completesladetails = \DB::table('crm_main_table as mt')
                        ->select(DB::raw('avg(DATEDIFF( mt.closed_date,mt.date_of_technical_approach) + 1) as avg_time'))
                        ->where('mt.status', '=', 9)->where('mt.technical_reporting_date', '>=', $yearstartDate)->where('mt.technical_reporting_date', '<=', $yearendDate)->first();

        $countArray['completesla'] = $completesladetails->avg_time;

        $countArray['request'] = $this->getTechnicalrequestgroupwisecount($yearstartDate, $yearendDate);
        $productionDetailsmonthly = $this->productiodetailMonthly($startDate, $endDate);
        $countArray['productionlobwisemonthly'] = $productionDetailsmonthly['monthlyDetails'];
        $countArray['totalproduction'] = array_sum($productionDetailsmonthly['monthlyDetails']['amountDetails']);
        $totalProductionDetails = $this->getSalesCollection();
        $countArray['achieved'] = $totalProductionDetails['achieved'];
        $countArray['target'] = $totalProductionDetails['target'];

        $startDate = date_create(date("Y-01-01") . " 00:00:00");
        $endDate = date_create(date("Y-12-31") . "23:59:00");
        $productionDetailsyearly = $this->productiodetailYearly($startDate, $endDate);
        $countArray['productionlobwiseyearly'] = $productionDetailsyearly['yearlyDetails'];
        $countArray['yearlyproduction'] = array_sum($productionDetailsyearly['yearlyDetails']['amountDetails']);
        $countArray['productiontypewise'] = $this->getTypewisepremium();
        $query1 = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['3', '4', '10', '11', '12', '13'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('sum(expect_premium) as lostamount'))->first();
        $query2 = DB::table('policies as p')->whereIn('p.policy_status', [1, 2])->where('p.issue_date', '>=', $yearstartDate)->where('p.issue_date', '<=', $yearendDate)->select(DB::raw('(sum(gross_amount)+sum(endorsement_amount)) as amount'))->first();

        $countArray['totallostprice'] = $query1->lostamount;
        $countArray['totalPolicyUplodedprice'] = $query2->amount;

        $totalRequestDetails = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('count(id) as reqCount'), 'r.type')->groupBy('r.type')->get();
        $countArray['new'] = 0;
        $countArray['renewal'] = 0;
        foreach ($totalRequestDetails as $details) {
            if ($details->type == 1) {
                $countArray['new'] = $details->reqCount;
            } else {
                $countArray['renewal'] = $details->reqCount;
            }
        }
        $targetUntilthismonth = $this->getSalesCollection(true);
        $countArray['tillachieved'] = $targetUntilthismonth['achieved'];
        $countArray['tilltarget'] = $targetUntilthismonth['target'];
        $query1 = DB::table('crm_main_table as r')->whereIn('r.type', [1, 3])->whereIn('r.status', ['3', '4', '10', '11', '12', '13'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('count(r.id) as lostcount'))->first();
        $query2 = DB::table('policies as p')->whereIn('p.policy_status', [1, 2])->where('p.issue_date', '>=', $yearstartDate)->where('p.issue_date', '<=', $yearendDate)->select(DB::raw('count(p.id) as policycount'))->first();

        $countArray['totallostcount'] = $query1->lostcount;
        $countArray['totalPolicyUplodedcount'] = $query2->policycount;

        //Renewal convertion details
        $renewalArray = array();
        $rquery1 = DB::table('crm_main_table as r')->whereIn('r.type', [3])->whereIn('r.status', ['3', '4', '10', '11', '12', '13'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('sum(expect_premium) as lostamount'))->first();
        $rquery2 = DB::table('policies as p')->whereIn('p.policy_status', [1, 2])->where('p.previous_policy_id', '>=', 1)->where('p.issue_date', '>=', $yearstartDate)->where('p.issue_date', '<=', $yearendDate)->select(DB::raw('(sum(gross_amount)+sum(endorsement_amount)) as amount'))->first();

        $renewalArray['totallostprice'] = $rquery1->lostamount;
        $renewalArray['totalPolicyUplodedprice'] = $rquery2->amount;

        $rquery1 = DB::table('crm_main_table as r')->whereIn('r.type', [3])->whereIn('r.status', ['3', '4', '10', '11', '12', '13'])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->select(DB::raw('count(r.id) as lostcount'))->first();
        $rquery2 = DB::table('policies as p')->whereIn('p.policy_status', [1, 2])->where('p.previous_policy_id', '>=', 1)->where('p.issue_date', '>=', $yearstartDate)->where('p.issue_date', '<=', $yearendDate)->select(DB::raw('count(p.id) as policycount'))->first();

        $renewalArray['totallostcount'] = $rquery1->lostcount;
        $renewalArray['totalPolicyUplodedcount'] = $rquery2->policycount;

        $data = array('dashboardDetails' => $countArray, 'renewalarray' => $renewalArray);
        return view('Publicdashboard/technicaldashboard', $data);
    }

    /**
     * 
     * @return type
     */
    private function getTechnicalrequestgroupwisecount($yearstartDate, $yearendDate) {
        //show all request count  
        $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.assigned_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name')->whereIn('r.type', [1, 3])->where('r.status', ">=", 2)
                        ->where('roles', 'like', "%ROLE_TECHNICAL%")->where('u.status', '=', '1')->where('u.department', 'like', "%technical%")->whereNotIn('r.assigned_to', [2, 9])->groupBy('r.status', 'r.assigned_to')->orderBy('r.id', 'asc')
                        ->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->get();
        $countArray = array();
        $underprocessArray = [2, 3, 4, 5];
        $completeArray = [7, 9];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 1;
                } else if (in_array($individual->status, $completeArray)) {
                    $individual->status = 2;
                } else {
                    $individual->status = 3;
                }

                if (!array_key_exists($individual->name, $countArray)) {
                    $countArray[$individual->name] = array(0 => 0, 1 => 0, 2 => 0, 3 => 0);
                }
                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
            }
        }

        return $countArray;
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     */
    private function productiodetailMonthly($startDate, $endDate) {


        if ($this->startmonth !== $this->endmonth) {
            $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'), DB::raw('sum(commission) as commission'), 'sales_type')->whereBetween('month', [$this->startmonth, $this->endmonth])->where('year', $this->year)->groupBy('sales_type')->get();
        } else {
            $targetDetails = DB::table('dpib_sales_target as t')->where('month', $this->startmonth)->where('year', $this->year)->get();
        }

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $this->startmonth;
        $salesAnalysis->endmonth = $this->endmonth;
        $salesAnalysis->year = $this->year;
        $monthlyDetails = $salesAnalysis->getSalesCollection($startDate, $endDate);
        $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
        $targetProductions = 0;
        foreach ($targetDetails as $targetDetail) {
            $targetArray[$targetDetail->sales_type] = floor($targetDetail->amount);
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['target'] = $targetDetail->amount;
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
            $targetProductions += $targetDetail->amount;
        }

        /*         * ************************************ Yearly details *************************************************************************** */

        return array('monthlyDetails' => $monthlyDetails, 'targetAmount' => floor($targetProductions));
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     */
    private function productiodetailYearly($startDate, $endDate) {

        $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'), DB::raw('sum(commission) as commission'), 'sales_type')->whereBetween('month', [1, 12])->where('year', $this->year)->groupBy('sales_type')->get();
        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $this->startmonth;
        $salesAnalysis->endmonth = $this->endmonth;
        $salesAnalysis->year = $this->year;

        $yearlyDetails = $salesAnalysis->getSalesCollection($startDate, $endDate);
        $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

        $targetProductions = 0;

        foreach ($targetDetails as $targetDetail) {
            $targetArray[$targetDetail->sales_type] = floor($targetDetail->amount);
            $yearlyDetails['monthlyDetails'][$targetDetail->sales_type]['target'] = $targetDetail->amount;
            $yearlyDetails['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
            $targetProductions += $targetDetail->amount;
        }

        return array('yearlyDetails' => $yearlyDetails);
    }

    private function getTypewisepremium() {
        $startDate = date_create(date("Y-01-01") . " 00:00:00");
        $endDate = date_create(date("Y-12-31") . "23:59:00");
        $achievedAmount = array(1 => 0, 2 => 0);

        $policyDetails = DB::table('policies as p')
                        ->select(\DB::raw('sum(p.gross_amount) as premiumAmount'), 'p.sales_type')
                        ->whereIn('p.policy_status', [2])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->groupBy('p.sales_type')->get();

        if ($policyDetails && count($policyDetails) > 0) {
            foreach ($policyDetails as $details) {
                $achievedAmount[$details->sales_type] += $details->premiumAmount;
            }
        }


        $lifecategoryPolicies = $this->getCreditlifepolicytypewise($startDate, $endDate);

        if ($lifecategoryPolicies && count($lifecategoryPolicies) > 0) {

            foreach ($lifecategoryPolicies as $details) {

                $achievedAmount[$details->sales_type] += $details->premiumAmount;
            }
        }


        $endorsementDetails = DB::table('policy_intallment as im')
                        ->join('policy_endorsement as pe', function ($ejoin) {
                            $ejoin->on('pe.id', '=', 'im.endorsement_id');
                            $ejoin->where('pe.endorsement_status', 2);
                            $ejoin->where('im.installment_type', '=', 2);
                        })
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->select(DB::raw('sum(pe.amount) as premiumAmount'), 'p.sales_type')
                        ->where('pe.issue_date', '>=', $startDate)->where('pe.issue_date', '<=', $endDate)->groupBy('p.sales_type')->get();

        if ($endorsementDetails && count($endorsementDetails) > 0) {

            foreach ($endorsementDetails as $details) {

                $achievedAmount[$details->sales_type] += $details->premiumAmount;
            }
        }


        return array('achieved' => $achievedAmount);
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     * @return type
     */
    private function getCreditlifepolicytypewise($startDate, $endDate) {

        $policyDetails = \DB::table('policy_intallment as im')
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                            $join->where('im.installment_type', '=', 3);
                        })
                        ->leftJoin('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->select(DB::raw('sum(im.amount) as premiumAmount'), 'p.sales_type')
                        ->where('im.due_date', '>=', $startDate)->where('im.due_date', '<=', $endDate)->where('p.policy_type', '=', '4')->groupBy('p.sales_type')->get();

        return $policyDetails;
    }

    /**
     * 
     * @param type $newStatus
     * @param type $startdate
     * @param type $enddate
     * @param type $enddateFlag
     * @param type $noDate
     * @return type
     */
    private function calculateSla($newStatus, $startdate, $enddate, $enddateFlag = false, $noDate = false) {
        $query = \DB::table('crm_main_table as mt')
                ->join('crm_request_sla as sla', 'mt.id', '=', 'sla.crm_req_id')
                ->select(DB::raw('avg(DATEDIFF(now(), sla.entry_time)) as avg_time'))
                ->where('sla.new_status', '=', $newStatus)
                ->where('mt.status', '=', $newStatus)
                ->whereRaw(" sla.id = (select max(id) from crm_request_sla where new_status = ? and `sla`.`crm_req_id` = crm_req_id) ", [$newStatus]);
        if ($noDate) {
            $slaDetails = $query->first();
        } else {
            $query->where('mt.created_date', '>=', $startdate);
            if ($enddateFlag) {
                $query->where('mt.created_date', '<=', $enddate);
            }
            $slaDetails = $query->first();
        }


        return $slaDetails->avg_time;
    }

    public function operationboard() {
        //Request data
        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }
        $yearstartDate = date_create(date("Y-01-01") . " 00:00:00");
        $yearendDate = date_create(date("Y-12-31") . "23:59:00");

        $countArray = [];
        //$countArray['pending'] = DB::table('crm_main_table as r')->whereIn('r.type', [1,3])->whereIn('r.status', ['0', '1', '2', '3', '4', '5', '6', '11', '12', '13'])->where('r.created_date', '>=', $startDate)->where('r.created_date', '<=', $endDate)->count();
        $countArray['open'] = DB::table('crm_endorsement as r')->where('r.delete_status', "=", 0)->whereIn('r.status', [1])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();
        $countArray['pending'] = DB::table('crm_endorsement as r')->where('r.delete_status', "=", 0)->whereIn('r.status', [4, 5])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();
        $countArray['completed'] = DB::table('crm_endorsement as r')->where('r.delete_status', "=", 0)->whereIn('r.status', [3, 6, 7, 8, 9, 10])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();
        $countArray['underprocess'] = DB::table('crm_endorsement as r')->where('r.delete_status', "=", 0)->whereIn('r.status', [2])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();

        //Claim data
        $claimcountArray = [];
        $claimcountArray['open'] = DB::table('policy_claims as r')->whereIn('r.status', [1, 2, 3, 4, 5, 6])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->count();
        $claimcountArray['closed'] = DB::table('policy_claims as r')->whereIn('r.status', [7, 8, 9, 10, 11, 12, 13])->where('r.created_date', '>=', $yearstartDate)->where('r.created_date', '<=', $yearendDate)->count();
        $claimcountArray['countArray'] = $this->getOperationrequestgroupwisecount($yearstartDate, $yearendDate);

        //Complaint count
        $complaintcountArray = [];
        $complaintcountArray['open'] = DB::table('policy_complaints as r')->whereIn('r.request_status', [1])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();
        $complaintcountArray['closed'] = DB::table('policy_complaints as r')->whereIn('r.request_status', [2])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->count();

        $data = array('dashboardDetails' => $countArray, 'claimDetails' => $claimcountArray, 'complaintdetails' => $complaintcountArray);
        return view('Publicdashboard/operationdashboard', $data);
    }

    /**
     * 
     * @return type
     */
    private function getOperationrequestgroupwisecount($yearstartDate, $yearendDate) {

        $allrequestCount = DB::table('crm_endorsement as r')->join('users as u', 'u.id', '=', 'r.assign_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.assign_to', 'u.name')->where('r.delete_status', "=", 0)
                        ->where('roles', 'like', "%ROLE_OPERATION%")->where('r.delete_status', "=", 0)->where('u.status', '=', '1')->whereNotIn('r.created_by', [8, 19])->where('r.created_at', '>=', $yearstartDate)->where('r.created_at', '<=', $yearendDate)->groupBy('r.status', 'r.assign_to')->orderBy('r.id', 'asc')->get();

        $countArray = array();
        $underprocessArray = [2];
        $completeArray = [3, 6, 7, 8];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if ($individual->status == 1) {
                    $individual->status = 1;
                } else if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 2;
                } else if (in_array($individual->status, $completeArray)) {
                    $individual->status = 3;
                } else {
                    $individual->status = 4;
                }

                if (!array_key_exists($individual->name, $countArray)) {
                    $countArray[$individual->name] = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
                }
                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
            }
        }

        return $countArray;
    }

    /**
     * Action for to display the pending operation request 
     * @return type
     */
    public function operationpendingrequestdetails() {

        //Total pending count
        $totalCount = \App\EndorsementCrm::whereIn('status', [1, 2, 4, 5])->where('delete_status','=',0)
                ->count();
        //today pending

        $todaycreatedcount = \App\EndorsementCrm::whereIn('status', [1, 2, 4, 5])->where('delete_status','=',0)
                ->whereDate('created_at', Carbon::today())   // app timezone
                ->count();

        //closed count
        $todayclosedcount = \App\EndorsementCrm::whereIn('status', [6, 9, 10])->where('delete_status','=',0)
                ->whereDate('created_at', Carbon::today())   // app timezone
                ->count();

        $requestcountstatuswise = \App\EndorsementCrm::whereIn('status', [1, 2, 4, 5])
                ->select('status', DB::raw('COUNT(*) as total'))->where('delete_status','=',0)
                ->groupBy('status')
                ->pluck('total', 'status');

        $countArray = array('Open' => 0, 'Underprocess' => 0, 'Pending with client' => 0, 'Pending with insurer' => 0);

        $map = [
            1 => 'Open',
            2 => 'Underprocess',
            4 => 'Pending with insurer',
            5 => 'Pending with client',
        ];

        foreach ($requestcountstatuswise as $status => $total) {
            if (isset($map[$status])) {
                $countArray[$map[$status]] = $total;
            }
        }



        $data = array('totalpending' => $totalCount, 'todaycreated' => $todaycreatedcount, 'countArray' => $countArray, 'closedtoday' => $todayclosedcount);

        return view('Publicdashboard/operationpendingrequestdashboard', $data);
    }
}
