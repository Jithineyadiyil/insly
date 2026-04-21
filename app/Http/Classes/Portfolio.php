<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Illuminate\Support\Carbon;
use App\Http\Classes\Salesanalysis;
use Excel;

class Portfolio {

    public $start;
    public $end;
    public $currentyear;

    public function grosspremiumfilter($month1, $month2, $year) {


        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
            $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'), DB::raw('sum(commission) as commission'), 'sales_type')->whereBetween('month', [$month1, $month2])->where('year', $year)->groupBy('sales_type')->get();
            $monthString = date('M', strtotime($startDate)) . "-" . date('M', strtotime($endDate));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
            $targetDetails = DB::table('dpib_sales_target as t')->where('month', $month1)->where('year', $year)->get();
            $monthString = date('M', strtotime($startDate));
        }
        $this->start = $startDate;
        $this->end = $endDate;
        $this->currentyear = $year;

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $month1;
        $salesAnalysis->endmonth = $month2;
        $salesAnalysis->year = $year;

        $monthlyDetails = $salesAnalysis->getPortfolioDetails($startDate, $endDate);
        $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

        foreach ($targetDetails as $targetDetail) {
            $targetArray[$targetDetail->sales_type] = floor($targetDetail->amount);
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['target'] = $targetDetail->amount;
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
        }

        /**  previous year data * */
        $salesAnalysis->startmonth = $month1;
        $salesAnalysis->endmonth = $month2;
        $salesAnalysis->year = $year - 1;
        $newstartDate = $startDate;
        $newenddate = $endDate;
        $startDate = date('Y-m-d', strtotime($newstartDate . ' -1 year'));
        $endDate = date('Y-m-d', strtotime($newenddate . ' -1 year'));

        $targetDetails = DB::table('dpib_sales_target as t')->where('month', $month1)->where('year', $salesAnalysis->year)->get();

        $monthlyDetailsprevious = $salesAnalysis->getPortfolioDetails($startDate, $endDate);
        $targetArrayprevious = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

        foreach ($targetDetails as $targetDetail) {
            $targetArrayprevious[$targetDetail->sales_type] = floor($targetDetail->amount);
            $monthlyDetailsprevious['monthlyDetails'][$targetDetail->sales_type]['target'] = $targetDetail->amount;
            $monthlyDetailsprevious['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
        }

        /**  previous year data * */
        ######################################################################### 


        return array('status' => true, 'currentmonth' => $monthlyDetails, 'lastyearsametime' => $monthlyDetailsprevious);
    }

    public function insurerpremiumdetails($month1, $month2, $year) {

        $previousyear = $year - 1;
        $medicalArray = array();
        $generalArray = array();
        $motorArray = array();
        $lifeArray = array();
        $medicalTotalArray = array(1 => 0, 2 => 0);
        $generalTotalArray = array(1 => 0, 2 => 0);
        $motorTotalArray = array(1 => 0, 2 => 0);
        $lifeTotalArray = array(1 => 0, 2 => 0);
        $totalthisyear = 0;
        $totalpreviousyear = 0;

        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }

        $currentyearproductionDetails = $this->insurergrosspremiumDetails($startDate, $endDate);
        //Previous year data
        $previousstartdate = date('Y-m-d', strtotime('-1 year', strtotime($startDate)));
        $previousenddate = date('Y-m-d', strtotime('-1 year', strtotime($endDate)));
        $previousyearproductionDetails = $this->insurergrosspremiumDetails($previousstartdate, $previousenddate);

        $allinsurerdetails = array();

        foreach ($currentyearproductionDetails as $key => $currentyear) {

            $allinsurerdetails[$currentyear->insurer_name][$year] = (isset($allinsurerdetails[$currentyear->insurer_name][$year])) ? $allinsurerdetails[$currentyear->insurer_name][$year] + $currentyear->premiumAmount : $currentyear->premiumAmount;
            $totalthisyear = $totalthisyear + $currentyear->premiumAmount;

            switch ($currentyear->policy_type) {

                case 1:
                    //GENERAL
                    $generalArray[$currentyear->insurer_name][$year] = $currentyear->premiumAmount;
                    $generalArray[$currentyear->insurer_name][$previousyear] = 0;
                    $generalTotalArray[1] = $generalTotalArray[1] + $currentyear->premiumAmount;

                    break;
                case 2:
                    //MEDICAL
                    $medicalArray[$currentyear->insurer_name][$year] = $currentyear->premiumAmount;
                    $medicalArray[$currentyear->insurer_name][$previousyear] = 0;
                    $medicalTotalArray[1] = $medicalTotalArray[1] + $currentyear->premiumAmount;

                    break;
                case 3:
                    //MOTOR
                    $motorArray[$currentyear->insurer_name][$year] = $currentyear->premiumAmount;
                    $motorArray[$currentyear->insurer_name][$previousyear] = 0;
                    $motorTotalArray[1] = $motorTotalArray[1] + $currentyear->premiumAmount;

                    break;
                case 4:
                    //LIFE
                    $lifeArray[$currentyear->insurer_name][$year] = $currentyear->premiumAmount;
                    $lifeArray[$currentyear->insurer_name][$previousyear] = 0;
                    $lifeTotalArray[1] = $lifeTotalArray[1] + $currentyear->premiumAmount;

                    break;
                default:


                    break;
            }
        }



        foreach ($previousyearproductionDetails as $key => $previousyeardata) {

            $totalpreviousyear = $totalpreviousyear + $previousyeardata->premiumAmount;

            $allinsurerdetails[$previousyeardata->insurer_name][$previousyear] = (isset($allinsurerdetails[$previousyeardata->insurer_name][$previousyear])) ? $allinsurerdetails[$previousyeardata->insurer_name][$previousyear] + $previousyeardata->premiumAmount : $previousyeardata->premiumAmount;

            switch ($previousyeardata->policy_type) {

                case 1:
                    //GENERAL

                    $generalArray[$previousyeardata->insurer_name][$previousyear] = $previousyeardata->premiumAmount;
                    if (!isset($generalArray[$previousyeardata->insurer_name][$year]))
                        $generalArray[$previousyeardata->insurer_name][$year] = 0;

                    $generalTotalArray[2] = $generalTotalArray[2] + $previousyeardata->premiumAmount;

                    break;
                case 2:
                    //MEDICAL

                    $medicalArray[$previousyeardata->insurer_name][$previousyear] = $previousyeardata->premiumAmount;
                    if (!isset($medicalArray[$previousyeardata->insurer_name][$year]))
                        $medicalArray[$previousyeardata->insurer_name][$year] = 0;

                    $medicalTotalArray[2] = $medicalTotalArray[2] + $previousyeardata->premiumAmount;
                    break;
                case 3:
                    //MOTOR
                    $motorArray[$previousyeardata->insurer_name][$previousyear] = $previousyeardata->premiumAmount;
                    if (!isset($motorArray[$previousyeardata->insurer_name][$year]))
                        $motorArray[$previousyeardata->insurer_name][$year] = 0;

                    $motorTotalArray[2] = $motorTotalArray[2] + $previousyeardata->premiumAmount;

                    break;
                case 4:
                    //LIFE
                    $lifeArray[$previousyeardata->insurer_name][$previousyear] = $previousyeardata->premiumAmount;
                    if (!isset($lifeArray[$previousyeardata->insurer_name][$year]))
                        $lifeArray[$previousyeardata->insurer_name][$year] = 0;

                    $lifeTotalArray[2] = $lifeTotalArray[2] + $previousyeardata->premiumAmount;

                    break;
                default:


                    break;
            }
        }

        return array('motordetails' => $motorArray, 'medicaldetails' => $medicalArray, 'generaldetails' => $generalArray, 'lifedetails' => $lifeArray, 'generaltotal' => $generalTotalArray, 'medicaltotal' => $medicalTotalArray, 'motortotal' => $motorTotalArray, 'lifetotal' => $lifeTotalArray, 'allinsurerdetails' => $allinsurerdetails, 'thisyear' => $totalthisyear, 'previousyear' => $totalpreviousyear, 'currentyear' => $year);
    }

    /**
     * 
     * @param type $startDate
     * @param type $endDate
     * @return type
     */
    private function insurergrosspremiumDetails($startDate, $endDate) {

        $productionDetails = DB::table('policy_intallment as im')
                ->join('policies as p', function ($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->leftJoin('policy_endorsement as pe', function ($leftjoin) {
                    $leftjoin->on('pe.id', '=', 'im.endorsement_id');
                    $leftjoin->whereIn('im.installment_type', [1, 2, 3]);
                })
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->select('p.*', DB::raw('sum(im.amount)+sum(im.additional_amount) as premiumAmount'), 'ins.insurer_name', 'p.id as mainId', DB::raw("(select concat('[',group_concat(JSON_OBJECT('id', pc.sales_person_id,'status',ps.approved_status)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"),
                        'im.additional_amount as additionalFee', 'ip.product_name_ar')
                ->whereRaw('(pe.endorsement_status=2 or pe.endorsement_status is null)');
        $amountDetails = $productionDetails->whereBetween(DB::raw("if(im.`installment_type`=2,pe.issue_date,p.issue_date)"), [$startDate . ' 00:00', $endDate . ' 23:59'])->groupBy('p.insurer_id', 'p.policy_type')->orderBy('p.insurer_id', 'asc')->orderBy('im.amount', 'desc')->get();

        return $amountDetails;
    }

    /**
     * 
     * @param type $month1
     * @param type $month2
     * @param type $year
     * @return type
     */
    public function renewalratiodetails($month1, $month2, $year) {
        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }

        //new policy details
        $newpolicyDetails = DB::table("policies as p")
                        ->select(DB::raw("(select concat('[',group_concat(JSON_OBJECT('id', sp.salesperson_id)),']' ) from policy_salesperson as sp  where sp.policy_id=p.id) as salesPerson"), DB::raw("(select sum(amount)+sum(additional_amount) from policy_intallment where installment_type=1 and policy_id=p.id) as installamount"), DB::raw("(select sum(ins.amount) from policy_intallment as ins join policy_endorsement as pe on ins.endorsement_id = pe.id and pe.endorsement_status=2 and ins.installment_type=2 where ins.policy_id=p.id) as endorsement"))
                        ->whereNull("p.previous_policy_id")
                        ->whereIn("p.policy_status", [2, 4, 5])
                        ->whereBetween("p.issue_date", [$startDate . ' 00:00', $endDate . ' 23:59'])->get();
        //lost policies detaisl
        $lostpolicies = DB::table("policies as p")
                        ->join('crm_main_table as mt', 'mt.renewal_policy_id', '=', 'p.id')
                        ->select(DB::raw("(select concat('[',group_concat(sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=mt.id) as salesPerson"), 'mt.expect_premium as amount')
                        ->whereIn("p.policy_status", [2, 4, 5])
                        ->where("mt.status", 10)
                        ->whereBetween("p.end_date", [$startDate . ' 00:00', $endDate . ' 23:59'])->get();

        //Renewal policy details
        $renewalpolicyDetails = DB::table("policies as p")
                        ->join('crm_main_table as mt', function ($join) {
                            $join->on('mt.id', '=', 'p.crm_id');
                            $join->where('mt.type', 3);
                        })
                        ->select(DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=mt.id) as salesPerson"), DB::raw("(select sum(amount) from policy_intallment where installment_type=1 and policy_id=p.id) as installamount"), DB::raw("(select sum(ins.amount) from policy_intallment as ins join policy_endorsement as pe on ins.endorsement_id = pe.id and pe.endorsement_status=2 and ins.installment_type=2 where ins.policy_id=p.id) as endorsement"))
                        ->whereIn("p.policy_status", [2, 4, 5])
                        ->whereBetween("p.issue_date", [$startDate . ' 00:00', $endDate . ' 23:59'])->get();

        $firstarray = array();
        $secondarray = [];
        $secondarray['renewal']['direct'] = 0;
        $secondarray['renewal']['sales'] = 0;
        $secondarray['renewal']['total'] = 0;

        $secondarray['lost']['direct'] = 0;
        $secondarray['lost']['sales'] = 0;
        $secondarray['lost']['total'] = 0;

        $secondarray['sales']['ratio'] = 0;
        $secondarray['direct']['ratio'] = 0;
        $secondarray['total']['ratio'] = 0;

        $firstarray['newcount'] = count($newpolicyDetails);
        $firstarray['renewalcount'] = count($renewalpolicyDetails);
        $firstarray['newcountper'] = (count($newpolicyDetails) > 0) ? round((count($newpolicyDetails) / (count($newpolicyDetails) + count($renewalpolicyDetails))) * 100, 2) : 0;

        $firstarray['newamountper'] = 0;

        $firstarray['renewalcountper'] = (count($renewalpolicyDetails) > 0) ? round((count($renewalpolicyDetails) / (count($newpolicyDetails) + count($renewalpolicyDetails))) * 100, 2) : 0;
        $firstarray['renewalamountper'] = 0;
        $firstarray['newamount'] = 0;
        $firstarray['renewalamount'] = 0;

        foreach ($newpolicyDetails as $policies) {
            $firstarray['newamount'] = $firstarray['newamount'] + $policies->installamount + $policies->endorsement;
        }

        foreach ($renewalpolicyDetails as $policies) {
            $firstarray['renewalamount'] = $firstarray['renewalamount'] + $policies->installamount + $policies->endorsement;
            if ($policies->salesPerson != '') {
                $salepersonarray = (array) $policies->salesPerson;
                if (in_array(46, $salepersonarray)) {

                    $secondarray['renewal']['direct'] = $secondarray['renewal']['direct'] + $policies->installamount + $policies->endorsement;
                } else {
                    $secondarray['renewal']['sales'] = $secondarray['renewal']['sales'] + $policies->installamount + $policies->endorsement;
                }
            } else {
                $secondarray['renewal']['direct'] = $secondarray['renewal']['direct'] + $policies->installamount + $policies->endorsement;
            }
        }



        $firstarray['newamountper'] = ($firstarray['newamount'] > 0) ? round(($firstarray['newamount'] / ($firstarray['newamount'] + $firstarray['renewalamount'])) * 100, 2) : 0;
        $firstarray['renewalamountper'] = ($firstarray['renewalamount'] > 0) ? round(($firstarray['renewalamount'] / ($firstarray['newamount'] + $firstarray['renewalamount'])) * 100, 2) : 0;

        foreach ($lostpolicies as $policies) {
            if ($policies->salesPerson != '') {
                $salepersonarray = (array) $policies->salesPerson;

                if (in_array(46, $salepersonarray)) {

                    $secondarray['lost']['direct'] = $secondarray['lost']['direct'] + $policies->amount;
                } else {
                    $secondarray['lost']['sales'] = $secondarray['lost']['sales'] + $policies->amount;
                }
            } else {
                $secondarray['lost']['direct'] = $secondarray['lost']['direct'] + $policies->amount;
            }
        }

        $secondarray['renewal']['total'] = $secondarray['renewal']['direct'] + $secondarray['renewal']['sales'];
        $secondarray['lost']['total'] = $secondarray['lost']['direct'] + $secondarray['lost']['sales'];

        $secondarray['sales']['ratio'] = ($secondarray['renewal']['sales'] > 0) ? round(($secondarray['renewal']['sales'] / ($secondarray['renewal']['sales'] + $secondarray['lost']['sales'])) * 100, 2) : 0;
        $secondarray['direct']['ratio'] = ($secondarray['renewal']['direct'] > 0) ? round(($secondarray['renewal']['direct'] / ($secondarray['renewal']['direct'] + $secondarray['lost']['direct'])) * 100, 2) : 0;
        $secondarray['total']['ratio'] = ($secondarray['renewal']['total'] > 0) ? round(($secondarray['renewal']['total'] / ($secondarray['renewal']['total'] + $secondarray['lost']['total'])) * 100, 2) : 0;
        return array('firstarray' => $firstarray, 'secondarray' => $secondarray, 'currentyear' => $year);
    }

    /**
     * 
     * @param type $month1
     * @param type $month2
     * @param type $year
     * @return type
     */
    public function conversionratiodetails($month1, $month2, $year) {
        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
        }
        //Secured policy details



        $securedpolicydetails = DB::table("policies as p")
                        ->join('crm_main_table as mt', function ($join) {
                            $join->on('mt.id', '=', 'p.crm_id');
                            $join->whereIn('mt.type', [1, 3]);
                        })
                        ->select(DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=mt.id) as salesPerson"), DB::raw("(select sum(amount) from policy_intallment where installment_type=1 and policy_id=p.id) as installamount"), DB::raw("(select sum(ins.amount) from policy_intallment as ins join policy_endorsement as pe on ins.endorsement_id = pe.id and pe.endorsement_status=2 and ins.installment_type=2 where ins.policy_id=p.id) as endorsement"))
                        ->whereIn("p.policy_status", [1, 2, 4, 5])
                        ->whereBetween("p.issue_date", [$startDate . ' 00:00', $endDate . ' 23:59'])->get();

        $underissuancecrmdetails = DB::table('crm_main_table as r')->leftJoin('policies as p', function ($join) {
                            $join->on('r.renewal_policy_id', '=', 'p.id');
                        })->whereIn('r.type', [1, 3])->whereIn('r.status', ['13'])
                        ->whereRaw('( IF(r.renewal_policy_id !="",p.end_date,r.created_date)  >=?   AND    IF(r.renewal_policy_id !="",p.end_date,r.created_date)  <=?)', [$startDate, $endDate])
                        ->select('r.id', 'p.id as policyId', "r.expect_premium as expectpremium", DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->get();

        $securedArray = [];
        $securedArray['direct']['amount'] = 0;
        $securedArray['direct']['count'] = 0;
        $securedArray['sales']['amount'] = 0;
        $securedArray['sales']['count'] = 0;
        foreach ($securedpolicydetails as $policies) {

            if ($policies->salesPerson != '') {
                $salepersonarray = (array) $policies->salesPerson;
                if (in_array(46, $salepersonarray)) {

                    $securedArray['direct']['amount'] = $securedArray['direct']['amount'] + $policies->installamount + $policies->endorsement;
                    $securedArray['direct']['count'] = $securedArray['direct']['count'] + 1;
                } else {
                    $securedArray['sales']['amount'] = $securedArray['sales']['amount'] + $policies->installamount + $policies->endorsement;
                    $securedArray['sales']['count'] = $securedArray['sales']['count'] + 1;
                }
            } else {
                $securedArray['direct']['amount'] = $securedArray['direct']['amount'] + $policies->installamount + $policies->endorsement;
                $securedArray['direct']['count'] = $securedArray['direct']['count'] + 1;
            }
        }

        //underissuance request  
        foreach ($underissuancecrmdetails as $policies) {

            if ($policies->salesPerson != '') {
                $salepersonarray = (array) $policies->salesPerson;
                if (in_array(46, $salepersonarray)) {

                    $securedArray['direct']['amount'] = $securedArray['direct']['amount'] + $policies->expectpremium;
                    $securedArray['direct']['count'] = $securedArray['direct']['count'] + 1;
                } else {
                    $securedArray['sales']['amount'] = $securedArray['sales']['amount'] + $policies->expectpremium;
                    $securedArray['sales']['count'] = $securedArray['sales']['count'] + 1;
                }
            } else {
                $securedArray['direct']['amount'] = $securedArray['direct']['amount'] + $policies->expectpremium;
                $securedArray['direct']['count'] = $securedArray['direct']['count'] + 1;
            }
        }


        $lostcrmdetails = DB::table('crm_main_table as r')->leftJoin('policies as p', function ($join) {
                    $join->on('r.renewal_policy_id', '=', 'p.id');
                })->whereIn('r.type', [1, 3])->whereIn('r.status', ['10'])->whereRaw(' ( IF(r.renewal_policy_id !="",p.end_date,r.created_date)  >=?   AND    IF(r.renewal_policy_id !="",p.end_date,r.created_date)  <=?)', [$startDate, $endDate])->select(DB::raw("r.expect_premium as expectpremium"), DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->get();

        $lostArray = [];
        $lostArray['direct']['amount'] = 0;
        $lostArray['direct']['count'] = 0;
        $lostArray['sales']['amount'] = 0;
        $lostArray['sales']['count'] = 0;
        foreach ($lostcrmdetails as $policies) {

            if ($policies->salesPerson != '') {
                $salepersonarray = (array) $policies->salesPerson;
                if (in_array(46, $salepersonarray)) {

                    $lostArray['direct']['amount'] = $lostArray['direct']['amount'] + $policies->expectpremium;
                    $lostArray['direct']['count'] = $lostArray['direct']['count'] + 1;
                } else {
                    $lostArray['sales']['amount'] = $lostArray['sales']['amount'] + $policies->expectpremium;
                    $lostArray['sales']['count'] = $lostArray['sales']['count'] + 1;
                }
            } else {
                $lostArray['direct']['amount'] = $lostArray['direct']['amount'] + $policies->expectpremium;
                $lostArray['direct']['count'] = $lostArray['direct']['count'] + 1;
            }
        }


        return array('firstarray' => $securedArray, 'secondarray' => $lostArray, 'currentyear' => $year);
    }

    /**
     * 
     * @param type $quarter
     * @return type
     */
    public function salespersonperformanceratio($quarter) {
        $year = date('Y');
        $quarters = [
            1 => ['start' => "{$year}-01-01", 'end' => "{$year}-03-31"],
            2 => ['start' => "{$year}-04-01", 'end' => "{$year}-06-30"],
            3 => ['start' => "{$year}-07-01", 'end' => "{$year}-09-30"],
            4 => ['start' => "{$year}-10-01", 'end' => "{$year}-12-31"],
        ];

        $targetMonths = [
            1 => [1, 2, 3],
            2 => [4, 5, 6],
            3 => [7, 8, 9],
            4 => [10, 11, 12],
        ];

        $currentquarter = "Q{$quarter}"; // Simplified quarter naming
        $startdate = $quarters[$quarter]['start'];
        $enddate = $quarters[$quarter]['end'];
        $quartermonths = $targetMonths[$quarter];
        $salepersonarray = array();
        $salepersondetails = DB::table('users as u')->join('dib_salesperson_targets as t', function ($join) {
                    $join->on('t.user_id', '=', 'u.id');
                    $join->where('u.status', '=', "1");
                    $join->where('u.user_type', '=', 'user');
                    $join->where('u.department', '=', 'sales');
                })->select('u.id', 'u.name', DB::raw("sum(t.premium_target) as premiumtarget"), DB::raw("sum(t.commission_target) as commissiontarget"), 't.premium_target as monthlytarget')->where('target_year', $year)->whereIn('target_month', $quartermonths)->groupBy('u.id')->get();
        $totalArray = [];
        $totalArray['name'] = 'Total';
        $totalArray['securedamount'] = 0;
        $totalArray['lostamount'] = 0;
        $totalArray['monthlyavarage'] = 0;
        $totalArray['monthlytarget'] = 0;
        $totalArray['quartertarget'] = 0;
        $totalArray['achieveratio'] = 0;
        $totalArray['conversionratio'] = 0;

        $totalArray['securedrenewalamount'] = 0;
        $totalArray['securedrenewalamount'] = 0;
        $totalArray['lostrenewalamount'] = 0;

        foreach ($salepersondetails as $saleperson) {

            $securedpolicydetails = DB::table("policies as p")
                            ->select(DB::raw("sum((select sum(amount) from policy_intallment where installment_type=1 and policy_id=p.id)) as installamount"), DB::raw("sum((select sum(ins.amount) from policy_intallment as ins join policy_endorsement as pe on ins.endorsement_id = pe.id and pe.endorsement_status=2 and ins.installment_type=2 where ins.policy_id=p.id)) as endorsement"))
                            ->whereIn("p.policy_status", [1, 2, 4, 5])
                            ->whereRaw("(select count(ps.salesperson_id) from policy_salesperson as ps where ps.policy_id = p.id and ps.approved_status=2 and ps.salesperson_id=?)>0", $saleperson->id)
                            ->whereBetween("p.issue_date", [$startdate . ' 00:00', $enddate . ' 23:59'])->first();

            $salepersonarray[$saleperson->id]["name"] = $saleperson->name;
            $salepersonarray[$saleperson->id]["quartertarget"] = $saleperson->premiumtarget;
            $salepersonarray[$saleperson->id]["monthlytarget"] = $saleperson->premiumtarget / 3;
            $salepersonarray[$saleperson->id]["securedamount"] = 0;
            $salepersonarray[$saleperson->id]["securedrenewalamount"] = 0;

            $totalArray['quartertarget'] = $totalArray['quartertarget'] + $saleperson->premiumtarget;

            if ($securedpolicydetails && count(get_object_vars($securedpolicydetails)) > 0) {
                $salepersonarray[$saleperson->id]["securedamount"] = $salepersonarray[$saleperson->id]["securedamount"] + $securedpolicydetails->installamount;
            }

            $underissuancecrmdetails = DB::table('crm_main_table as r')
                            ->whereIn('r.type', [1, 3])
                            ->whereIn('r.status', ['13'])
                            ->whereRaw('( r.created_date >= ? and r.created_date <= ? and ((select count(ps.salesperson_id) from crm_request_saleperson as ps where ps.crm_id = r.id  and ps.salesperson_id=?)>0))', [$startdate, $enddate, $saleperson->id])->select('r.id', DB::raw("sum(r.expect_premium) as expectpremium"))->first();
            if ($underissuancecrmdetails && count(get_object_vars($underissuancecrmdetails)) > 0) {
                $salepersonarray[$saleperson->id]["securedamount"] = $salepersonarray[$saleperson->id]["securedamount"] + $underissuancecrmdetails->expectpremium;
            }



            $lostcrmdetails = DB::table('crm_main_table as r')->leftJoin('policies as p', function ($join) {
                                $join->on('r.renewal_policy_id', '=', 'p.id');
                            })
                            ->whereIn('r.type', [1, 3])
                            ->whereIn('r.status', ['10'])
                            ->whereRaw('(IF(r.renewal_policy_id !="",p.end_date,r.created_date)  >= ?  AND  IF(r.renewal_policy_id !="",p.end_date,r.created_date)  <= ?)', [$startdate, $enddate])
                            ->whereRaw('((select count(ps.salesperson_id) from crm_request_saleperson as ps where ps.crm_id = r.id  and ps.salesperson_id=?) > 0) ', $saleperson->id)
                            ->select('r.id', DB::raw("sum(r.expect_premium) as expectpremium"), DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->first();
            if ($lostcrmdetails && count(get_object_vars($lostcrmdetails)) > 0) {
                $salepersonarray[$saleperson->id]["lostamount"] = $lostcrmdetails->expectpremium;
            }

            $totalArray['securedamount'] = $totalArray['securedamount'] + $salepersonarray[$saleperson->id]["securedamount"];
            $totalArray['lostamount'] = $totalArray['lostamount'] + $salepersonarray[$saleperson->id]["lostamount"];

            $totalArray['monthlytarget'] = $totalArray['monthlytarget'] + $salepersonarray[$saleperson->id]["monthlytarget"];
            $totalArray['monthlyavarage'] = ($totalArray['securedamount'] > 0) ? $totalArray['monthlyavarage'] + ($totalArray['securedamount'] / 3) : $totalArray['monthlyavarage'];

            //secured renewal details
            $securedrenewalunderissuance = DB::table('crm_main_table as r')->leftJoin('policies as p', function ($join) {
                                $join->on('r.renewal_policy_id', '=', 'p.id');
                            })
                            ->whereIn('r.type', [3])
                            ->whereIn('r.status', ['13'])
                            ->whereRaw('(IF(r.renewal_policy_id !="",p.end_date,r.created_date)  >= ?  AND  IF(r.renewal_policy_id !="",p.end_date,r.created_date)  <= ?)', [$startdate, $enddate])
                            ->whereRaw('((select count(ps.salesperson_id) from crm_request_saleperson as ps where ps.crm_id = r.id  and ps.salesperson_id=?) > 0) ', $saleperson->id)
                            ->select('r.id', DB::raw("sum(r.expect_premium) as expectpremium"), DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->first();

            if ($securedrenewalunderissuance && count(get_object_vars($securedrenewalunderissuance)) > 0) {
                $salepersonarray[$saleperson->id]["securedrenewalamount"] = $securedrenewalunderissuance->expectpremium;
            }

            $securedrenewalcompleted = DB::table('crm_main_table as r')->join('policies as p', function ($join) {
                                $join->on('r.renewal_policy_id', '=', 'p.id');
                            })
                            ->whereIn('r.type', [3])
                            ->whereIn('r.status', ['13'])
                            ->whereIn('p.policy_status', [1, 2, 4, 5])
                            ->whereRaw('p.issue_date >=? and p.issue_date <=?', [$startdate, $enddate])
                            ->whereRaw('((select count(ps.salesperson_id) from crm_request_saleperson as ps where ps.crm_id = r.id  and ps.salesperson_id=?) > 0) ', $saleperson->id)
                            ->select('r.id', DB::raw("sum(p.gross_amount) as expectpremium"), DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->first();
            if ($securedrenewalcompleted && count(get_object_vars($securedrenewalcompleted)) > 0) {
                $salepersonarray[$saleperson->id]["securedrenewalamount"] = $salepersonarray[$saleperson->id]["securedrenewalamount"] + $securedrenewalcompleted->expectpremium;
            }
            //lost renewal details
            $lostrenewalcrmdetails = DB::table('crm_main_table as r')->leftJoin('policies as p', function ($join) {
                                $join->on('r.renewal_policy_id', '=', 'p.id');
                            })
                            ->whereIn('r.type', [3])
                            ->whereIn('r.status', ['10'])
                            ->whereRaw('(IF(r.renewal_policy_id !="",p.end_date,r.created_date)  >= ?  AND  IF(r.renewal_policy_id !="",p.end_date,r.created_date)  <= ?)', [$startdate, $enddate])
                            ->whereRaw('((select count(ps.salesperson_id) from crm_request_saleperson as ps where ps.crm_id = r.id  and ps.salesperson_id=?) > 0) ', $saleperson->id)
                            ->select('r.id', DB::raw("sum(r.expect_premium) as expectpremium"), DB::raw("(select concat('[',group_concat( sp.salesperson_id),']' ) from crm_request_saleperson as sp  where sp.crm_id=r.id) as salesPerson"))->first();

            if ($lostrenewalcrmdetails && count(get_object_vars($lostrenewalcrmdetails)) > 0) {
                $salepersonarray[$saleperson->id]["lostrenewalamount"] = $lostrenewalcrmdetails->expectpremium;
            }

            $totalArray['securedrenewalamount'] = $totalArray['securedrenewalamount'] + $salepersonarray[$saleperson->id]["securedrenewalamount"];
            $totalArray['lostrenewalamount'] = $totalArray['lostrenewalamount'] + $salepersonarray[$saleperson->id]["lostrenewalamount"];
        }

        return array('salesdetails' => $salepersonarray, 'currentyear' => $year, 'quarter' => $quarter, 'currentquarter' => $currentquarter, 'totalarray' => $totalArray);
    }
}
