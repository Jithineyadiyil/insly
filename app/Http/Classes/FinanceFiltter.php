<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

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
class FinanceFiltter {

    public $officearray = array();

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getFinanceRequest($request, $filterflag = false) {

        $invoiceDetails = DB::table('policy_invoice as iv')
                ->join('policies as p', 'p.id', '=', 'iv.policy_id')
                ->leftJoin('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('policy_invoice_payment as ip', 'ip.invoice_id', 'iv.id')
                ->select('iv.*', 'ip.payment_date as paymentDate', 'p.*', 'c.*', DB::raw("(select management_type from invoice_bebt_management as dbm where dbm.invoice_id=iv.id order by dbm.id desc limit 1) AS lastAction"), DB::raw("(select dbm.created_date from invoice_bebt_management as dbm where dbm.invoice_id=iv.id order by dbm.id desc limit 1) AS lastactionDate"), DB::raw("(select dbm.info from invoice_bebt_management as dbm where dbm.invoice_id=iv.id order by dbm.id desc limit 1) AS remarks"), DB::raw("(case iv.paid_status when '0' then 'Invoice Created' when '1' then 'Paid'  end) AS invoiceStatusString"), 'p.customer_id as customerId', 'iv.id as invoiceId');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('invoicefilter_' . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $invoiceDetails);
            $resultArray = $requestObj->orderBy('iv.generated_date', 'asc')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $invoiceDetails->whereBetween('iv.invoice_due_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['iv.invoice_due_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['iv.invoice_due_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['iv.invoice_due_date', '=', $request->get('startDate')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['iv.invoice_due_date', '=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }
            if ($request->get('invoice_status') != '') {
                $status = json_decode($request->get('invoice_status'));
                if (is_array($status)) {
                    $invoiceDetails->whereIn('iv.paid_status', $status);
                    $sessionWhereCondition['inCondition']['iv.paid_status'] = json_encode($status);
                } else {
                    $whereArray[] = ['iv.paid_status', $status];
                }
            }
            if (count($whereArray) > 0) {
                $invoiceDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('invoicefilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $invoiceDetails->orderBy('iv.generated_date', 'asc')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $conditionFilter
     * @param type $quoteRequest
     * @return type
     */
    private function generateQuery($conditionFilter, $quoteRequest) {

        if (count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $quoteRequest->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $quoteRequest->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'wheredate':
                        $quoteRequest->whereDate(json_decode($conditionval));
                        break;
                    case 'whereraw':

                        $quoteRequest->whereRaw($conditionval);
                        break;
                    case 'whereExist':
                        //dd($conditionval);
                        foreach ($conditionval as $inKey => $inVal) {
                            $quoteRequest->whereRaw($inVal);
                        }
                        break;
                        break;

                    default:
                        $quoteRequest->where(json_decode($conditionval));
                }
            }
        }
        return $quoteRequest;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getEndorsementRequest($request, $sessionName, $filterflag = false) {


        $productionDetails = DB::table('policy_intallment as im')
                ->join('policy_endorsement as pe', function ($ejoin) {
                    $ejoin->on('pe.id', '=', 'im.endorsement_id');
                    $ejoin->where('pe.endorsement_status', 2);
                    $ejoin->where('im.installment_type', '=', 2);
                })
                ->join('policies as p', function ($join) {
            $join->on('im.policy_id', '=', 'p.id');
            $join->whereIn('p.policy_status', [2, 4, 5]);
        });
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
            $productionDetails->join('policy_commission as bpc', function ($bjoin) {
                        $bjoin->on('bpc.installment_id', '=', 'im.id');
                        $bjoin->where('bpc.distributor_type', '=', 'sales person');
                    })
                    ->join('users as u', function ($ujoin) {
                        $ujoin->on('bpc.sales_person_id', '=', 'u.id');
                        $ujoin->whereRaw("u.office_flag like 2");
                    });
        }
        $productionDetails->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->select('p.*', DB::raw('im.amount as premiumAmount'), 'pe.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'pe.start_date as endorsementStart', DB::raw('im.vat_amount as endorsementvatAmount'), 'pe.issue_date as endorsementIssuedate', 'ip.product_name', 'im.due_date as endorsementDuedate', 'c.id_code as idCode', DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), DB::raw("(case im.collect_by  when '1' then 'Broker' when '2' then 'Insurer'  when '3' then 'Retailer' else 'premium financier'  end) AS collectionType"),
                        DB::raw("(select concat('[',group_concat(JSON_OBJECT('name', sp.name,'commission',pc.percentage,'amount',pc.amount,'status',ps.approved_status)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"),
                        DB::raw("(case pe.endorsement_status  when '3' then 'Rejectd' when '2' then 'Approved' else 'Waiting for approval'  end) AS endorsementStatus"), 'pe.reject_reason',
                        DB::raw("(select amount from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as salesCommissionamount"),
                        DB::raw("(select percentage from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as diamondcommission"),
                        DB::raw("(SELECT name FROM users as au  where au.id=p.assigned_by) as assignedby"),
                        DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"),
                        'pe.issue_date as endorsementissue', 'im.additional_amount as additionalFee', 'dc.province', 'dc.region', 'dc.city', 'ip.product_name_ar', 'ins.insurer_name_ar');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $productionDetails);
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
                $resultArray = $requestObj->groupBy('im.id')->orderBy('pe.id')->get();
            } else {
                $resultArray = $requestObj->orderBy('pe.id')->get();
            }
        } else {
            $whereArray = [];
            $whererawArray = [];
            $whereexistArray = [];
            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $productionDetails->whereBetween('pe.issue_date', [$request->get('ins_startDate') . ' 00:00', $request->get('ins_endDate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('ins_startDate') . ' 00:00';
                    $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('ins_endDate') . ' 23:59';
                } elseif ($request->get('ins_startDate') != '') {
                    $whereArray[] = ['pe.issue_date', '=', $request->get('ins_startDate') . ' 00:00'];
                } elseif ($request->get('ins_endDate') != '') {
                    $whereArray[] = ['pe.issue_date', '=', $request->get('ins_endDate') . ' 23:59'];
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
            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                $productionDetails->whereRaw(' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =?) ', $request->get('salesperson'));
                $whereexistArray[] = ' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =' . $request->get('salesperson') . ' )';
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
            Session::forget($sessionName . Auth::user()->id);
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
                $resultArray = $productionDetails->groupBy('im.id')->orderBy('p.id')->get();
            } else {
                $resultArray = $productionDetails->orderBy('p.id')->get();
            }

            // dd($productionDetails->toSql(),$productionDetails->getBindings());
        }

        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getProductionRequest($request, $sessionName, $filterflag = false) {

        $productionDetails = DB::table('policy_intallment as im')
                ->join('policies as p', function ($join) {
            $join->on('im.policy_id', '=', 'p.id');
            $join->whereIn('p.policy_status', [2, 4, 5]);
        });
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
            $productionDetails->join('policy_commission as bpc', function ($bjoin) {
                        $bjoin->on('bpc.installment_id', '=', 'im.id');
                        $bjoin->where('bpc.distributor_type', '=', 'sales person');
                    })
                    ->join('users as u', function ($ujoin) {
                        $ujoin->on('bpc.sales_person_id', '=', 'u.id');
                        $ujoin->whereRaw("u.office_flag like 2");
                    });
        }

        $productionDetails->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->select('p.*', DB::raw('im.amount as premiumAmount'), 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'p.start_date as inceptiondate', DB::raw('im.vat_amount as policyvatAmount'), 'p.issue_date as policyissuedate', 'im.due_date as endorsementDuedate', 'c.id_code as idCode', DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), 'ip.product_name as productName', DB::raw("(case im.collect_by  when '1' then 'Broker' when '2' then 'Insurer'  when '3' then 'Retailer' else 'premium financier'  end) AS collectionType"), DB::raw("(select concat('[',group_concat(JSON_OBJECT('name', sp.name,'commission',pc.percentage,'amount',pc.amount,'status',ps.approved_status)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"), DB::raw("(select amount from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as salesCommissionamount"), DB::raw("(select percentage from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1 ) as diamondcommission"), 'im.additional_amount as additionalFee', 'c.email as customerEmail', 'c.phone as customerPhone', 'c.mobile as customerMobile', 'dc.province', 'dc.region', 'dc.city', 'ip.product_name_ar', 'ins.insurer_name_ar', 
                        DB::raw("(SELECT name FROM users as au  where au.id=p.assigned_by ) as assignedby"))
                ->whereIn('im.installment_type', [1, 3]);
Log::info('filterflag', ['data' => $filterflag]);
        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            
            Log::info('saved json data.', ['data' => Session::get($sessionName . Auth::user()->id)]);
            $requestObj = $this->generateQuery($conditionFilter, $productionDetails);
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
                $resultArray = $requestObj->groupBy('im.id')->orderBy('p.id')->get();
            } else {
                $resultArray = $requestObj->orderBy('p.id')->get();
            }
        } else {
            $whereArray = [];
            $whererawArray = [];
            $whereexistArray = [];
            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $productionDetails->whereBetween('p.issue_date', [$request->get('ins_startDate') . ' 00:00', $request->get('ins_endDate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_startDate') . ' 00:00';
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_endDate') . ' 23:59';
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
                    $whereArray[] = ['p.end_date', '=', $request->get('end_startDate') . ' 00:00'];
                } elseif ($request->get('end_endDate') != '') {
                    $whereArray[] = ['p.end_date', '=', $request->get('end_endDate') . ' 23:59'];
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
                $whereArray[] = ['p.policy_status', '=', $request->get('post_status')];
            }
            if ($request->has('insurer') && $request->get('insurer') != '') {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurer')];
            }

            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                //$whereArray[] = ['pc.sales_person_id', '=', $request->get('salesperson')];
                $productionDetails->whereRaw(' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =?) ', $request->get('salesperson'));
                $whereexistArray[] = ' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =' . $request->get('salesperson') . ' )';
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

            Session::forget($sessionName . Auth::user()->id);
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));
            Log::info('Processing data.', ['data' => $sessionWhereCondition]);

            //dd($productionDetails->toSql(),$productionDetails->getBindings());
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {

                //dd($productionDetails->groupBy('im.id')->orderBy('p.id')->toSql(),$productionDetails->groupBy('im.id')->orderBy('p.id')->getBindings());
                $resultArray = $productionDetails->groupBy('im.id')->orderBy('p.id')->get();
            } else {
                $resultArray = $productionDetails->orderBy('p.id')->get();
            }
        }




        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getInstallmentRequest($request, $filterflag = false) {

        $installmentDetails = DB::table('policy_intallment as im')
                ->join('policies as p', function ($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product', 'insurance_product.id', '=', 'p.product_id')
                ->select('p.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'p.issue_date as policyissuedate', 'im.end_date as instEnddate', 'im.due_date as instDuedate', 'im.amount as instAmount', 'im.vat_amount as instVatamount', 'im.vat_percentage as instvatpercentage', 'im.paid_status as instPaidstatus', 'insurance_product.product_name', 'im.id as insId')
                ->whereIn('im.installment_type', [1, 3]);

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('financeinstallment_' . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $installmentDetails);
            $resultArray = $requestObj->orderBy('im.due_date')->get();
        } else {
            $whereArray = [];

            $sessionWhereCondition = [];
            if ($request->get('intallment_type') !== null && $request->get('intallment_type') == 0) {
                $whereArray[] = ['im.paid_status', '=', 0];
            }
            if ($request->get('intallment_type') == 1) {
                $whereArray[] = ['im.paid_status', '=', $request->get('intallment_type')];
            }


            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $installmentDetails->whereBetween('im.due_date', [date('Y-m-d', strtotime($request->get('startDate'))), date('Y-m-d', strtotime($request->get('endDate')))]);
                $sessionWhereCondition['betweenCondition']['im.due_date'][] = date('Y-m-d', strtotime($request->get('startDate')));
                $sessionWhereCondition['betweenCondition']['im.due_date'][] = date('Y-m-d', strtotime($request->get('endDate')));
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['im.due_date', '=', date('Y-m-d', strtotime($request->get('startDate')))];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['im.due_date', '=', date('Y-m-d', strtotime($request->get('endDate')))];
            } else {
                
            }


            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }
            if ($request->has('policy_type') && $request->get('policy_type') != '') {
                $whereArray[] = ['p.policy_type', '=', $request->get('policy_type')];
            }
            if ($request->has('insurer') && $request->get('insurer') != '') {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurer')];
            }

            if (count($whereArray) > 0) {
                $installmentDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('financeinstallment_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $installmentDetails->orderBy('im.start_date')->get();
        }



        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getAllInstallmentDetails($request, $sessionName, $filterflag = false) {


        $productionDetails = DB::table('policy_intallment as im')
                ->join('policies as p', function ($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->leftJoin('policy_endorsement as pe', function ($leftjoin) {
            $leftjoin->on('pe.id', '=', 'im.endorsement_id');
            $leftjoin->whereIn('im.installment_type', [1, 2, 3]);
        });
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
            $productionDetails->join('policy_commission as bpc', function ($bjoin) {
                        $bjoin->on('bpc.installment_id', '=', 'im.id');
                        $bjoin->where('bpc.distributor_type', '=', 'sales person');
                    })
                    ->join('users as u', function ($ujoin) {
                        $ujoin->on('bpc.sales_person_id', '=', 'u.id');
                        $ujoin->whereRaw("u.office_flag like 2");
                    });
        }

        $productionDetails->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->select('p.*', DB::raw("if(`im`.`installment_type`=2,pe.issue_date,p.issue_date) as ppeIssue"), 'pe.id as endorsementId', 'im.amount as premiumAmount', 'pe.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'pe.start_date as endorsementStart', 'p.start_date as policyStart', 'im.vat_amount as vatAmount', 'pe.issue_date as endorsementIssuedate', 'ip.product_name', 'im.due_date as dueDate', 'c.id_code as idCode', DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), DB::raw("(case im.collect_by  when '1' then 'Broker' when '2' then 'Insurer'  when '3' then 'Retailer' else 'premium financier'  end) AS collectionType"),
                        DB::raw('(select u.name from policy_commission pc join users u on u.id = pc.sales_person_id where pc.policy_id=p.id and pc.distributor_type="sales person" limit 1) AS salesPerson'),
                        DB::raw("(select concat('[',group_concat(JSON_OBJECT('name', sp.name,'commission',pc.percentage,'amount',pc.amount,'status',ps.approved_status)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"),
                        DB::raw("(select amount from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1 ) as salesCommissionamount"),
                        DB::raw("(select percentage from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as diamondcommission"),
                        DB::raw("(SELECT name FROM users as au  where au.id=p.assigned_by) as assignedby"),
                        'im.start_date as beginDate', 'im.installment_type as insType', 'im.additional_amount as additionalFee', 'dc.province', 'dc.region', 'dc.city', 'ip.product_name_ar', 'ins.insurer_name_ar')
                ->whereRaw('(pe.endorsement_status=2 or pe.endorsement_status is null)');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $productionDetails);

//dd($requestObj->toSql(),$requestObj->getBindings());
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
                $resultArray = $requestObj->groupBy('im.id')->orderBy('im.due_date')->get();
            } else {
                $resultArray = $requestObj->orderBy('im.due_date')->get();
            }
        } else {
            $whereArray = [];
            $whererawArray = [];
            $whereexistArray = [];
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

            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                //$whereArray[] = ['pc.sales_person_id', '=', $request->get('salesperson')];
                $productionDetails->whereRaw(' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =?) ', $request->get('salesperson'));
                $whereexistArray[] = ' EXISTS (select sales_person_id from policy_commission where installment_id=im.id and sales_person_id =' . $request->get('salesperson') . ' )';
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

            Session::forget($sessionName . Auth::user()->id);
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));

//dd($productionDetails->toSql(),$productionDetails->getBindings());
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officearray) == 1 && in_array(2, $this->officearray)) {
                $resultArray = $productionDetails->groupBy('im.id')->orderBy('p.id')->get();
            } else {
                $resultArray = $productionDetails->orderBy('p.id')->get();
            }
        }

        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getPostEndorsementRequest($request, $sessionName, $filterflag = false) {


        $productionDetails = DB::table('policy_intallment as im')
                ->join('policy_endorsement as pe', function ($ejoin) {
                    $ejoin->on('pe.id', '=', 'im.endorsement_id');
                })
                ->join('policies as p', function ($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('users as au', 'au.id', '=', 'pe.approved_by')
                ->select('p.*', DB::raw('SUM(im.amount) as premiumAmount'), 'pe.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'pe.start_date as endorsementStart',
                        DB::raw('SUM(im.vat_amount) as endorsementvatAmount'), 'pe.issue_date as endorsementIssuedate', 'ip.product_name', 'im.due_date as endorsementDuedate', 'c.id_code as idCode',
                        DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"),
                        DB::raw("(case im.collect_by  when '1' then 'Broker' when '2' then 'Insurer'  when '3' then 'Retailer' else 'premium financier'  end) AS collectionType"),
                        DB::raw("(case pe.endorsement_status  when '3' then 'Rejectd' when '2' then 'Approved' else 'Waiting for approval'  end) AS endorsementStatus"),
                        'pe.reject_reason',
                        'pe.issue_date as endorsementissue',
                        DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"),
                        DB::raw("(select concat('[',group_concat(JSON_OBJECT('name', sp.name,'commission',pc.percentage,'amount',pc.amount,'status',ps.approved_status,'ctype',pc.commission_type)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"),
                        DB::raw("(select amount from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as salesCommissionamount"),
                        DB::raw("(select percentage from policy_commission as pc where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='diamond' limit 1) as diamondcommission"),
                        'au.name as approvedBy'
                )
                ->where('im.installment_type', '=', 2);

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $productionDetails);
            $resultArray = $requestObj->groupBy('pe.id')->orderBy('pe.created_at')->get();
        } else {
            $whereArray = [];

            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $productionDetails->whereBetween('pe.issue_date', [$request->get('ins_startDate'), $request->get('ins_endDate')]);
                    $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('ins_startDate');
                    $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('ins_endDate');
                } elseif ($request->get('ins_startDate') != '') {
                    $whereArray[] = ['pe.issue_date', '=', $request->get('ins_startDate')];
                } elseif ($request->get('ins_endDate') != '') {
                    $whereArray[] = ['pe.issue_date', '=', $request->get('ins_endDate') . ' 23:59'];
                } else {
                    
                }
            }



//END DATE SETTING
            if ($request->get('enddatecheck')) {
                if ($request->get('end_startDate') != '' && $request->get('end_endDate') != '') {
                    $productionDetails->whereBetween('p.end_date', [$request->get('end_startDate'), $request->get('end_endDate')]);
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_startDate');
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_endDate');
                } elseif ($request->get('end_startDate') != '') {
                    $whereArray[] = ['p.end_date', '=', $request->get('end_startDate')];
                } elseif ($request->get('end_endDate') != '') {
                    $whereArray[] = ['p.end_date', '=', $request->get('end_endDate') . ' 23:59'];
                } else {
                    
                }
            }
            //INCEPTION DATE
            if ($request->get('inceptioncheck')) {
                if ($request->get('startdate') != '' && $request->get('enddate') != '') {
                    $productionDetails->whereBetween('pe.approved_date', [$request->get('startdate') . ' 00:00:00', $request->get('enddate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['pe.approved_date'][] = $request->get('startdate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['pe.approved_date'][] = $request->get('enddate') . ' 23:59:59';
                } elseif ($request->get('startdate') != '') {
                    $whereArray[] = ['pe.approved_date', '=', $request->get('startdate') . ' 00:00:00'];
                } elseif ($request->get('enddate') != '') {
                    $whereArray[] = ['pe.approved_date', '=', $request->get('enddate') . ' 23:59:59'];
                } else {
                    
                }
            }

            if ($request->get('postdatecheck')) {
                if ($request->get('poststartdate') != '' && $request->get('poststartdate') != '') {
                    $productionDetails->whereBetween('pe.created_at', [$request->get('poststartdate') . ' 00:00:00', $request->get('postenddate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['pe.created_at'][] = $request->get('poststartdate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['pe.created_at'][] = $request->get('postenddate') . ' 23:59:59';
                } elseif ($request->get('poststartdate') != '') {
                    $whereArray[] = ['pe.created_at', '=', $request->get('poststartdate')];
                } elseif ($request->get('postenddate') != '') {
                    $whereArray[] = ['pe.created_at', '=', $request->get('postenddate')];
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
            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                $whereArray[] = ['pc.sales_person_id', '=', $request->get('salesperson')];
            }
            if ($request->has('product') && $request->get('product') != '') {
                $whereArray[] = ['p.product_id', '=', $request->get('product')];
            }

            if (count($whereArray) > 0) {
                $productionDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $productionDetails->groupBy('pe.id')->orderBy('pe.created_at')->get();
            //dd($productionDetails->toSql(), $productionDetails->getBindings());
        }

        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getPostPolicyRequest($request, $sessionName, $filterflag = false) {


        $productionDetails = DB::table('policies as p')
                ->leftjoin('policy_intallment as im', function ($leftjoin) {
                    $leftjoin->on('im.policy_id', '=', 'p.id');
                    $leftjoin->whereIn('im.installment_type', [1, 3]);
                    $leftjoin->whereIn('p.policy_status', [1, 2, 6]);
                })
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('users as au', 'au.id', '=', 'p.policy_approved_by')
                ->select('p.*', DB::raw('SUM(im.amount) as premiumAmount'), 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'im.start_date as installmentStart', DB::raw('SUM(im.vat_amount) as policyvatAmount'), 'ip.product_name', 'im.due_date as endorsementDuedate', 'c.id_code as idCode', DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), DB::raw("(case im.collect_by  when '1' then 'Broker' when '2' then 'Insurer'  when '3' then 'Retailer' else 'premium financier'  end) AS collectionType"),
                        DB::raw("(select concat('[',group_concat(JSON_OBJECT('name', sp.name,'commission',pc.percentage,'amount',pc.amount,'status',ps.approved_status,'ctype',pc.commission_type)),']' ) from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id inner join policy_salesperson as ps on ps.salesperson_id=sp.id and ps.policy_id=pc.policy_id where pc.policy_id=p.id and pc.installment_id=im.id and pc.distributor_type='sales person') as salesPerson"),
                        "p.commision as diamondcommission",
                        DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' 
                                 end) AS statusString"),
                        'p.reject_reason', 'p.sales_commission as salesDis', 'au.name as approvedBy')
                ->whereIn('im.installment_type', [1, 3]);

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $productionDetails);
            $resultArray = $requestObj->groupBy('p.id')->orderBy('p.created_at')->get();
        } else {
            $whereArray = [];

            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $productionDetails->whereBetween('p.issue_date', [$request->get('ins_startDate') . ' 00:00:00', $request->get('ins_endDate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_startDate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_endDate') . ' 23:59:59';
                } elseif ($request->get('ins_startDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_startDate') . ' 00:00:00'];
                } elseif ($request->get('ins_endDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_endDate') . ' 23:59:59'];
                } else {
                    
                }
            }



//END DATE SETTING
            if ($request->get('enddatecheck')) {
                if ($request->get('end_startDate') != '' && $request->get('end_endDate') != '') {
                    $productionDetails->whereBetween('p.end_date', [$request->get('end_startDate') . ' 00:00:00', $request->get('end_endDate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_startDate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_endDate') . ' 23:59:59';
                } elseif ($request->get('end_startDate') != '') {
                    $whereArray[] = ['p.end_date', '=', $request->get('end_startDate') . ' 00:00:00'];
                } elseif ($request->get('end_endDate') != '') {
                    $whereArray[] = ['p.end_date', '=', $request->get('end_endDate') . ' 23:59:59'];
                } else {
                    
                }
            }
            //INCEPTION DATE
            if ($request->get('inceptioncheck')) {
                if ($request->get('startdate') != '' && $request->get('enddate') != '') {
                    $productionDetails->whereBetween('p.policy_approved_date', [$request->get('startdate') . ' 00:00:00', $request->get('enddate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['p.policy_approved_date'][] = $request->get('startdate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.policy_approved_date'][] = $request->get('enddate') . ' 23:59:59';
                } elseif ($request->get('startdate') != '') {
                    $whereArray[] = ['p.policy_approved_date', '=', $request->get('startdate') . ' 00:00:00'];
                } elseif ($request->get('enddate') != '') {
                    $whereArray[] = ['p.policy_approved_date', '=', $request->get('enddate') . ' 23:59:59'];
                } else {
                    
                }
            }

            if ($request->get('postdatecheck')) {
                if ($request->get('poststartdate') != '' && $request->get('poststartdate') != '') {
                    $productionDetails->whereBetween('p.posted_date', [$request->get('poststartdate') . ' 00:00:00', $request->get('postenddate') . ' 23:59:59']);
                    $sessionWhereCondition['betweenCondition']['p.posted_date'][] = $request->get('poststartdate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.posted_date'][] = $request->get('postenddate') . ' 23:59:59';
                } elseif ($request->get('poststartdate') != '') {
                    $whereArray[] = ['p.posted_date', '=', $request->get('poststartdate')];
                } elseif ($request->get('postenddate') != '') {
                    $whereArray[] = ['p.posted_date', '=', $request->get('postenddate')];
                } else {
                    
                }
            }




            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }
            if ($request->has('post_status') && $request->get('post_status') != '') {
                if ($request->get('post_status') == 3) {
                    $whereArray[] = ['p.policy_status', '=', 6];
                } else {
                    $whereArray[] = ['p.policy_status', '=', $request->get('post_status')];
                }
            }
            if ($request->has('insurer') && $request->get('insurer') != '') {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurer')];
            }
            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                $whereArray[] = ['pc.sales_person_id', '=', $request->get('salesperson')];
            }
            if ($request->has('product') && $request->get('product') != '') {
                $whereArray[] = ['p.product_id', '=', $request->get('product')];
            }

            if (count($whereArray) > 0) {
                $productionDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $productionDetails->groupBy('p.id')->orderBy('p.created_at')->get();
            //dd($resultArray->toSql(), $resultArray->getBindings());
        }

        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getPolicydetails($request, $sessionName, $filterflag = false) {

        $policyDetails = DB::table('policies as p')
                ->join('customers as c', function ($join) {
                    $join->on('p.customer_id', '=', 'c.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('policies as rp', 'rp.id', '=', 'p.previous_policy_id')
                ->leftJoin('users as co', 'co.id', '=', 'c.customer_management_user')
                ->leftJoin('users as pa', 'pa.id', '=', 'c.policy_admin')
                        
                ->select('p.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'p.issue_date as policyissuedate', 'c.id_code as idCode', 'co.name as customerrelationofficer','pa.name as policyadmin',
                        DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), 'ip.product_name as productName',
                        DB::raw('(select count(im.id) from policy_intallment im  where im.policy_id=p.id and im.installment_type=1) AS installmentcount'),
                        DB::raw("(select concat('[',group_concat(distinct JSON_OBJECT('name', sp.name,'commission',pc.percentage,'ctype',pc.commission_type) ) ,']' ) as saleperson  from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id   where pc.policy_id=p.id and pc.distributor_type='sales person' group by pc.policy_id) as salesPerson"),
                        DB::raw('(select ps.salesperson_id from policy_salesperson as ps  where ps.policy_id=p.id limit 1) AS salesPersonId'),
                        DB::raw("(SELECT name FROM users as au  where au.id=p.assigned_by ) as assignedby"),
                        DB::raw("(SELECT bor_status FROM crm_main_table as bs  where bs.id=p.crm_id ) as bortype"),
                        DB::raw("(SELECT time_flag FROM crm_main_table as bs  where bs.id=p.crm_id ) as timedflag"),
                        DB::raw("(SELECT crm_request_id FROM crm_main_table as bs  where bs.id=p.crm_id ) as crnumber"),                        
                        'rp.policy_number as previouspolicy')
                ->whereNotNull('p.policy_number');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get($sessionName . Auth::user()->id), true);
            $requestObj = $this->generateQuery($conditionFilter, $policyDetails);

            //dd($requestObj->toSql(),$requestObj->getBindings());

            $resultArray = $requestObj->orderBy('p.id')->get();
        } else {
            $whereArray = [];

            $sessionWhereCondition = [];

            if ($request->get('duedatecheck')) {
                if ($request->get('ins_startDate') != '' && $request->get('ins_endDate') != '') {
                    $policyDetails->whereBetween('p.issue_date', [$request->get('ins_startDate') . ' 00:00:00', $request->get('ins_endDate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_startDate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_endDate') . ' 23:59';
                } elseif ($request->get('ins_startDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_startDate') . ' 00:00:00'];
                } elseif ($request->get('ins_endDate') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_endDate') . ' 23:59'];
                } else {
                    
                }
            }




            //INCEPTION DATE
            if ($request->get('inceptioncheck')) {
                if ($request->get('startdate') != '' && $request->get('enddate') != '') {
                    $policyDetails->whereBetween('p.start_date', [$request->get('startdate') . ' 00:00:00', $request->get('enddate') . ' 23:59']);
                    $sessionWhereCondition['betweenCondition']['p.start_date'][] = $request->get('startdate') . ' 00:00:00';
                    $sessionWhereCondition['betweenCondition']['p.start_date'][] = $request->get('enddate') . ' 23:59';
                } elseif ($request->get('startdate') != '') {
                    $whereArray[] = ['p.start_date', '=', $request->get('startdate') . ' 00:00:00'];
                } elseif ($request->get('enddate') != '') {
                    $whereArray[] = ['p.start_date', '=', $request->get('enddate') . ' 23:59'];
                } else {
                    
                }
            }

            //ISSUE DATE
            if ($request->get('issuedatecheck')) {
                if ($request->get('ins_issueDate_start') != '' && $request->get('ins_issuedate_end') != '') {
                    $policyDetails->whereBetween('p.issue_date', [$request->get('ins_issueDate_start'), $request->get('ins_issuedate_end')]);
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_issueDate_start');
                    $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('ins_issuedate_end');
                } elseif ($request->get('ins_issueDate_start') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_issueDate_start')];
                } elseif ($request->get('ins_issuedate_end') != '') {
                    $whereArray[] = ['p.issue_date', '=', $request->get('ins_issuedate_end')];
                } else {
                    
                }
            }


            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }
            if ($request->has('post_status') && $request->get('post_status') != '') {
                $whereArray[] = ['p.policy_status', '=', $request->get('post_status')];
            }
            if ($request->has('insurer') && $request->get('insurer') != '') {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurer')];
            }

            if ($request->has('salesperson') && $request->get('salesperson') != '') {
                $whereArray[] = ['pc.sales_person_id', '=', $request->get('salesperson')];
            }
            if ($request->has('product') && $request->get('product') != '') {
                $whereArray[] = ['p.product_id', '=', $request->get('product')];
            }

            if (count($whereArray) > 0) {
                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put($sessionName . Auth::user()->id, json_encode($sessionWhereCondition));

            //dd($policyDetails->toSql(),$policyDetails->getBindings());
            $resultArray = $policyDetails->orderBy('p.id')->get();

            //dd($productionDetails->toSql(),$productionDetails->getBindings());
        }




        return $resultArray;
    }
}
