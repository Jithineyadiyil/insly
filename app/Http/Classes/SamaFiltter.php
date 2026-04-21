<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Illuminate\Support\Carbon;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of RequestFiltter
 *
 * @author j.mani
 */
class SamaFiltter {



    public function getAllInstallmentDetails($request) {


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
                ->select("im.amount as premiumAmount","p.id as policyId"  ,"im.vat_amount as vatAmount","im.additional_amount as additionalFee",   'ins.insurer_name', 'ip.product_name',   
                        'ins.insurer_name_ar','ins.id as insurerId','p.previous_policy_id','ip.product_name','ip.product_name_ar','p.product_id','ip.category',DB::raw("(select amount from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as salesCommissionamount"))
                ->whereRaw('(pe.endorsement_status=2 or pe.endorsement_status is null)');

 
            $whereArray = [];
            $whererawArray =[];
            $whereexistArray =[];
            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $productionDetails->whereBetween(DB::raw("if(im.`installment_type`=2,pe.issue_date,p.issue_date)"), [$request->get('ins_startDate') . ' 00:00', $request->get('ins_endDate') . ' 23:59']);

                    $keystring = 'if(im.`installment_type`=2,pe.issue_date,p.issue_date) between "' . $request->get("ins_startDate") . ' 00:00' . '" and "' . $request->get("ins_endDate") . ' 23:59' . '"';
                    // $sessionWhereCondition['betweenCondition'][$keystring][] = $request->get('ins_startDate');
                    // $sessionWhereCondition['betweenCondition'][$keystring][] = $request->get('ins_endDate');
                    $sessionWhereCondition['whereraw'] = $keystring;
                } elseif ($request->get('ins_startDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_startDate') . ' 00:00'];
                } elseif ($request->get('ins_endDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_endDate') . ' 23:59'];
                } else {
                    
                }
            }



//END DATE SETTING
            if ($request->get('enddatecheck')) {
                if ($request->get('end_startDate') != '' && $request->get('end_endDate') != '') {
                    $productionDetails->whereBetween('p.end_date', [$request->get('end_startDate') . ' 00:00', $request->get('end_endDate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_startDate') . ' 00:00';
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_endDate') . ' 23:59';
                } elseif ($request->get('end_startDate') != '') {
                    $whereArray[] = ['im.end_date', '=', $request->get('end_startDate') . ' 00:00'];
                } elseif ($request->get('end_endDate') != '') {
                    $whereArray[] = ['im.end_date', '=', $request->get('end_endDate') . ' 23:59'];
                } else {
                    
                }
            }
            //INCEPTION DATE
            if ($request->get('inceptioncheck')) {
                if ($request->get('startdate') != '' && $request->get('enddate') != '') {
                    $productionDetails->whereBetween('im.start_date', [$request->get('startdate') . ' 00:00', $request->get('enddate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['im.start_date'][] = $request->get('startdate') . ' 00:00';
                    $sessionWhereCondition['betweenCondition']['im.start_date'][] = $request->get('enddate') . ' 23:59';
                } elseif ($request->get('startdate') != '') {
                    $whereArray[] = ['im.start_date', '=', $request->get('startdate') . ' 00:00'];
                } elseif ($request->get('enddate') != '') {
                    $whereArray[] = ['im.start_date', '=', $request->get('enddate') . ' 23:59'];
                } else {
                    
                }
            }





            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }
            if ($request->has('post_status') && $request->get('post_status') != '') {
                $whereArray[] = ['pe.endorsement_status', '=', $request->get('post_status')];
            }
            if ($request->has('insurer') && $request->get('insurer') != '') {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurer')];
            }


            if ($request->has('product') && $request->get('product') != '') {
                $whereArray[] = ['p.product_id', '=', $request->get('product')];
            }

            if (count($whereArray) > 0) {
                $productionDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
             if (count($whererawArray) > 0) {
                 $sessionWhereCondition['whereRaw'] = json_encode($whererawArray);
            }
             if (count($whereexistArray) > 0) {
                 $sessionWhereCondition['whereExist'] = $whereexistArray;
            }
            
            
            


           // $resultArray = $productionDetails->groupBy('p.insurer_id')->orderBy('p.id')->get();
            $resultArray = $productionDetails->orderBy('p.id')->get();
//            dd($productionDetails->toSql(),$productionDetails->getBindings());
       

        return $resultArray;
    }


}
