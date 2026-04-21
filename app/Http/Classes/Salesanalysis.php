<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Auth;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend as ChartLegend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

/**
 * Description of Salesanalysis
 *
 * @author j.mani
 */
class Salesanalysis {

    //put your code here
    public $alltargetDetails;
    public $startmonth;
    public $endmonth;
    public $year;
    public $adminFlag;

    function __construct() {
        $this->adminFlag = false;
    }

    public function targetDetails() {


        if ($this->startmonth !== $this->endmonth) {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($this->year . "-" . $this->endmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
            $monthString = date('M', strtotime($startDate)) . "-" . date('M', strtotime($endDate));
        } else {
            $startDate = date("Y-m-d", strtotime($this->year . "-" . $this->startmonth . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
            $monthString = date('M', strtotime($startDate));
        }

        $monthlyProductionDetails = $this->getSalespersonproductionDetails($startDate, $endDate);
        //$monthlyBorDetails = $this->getSalespersonBorDetails($startDate, $endDate, $this->adminFlag = false);
        return $monthlyProductionDetails;
    }

    /**
     *
     * @param type $startDate
     * @param type $endDate
     * @param type $this->adminFlag
     * @return type
     */
    public function getSalespersonproductionDetails($startDate, $endDate) {

        $monthlyPremiumDetails = array();
        $monthlyBorDetails = array();
        $salepersonArray = array();
        $totalDetails = array();
        $totalBorDetails = array();
        if ($this->adminFlag) {
            $allSalepersonDetails = DB::table('users as u')->join('dib_salesperson_targets as t', 't.user_id', '=', 'u.id')->where('u.status', '1')->select('u.id', 'u.name')->where('u.department', '=', 'sales')->whereNotIn('u.id', [ 164])->orderBy('u.name')->groupby('t.user_id')->get();
        } else {
            $allSalepersonDetails = DB::table('users as u')->join('dib_salesperson_targets as t', 't.user_id', '=', 'u.id')->select('u.id', 'u.name')->where('u.status', '1')->where('u.department', '=', 'sales')->where('user_id', Auth::user()->id)->whereNotIn('u.id', [ 164])->orderBy('u.name')->groupby('t.user_id')->get();
        }

        $salesAnalysisArray = array();
        $totalSalesAnalysisArray = array();

        $borAnalysisArray = array();
        $totalBorAnalysis = array();
        $leadcategorycount = array();
        foreach ($allSalepersonDetails as $salesKey => $saleperson) {
            $salepersonArray[$salesKey] = $saleperson->name;
            $totalSalesAnalysisArray['targets'][$salesKey] = 0;
            $totalSalesAnalysisArray['achieved'][$salesKey] = 0;
            $totalBorAnalysis['targets'][$salesKey] = 0;
            $totalBorAnalysis['achieved'][$salesKey] = 0;
            $totalDetails[$saleperson->id] = array('totalproductionAmount' => array(1 => 0, 2 => 0), 'totalcommissionAmount' => array(1 => 0, 2 => 0), 'totalproductiontargets' => 0, 'totalcommissiontargets' => 0, 'name' => $saleperson->name);
            $totalBorDetails[$saleperson->id] = array('totalborCount' => array(1 => 0, 3 => 0), 'totalexpectedpremiumAmount' => array(1 => 0, 3 => 0), 'totalbortargets' => 0, 'totalpremiumamount' => 0, 'name' => $saleperson->name);

            if ($this->startmonth !== $this->endmonth) {
                $query = DB::table('dib_salesperson_targets as t')->select(DB::raw('sum(premium_target) as premiumTarget'), DB::raw('sum(commission_target) as commissionTarget'), DB::raw('sum(bor_target) as borTarget'), 'lob_type', 'user_id')->whereBetween('target_month', [$this->startmonth, $this->endmonth])->where('target_year', $this->year)->groupBy('user_id', 'lob_type');
                $monthString = date('M', strtotime($startDate)) . "-" . date('M', strtotime($endDate));
            } else {

                $query = DB::table('dib_salesperson_targets as t')->select('premium_target as premiumTarget', 'commission_target as commissionTarget', 'bor_target as borTarget', 'lob_type', 'user_id')->where('target_month', $this->startmonth)->where('target_year', $this->year);
                $monthString = date('M', strtotime($startDate));
            }
            $targetDetails = $query->where('t.user_id', $saleperson->id)->get();

            $policyDetails = DB::table('policies as p')
                            ->join('policy_salesperson as ps', 'p.id', '=', 'ps.policy_id')
                            ->select(\DB::raw('sum(p.gross_amount) as premiumAmount'), \DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life'  else 'General'  end) AS policyType"), 'p.policy_type', \DB::raw('sum((select sum(pc.amount)  from policy_commission as pc where pc.policy_id=p.id and pc.distributor_type="diamond")) as commissionAmount'), 'ps.salesperson_id', 'p.sales_type')
                            ->whereIn('p.policy_status', [1, 2])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->where('ps.salesperson_id', $saleperson->id)->groupBy('p.policy_type', 'p.sales_type')->get();

            if (count($targetDetails) > 0) {
                $targetArray = $this->createSalesTargetArray($targetDetails, $totalDetails);
            } else {
                $targetArray = $this->defaultTargetSetting($saleperson->id, $totalDetails);
            }

            $actualLobArray = array(1, 2, 3);
            $lobArray = array();

            if ($policyDetails) {

                foreach ($policyDetails as $key => $details) {
                    $monthlyPremiumDetails[$saleperson->id][$details->policy_type][$details->sales_type]['productionAmount'] = $details->premiumAmount;
                    $monthlyPremiumDetails[$saleperson->id][$details->policy_type][$details->sales_type]['commissionAmount'] = $details->commissionAmount;
                    $monthlyPremiumDetails[$saleperson->id][$details->policy_type][$details->sales_type]['Type'] = $details->policyType;
                    $monthlyPremiumDetails[$saleperson->id][$details->policy_type][$details->sales_type]['salesperson'] = $saleperson->name;
                    $monthlyPremiumDetails[$saleperson->id]['name'] = $saleperson->name;
                    $monthlyPremiumDetails[$saleperson->id][$details->policy_type]['targets'] = $targetArray[$saleperson->id][$details->policy_type];

                    $totalDetails[$saleperson->id]['totalproductionAmount'][$details->sales_type] += $details->premiumAmount;
                    $totalDetails[$saleperson->id]['totalcommissionAmount'][$details->sales_type] += $details->commissionAmount;

                    $salesAnalysisArray[$details->policy_type]['target'][$salesKey] = $targetArray[$saleperson->id][$details->policy_type]['premiumtarget'];
                    $salesAnalysisArray[$details->policy_type]['achieved'][$salesKey] = isset($salesAnalysisArray[$details->policy_type]['achieved'][$salesKey]) ? ($salesAnalysisArray[$details->policy_type]['achieved'][$salesKey] + $details->premiumAmount) : $details->premiumAmount;
                    if (!array_key_exists($details->policy_type, $lobArray)) {
                        $totalSalesAnalysisArray['targets'][$salesKey] += $targetArray[$saleperson->id][$details->policy_type]['premiumtarget'];
                    }
                    $lobArray[$details->policy_type] = $details->policy_type;
                    $totalSalesAnalysisArray['achieved'][$salesKey] += $details->premiumAmount;
                }
                //array_key_exists

                $lifecategoryPolicies = $this->getCreditlifepolicy($startDate, $endDate, $saleperson->id);
            }
//            if ($lifecategoryPolicies) {
//                foreach ($lifecategoryPolicies as $lifedetails) {
//                    $monthlyPremiumDetails[$saleperson->id][4][$lifedetails->sales_type]['productionAmount'] = $lifedetails->premiumAmount;
//                    $monthlyPremiumDetails[$saleperson->id][4][$lifedetails->sales_type]['commissionAmount'] = $lifedetails->commissionAmount;
//                    $monthlyPremiumDetails[$saleperson->id][4][$lifedetails->sales_type]['Type'] = $lifedetails->policyType;
//                    $monthlyPremiumDetails[$saleperson->id][4][$lifedetails->sales_type]['salesperson'] = $saleperson->name;
//                    $monthlyPremiumDetails[$saleperson->id][4]['targets'] = $targetArray[$saleperson->id][4];
//                    $monthlyPremiumDetails[$saleperson->id]['name'] = $saleperson->name;
//
//                    $totalDetails[$saleperson->id]['totalproductionAmount'][$lifedetails->sales_type] += $lifedetails->premiumAmount;
//                    $totalDetails[$saleperson->id]['totalcommissionAmount'][$lifedetails->sales_type] += $lifedetails->commissionAmount;
//
//                    $lobArray[$lifedetails->policy_type] = $lifedetails->policyType;
//                    $salesAnalysisArray[4]['target'][$salesKey] = $targetArray[$saleperson->id][$lifedetails->policy_type]['premiumtarget'];
//                    $salesAnalysisArray[4]['achieved'][$salesKey] = isset($salesAnalysisArray[4]['achieved'][$salesKey]) ? ($salesAnalysisArray[4]['achieved'][$salesKey] + $lifedetails->premiumAmount) : $lifedetails->premiumAmount;
//
//                    if (!array_key_exists($details->policy_type, $lobArray)) {
//                        $totalSalesAnalysisArray['targets'][$salesKey] += $targetArray[$saleperson->id][$lifedetails->policy_type]['premiumtarget'];
//                    }
//                    $totalSalesAnalysisArray['achieved'][$salesKey] += $lifedetails->premiumAmount;
//                }
//            }
            $missingCategory = array_diff($actualLobArray, $lobArray);

            if (count($missingCategory) > 0) {
                foreach ($missingCategory as $category) {
                    $monthlyPremiumDetails[$saleperson->id][$category][1]['productionAmount'] = 0;
                    $monthlyPremiumDetails[$saleperson->id][$category][1]['commissionAmount'] = 0;
                    $monthlyPremiumDetails[$saleperson->id][$category][1]['Type'] = $category;

                    $monthlyPremiumDetails[$saleperson->id][$category]['targets'] = $targetArray[$saleperson->id][$category];

                    $monthlyPremiumDetails[$saleperson->id]['name'] = $saleperson->name;
                    $monthlyPremiumDetails[$saleperson->id][$category][2]['productionAmount'] = 0;
                    $monthlyPremiumDetails[$saleperson->id][$category][2]['commissionAmount'] = 0;
                    $monthlyPremiumDetails[$saleperson->id][$category][2]['Type'] = $category;

                    $salesAnalysisArray[$category]['target'][$salesKey] = $targetArray[$saleperson->id][$category]['premiumtarget'];
                    $salesAnalysisArray[$category]['achieved'][$salesKey] = 0;
                    $totalSalesAnalysisArray['targets'][$salesKey] += $targetArray[$saleperson->id][$category]['premiumtarget'];
                }
            }

            $monthlyBorDetails[$saleperson->id] = $this->getMonthlyBorDetails($saleperson, $startDate, $endDate, $actualLobArray, $targetArray, $salesKey, $borAnalysisArray, $totalBorDetails, $totalBorAnalysis);

            //Lead count categorywise
            if ($saleperson->id != 46) {
                $leadcategorycount[$saleperson->id] = $this->getLeadcategorycount($saleperson, $startDate, $endDate);
            }

            //endforeach
        }

//        echo "<pre>";
//        print_r($monthlyPremiumDetails);exit;

        return array('premiumtargetDetails' => $monthlyPremiumDetails, 'borDetails' => $monthlyBorDetails, 'salepersonArray' => $salepersonArray, 'bargraphPremiumArray' => $salesAnalysisArray, 'bargraphborcount' => $borAnalysisArray, 'totalDetails' => $totalDetails, 'totalBorDetails' => $totalBorDetails, 'totalSalesAnalysis' => $totalSalesAnalysisArray, 'totalBorAnalysis' => $totalBorAnalysis, 'leadcategorycount' => $leadcategorycount);
    }

    /**
     *
     * @param type $startDate
     * @param type $endDate
     * @param type $salepersonId
     * @return type
     */
    public function getCreditlifepolicy($startDate, $endDate, $salepersonId) {


        $policyDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                            $join->where('im.installment_type', '=', 3);
                        })
                        ->join('policy_salesperson as ps', 'p.id', '=', 'ps.policy_id')
                        ->leftJoin('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->select(DB::raw('sum(im.amount) as premiumAmount'), DB::raw('sum(pc.amount) as commissionAmount'), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life' else 'General'  end) AS policyType"), 'p.policy_type', 'p.sales_type')
                        ->where('ps.salesperson_id', $salepersonId)
                        ->where('im.due_date', '>=', $startDate)->where('im.due_date', '<=', $endDate)->where('p.policy_type', '=', '4')->groupBy('p.policy_type', 'p.sales_type')->get();

        return $policyDetails;
    }

    /**
     *
     * @param type $salepersonId
     * @param type $startDate
     * @param type $endDate
     * @param type $actualLobArray
     */
    public function getMonthlyBorDetails($saleperson, $startDate, $endDate, $actualLobArray, $salepersontargets, $salesKey, &$borAnalysisArray, &$totalBorDetails, &$totalBorAnalysis) {

        $salepersonId = $saleperson->id;
        $salesPersonBordetails = DB::table('crm_main_table as crm')
                        ->join('crm_request_saleperson as crs', 'crs.crm_id', '=', 'crm.id')
                        ->select(DB::raw('count(crm.id) as borCount'), DB::raw('sum(crm.expect_premium) as premiumAmount'), 'crm_line_of_business', 'type')->where('crs.salesperson_id', $salepersonId)->whereBetween('crm.created_date', [$startDate, $endDate])->groupBy('crm_line_of_business', 'type')->get();

        $salepersonsuccessDetails = DB::table('crm_main_table as crm')
                        ->join('crm_request_saleperson as crs', 'crs.crm_id', '=', 'crm.id')
                        ->select(DB::raw('count(crm.id) as successCount'), 'crm_line_of_business')->where('crs.salesperson_id', $salepersonId)->whereIn('crm.status', [6, 7, 9, 13])->whereBetween('crm.created_date', [$startDate, $endDate])->groupBy('crm_line_of_business')->get();

        $borDetailsArray = array();
        $lobArray = array();
        $totalBorDetails[$salepersonId]['successcount'] = 0;
        if (count($salesPersonBordetails) > 0) {
            foreach ($salesPersonBordetails as $bordetails) {
                $borDetailsArray[$bordetails->crm_line_of_business][$bordetails->type]['borcount'] = $bordetails->borCount;
                $borDetailsArray[$bordetails->crm_line_of_business][$bordetails->type] ['expectedpremium'] = $bordetails->premiumAmount;
                $borDetailsArray[$bordetails->crm_line_of_business][$bordetails->type] ['type'] = $bordetails->crm_line_of_business;
                $borDetailsArray[$bordetails->crm_line_of_business]['bortarget'] = $salepersontargets[$salepersonId][$bordetails->crm_line_of_business]['bortarget'];
                $borDetailsArray[$bordetails->crm_line_of_business]['successcount'] = 0;

                $borDetailsArray['name'] = $saleperson->name;

                $borAnalysisArray[$bordetails->crm_line_of_business]['target'][$salesKey] = $salepersontargets[$salepersonId][$bordetails->crm_line_of_business]['bortarget'];
                $borAnalysisArray[$bordetails->crm_line_of_business]['achieved'][$salesKey] = isset($borAnalysisArray[$bordetails->crm_line_of_business]['achieved'][$salesKey]) ? ($borAnalysisArray[$bordetails->crm_line_of_business]['achieved'][$salesKey] + $bordetails->borCount) : $bordetails->borCount;
                //Total bor details of each employee
                $totalBorDetails[$salepersonId]['totalborCount'][$bordetails->type] += $bordetails->borCount;
                $totalBorDetails[$salepersonId]['totalexpectedpremiumAmount'][$bordetails->type] += $bordetails->premiumAmount;

                $totalBorDetails[$salepersonId]['totalpremiumamount'] += $bordetails->premiumAmount;

                if (!isset($lobArray[$bordetails->crm_line_of_business])) {
                    $totalBorAnalysis['targets'][$salesKey] += $salepersontargets[$salepersonId][$bordetails->crm_line_of_business]['bortarget'];
                    $totalBorDetails[$salepersonId]['totalbortargets'] += $salepersontargets[$salepersonId][$bordetails->crm_line_of_business]['bortarget'];
                }
                $totalBorAnalysis['achieved'][$salesKey] += $bordetails->borCount;

                $lobArray[$bordetails->crm_line_of_business] = $bordetails->crm_line_of_business;
            }
        }
        if (count($salepersonsuccessDetails) > 0) {

            foreach ($salepersonsuccessDetails as $successdetails) {
                $borDetailsArray[$successdetails->crm_line_of_business]['successcount'] = $successdetails->successCount;
                $totalBorDetails[$salepersonId]['successcount'] += $successdetails->successCount;
            }
        }

        $missingCategory = array_diff($actualLobArray, $lobArray);
        if (count($missingCategory) > 0) {
            foreach ($missingCategory as $category) {
                $borDetailsArray[$category][1]['borcount'] = 0;
                $borDetailsArray[$category][1]['expectedpremium'] = 0;
                $borDetailsArray[$category][1]['Type'] = $category;
                $borDetailsArray[$category]['successcount'] = 0;
                $borDetailsArray[$category][2]['borcount'] = 0;
                $borDetailsArray[$category][2]['expectedpremium'] = 0;
                $borDetailsArray[$category][2]['Type'] = $category;
                $borDetailsArray[$category]['bortarget'] = $salepersontargets[$salepersonId][$category]['bortarget'];
                $borDetailsArray['name'] = $saleperson->name;

                $borAnalysisArray[$category]['target'][$salesKey] = $salepersontargets[$salepersonId][$category]['bortarget'];
                $borAnalysisArray[$category]['achieved'][$salesKey] = 0;

                //Total bor details of each employee

                $totalBorDetails[$salepersonId]['totalbortargets'] += $salepersontargets[$salepersonId][$category]['bortarget'];
                $totalBorDetails[$salepersonId]['totalpremiumamount'] = 0;

                $totalBorAnalysis['targets'][$salesKey] += $salepersontargets[$salepersonId][$category]['bortarget'];
            }
        }

        return $borDetailsArray;
    }

    /**
     *
     * @param type $targetDetails
     * @return type
     */
    private function createSalesTargetArray($targetDetails, &$totalDetails) {
        $targetArray = array();
        foreach ($targetDetails as $target) {

            $targetArray[$target->user_id][$target->lob_type]['premiumtarget'] = $target->premiumTarget;
            $targetArray[$target->user_id][$target->lob_type]['commissiontarget'] = $target->commissionTarget;
            $targetArray[$target->user_id][$target->lob_type]['bortarget'] = $target->borTarget;
            $targetArray[$target->user_id][$target->lob_type]['lobtype'] = $target->lob_type;

            $totalDetails[$target->user_id]['totalproductiontargets'] += $target->premiumTarget;
            $totalDetails[$target->user_id]['totalcommissiontargets'] += $target->commissionTarget;
        }

        return $targetArray;
    }

    /**
     *
     * @param type $premiumDetails
     * @param type $type
     * @return string
     */
    private function createDataArray($type = 1) {
        $premiumDetails = $this->alltargetDetails['premiumtargetDetails'];
        $dataArray = array();
        $dataArray[0][0] = 'Salesperson';
        $dataArray[0][1] = 'Gross amount';
        $dataArray[0][2] = '';
        $dataArray[0][3] = 'Commission';
        $dataArray[0][4] = '';
        $dataArray[0][5] = 'Total';
        $dataArray[0][6] = '';
        $dataArray[0][7] = 'Target';
        $dataArray[0][8] = 'Achievement (%)';

        $dataArray[1][0] = '';
        $dataArray[1][1] = 'New';
        $dataArray[1][2] = 'Renewal';
        $dataArray[1][3] = 'New';
        $dataArray[1][4] = 'Renewal';
        $dataArray[1][5] = 'Sum of Gross amount';
        $dataArray[1][6] = 'Sum of Commission amount';
        $dataArray[1][7] = '';
        $dataArray[1][8] = '';

        $grandTotalProduction_new = 0;
        $grandTotalProduction_renewal = 0;
        $grandTotalCommission_new = 0;
        $grandTotalCommission_renewal = 0;
        $icount = 2;
        foreach ($premiumDetails as $key => $premiumDetail) {
            $newproduction = 0;
            $newcommission = 0;
            $renewalProduction = 0;
            $renewalCommission = 0;

            if (isset($premiumDetail[$type]) && isset($premiumDetail[$type][1])) {
                $newproduction = $premiumDetail[$type][1]['productionAmount'];
                $newcommission = $premiumDetail[$type][1]['commissionAmount'];
                $grandTotalProduction_new = $grandTotalProduction_new + $newproduction;
                $grandTotalCommission_new = $grandTotalCommission_new + $newcommission;
            }
            if (isset($premiumDetail[$type]) && isset($premiumDetail[$type][2])) {
                $renewalProduction = $premiumDetail[$type][2]['productionAmount'];
                $renewalCommission = $premiumDetail[$type][2]['commissionAmount'];
                $grandTotalProduction_renewal = $grandTotalProduction_renewal + $renewalProduction;
                $grandTotalCommission_renewal = $grandTotalCommission_renewal + $renewalCommission;
            }
            $totalProduction = $newproduction + $renewalProduction;
            $totalCommission = $newcommission + $renewalCommission;
            $dataArray[$icount][0] = $premiumDetail['name'];
            $dataArray[$icount][1] = number_format($newproduction, 2, '.', ',');
            $dataArray[$icount][2] = number_format($renewalProduction, 2, '.', ',');
            $dataArray[$icount][3] = number_format($newcommission, 2, '.', ',');
            $dataArray[$icount][4] = number_format($renewalCommission, 2, '.', ',');
            $dataArray[$icount][5] = number_format($totalProduction, 2, '.', ',');
            $dataArray[$icount][6] = number_format($totalCommission, 2, '.', ',');

            $dataArray[$icount][7] = number_format($premiumDetail[$type]['targets']['premiumtarget'], 2, '.', ',');
            $dataArray[$icount][8] = number_format(round(($totalProduction / $premiumDetail[$type]['targets']['premiumtarget']) * 100), 0, '.', ',') . " %";
            $icount++;
        }


        $dataArray[$icount][0] = 'Grand Total';
        $dataArray[$icount][1] = number_format($grandTotalProduction_new, 2, '.', ',');
        $dataArray[$icount][2] = number_format($grandTotalProduction_renewal, 2, '.', ',');
        $dataArray[$icount][3] = number_format($grandTotalCommission_new, 2, '.', ',');
        $dataArray[$icount][4] = number_format($grandTotalCommission_renewal, 2, '.', ',');
        $dataArray[$icount][5] = '';
        $dataArray[$icount][6] = '';
        $dataArray[$icount][7] = '';
        $dataArray[$icount][8] = '';

        $icount++;
        $limit = $icount + 5;
        //Leave one raw before start BOR TARGET DETAILS
        for ($i = $icount; $i <= $limit; $i++) {
            $dataArray[$i][0] = '';
            $dataArray[$i][1] = '';
            $dataArray[$i][2] = '';
            $dataArray[$i][3] = '';
            $dataArray[$i][4] = '';
            $dataArray[$i][5] = '';
            $dataArray[$i][6] = '';
            $dataArray[$i][7] = '';
            $dataArray[$i][8] = '';
            $icount++;
        }


        $this->borDatacreation($dataArray, $icount, $this->alltargetDetails['borDetails'], $type);

        return $dataArray;
    }

    /**
     *
     * @param type $premiumDetails
     * @param type $type
     * @return string
     */
    private function createTotalDataArray() {
        $premiumDetails = $this->alltargetDetails['totalDetails'];
        $dataArray = array();
        $dataArray[0][0] = 'Grand Total';
        $dataArray[0][1] = 'Gross amount';
        $dataArray[0][2] = '';
        $dataArray[0][3] = 'Commission';
        $dataArray[0][4] = '';
        $dataArray[0][5] = 'Total';
        $dataArray[0][6] = '';
        $dataArray[0][7] = 'Target';
        $dataArray[0][8] = 'Achievement (%)';

        $dataArray[1][0] = '';
        $dataArray[1][1] = 'New';
        $dataArray[1][2] = 'Renewal';
        $dataArray[1][3] = 'New';
        $dataArray[1][4] = 'Renewal';
        $dataArray[1][5] = 'Sum of Gross amount';
        $dataArray[1][6] = 'Sum of Commission amount';
        $dataArray[1][7] = '';
        $dataArray[1][8] = '';

        $grandTotalProduction_new = 0;
        $grandTotalProduction_renewal = 0;
        $grandTotalCommission_new = 0;
        $grandTotalCommission_renewal = 0;
        $icount = 2;
        foreach ($premiumDetails as $key => $premiumDetail) {

            $grandTotalProduction_new = $grandTotalProduction_new + $premiumDetail["totalproductionAmount"][1];
            $grandTotalCommission_new = $grandTotalCommission_new + $premiumDetail["totalcommissionAmount"][1];

            $grandTotalProduction_renewal = $grandTotalProduction_renewal + $premiumDetail["totalproductionAmount"][2];
            $grandTotalCommission_renewal = $grandTotalCommission_renewal + $premiumDetail["totalcommissionAmount"][2];

            $totalProduction = $premiumDetail["totalproductionAmount"][1] + $premiumDetail["totalproductionAmount"][2];
            $totalCommission = $premiumDetail["totalcommissionAmount"][1] + $premiumDetail["totalcommissionAmount"][2];

            $dataArray[$icount][0] = $premiumDetail['name'];
            $dataArray[$icount][1] = number_format($premiumDetail["totalproductionAmount"][1], 2, '.', ',');
            $dataArray[$icount][2] = number_format($premiumDetail["totalproductionAmount"][2], 2, '.', ',');
            $dataArray[$icount][3] = number_format($premiumDetail["totalcommissionAmount"][1], 2, '.', ',');
            $dataArray[$icount][4] = number_format($premiumDetail["totalcommissionAmount"][2], 2, '.', ',');
            $dataArray[$icount][5] = number_format($totalProduction, 2, '.', ',');
            $dataArray[$icount][6] = number_format($totalCommission, 2, '.', ',');

            $dataArray[$icount][7] = number_format($premiumDetail["totalproductiontargets"], 2, '.', ',');
            $dataArray[$icount][8] = number_format(round(($totalProduction / $premiumDetail["totalproductiontargets"]) * 100), 0, '.', ',') . " %";
            $icount++;
        }


        $dataArray[$icount][0] = 'Grand Total';
        $dataArray[$icount][1] = number_format($grandTotalProduction_new, 2, '.', ',');
        $dataArray[$icount][2] = number_format($grandTotalProduction_renewal, 2, '.', ',');
        $dataArray[$icount][3] = number_format($grandTotalCommission_new, 2, '.', ',');
        $dataArray[$icount][4] = number_format($grandTotalCommission_renewal, 2, '.', ',');
        $dataArray[$icount][5] = '';
        $dataArray[$icount][6] = '';
        $dataArray[$icount][7] = '';
        $dataArray[$icount][8] = '';

        $icount++;
        $limit = $icount + 5;
        //Leave one raw before start BOR TARGET DETAILS
        for ($i = $icount; $i <= $limit; $i++) {
            $dataArray[$i][0] = '';
            $dataArray[$i][1] = '';
            $dataArray[$i][2] = '';
            $dataArray[$i][3] = '';
            $dataArray[$i][4] = '';
            $dataArray[$i][5] = '';
            $dataArray[$i][6] = '';
            $dataArray[$i][7] = '';
            $dataArray[$i][8] = '';
            $icount++;
        }

        $this->borTotalDatacreation($dataArray, $icount, $this->alltargetDetails['totalBorDetails']);
        $icount++;
        $limit = $icount + 3;
//Leave one raw before start BOR TARGET DETAILS
        for ($i = $icount; $i < $limit; $i++) {
            $dataArray[$i][0] = '';
            $dataArray[$i][1] = '';
            $dataArray[$i][2] = '';
            $dataArray[$i][3] = '';
            $dataArray[$i][4] = '';
            $dataArray[$i][5] = '';
            $dataArray[$i][6] = '';
            $dataArray[$i][7] = '';
            $dataArray[$i][8] = '';
            $icount = $icount + 1;
        }

        $this->leadTotalDatacreation($dataArray, $icount, $this->alltargetDetails['leadcategorycount']);

        return $dataArray;
    }

    /**
     *
     * @param type $spreadsheet
     * @param type $this->alltargetDetails
     * @param type $salespersonCount
     */
    private function generateGeneralSheet(&$spreadsheet, $salespersonCount) {
        $worksheet = $spreadsheet->getActiveSheet();
        $worksheet->setTitle('General');

        $this->cellBorderStyling($worksheet, $salespersonCount);

        $dataArray = $this->createDataArray(1);
        $worksheet->fromArray($dataArray);

        /*         * ************************************************************ GENERAL WORKSHEET ****************************************************************************** */
        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']), // 2010
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']), // 2011
        ];

        $xAxisTickValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $this->alltargetDetails['salepersonArray']), // Q1 to Q4
        ];
        $dataSeriesValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphPremiumArray'][1]['target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphPremiumArray'][1]['achieved']),
        ];

        $series2 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues2) - 1), // plotOrder
                $dataSeriesLabels2, // plotLabel
                $xAxisTickValues2, // plotCategory
                $dataSeriesValues2        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series2->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea2 = new PlotArea(null, [$series2]);
// Set the chart legend
        $legend2 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title2 = new Title('Premium target analysis');
        $yAxisLabel2 = new Title('Value (SAR)');
//
// Create the chart
        $chart2 = new Chart(
                'chart2', // name
                $title2, // title
                $legend2, // legend
                $plotArea2, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel2 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $chart2->setTopLeftPosition('L2');
        $chart2->setBottomRightPosition('AC13');

// Add the chart to the worksheet
        $worksheet->addChart($chart2);

        /*         * **************************************** BOR GRAPH CREATION AREA ************************************************************************************* */
        $this->addBORGraph($worksheet, $salespersonCount, 0);
    }

    private function policyCategorySheets(&$spreadsheet, $salespersonCount, $sheetname, $sheetnumber) {
        $worksheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, $sheetname);

        $spreadsheet->addSheet($worksheet, $sheetnumber);
        $spreadsheet->setActiveSheetIndex($sheetnumber);
        $categoryNumber = $sheetnumber + 1;
        $this->cellBorderStyling($worksheet, $salespersonCount);
        $dataArray = $this->createDataArray($categoryNumber);
        $worksheet->fromArray($dataArray);

        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']), // 2010
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']), // 2011
        ];

        $xAxisTickValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $this->alltargetDetails['salepersonArray']), // Q1 to Q4
        ];
        $dataSeriesValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphPremiumArray'][$categoryNumber]['target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphPremiumArray'][$categoryNumber]['achieved']),
        ];

        $series2 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues2) - 1), // plotOrder
                $dataSeriesLabels2, // plotLabel
                $xAxisTickValues2, // plotCategory
                $dataSeriesValues2        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series2->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea2 = new PlotArea(null, [$series2]);
// Set the chart legend
        $legend2 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title2 = new Title('Premium target analysis');
        $yAxisLabel2 = new Title('Value (SAR)');
//
// Create the chart
        $chart2 = new Chart(
                'chart2', // name
                $title2, // title
                $legend2, // legend
                $plotArea2, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel2 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $endArea = $salespersonCount + 3;
        $chart2->setTopLeftPosition('L2');
        $chart2->setBottomRightPosition('AC' . $endArea);

// Add the chart to the worksheet
        $worksheet->addChart($chart2);
        /*         * **************************************** BOR GRAPH CREATION AREA ************************************************************************************* */
        $this->addBORGraph($worksheet, $salespersonCount, $sheetnumber);
    }

    /**
     *
     * @param type $worksheet
     * @param type $salespersonCount
     */
    private function cellBorderStyling(&$worksheet, $salespersonCount) {
        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setWidth(250, 'pt');
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);

        $worksheet->mergeCells('B1:C1');
        $worksheet->mergeCells('D1:E1');
        $worksheet->mergeCells('F1:G1');

        $worksheet->getStyle('A1:I1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('03A9F3');
        $worksheet->getStyle('A1:A' . $salespersonCount)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A1:I1')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A' . $salespersonCount . ':I' . $salespersonCount)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('I1:I' . $salespersonCount)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));

        //$worksheet->getStyle('D1:D' . $salespersonCount)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('E1:E' . $salespersonCount)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('G1:G' . $salespersonCount)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('C1:C' . $salespersonCount)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        //BOR RELATED TABLE STYLING

        $borCountstart = $salespersonCount + 7;
        $borCountend = $borCountstart + $salespersonCount - 1;
        $worksheet->mergeCells('B' . $borCountstart . ':C' . $borCountstart);
        $worksheet->mergeCells('D' . $borCountstart . ':E' . $borCountstart);
        $worksheet->mergeCells('F' . $borCountstart . ':G' . $borCountstart);

        $worksheet->getStyle('A' . $borCountstart . ':J' . $borCountstart)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('03A9F3');
        $worksheet->getStyle('A' . $borCountstart . ':A' . $borCountend)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A' . $borCountstart . ':J' . $borCountstart)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A' . $borCountend . ':J' . $borCountend)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('J' . $borCountstart . ':J' . $borCountend)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));

        //$worksheet->getStyle('D'.$borCountstart.':D' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('E' . $borCountstart . ':E' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('H' . $borCountstart . ':H' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('C' . $borCountstart . ':C' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        /*         * ******************************************************************************************************************************************************************************** */
        $borCountstart = $borCountend + 4;
        $borCountend = $borCountstart + count($this->alltargetDetails['leadcategorycount']);

        $worksheet->getStyle('A' . $borCountstart . ':F' . $borCountstart)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('03A9F3');
        $worksheet->getStyle('A' . $borCountstart . ':A' . $borCountend)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A' . $borCountstart . ':F' . $borCountstart)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A' . $borCountend . ':F' . $borCountend)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('F' . $borCountstart . ':F' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));

        $worksheet->getStyle('E' . $borCountstart . ':E' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('C' . $borCountstart . ':C' . $borCountend)->getBorders()->getRight()->setBorderStyle(Border::BORDER_THICK)->setColor(new Color('FFFF0000'));
    }

    /**
     *
     * @param type $dataArray
     * @param type $icount
     * @param type $monthlyBorDetails
     * @param type $type
     */
    private function borDatacreation(&$dataArray, $icount, $monthlyBorDetails, $type) {
        $icount++;
        $dataArray[$icount][0] = 'Salesperson';
        $dataArray[$icount][1] = 'No.of BOR';
        $dataArray[$icount][2] = '';
        $dataArray[$icount][3] = 'Estimated Premium';
        $dataArray[$icount][4] = '';
        $dataArray[$icount][5] = 'Total';
        $dataArray[$icount][6] = '';
        $dataArray[$icount][7] = 'Target';

        $dataArray[$icount][8] = 'Achievement (%)';
        $icount++;
        $dataArray[$icount][0] = '';
        $dataArray[$icount][1] = 'New';
        $dataArray[$icount][2] = 'Renewal';
        $dataArray[$icount][3] = 'New';
        $dataArray[$icount][4] = 'Renewal';
        $dataArray[$icount][5] = 'Total No.of BOR';
        $dataArray[$icount][6] = 'Won';
        $dataArray[$icount][7] = 'Sum of Estimated premium';
        $dataArray[$icount][8] = '';
        $dataArray[$icount][9] = '';
        $dataArray[$icount][10] = '';
        $jCount = $icount + 1;

        $grandTotalBOR_new = 0;
        $grandTotalBOR_renewal = 0;
        $grandTotalPremium_new = 0;
        $grandTotalPremium_renewal = 0;
        foreach ($monthlyBorDetails as $borDetails) {
            $newBOR = 0;
            $newPremium = 0;
            $renewalBOR = 0;
            $renewalPremium = 0;

            if (isset($borDetails[$type]) && isset($borDetails[$type][1])) {
                $newBOR = $borDetails[$type][1]['borcount'];
                $newPremium = $borDetails[$type][1]['expectedpremium'];
                $grandTotalBOR_new = $grandTotalBOR_new + $newBOR;
                $grandTotalPremium_new = $grandTotalPremium_new + $newPremium;
            }
            if (isset($borDetails[$type]) && isset($borDetails[$type][3])) {
                $renewalBOR = $borDetails[$type][3]['borcount'];
                $renewalPremium = $borDetails[$type][3]['expectedpremium'];
                $grandTotalBOR_renewal = $grandTotalBOR_renewal + $renewalBOR;
                $grandTotalPremium_renewal = $grandTotalPremium_renewal + $renewalPremium;
            }
            $totalBOR = $newBOR + $renewalBOR;
            $totalPremium = $newPremium + $renewalPremium;

            $dataArray[$jCount][0] = $borDetails['name'];
            $dataArray[$jCount][1] = $newBOR;
            $dataArray[$jCount][2] = $renewalBOR;
            $dataArray[$jCount][3] = number_format($newPremium, 2, '.', ',');
            $dataArray[$jCount][4] = number_format($renewalPremium, 2, '.', ',');
            $dataArray[$jCount][5] = $totalBOR;
            $dataArray[$jCount][6] = $borDetails[$type]['successcount'];
            $dataArray[$jCount][7] = number_format($totalPremium, 2, '.', ',');

            $dataArray[$jCount][8] = $borDetails[$type]['bortarget'];

            $dataArray[$jCount][9] = number_format(round(($totalBOR / $borDetails[$type]['bortarget']) * 100), 0, '.', ',') . " %";
            $jCount++;
        }

        $dataArray[$jCount][0] = 'Grand Total';
        $dataArray[$jCount][1] = $grandTotalBOR_new;
        $dataArray[$jCount][2] = $grandTotalBOR_renewal;
        $dataArray[$jCount][3] = number_format($grandTotalPremium_new, 2, '.', ',');
        $dataArray[$jCount][4] = number_format($grandTotalPremium_renewal, 2, '.', ',');
        $dataArray[$jCount][5] = '';
        $dataArray[$jCount][6] = '';
        $dataArray[$jCount][7] = '';
        $dataArray[$jCount][8] = '';
        $dataArray[$jCount][9] = '';
    }

    /**
     *
     * @param type $dataArray
     * @param type $icount
     * @param type $monthlyBorDetails
     * @param type $type
     */
    private function borTotalDatacreation(&$dataArray, &$icount, $monthlyBorDetails) {
        $icount++;
        $dataArray[$icount][0] = 'Salesperson';
        $dataArray[$icount][1] = 'No.of BOR';
        $dataArray[$icount][2] = '';
        $dataArray[$icount][3] = 'Estimated Premium';
        $dataArray[$icount][4] = '';
        $dataArray[$icount][5] = 'Total';
        $dataArray[$icount][6] = '';
        $dataArray[$icount][7] = 'Target';

        $dataArray[$icount][8] = 'Achievement (%)';
        $icount++;
        $dataArray[$icount][0] = '';
        $dataArray[$icount][1] = 'New';
        $dataArray[$icount][2] = 'Renewal';
        $dataArray[$icount][3] = 'New';
        $dataArray[$icount][4] = 'Renewal';
        $dataArray[$icount][5] = 'Total No.of BOR';
        $dataArray[$icount][6] = 'Won';
        $dataArray[$icount][7] = 'Sum of Estimated premium';
        $dataArray[$icount][8] = '';
        $dataArray[$icount][9] = '';
        $dataArray[$icount][10] = '';
        $jCount = $icount + 1;

        $grandTotalBOR_new = 0;
        $grandTotalBOR_renewal = 0;
        $grandTotalPremium_new = 0;
        $grandTotalPremium_renewal = 0;

        foreach ($monthlyBorDetails as $borDetails) {
            $totalBOR = $borDetails["totalborCount"][1] + $borDetails["totalborCount"][3];
            $totalPremium = $borDetails["totalexpectedpremiumAmount"][1] + $borDetails["totalexpectedpremiumAmount"][3];

            $grandTotalBOR_new = $grandTotalBOR_new + $borDetails["totalborCount"][1];
            $grandTotalBOR_renewal = $grandTotalBOR_renewal + $borDetails["totalborCount"][3];

            $grandTotalPremium_new = $grandTotalPremium_new + $borDetails["totalexpectedpremiumAmount"][1];
            $grandTotalPremium_renewal = $grandTotalPremium_renewal + $borDetails["totalexpectedpremiumAmount"][3];

            $dataArray[$jCount][0] = $borDetails['name'];
            $dataArray[$jCount][1] = $borDetails["totalborCount"][1];
            $dataArray[$jCount][2] = $borDetails["totalborCount"][3];
            $dataArray[$jCount][3] = number_format($borDetails["totalexpectedpremiumAmount"][1], 2, '.', ',');
            $dataArray[$jCount][4] = number_format($borDetails["totalexpectedpremiumAmount"][3], 2, '.', ',');
            $dataArray[$jCount][5] = $totalBOR;
            $dataArray[$jCount][6] = $borDetails['successcount'];
            $dataArray[$jCount][7] = number_format($totalPremium, 2, '.', ',');
            $dataArray[$jCount][8] = $borDetails['totalbortargets'];
            $dataArray[$jCount][9] = number_format(round(($totalBOR / $borDetails['totalbortargets']) * 100), 0, '.', ',') . " %";
            $jCount++;
        }

        $dataArray[$jCount][0] = 'Grand Total';
        $dataArray[$jCount][1] = $grandTotalBOR_new;
        $dataArray[$jCount][2] = $grandTotalBOR_renewal;
        $dataArray[$jCount][3] = number_format($grandTotalPremium_new, 2, '.', ',');
        $dataArray[$jCount][4] = number_format($grandTotalPremium_renewal, 2, '.', ',');
        $dataArray[$jCount][5] = '';
        $dataArray[$jCount][6] = '';
        $dataArray[$jCount][7] = '';
        $dataArray[$jCount][8] = '';
        $dataArray[$jCount][9] = '';
        $icount = $jCount;
    }

    /**
     *
     * @param type $worksheet
     * @param type $this->alltargetDetails
     * @param type $salespersonCount
     * @param type $sheetnumber
     */
    private function addBORGraph(&$worksheet, $salespersonCount, $sheetnumber) {


        $categoryNumber = $sheetnumber + 1;
        $startArea = $salespersonCount + 5;
        $endArea = $startArea + 13;
        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']),
        ];

        $xAxisTickValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $this->alltargetDetails['salepersonArray']),
        ];
        $dataSeriesValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphborcount'][$categoryNumber]['target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['bargraphborcount'][$categoryNumber]['achieved']),
        ];

        $series2 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues2) - 1), // plotOrder
                $dataSeriesLabels2, // plotLabel
                $xAxisTickValues2, // plotCategory
                $dataSeriesValues2        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series2->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea2 = new PlotArea(null, [$series2]);
// Set the chart legend
        $legend2 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title2 = new Title('BOR target analysis');
        $yAxisLabel2 = new Title('BOR Count');
//
// Create the chart
        $chart2 = new Chart(
                'chart2', // name
                $title2, // title
                $legend2, // legend
                $plotArea2, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel2 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $chart2->setTopLeftPosition('L' . $startArea);
        $chart2->setBottomRightPosition('AC' . $endArea);

// Add the chart to the worksheet
        $worksheet->addChart($chart2);
    }

    /**
     *
     * @return Spreadsheet
     */
    public function generateExcelgraph() {
        $salespersonCount = count($this->alltargetDetails['salepersonArray']) + 3;

        $spreadsheet = new Spreadsheet();
        /*         * ************************************************************GENERAL WORKSHEET ****************************************************************************** */
        $this->generateGeneralSheet($spreadsheet, $salespersonCount);

        /*         * ************************************************************GENERAL WORKSHEET ****************************************************************************** */

        /*         * ************************************************************ MEDICAL WORKSHEET ****************************************************************************** */
        $this->policyCategorySheets($spreadsheet, $salespersonCount, 'Medical', 1);

        /*         * ************************************************************ MEDICAL WORKSHEET ****************************************************************************** */

        /*         * ************************************************************ MOTOR WORKSHEET ****************************************************************************** */

        $this->policyCategorySheets($spreadsheet, $salespersonCount, 'Motor', 2);

        /*         * ************************************************************ MOTOR WORKSHEET ****************************************************************************** */
        /*         * ************************************************************ LIFE WORKSHEET ****************************************************************************** */

        // $this->policyCategorySheets($spreadsheet, $salespersonCount, 'Life', 3);

        /*         * ************************************************************ LIFE WORKSHEET ****************************************************************************** */
        /*         * ************************************************************ GRANDTOTAL WORKSHEET ****************************************************************************** */

        $totalWorkSheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, 'Total');

        $spreadsheet->addSheet($totalWorkSheet, 3);
        $spreadsheet->setActiveSheetIndex(3);
        $this->cellBorderStyling($totalWorkSheet, $salespersonCount);

        $dataArray = $this->createTotalDataArray();
        $totalWorkSheet->fromArray($dataArray);

        $dataSeriesLabels1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']), // 2010
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']), // 2011
        ];

        $xAxisTickValues1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $this->alltargetDetails['salepersonArray']), // Q1 to Q4
        ];
        $dataSeriesValues1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['totalSalesAnalysis']['targets']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['totalSalesAnalysis']['achieved']),
        ];

        $series1 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues1) - 1), // plotOrder
                $dataSeriesLabels1, // plotLabel
                $xAxisTickValues1, // plotCategory
                $dataSeriesValues1        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series1->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea1 = new PlotArea(null, [$series1]);
// Set the chart legend
        $legend1 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title1 = new Title('Premium target analysis');
        $yAxisLabel1 = new Title('Value (SAR)');
//
// Create the chart
        $chart1 = new Chart(
                'chart2', // name
                $title1, // title
                $legend1, // legend
                $plotArea1, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel1 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $chart1->setTopLeftPosition('L2');
        $chart1->setBottomRightPosition('AC13');

// Add the chart to the worksheet
        $totalWorkSheet->addChart($chart1);

        /*         * ************************************** BORGRAPH FOR TOTAL PAGE   **************************************************************************************** */
        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']),
        ];

        $xAxisTickValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $this->alltargetDetails['salepersonArray']),
        ];
        $dataSeriesValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['totalBorAnalysis']['targets']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $this->alltargetDetails['totalBorAnalysis']['achieved']),
        ];

        $series2 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues2) - 1), // plotOrder
                $dataSeriesLabels2, // plotLabel
                $xAxisTickValues2, // plotCategory
                $dataSeriesValues2        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series2->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea2 = new PlotArea(null, [$series2]);
// Set the chart legend
        $legend2 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title2 = new Title('BOR target analysis');
        $yAxisLabel2 = new Title('BOR Count');
//
// Create the chart
        $chart2 = new Chart(
                'chart2', // name
                $title2, // title
                $legend2, // legend
                $plotArea2, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel2 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $startArea = $salespersonCount + 5;
        $endArea = $startArea + 13;
        $chart2->setTopLeftPosition('L' . $startArea);
        $chart2->setBottomRightPosition('AC' . $endArea);

// Add the chart to the worksheet
        $totalWorkSheet->addChart($chart2);

        /*         * ************************************************************ GRANDTOTAL WORKSHEET ****************************************************************************** */


        return $spreadsheet;
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     * @return type
     */
    public function getSalesCollection($startDate, $endDate) {


        $monthlyDetails = array(1 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'General', 'target' => 0, 'commission_target' => 0), 2 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Medical', 'target' => 0, 'commission_target' => 0), 3 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Motor', 'target' => 0, 'commission_target' => 0), 4 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Life', 'target' => 0, 'commission_target' => 0));
        $amountArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

        $policyDetails = DB::table('policies as p')
                        ->select(\DB::raw('sum(p.gross_amount)+sum(p.additional_amount) as premiumAmount'), \DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life'  else 'General'  end) AS policyType"), 'p.policy_type', \DB::raw('sum((select sum(pc.amount)  from policy_commission as pc inner join policy_intallment as ins on pc.installment_id=ins.id and ins.installment_type=1 where pc.policy_id=p.id and pc.distributor_type="diamond")) as commissionAmount'))
                        ->whereIn('p.policy_status', [2, 4, 5])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->groupBy('p.policy_type')->get();

        if ($policyDetails) {

            foreach ($policyDetails as $details) {
                $monthlyDetails[$details->policy_type]['policyamount'] = $details->premiumAmount;
                $monthlyDetails[$details->policy_type]['commissionAmount'] = $details->commissionAmount;
                $monthlyDetails[$details->policy_type]['Type'] = $details->policyType;

                $amountArray[$details->policy_type] = $details->premiumAmount;
            }
        }


        $lifecategoryPolicies = getCreditlifepolicy($startDate, $endDate);

        if ($lifecategoryPolicies) {
            $monthlyDetails[4]['policyamount'] = $lifecategoryPolicies->premiumAmount;
            $monthlyDetails[4]['commissionAmount'] = $lifecategoryPolicies->commissionAmount;
            $monthlyDetails[4]['Type'] = $lifecategoryPolicies->policyType;

            $amountArray[4] = $lifecategoryPolicies->premiumAmount;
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
                        ->select(DB::raw('sum(pe.amount)+sum(pe.additional_amount) as premiumAmount'), DB::raw('sum(pc.amount) as commissionAmount'), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life' else 'General'  end) AS policyType"), 'p.policy_type')
                        ->where('pe.issue_date', '>=', $startDate)->where('pe.issue_date', '<=', $endDate)->groupBy('p.policy_type')->get();

        if ($endorsementDetails) {

            foreach ($endorsementDetails as $enddetails) {
                $monthlyDetails[$enddetails->policy_type]['endorsementamount'] = $enddetails->premiumAmount;
                $monthlyDetails[$enddetails->policy_type]['commissionAmount'] = $monthlyDetails[$enddetails->policy_type]['commissionAmount'] + $enddetails->commissionAmount;
                $amountArray[$enddetails->policy_type] = $amountArray[$enddetails->policy_type] + $enddetails->premiumAmount;
            }
        }

        return array('monthlyDetails' => $monthlyDetails, 'amountDetails' => $amountArray);
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     * @return type
     */
    public function getPortfolioDetails($startDate, $endDate) {


        $monthlyDetails = array(1 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'General', 'target' => 0, 'commission_target' => 0), 2 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Medical', 'target' => 0, 'commission_target' => 0), 3 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Motor', 'target' => 0, 'commission_target' => 0), 4 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Life', 'target' => 0, 'commission_target' => 0));
        $amountArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

        $policyDetails = DB::table('policies as p')
                        ->select(\DB::raw('sum(p.gross_amount)+sum(p.additional_amount) as premiumAmount'), \DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life'  else 'General'  end) AS policyType"), 'p.policy_type', \DB::raw('sum((select sum(pc.amount)  from policy_commission as pc inner join policy_intallment as ins on pc.installment_id=ins.id and ins.installment_type=1 where pc.policy_id=p.id and pc.distributor_type="diamond")) as commissionAmount'))
                        ->whereIn('p.policy_status', [2, 4, 5])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->groupBy('p.policy_type')->get();

        if ($policyDetails) {

            foreach ($policyDetails as $details) {
                $monthlyDetails[$details->policy_type]['policyamount'] = $details->premiumAmount;
                $monthlyDetails[$details->policy_type]['commissionAmount'] = $details->commissionAmount;
                $monthlyDetails[$details->policy_type]['Type'] = $details->policyType;

                $amountArray[$details->policy_type] = $details->premiumAmount;
            }
        }


        $lifecategoryPolicies = getCreditlifepolicy($startDate, $endDate);

        if ($lifecategoryPolicies) {
            $monthlyDetails[4]['policyamount'] = $lifecategoryPolicies->premiumAmount;
            $monthlyDetails[4]['commissionAmount'] = $lifecategoryPolicies->commissionAmount;
            $monthlyDetails[4]['Type'] = $lifecategoryPolicies->policyType;

            $amountArray[4] = $lifecategoryPolicies->premiumAmount;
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
                        ->select(DB::raw('sum(pe.amount)+sum(pe.additional_amount) as premiumAmount'), DB::raw('sum(pc.amount) as commissionAmount'), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life' else 'General'  end) AS policyType"), 'p.policy_type')
                        ->where('pe.issue_date', '>=', $startDate)->where('pe.issue_date', '<=', $endDate)->groupBy('p.policy_type')->get();

        if ($endorsementDetails) {

            foreach ($endorsementDetails as $enddetails) {
                $monthlyDetails[$enddetails->policy_type]['endorsementamount'] = $enddetails->premiumAmount;
                $monthlyDetails[$enddetails->policy_type]['commissionAmount'] = $monthlyDetails[$enddetails->policy_type]['commissionAmount'] + $enddetails->commissionAmount;
                $amountArray[$enddetails->policy_type] = $amountArray[$enddetails->policy_type] + $enddetails->premiumAmount;
            }
        }

        return array('monthlyDetails' => $monthlyDetails, 'amountDetails' => $amountArray);
    }

    /**
     * 
     * @param type $salepersonId
     * @param type $startDate
     * @param type $endDate
     * @return type
     */
    public function getLeadcategorycount($saleperson, $startDate, $endDate) {
        $leadcategory = array(1 => 0, 2 => 0, 'call_target' => 0, 'visit_target' => 0, 'name' => $saleperson->name);
        $targetDetails = DB::table('users as u')->leftjoin('lead_category_count_setting as c', 'c.saleperson_id', '=', 'u.id')->select('u.name', 'c.call_count', 'c.visit_count', DB::raw('sum(c.call_count) as call_count'), DB::raw('sum(c.visit_count) as visit_count'))->where('u.status', '1')->where('c.saleperson_id', $saleperson->id)->whereBetween('c.month', [$this->startmonth, $this->endmonth])->where('c.year', '=', $this->year)->get();
        if (count($targetDetails) > 0) {
            $leadcategory['call_target'] = $targetDetails[0]->call_count;
            $leadcategory['visit_target'] = $targetDetails[0]->visit_count;
            $leadcategory['name'] = $targetDetails[0]->name;
        }

        $countDetails = DB::table('customers')->select(DB::raw('count(id) as categorycount'), 'source')->where('sales_person', $saleperson->id)->whereRaw('date(created_at) >=? and date(created_at) <=?', [$startDate, $endDate])->groupBy('source')->get();
        if (count($countDetails) > 0) {
            foreach ($countDetails as $details) {
                if ($details->source == 'call') {
                    $leadcategory[1] = $details->categorycount;
                } else {
                    $leadcategory[2] = $details->categorycount;
                }
            }
        }
        return $leadcategory;
    }

    /**
     *
     * @param type $dataArray
     * @param type $icount
     * @param type $monthlyBorDetails
     * @param type $type
     */
    private function leadTotalDatacreation(&$dataArray, $icount, $leadcategorycount) {

        $dataArray[$icount][0] = 'Salesperson';
        $dataArray[$icount][1] = 'Call';
        $dataArray[$icount][2] = 'Visit';
        $dataArray[$icount][3] = 'Call target';
        $dataArray[$icount][4] = 'Visit target';
        $dataArray[$icount][5] = 'Achievement (%)';

        $icount++;

        foreach ($leadcategorycount as $key => $leadDetails) {
            $totalLead = $leadDetails[1] + $leadDetails[2];
            $totalLeadtarget = $leadDetails["call_target"] + $leadDetails["visit_target"];
            $dataArray[$icount][0] = $leadDetails['name'];
            $dataArray[$icount][1] = ($leadDetails[1] != '') ? $leadDetails[1] : 0;
            $dataArray[$icount][2] = ($leadDetails[2] != '') ? $leadDetails[2] : 0;
            $dataArray[$icount][3] = $leadDetails["call_target"];
            $dataArray[$icount][4] = $leadDetails["visit_target"];
            $dataArray[$icount][5] = ($totalLead > 0 && $totalLeadtarget > 0) ? number_format(round(($totalLead / $totalLeadtarget) * 100), 0, '.', ',') . " %" : 0;
            $icount++;
        }
    }

    /**
     * Default target setting
     * @param type $salepersonId
     * @param type $totalDetails
     * @return int
     */
    private function defaultTargetSetting($salepersonId, &$totalDetails) {
        $targetArray = [];
        for ($i = 1; $i <= 4; $i++) {
            $targetArray[$salepersonId][$i]['premiumtarget'] = 0;
            $targetArray[$salepersonId][$i]['commissiontarget'] = 0;
            $targetArray[$salepersonId][$i]['bortarget'] = 0;
            $targetArray[$salepersonId][$i]['lobtype'] = 0;

            $totalDetails[$salepersonId]['totalproductiontargets'] += 0;
            $totalDetails[$salepersonId]['totalcommissiontargets'] += 0;
        }

        return $targetArray;
    }
}
