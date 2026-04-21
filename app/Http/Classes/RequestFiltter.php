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
class RequestFiltter {

    public $officeflag = array();

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getSalesRequest($request = '', $filterflag = false) {

        $officeflag = Auth::user()->getOfficeFlag();

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.renewal_policy_id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('users as mu', 'r.user_id', '=', 'mu.id')
                ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->orderBy('c.updated_at', 'desc')
                ->select('cs.title as statusString', 'r.*', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as salesperson"), 'mu.name as createdperson', 'du.name as assignperson', 'r.id as mainId', 'c.name as customerName', 'rt.*', 'p.policy_number', 'p.end_date as expiryDate', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed'  when '10' then 'Lost' when 11 then 'Pending with sales' when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"), DB::raw('DATEDIFF(r.updated_date,r.created_date) as daydiff'), DB::raw("(case r.type when 1 then 'New' when 3 then 'Renewal'   else 'Request'  end) AS typeString"), 'lb.product_name as lob', 'c.email as customerEmail', 'c.phone as customerPhone', 'c.mobile as customerMobile', 'dc.city', DB::raw("(select DATEDIFF(now(), sl.entry_time)  from crm_request_sla as sl where sl.crm_req_id = r.id and sl.new_status=r.status order by sl.id desc limit 1) as sla_time"), DB::raw("(select  sl.entry_time  from crm_request_sla as sl where sl.crm_req_id = r.id and sl.new_status=r.status order by sl.id desc limit 1) as sla_entry"), DB::raw("DATEDIFF(now(), r.updated_date) as delay_time"), DB::raw("(SELECT name FROM users as au  where au.id=r.assigned_by ) as assignedby"));

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('salesrequestFilterCondition_' . Auth::user()->id), true);
            $resultArray = $this->generateQuery($conditionFilter, $quoteRequest);
        } else {
            $whereArray = [];
            $orWhereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];
            if (isset($request) && $request != '') {
                if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                    $quoteRequest->whereBetween('r.created_date', [$request->get('startDate'), $request->get('endDate')]);
                    $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('startDate');
                    $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('endDate');
                } elseif ($request->get('startDate') != '') {
                    $whereArray[] = ['r.created_date', '=', $request->get('startDate')];
                } elseif ($request->get('endDate') != '') {
                    $whereArray[] = ['r.created_date', '=', $request->get('endDate')];
                } else {
                    
                }

                if ($request->get('customerId') > 0) {
                    $whereArray[] = ['r.customer_id', '=', $request->get('customerId')];
                }
                if ($request->get('request_status') != '') {
                    $status = json_decode($request->get('request_status'));
                    if (is_array($status)) {
                        $quoteRequest->whereIn('r.status', $status);
                        $sessionWhereCondition['inCondition']['r.status'] = json_encode($status);
                    } else {
                        $whereArray[] = ['r.status', $status];
                    }
                }
            }

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
                if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {
                    $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                    $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                    $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                }
            } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " )");
                $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " )";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            } else {
                
            }



            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('salesrequestFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteRequest->groupBy('r.id')->get();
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
        ksort($conditionFilter);
        if ($conditionFilter && count($conditionFilter) > 0) {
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
                        $whererawArray = json_decode($conditionval);
                        foreach ($whererawArray as $betKey => $betVal) {
                            $quoteRequest->whereRaw($betVal);
                        }
                        break;
                    case 'orWhere':
                        $quoteRequest->orWhere(json_decode($conditionval));
                        break;
                    case 'xorwhere':
                        $quoteRequest->orWhere(json_decode($conditionval));
                        break;
                    default:
                        $quoteRequest->where(json_decode($conditionval));
                }
            }
        }
        return $quoteRequest->groupBy('r.id')->get();
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getLeadsData($request, $type = 'lead', $filterflag = false) {
        $officeflag = Auth::user()->getOfficeFlag();

        $customerDetails = DB::table('customers as c')
                ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'c.current_insurer')
                ->leftJoin('line_of_business as lob', 'lob.id', '=', 'c.current_lob')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->leftJoin('users as u', 'c.sales_person', '=', 'u.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                ->leftJoin('users as pd', 'c.policy_admin', '=', 'pd.id')
                ->leftJoin('users as au', 'c.customer_management_user', '=', 'au.id');
        if ($type == 'lead') {

            $customerDetails->whereRaw("((select count(id) from policies where  customer_id=c.id ) <=0)");
            $customerDetails->groupby('c.id');
        } else if ($type == 'customer') {
            $customerDetails->whereNotNull('p.id');
            if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles)) {
                $customerDetails->where('p.policy_status', 2);
            }
            $customerDetails->groupby('c.id');
        } else {
            $customerDetails->where('c.policy_flag', '=', 1);
            $customerDetails->whereNotNull('p.policy_number');
            $customerDetails->whereIn('p.policy_status', [2, 4, 5]);
            $customerDetails->groupby('p.id');
        }
        $customerDetails->orderBy('c.updated_at', 'desc');

        $customerDetails->select('c.*', 'ca.*', 'cp.*', 'u.*', 'p.*', 'dc.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'c.created_at as createdAt', 'u.id as userId', 'c.mobile as customerMobile', DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' 
                                 end) AS statusString"), 'ins.insurer_name as currentIns', 'lob.title as currentLob', 'au.name as accountManager', 'dc.id as cityId','pd.name as policyadmin',DB::raw("(select concat('[',group_concat(JSON_OBJECT('title', cc.comment,'commentdate',cc.created_at) order by cc.created_at desc),']' ) from dp_customer_comment as cc where cc.customer_id=c.id order by cc.created_at desc) as comments"), DB::raw("(select name from users as au where au.id=c.customer_assignedby) as assigneduser"), DB::raw("(select name from users as au where au.id=c.created_user) as createduser"));

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('salesleadFilterCondition_' . Auth::user()->id), true);
            $resultArray = $this->generateLeadQuery($conditionFilter, $customerDetails);
        } else {
            $whereArray = [];
            $whererawArray = [];
            $sessionWhereCondition = [];

            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $customerDetails->whereBetween('c.created_at', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
                $sessionWhereCondition['betweenCondition']['c.created_at'][] = $request->get('startDate') . ' 00:00';
                $sessionWhereCondition['betweenCondition']['c.created_at'][] = $request->get('endDate') . ' 23:59';
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['c.created_at', '<=', $request->get('startDate') . ' 00:00'];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['c.created_at', '<=', $request->get('endDate') . ' 23:59'];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if ($request->get('managerId') > 0) {
                $whereArray[] = ['au.id', '=', $request->get('managerId')];
            }



            if ($request->get('request_type') != '') {
                $status = $request->get('request_type');
                if (is_array($status)) {
                    $customerDetails->whereIn('c.type', $status);
                    $sessionWhereCondition['inCondition']['c.type'] = json_encode($status);
                } else {
                    $whereArray[] = ['c.type', $status];
                    $customerDetails->where('c.type', $status);
                }
            }

            if ($request->has('request_status')) {

                $status = $request->get('request_status');
                $whereArray[] = ['c.company_status', $status];
            }


            if ($request->get('customergroup') != '') {
                $whereArray[] = ['c.customer_group', '=', $request->get('customergroup')];
            }
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {
                if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {
                    $customerDetails->whereRaw(" (c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . " OR cu.office_flag like 2 OR u.office_flag like 2)");
                    $whererawArray[] = '(c.created_user =' . Auth::user()->id . "  or c.sales_person =  " . Auth::user()->id . " or cu.office_flag like 2 or u.office_flag like 2)";
                    $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                }
            } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {

                $customerDetails->whereRaw("(c.created_user=" . Auth::user()->id . " or c.sales_person=" . Auth::user()->id . ")");
                $whererawArray[] = '(c.created_user =' . Auth::user()->id . "  or c.sales_person =  " . Auth::user()->id . ")";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            } else {
                
            }


            if (count($whereArray) > 0) {
                $customerDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('salesleadFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $customerDetails->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $conditionFilter
     * @param type $customerDetails
     * @return type
     */
    private function generateLeadQuery($conditionFilter, $customerDetails) {


        if ($conditionFilter && count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $customerDetails->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $customerDetails->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'whereraw':
                        $whererawArray = json_decode($conditionval);
                        foreach ($whererawArray as $betKey => $betVal) {
                            $customerDetails->whereRaw($betVal);
                        }
                        break;
                    default:
                        $customerDetails->where(json_decode($conditionval));
                }
            }
        }

        return $customerDetails->get();
    }

    /**
     * 
     * @param type $request
     */
    public function getOperationRequest($request, $filterflag = false) {
        $endorsementRequest = DB::table('crm_endorsement as ecr');
        if (Auth::user()->user_type == 'customer') {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

            $endorsementRequest->join('policies as p', function ($join) use ($subcompanyData) {
                $join->on('p.id', '=', 'ecr.policy_id');
                $join->where('ecr.type', '!=', 17);
                $join->whereIn('p.customer_id', $subcompanyData);
            });
        } else {
            $endorsementRequest->join('policies as p', 'ecr.policy_id', '=', 'p.id');
        }

        $endorsementRequest->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('policy_endorsement as pe', 'pe.endorsement_crm_id', '=', 'ecr.id')
                ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                ->leftJoin('users as au', 'au.id', '=', 'ecr.assign_to')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->select('ecr.*', 'u.name as userName', 'c.id as customerId', 'pu.name as processBy', 's.title AS statusString', 'p.policy_number', 'c.name as customerName', 'ecr.created_at as createdAt', 'ecr.updated_at as updatedAt', 'ecr.type as etype', DB::raw('total_sla(ecr.id) as daydiff'), DB::raw('(select comments from crm_endorsement_comments where crm_endorsement_comments.request_id=ecr.id order by id desc limit 1) as latestComment'), 'pe.endorsement_number', 'pe.issue_date as endorseIssuedate', 'pe.amount as endorsementAmount', DB::raw("(case pe.endorsement_status  when '3' then 'Rejectd' when '2' then 'Approved' when '1' then 'Waiting for approval' else '' end) AS endorsementStatus"), 'au.name as assignedUser', 'ins.insurer_name_ar', 'ins.insurer_name',DB::raw("(case ecr.approved_status when 1 then 'Approved'  when 0 then 'Not approved' else ''  end) AS approveString"))->where('ecr.delete_status',"=",0);

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('operationrequestFilterCondition_' . Auth::user()->id), true);

            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $endorsementRequest);
            $resultArray = $requestObj->groupBy('ecr.id')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];

            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $startDate = date('Y-m-d H:i:s', strtotime($request->get('startDate')));
                $endDate = date('Y-m-d H:i:s', strtotime($request->get('endDate') . ' + 1 days'));
                $endorsementRequest->whereBetween('ecr.created_at', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['ecr.created_at'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['ecr.created_at'][] = $endDate;
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['ecr.created_at', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['ecr.created_at', '<=', $request->get('endDate')];
            } else {
                
            }



            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }





            if ($request->get('endorsement_type') != '') {
                $status = $request->get('endorsement_type');

                $whereArray[] = ['ecr.type', $status];
            }
            if ($request->get('endorsement_status') != '') {
                $status = $request->get('endorsement_status');

                $whereArray[] = ['ecr.status', $status];
            }
            
            
            
             if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_COORDINATOR', Auth::user()->roles)) {
                
            } else if (in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles)) {
                $endorsementRequest->where(function ($query) {
                    $query->where('ecr.assign_to', Auth::user()->id)->orWhere('ecr.processed_by', Auth::user()->id);
                });
                $whererawArray[] = '(ecr.assign_to =' . Auth::user()->id . " or ecr.processed_by=" . Auth::user()->id . ")";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            } else if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
                $endorsementRequest->where(function ($query) {
                    $query->whereNotNull('ecr.processed_by')
                            ->orwhere('ecr.assign_to', Auth::user()->id)
                            ->orWhere('ecr.processed_by', Auth::user()->id);
                });
                $whererawArray[] = '( ecr.processed_by is not null and (ecr.assign_to =' . Auth::user()->id . " or ecr.processed_by=" . Auth::user()->id . "))";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                
            } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
                // only the user role has finance 

                $endorsementRequest->where(function ($query) {
                    $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                            ->orWhere('ecr.assign_to', Auth::user()->id)
                            ->orWhere('ecr.processed_by', Auth::user()->id);
                });
                
                $whererawArray[] = '( pu.roles like "%ROLE_FINANCE%" or ecr.assign_to =' . Auth::user()->id . " or ecr.processed_by=" . Auth::user()->id . ")";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                
            } else if (in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_APPROVAL_OFFICER', Auth::user()->roles)) {
                $endorsementRequest->where(function ($query) {

                    $query->where('ecr.assign_to', Auth::user()->id)
                            ->orWhere('ecr.processed_by', Auth::user()->id);
                });
                
                $whererawArray[] = '(ecr.assign_to =' . Auth::user()->id . " or ecr.processed_by=" . Auth::user()->id . ")";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                
            } else {
                
            }



            if (count($whereArray) > 0) {
                $endorsementRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }

            Session::put('operationrequestFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $endorsementRequest->groupBy('ecr.id')->orderBy('ecr.updated_at')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $conditionFilter
     * @param type $endorsementRequest
     * @return type
     */
    private function generateOperationRequestQuery($conditionFilter, $endorsementRequest) {


        if ($conditionFilter && count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $endorsementRequest->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $endorsementRequest->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'extrawhereArray':
                        if ($conditionval == 60) {

                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '<=', 60);
                        } else if ($conditionval == 90) {
                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '>', 60);
                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '<=', 90);
                        } else {

                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '>', 90);
                        }

                        break;

                    case 'whereraw':
                        $whererawArray = json_decode($conditionval);
                        foreach ($whererawArray as $betKey => $betVal) {
                            $endorsementRequest->whereRaw($betVal);
                        }
                        break;

                    default:
                        $endorsementRequest->where(json_decode($conditionval));
                }
            }
        }

        return $endorsementRequest;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getComplaintReport($request, $filterflag = false) {
        $allComplaintsDetails = DB::table('policy_complaints as pc')
                ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                 ->join('complaint_types as ct', 'pc.compliant_type', '=', 'ct.id')
                ->join('complaint_status as s', 's.id', '=', 'pc.request_status')
                ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                ->leftJoin('customers as c', 'c.id', '=', 'pc.client_id')
                ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                ->select('pc.*', 'u.name as handleUser', 'us.name as userName', 's.status_en as statusString', DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', 'ct.title_en AS complaintType', "c.name as clientName", DB::raw('DATEDIFF(pc.updated_at,pc.created_at) as daydiff'));

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('policycompliantFilterCondition_' . Auth::user()->id), true);

            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $allComplaintsDetails);
            $resultArray = $requestObj->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];

            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $allComplaintsDetails->whereBetween('pc.requested_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['pc.requested_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['pc.requested_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['pc.requested_date', '<=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['pc.requested_date', '<=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if ($request->get('complaint_status') != '') {
                $status = $request->get('complaint_status');

                $whereArray[] = ['pc.request_status', $status];
            }
            if ($request->get('complaint_validity') != '') {
                $vaidity = $request->get('complaint_validity');
                $whereArray[] = ['pc.request_validity', $vaidity];
            }


            if (count($whereArray) > 0) {
                $allComplaintsDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('policycompliantFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $allComplaintsDetails->orderBy('pc.updated_at')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getClaimReport($request, $filterflag = false) {
        $claimDetails = DB::table('policy_claims as pc')
                ->join('policies as p', 'p.id', '=', 'pc.policy_id')
                ->join('customers as c', 'pc.customer_id', '=', 'c.id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                ->leftJoin('users as u', 'u.id', '=', 'pc.claim_handler')
                ->select('pc.*', 'c.name as customerName','p.policy_type' ,DB::raw("(case p.policy_type when 1 then 'General' when 2 then 'Medical' when 3 then 'Motor' when 4 then 'Life' end) AS claimtypeString"), 'p.policy_number', 'c.id_code', 'c.customer_code', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('name',pci.name,'type',(case pci.claimant_type when 1 then 'Policy holder' when 2 then 'Death claim' when 3 then 'Medical claim' when 4 then 'Motor claim' else 'Travel claim' end))),
  ']'
) AS list FROM policy_claimant_info pci
                                WHERE pci.claim_id = pc.id
                                GROUP BY pci.claim_id) as claimant"), 'u.name as claimHandler', DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then '[Open] Under Process With Insurer' when 6 then '[Open] Repair Approval Sent to the client / Awaiting Repair Invoices from the client' when 7 then '[Closed] Partial Approval' when 8 then '[Closed] Claim settled' when 9 then '[Closed] Claim within excess' when 10 then '[Closed] Claim no longer pursued' when 11 then '[Closed] Late Submission' when 12 then '[Closed] Not Covered Under the Policy' when 13 then '[Closed] Not Covered - Policy Terms &amp; Conditions' when 14 then '[Open] New' when 15 then '[Closed] claim settled from client Ex - gratia' end) AS statusString"), 'pc.updated_date as updatedDate', DB::raw('DATEDIFF(pc.updated_date,pc.created_date) as daydiff'), 'pc.reserve_sum_balance', 'ip.product_name as productName');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('claimFilterCondition_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $claimDetails);
            $resultArray = $requestObj->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
//Loss date
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $claimDetails->whereBetween('pc.incident_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['pc.incident_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['pc.incident_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['pc.incident_date', '<=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['pc.incident_date', '<=', $request->get('endDate')];
            } else {
                
            }
            //Created date    
            if ($request->get('create_start') != '' && $request->get('create_end') != '') {
                $claimDetails->whereBetween('pc.created_date', [$request->get('create_start'), $request->get('create_end')]);
                $sessionWhereCondition['betweenCondition']['pc.created_date'][] = $request->get('create_start');
                $sessionWhereCondition['betweenCondition']['pc.created_date'][] = $request->get('create_end');
            } elseif ($request->get('create_start') != '') {
                $whereArray[] = ['pc.created_date', '<=', Carbon::parse($request->get('create_start'))->format('Y-m-d')];
            } elseif ($request->get('create_end') != '') {
                $whereArray[] = ['pc.created_date', '<=', Carbon::parse($request->get('create_end'))->format('Y-m-d')];
            } else {
                
            }




            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if ($request->get('claim_status') != '') {
                $status = $request->get('claim_status');

                $whereArray[] = ['pc.status', $status];
            }



            if (count($whereArray) > 0) {
                $claimDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('claimFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $claimDetails->orderBy('pc.updated_date', 'desc')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getEndorsementReport($request, $filterflag = false) {
        $approvedEndorsementDetails = DB::table('policy_endorsement as pe')
                ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                ->join('users as u', 'pe.added_by', '=', 'u.id')
                ->leftJoin('crm_endorsement as e', 'e.id', '=', 'pe.endorsement_crm_id')
                ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number', 'p.end_date as expiry_date', DB::raw("(case pe.endorsement_status when 2 then 'Approved' when 3 then 'Rejected' when 1 then 'Waiting for approval' end) AS statusString"), 'u.name as createdperson', 'e.request_id as enorsementreq');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('endorsementFilterCondition_' . Auth::user()->id), true);

            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $approvedEndorsementDetails);
            $resultArray = $requestObj->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            //INCEPTION DATE
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $approvedEndorsementDetails->whereBetween('pe.start_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['pe.start_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['pe.start_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['pe.start_date', '<=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['pe.start_date', '<=', $request->get('endDate')];
            } else {
                
            }

            //END DATE

            if ($request->get('end_startDate') != '' && $request->get('end_endDate') != '') {
                $approvedEndorsementDetails->whereBetween('p.end_date', [$request->get('end_startDate'), $request->get('end_endDate')]);
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_startDate');
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('end_endDate');
            } elseif ($request->get('end_startDate') != '') {
                $whereArray[] = ['p.end_date', '<=', Carbon::parse($request->get('end_startDate'))->format('Y-m-d')];
            } elseif ($request->get('end_endDate') != '') {
                $whereArray[] = ['p.end_date', '<=', $request->get('end_endDate')];
            } else {
                
            }



            //ISSUE DATE
            if ($request->get('issue_startDate') != '' && $request->get('issue_endDate') != '') {
                $approvedEndorsementDetails->whereBetween('pe.issue_date', [$request->get('issue_startDate'), $request->get('issue_endDate')]);
                $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('issue_startDate');
                $sessionWhereCondition['betweenCondition']['pe.issue_date'][] = $request->get('issue_endDate');
            } elseif ($request->get('issue_startDate') != '') {
                $whereArray[] = ['pe.issue_date', '<=', Carbon::parse($request->get('issue_startDate'))->format('Y-m-d')];
            } elseif ($request->get('issue_endDate') != '') {
                $whereArray[] = ['pe.issue_date', '<=', $request->get('issue_endDate')];
            } else {
                
            }

            //DUE DATE
            if ($request->get('due_startDate') != '' && $request->get('due_endDate') != '') {
                $approvedEndorsementDetails->whereBetween('pe.due_date', [$request->get('due_startDate'), $request->get('due_endDate')]);
                $sessionWhereCondition['betweenCondition']['pe.due_date'][] = $request->get('due_startDate');
                $sessionWhereCondition['betweenCondition']['pe.due_date'][] = $request->get('due_endDate');
            } elseif ($request->get('due_startDate') != '') {
                $whereArray[] = ['pe.due_date', '<=', Carbon::parse($request->get('due_startDate'))->format('Y-m-d')];
            } elseif ($request->get('due_endDate') != '') {
                $whereArray[] = ['pe.due_date', '<=', $request->get('due_endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['p.customer_id', '=', $request->get('customerId')];
            }

            if ($request->get('endorsement_type') != '') {
                $type = $request->get('endorsement_type');
                $whereArray[] = ['pe.endorsement_type', $type];
            }

            if ($request->get('endorsement_status') != '') {
                $status = $request->get('endorsement_status');
                $whereArray[] = ['pe.endorsement_status', $status];
            }

            if (count($whereArray) > 0) {
                $approvedEndorsementDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('endorsementFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $approvedEndorsementDetails->orderBy('pe.created_at')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request 
     * @param type $filterflag
     * @return type
     */
    public function getTechnicalRequest($request, $filterflag = false) {

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as ip', 'ip.id', '=', 'r.crm_product')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('users as us2', 'us2.id', '=', 'r.assigned_to')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.policy_id');
                    $join->where('p.policy_status', '=', 2);
                })
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin(DB::raw("
        (SELECT 
            crm_id, 
            COUNT(DISTINCT CONCAT(quote_number, '_', company_id)) AS quote_count
        FROM quote
        GROUP BY crm_id) AS quote_counts
    "), 'quote_counts.crm_id', '=', 'r.id')
                ->leftJoin(DB::raw('(
        SELECT 
            latest.crm_id,
            AVG(latest.quote_amount) AS avg_latest_quote_amount
        FROM (
            SELECT 
                q1.crm_id,
                q1.company_id,
                q1.quote_amount
            FROM quote q1
            INNER JOIN (
                SELECT crm_id, company_id, MAX(id) AS max_id
                FROM quote
                GROUP BY crm_id, company_id
            ) as q_max ON q1.id = q_max.max_id AND q1.crm_id = q_max.crm_id AND q1.company_id = q_max.company_id
        ) AS latest
        GROUP BY latest.crm_id
    ) AS latest_quotes'), 'latest_quotes.crm_id', '=', 'r.id')
                ->select('cs.title as statusString', 'r.*', 'ins.insurer_name', 'ip.product_name as lineofbusinesstitle', 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate', 'us2.name as assignedperson',
                DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'),
                DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'p.renewal_status', 'p.policy_number', 'us.name as handler',
                DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as agent"), 'r.id as mainId', 'c.name as customerName', 't.*', 'rt.*',
                DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'  when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"),
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (2, 3, 4, 5, 6, 13) 
    ORDER BY rc.id 
    LIMIT 1
) AS technicalsla')
                ,
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (0, 1, 8, 11, 12) 
    ORDER BY rc.id 
    LIMIT 1
) AS salessla'),
                DB::raw("COALESCE(quote_counts.quote_count, 0) AS quoteCount"),
                DB::raw('COALESCE(latest_quotes.avg_latest_quote_amount, 0) AS averageQuoteAmount')
        );
        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('pendingtechfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteRequest);

            $resultArray = $requestObj->groupBy('r.id')->orderBy('r.updated_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];

            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
                $enddate = Carbon::createFromFormat('Y-m-d', $request->get('endDate'))->addDay();

                $whereArray[] = ['r.updated_date', '<=', Carbon::parse($enddate)->format('Y-m-d')];
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.updated_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '<=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            $sessionWhereCondition['inCondition']['r.status'] = json_encode([2, 3, 4, 5]);
            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }


            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            }



            Session::put('pendingtechfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));
            $quoteRequest->whereIn('r.status', [2, 3, 4, 5]);

            $resultArray = $quoteRequest->groupBy('r.id')->orderBy('r.updated_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getUnderIssuanceRequest($request, $filterflag = false) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('users as u1', 'u1.id', '=', 'r.assigned_to')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.policy_id');
                    $join->where('p.policy_status', '=', 2);
                })
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin(DB::raw("
        (SELECT 
            crm_id, 
        COUNT(DISTINCT CONCAT(quote_number, '_', company_id)) AS quote_count
        FROM quote
        GROUP BY crm_id) AS quote_counts
    "), 'quote_counts.crm_id', '=', 'r.id')
                ->leftJoin(DB::raw('(
        SELECT 
            latest.crm_id,
            AVG(latest.quote_amount) AS avg_latest_quote_amount
        FROM (
            SELECT 
                q1.crm_id,
                q1.company_id,
                q1.quote_amount
            FROM quote q1
            INNER JOIN (
                SELECT crm_id, company_id, MAX(id) AS max_id
                FROM quote
                GROUP BY crm_id, company_id
            ) as q_max ON q1.id = q_max.max_id AND q1.crm_id = q_max.crm_id AND q1.company_id = q_max.company_id
        ) AS latest
        GROUP BY latest.crm_id
    ) AS latest_quotes'), 'latest_quotes.crm_id', '=', 'r.id')
                ->select('cs.title as statusString', 'r.*', 'lb.product_name as lineofbusinesstitle', 'r.id as mainId', 'c.name as customerName', 'rt.*',
                DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'), DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'p.renewal_status', 'p.policy_number', 'us.name as handler', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as agent"),
                DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"), 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate', 'u1.name as assignedperson',
                DB::raw('(select quote_amount from quote where crm_id=r.id and selection_flag =1  order by updated_at desc limit 1) as selectedquote'),
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (2, 3, 4, 5, 6, 13) 
    ORDER BY rc.id 
    LIMIT 1
) AS technicalsla')
                ,
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (0, 1, 8, 11, 12) 
    ORDER BY rc.id 
    LIMIT 1
) AS salessla'),
                DB::raw("COALESCE(quote_counts.quote_count, 0) AS quoteCount"),
                DB::raw('COALESCE(latest_quotes.avg_latest_quote_amount, 0) AS averageQuoteAmount')
        );

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('underissauncefilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteRequest);
            $resultArray = $requestObj->groupBy('r.id')->orderBy('r.updated_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];

            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $quoteRequest->whereBetween('r.updated_date', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
                $sessionWhereCondition['betweenCondition']['r.updated_date'][] = $request->get('startDate') . ' 00:00';
                $sessionWhereCondition['betweenCondition']['r.updated_date'][] = $request->get('endDate') . ' 23:59';
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.updated_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '<=', Carbon::parse($request->get('endDate'))->format('Y-m-d')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            $whereArray[] = ['r.status', '=', 13];
            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            }

            Session::put('underissauncefilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteRequest->groupBy('r.id')->orderBy('r.updated_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getRenewalDetails($request, $differnece = 0, $filterflag = false) {
        $policyDetails = DB::table('policies as p')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('policy_salesperson as sp', 'sp.policy_id', '=', 'p.id')
                ->join('users as ps', 'ps.id', '=', 'sp.salesperson_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as pr', 'pr.id', '=', 'p.product_id')
                ->leftJoin('policy_product_details as pp', 'pp.policy_id', '=', 'p.id')
                ->leftJoin('crm_main_table as r', 'r.id', '=', 'p.crm_id')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('users as us1', 'us1.id', '=', 'r.assigned_to')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->select('p.*', DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'pp.*', 'u.name as agent', 'us.name as handler', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'pr.product_name', DB::raw("(case p.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), DB::raw("(case p.policy_type when 2 then 'Medical' when 3 then 'Motor' else 'General'  end) AS lobdata"), 'c.channel', DB::raw('DATEDIFF(p.end_date,now()) as datediff'), 'lb.product_name as lineofbusinesstitle', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'r.crm_request_id', 'us1.name as assignedTo');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('policyrenewalfilter_' . $differnece . '_' . Auth::user()->id), true);

            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $policyDetails);
            $resultArray = $requestObj->groupby('mainId')->get();
        } else {
            $whereArray = [];
            $extrawhereArray = [];
            $dummywhereArray = [];
            $whererawArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                $policyDetails->whereBetween('p.end_date', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $policyDetails->whereBetween('p.end_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['p.end_date', '<=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['p.end_date', '<=', $request->get('endDate')];
            } else {
                
            }

            $whereArray[] = ['p.policy_status', '=', 2];

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            if ($differnece > 0 && $differnece == 60) {

                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '<=', $differnece];
                $dummywhereArray = 60;
            }
            if ($differnece > 0 && $differnece == 90) {
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '>', 60];
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '<=', $differnece];
                $dummywhereArray = 90;
            }
            if ($differnece > 0 && $differnece == 120) {
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '>', 90];
                $dummywhereArray = 120;
            }

            if (count($whereArray) > 0) {

                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            if (count($extrawhereArray) > 0) {
                $policyDetails->where($extrawhereArray);
                $sessionWhereCondition['extrawhereArray'] = $dummywhereArray;
            }
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {

                $policyDetails->whereRaw('ps.office_flag like 2');
                $whererawArray[] = "ps.office_flag like 2";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            }

            Session::put('policyrenewalfilter_' . $differnece . '_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $policyDetails->groupby('mainId');
            $resultArray = $policyDetails->orderBy('p.end_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $differnece
     * @param type $filterflag
     * @return type
     */
    public function getRenewalreqDetails($request, $differnece = 0, $filterflag = false) {
        $status = [2, 4, 5];
        $policyDetails = DB::table('policies as p')
                ->join('customers as c', function ($join) {
                    $join->on('c.id', '=', 'p.customer_id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->join('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('policies as rp', 'rp.previous_policy_id', '=', 'p.id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'p.product_id')
                ->leftJoin('crm_main_table as r', function ($ljoin) {
                    $ljoin->on('r.renewal_policy_id', '=', 'p.id');
                    $ljoin->whereNotIn('r.status', [8]);
                })
                ->leftJoin('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('policy_product_details as pp', 'pp.policy_id', '=', 'rp.id')
                ->leftJoin('insurer_details as nins', 'nins.id', '=', 'rp.insurer_id')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('users as us1', 'us1.id', '=', 'r.assigned_to')
                ->select('cs.title as statusString', 'rp.*',DB::raw("(SELECT sum(pe.amount) FROM policy_endorsement as pe join policy_intallment as ip on ip.endorsement_id=pe.id where pe.policy_id=p.id and pe.endorsement_status=2 and ip.installment_type=2 GROUP BY pe.policy_id) AS endorsementamount"),DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'pp.*', 'u.name as agent', 'us.name as handler', 'nins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'lb.product_name', DB::raw("(case p.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), DB::raw("(case p.policy_type when 2 then 'Medical' when 3 then 'Motor' else 'General'  end) AS lobdata"), 'c.channel', DB::raw('DATEDIFF(p.end_date,now()) as datediff'), 'lb.product_name as lineofbusinesstitle', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'r.crm_request_id', 'us1.name as assignedTo', 'p.policy_number as oldpolicynumber', 'p.gross_amount as oldgrossamount', 'ins.insurer_name as oldinsurer', 'p.end_date as oldexpirydate','p.commision as oldcommission' , 'r.comments', 'r.status as requeststataus',
                DB::raw("(select concat('[',group_concat(distinct  JSON_OBJECT('name', sp.name,'commission',pc.percentage,'ctype',pc.commission_type)  ) ,']')as saleperson  from policy_commission as pc inner join users as sp on sp.id=pc.sales_person_id   where pc.policy_id=rp.id and pc.distributor_type='sales person' group by pc.policy_id) as salesperson"),
                DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   when 12 then 'Pending with client'  when 13 then 'Under issuance' else '' end) AS oldstatusString"));

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('policyrenewalfilter_' . $differnece . '_' . Auth::user()->id), true);

            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $policyDetails);
            $resultArray = $requestObj->orderBy('p.end_date')->get();
        } else {
            $whereArray = [];
            $extrawhereArray = [];
            $dummywhereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                $policyDetails->whereBetween('p.end_date', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $policyDetails->whereBetween('p.end_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['p.end_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['p.end_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['p.end_date', '<=', $request->get('endDate')];
            } else {
                
            }


            $policyDetails->whereIn('p.policy_status', $status);
            $sessionWhereCondition['inCondition']['p.policy_status'] = json_encode($status);

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            if ($differnece > 0 && $differnece == 60) {

                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '<=', $differnece];
                $dummywhereArray = 60;
            }
            if ($differnece > 0 && $differnece == 90) {
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '>', 60];
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '<=', $differnece];
                $dummywhereArray = 90;
            }
            if ($differnece > 0 && $differnece == 120) {
                $extrawhereArray[] = [DB::raw('DATEDIFF(p.end_date,now())'), '>', 90];
                $dummywhereArray = 120;
            }

            if (count($whereArray) > 0) {

                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            if (count($extrawhereArray) > 0) {
                $policyDetails->where($extrawhereArray);
                $sessionWhereCondition['extrawhereArray'] = $dummywhereArray;
            }


            Session::put('policyrenewalfilter_' . $differnece . '_' . Auth::user()->id, json_encode($sessionWhereCondition));

//dd($policyDetails->toSql(),$policyDetails->getBindings());

            $resultArray = $policyDetails->orderBy('p.end_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getProductionDetails($request, $filterflag = false) {
        $policyDetails = DB::table('policies as p')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin('insurance_product as pr', 'pr.id', '=', 'p.product_id')
                ->leftJoin('policy_product_details as pp', 'pp.policy_id', '=', 'p.id')
                ->leftJoin('crm_main_table as r', 'r.id', '=', 'p.crm_id')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('line_of_business as lb', 'lb.id', '=', 'r.crm_line_of_business')
                ->select('p.*', DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'pp.*', 'u.name as agent', 'us.name as handler', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', 'pr.product_name', DB::raw("(case p.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), DB::raw("(case p.policy_type when 2 then 'Medical' when 3 then 'Motor' else 'General'  end) AS lobdata"), 'c.channel', DB::raw('DATEDIFF(p.end_date,now()) as datediff'), 'lb.title as lineofbusinesstitle', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'c.customer_group');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('productionfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $policyDetails);
            $resultArray = $requestObj->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                $policyDetails->whereBetween('p.start_date', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['p.start_date'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['p.start_date'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $policyDetails->whereBetween('p.start_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['p.start_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['p.start_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['p.start_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['p.end_date', '<=', $request->get('endDate')];
            } else {
                
            }

            $whereArray[] = ['p.policy_status', '=', 2];

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            if ($request->get('insurerId') > 0) {
                $whereArray[] = ['p.insurer_id', '=', $request->get('insurerId')];
            }

            if (count($whereArray) > 0) {
                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('productionfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $policyDetails->groupby('mainId');

            $resultArray = $policyDetails->orderBy('p.end_date')->get();
        }
        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getClientSegmantDetails($request, $filterflag = false) {
        $policyDetails = DB::table('customers as c')
                ->join('policies as p', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->select('p.*', DB::raw('(SUM(p.total_premium)+ SUM(p.endorsement_amount)) as premiumAmount'), 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', DB::raw("(case p.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"));

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('clientsegmantfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $policyDetails);
            $resultArray = $requestObj->groupby('p.customer_id')->orderBy('p.end_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                $policyDetails->whereBetween('p.issue_date', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $policyDetails->whereBetween('p.issue_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['p.issue_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['p.issue_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['p.issue_date', '<=', $request->get('endDate')];
            } else {
                
            }

            $whereArray[] = ['p.policy_status', '=', 2];

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if (count($whereArray) > 0) {
                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('clientsegmantfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $policyDetails->groupby('c.id');
            $resultArray = $policyDetails->orderBy('p.end_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getEndorsementSegmantDetails($request, $filterflag = false) {
        $policyDetails = DB::table('policies as p')
                ->join('policy_endorsement as pn', function ($join) {
                    $join->on('pn.policy_id', '=', 'p.id');
                    $join->where('pn.endorsement_status', '=', 2);
                    $join->whereIn('pn.endorsement_type', [1, 4, 5, 14]);
                })
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->select('p.*', 'ins.insurer_name', 'p.id as mainId', 'c.name as customerName', DB::raw("(case pn.endorsement_type when 1 then 'Addition' when 4 then 'Deletion'  when 5 then 'Downgrade' when 14 then 'Upgrade'   end) AS typeString"), DB::raw("(case p.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), 'pn.*', 'pn.start_date as endorsementStartDate', 'pn.vat_amount as vatAmount', 'pn.issue_date as issueDate');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('endorsementsegmantfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $policyDetails);
            $resultArray = $requestObj->orderBy('pn.start_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                $policyDetails->whereBetween('pn.start_date', [$startDate, $endDate]);
                $sessionWhereCondition['betweenCondition']['pn.start_date'][] = $startDate;
                $sessionWhereCondition['betweenCondition']['pn.start_date'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $policyDetails->whereBetween('pn.start_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['pn.start_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['pn.start_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['pn.start_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['pn.start_date', '<=', $request->get('endDate')];
            } else {
                
            }

            $whereArray[] = ['p.policy_status', '=', 2];

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if (count($whereArray) > 0) {
                $policyDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('endorsementsegmantfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $policyDetails->orderBy('pn.start_date')->get();
        }
        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getQuoteDetails($request, $filterflag = false) {
        $quoteData = DB::table('quote as q')
                ->join('customers as c', 'c.id', '=', 'q.customer_id')
                ->join('broking_slip_info as inf', 'inf.quotes_id', '=', 'q.id')
                ->join('insurer_details as ind', 'ind.id', '=', 'q.company_id')
                ->leftJoin('crm_main_table as r', 'r.id', '=', 'q.crm_id')
                ->leftJoin('line_of_business as lb', 'lb.id', '=', 'r.crm_line_of_business')
                ->leftJoin('customer_crm_documents as cdoc', function ($join) {
                    $join->on('cdoc.crm_id', '=', 'r.id');
                    $join->where('cdoc.document_type', '=', 8);
                    $join->groupBy('cdoc.crm_id');
                })
                ->leftJoin('customer_crm_documents as doc', 'lb.id', '=', 'r.crm_line_of_business')
                ->leftJoin('users as u', 'q.upload_by', '=', 'u.id')
                ->select('q.*', 'ind.insurer_name', 'u.name as agent', 'c.name as customerName', 'lb.title as lineofbusinesstitle', 'c.channel', 'r.broking_slip_send_date as submissionDate', DB::raw('DATEDIFF(r.technical_reporting_date,r.created_date) as salesdaydiff'), DB::raw('DATEDIFF(q.created_at,r.technical_reporting_date) as technicaldaydiff'), 'cdoc.id as comparisonDoc', DB::raw("(case r.status when 2 then 'Techincal' when 3 then 'Technical' when 4 then 'Technical' when 5 then 'Technical' when 6 then 'Technical' else 'Sales' end) as qstatus"), 'q.updated_at', 'r.technical_reporting_date');

        if ($filterflag) {

            $conditionFilter = json_decode(Session::get('quotefilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteData);

            $resultArray = $requestObj->orderBy('q.created_at')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') == '' && $request->get('endDate') == '') {
                $startDate = date('Y-m-d', strtotime('first day of january this year'));
                $endDate = date('Y-m-d', strtotime($startDate . ' +365 days'));
                //$quoteData->whereBetween('q.created_at', [$startDate, $endDate]);
//                $sessionWhereCondition['betweenCondition']['q.created_at'][] = $startDate;
//                $sessionWhereCondition['betweenCondition']['q.created_at'][] = $endDate;
            } elseif ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $quoteData->whereBetween('q.created_at', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['q.created_at'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['q.created_at'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['q.created_at', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['q.created_at', '<=', $request->get('endDate')];
            } else {
                
            }



            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }

            if (count($whereArray) > 0) {
                $quoteData->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('quotefilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteData->orderBy('q.created_at')->get();
        }
        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getLostIssuanceRequest($request, $filterflag = false) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.renewal_policy_id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin(DB::raw("
        (SELECT 
            crm_id, 
            COUNT(DISTINCT CONCAT(quote_number, '_', company_id)) AS quote_count, AVG(quote_amount) AS avg_amount
        FROM quote
        GROUP BY crm_id) AS quote_counts
    "), 'quote_counts.crm_id', '=', 'r.id')
                ->leftJoin(DB::raw('(
        SELECT 
            latest.crm_id,
            AVG(latest.quote_amount) AS avg_latest_quote_amount
        FROM (
            SELECT 
                q1.crm_id,
                q1.company_id,
                q1.quote_amount
            FROM quote q1
            INNER JOIN (
                SELECT crm_id, company_id, MAX(id) AS max_id
                FROM quote
                GROUP BY crm_id, company_id
            ) as q_max ON q1.id = q_max.max_id AND q1.crm_id = q_max.crm_id AND q1.company_id = q_max.company_id
        ) AS latest
        GROUP BY latest.crm_id
    ) AS latest_quotes'), 'latest_quotes.crm_id', '=', 'r.id')
                ->select('cs.title as statusString', 'r.*', 'ins.insurer_name', 'lb.product_name as lineofbusinesstitle', 'r.id as mainId', 'c.name as customerName', 'rt.*', 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate',
                        DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'),
                        DB::raw('(COALESCE(p.total_premium, 0) +
    COALESCE(p.endorsement_amount, 0)  ) as premiumAmount'), 'p.renewal_status', 'p.policy_number', 'us.name as handler',
                        DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as agent"),
                        DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"),
                        DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (2, 3, 4, 5, 6, 13) 
    ORDER BY rc.id 
    LIMIT 1
) AS technicalsla')
                        ,
                        DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (0, 1, 8, 11, 12) 
    ORDER BY rc.id 
    LIMIT 1
) AS salessla'),
                        DB::raw("COALESCE(quote_counts.quote_count, 0) AS quoteCount"),
                        DB::raw('COALESCE(latest_quotes.avg_latest_quote_amount, 0) AS averageQuoteAmount')
                )
                ->where('r.status', 10);

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('lostrequestFilterCondition_' . Auth::user()->id), true);
            $resultArray = $this->generateQuery($conditionFilter, $quoteRequest);
        } else {
            $whereArray = [];
            $orWhereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $whereArray[] = ['r.created_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
                $enddate = Carbon::createFromFormat('Y-m-d', $request->get('endDate'))->addDay();
                $whereArray[] = ['r.created_date', '<=', Carbon::parse($enddate)->format('Y-m-d')];
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.created_date', '>=', $request->get('startDate')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.created_date', '<=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['r.customer_id', '=', $request->get('customerId')];
            }


            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles)) {
                if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                    $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                    $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                    $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
                }
            } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $quoteRequest->where('r.user_id', Auth::user()->id)->orWhere('r.assigned_to', Auth::user()->id);
                $whereArray[] = ['r.user_id', Auth::user()->id];
                $orWhereArray[] = ['r.assigned_to', Auth::user()->id];
                $sessionWhereCondition['xorwhere'] = json_encode($orWhereArray);
            } else {
                
            }



            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('lostrequestFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteRequest->groupBy('r.id')->orderBy('r.updated_date')->get();
        }




        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     */
    public function getPendingClientRequest($request, $filterflag = false) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('users as us2', 'us2.id', '=', 'r.assigned_to')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.policy_id');
                    $join->where('p.policy_status', '=', 2);
                })
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->leftJoin(DB::raw("
        (SELECT 
            crm_id, 
            COUNT(DISTINCT CONCAT(quote_number, '_', company_id)) AS quote_count, AVG(quote_amount) AS avg_amount
        FROM quote
        GROUP BY crm_id) AS quote_counts
    "), 'quote_counts.crm_id', '=', 'r.id')
                ->leftJoin(DB::raw('(
        SELECT 
            latest.crm_id,
            AVG(latest.quote_amount) AS avg_latest_quote_amount
        FROM (
            SELECT 
                q1.crm_id,
                q1.company_id,
                q1.quote_amount
            FROM quote q1
            INNER JOIN (
                SELECT crm_id, company_id, MAX(id) AS max_id
                FROM quote
                GROUP BY crm_id, company_id
            ) as q_max ON q1.id = q_max.max_id AND q1.crm_id = q_max.crm_id AND q1.company_id = q_max.company_id
        ) AS latest
        GROUP BY latest.crm_id
    ) AS latest_quotes'), 'latest_quotes.crm_id', '=', 'r.id')
                ->select('cs.title as statusString', 'r.*', 'ins.insurer_name', 'lb.product_name as lineofbusinesstitle', 'r.id as mainId', 'c.name as customerName', 'rt.*', 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate', 'us2.name as assignedperson',
                DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'),
                DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'p.renewal_status', 'p.policy_number', 'us.name as handler', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as agent"),
                DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"),
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (2, 3, 4, 5, 6, 13) 
    ORDER BY rc.id 
    LIMIT 1
) AS technicalsla')
                ,
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (0, 1, 8, 11, 12) 
    ORDER BY rc.id 
    LIMIT 1
) AS salessla'),
                DB::raw("COALESCE(quote_counts.quote_count, 0) AS quoteCount"),
                DB::raw('COALESCE(latest_quotes.avg_latest_quote_amount, 0) AS averageQuoteAmount'));
        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('pendingclientfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteRequest);
            $resultArray = $requestObj->groupBy('r.id')->orderBy('r.updated_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
                $enddate = Carbon::createFromFormat('Y-m-d', $request->get('endDate'))->addDay();
                $whereArray[] = ['r.updated_date', '<=', Carbon::parse($enddate)->format('Y-m-d')];
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.updated_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '<=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            $sessionWhereCondition['inCondition']['r.status'] = json_encode([11, 12]);

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            }

            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('pendingclientfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));
            $quoteRequest->whereIn('r.status', [11, 12]);
            $resultArray = $quoteRequest->groupBy('r.id')->orderBy('r.updated_date')->get();
        }
        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getPolicyuploadRequest($request, $filterflag = false) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('line_of_business as lb', 'lb.id', '=', 'r.crm_line_of_business')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.policy_id');
                    $join->where('p.policy_status', '=', 2);
                })
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->select('cs.title as statusString', 'r.*', 'ins.insurer_name', 'lb.title as lineofbusinesstitle', DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'), DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'p.renewal_status', 'p.policy_number', 'us.name as handler', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as agent"), 'r.id as mainId', 'c.name as customerName', 't.*', 'rt.*', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"), 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate');
        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('postpolicyfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteRequest);
            $resultArray = $requestObj->groupBy('r.id')->orderBy('r.updated_date')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whererawArray = [];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $quoteRequest->whereBetween('r.updated_date', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
                $sessionWhereCondition['betweenCondition']['r.updated_date'][] = $request->get('startDate') . ' 00:00';
                $sessionWhereCondition['betweenCondition']['r.updated_date'][] = $request->get('endDate') . ' 23:59';
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.updated_date', '<=', $request->get('startDate') . ' 00:00'];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.updated_date', '<=', $request->get('endDate') . ' 23:59'];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }
            $sessionWhereCondition['inCondition']['r.status'] = json_encode([7]);
            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
                $whererawArray[] = '(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)";
                $sessionWhereCondition['whereraw'] = json_encode($whererawArray);
            }

            Session::put('postpolicyfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));
            $quoteRequest->whereIn('r.status', [7]);

            $resultArray = $quoteRequest->orderBy('r.updated_date')->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getConversionRequest($request, $filterflag = false) {

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('users as mu', 'r.user_id', '=', 'mu.id')
                ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin(DB::raw("
        (SELECT 
            crm_id, 
        COUNT(DISTINCT CONCAT(quote_number, '_', company_id)) AS quote_count
        FROM quote
        GROUP BY crm_id) AS quote_counts
    "), 'quote_counts.crm_id', '=', 'r.id')
                ->leftJoin(DB::raw('(
        SELECT 
            latest.crm_id,
            AVG(latest.quote_amount) AS avg_latest_quote_amount
        FROM (
            SELECT 
                q1.crm_id,
                q1.company_id,
                q1.quote_amount
            FROM quote q1
            INNER JOIN (
                SELECT crm_id, company_id, MAX(id) AS max_id
                FROM quote
                GROUP BY crm_id, company_id
            ) as q_max ON q1.id = q_max.max_id AND q1.crm_id = q_max.crm_id AND q1.company_id = q_max.company_id
        ) AS latest
        GROUP BY latest.crm_id
    ) AS latest_quotes'), 'latest_quotes.crm_id', '=', 'r.id')
                ->orderBy('c.updated_at', 'desc')
                ->select('cs.title as statusString', 'r.*', 'rt.description', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as salesperson"), 'mu.name as createdperson', 'du.name as assignperson', 'r.id as mainId', 'c.name as customerName', 'p.gross_amount', 'p.policy_number', 'p.insurer_id as selectedQuote',
                DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed'  when '10' then 'Lost' when 11 then 'Pending with sales' when 12 then 'Pending with client'  else 'Under issuance'  end) AS oldstatusString"),
                DB::raw('DATEDIFF(r.updated_date,r.created_date) as daydiff'),
                DB::raw("(case r.type when 1 then 'New' when 3 then 'Renewal'   else 'Request'  end) AS typeString"),
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (2, 3, 4, 5, 6, 13) 
    ORDER BY rc.id 
    LIMIT 1
) AS technicalsla'),
                DB::raw('(
    SELECT SUM(
        DATEDIFF(
            COALESCE(
                (
                    SELECT t1.entry_time 
                    FROM `crm_request_sla` AS `t1`
                    LEFT JOIN `crm_request_sla` AS `t2` 
                        ON t2.old_status = t1.new_status 
                        AND t2.crm_req_id = t1.crm_req_id  
                    WHERE t2.crm_req_id = r.id  
                        AND t1.id > rc.id 
                    ORDER BY t1.id ASC 
                    LIMIT 1
                ), 
                NOW()
            ), 
            rc.entry_time
        )
    ) AS totaldays 
    FROM crm_request_sla AS rc 
    WHERE rc.crm_req_id = r.id 
        AND rc.new_status IN (0, 1, 8, 11, 12) 
    ORDER BY rc.id 
    LIMIT 1
) AS salessla'),
                DB::raw("COALESCE(quote_counts.quote_count, 0) AS quoteCount"),
                DB::raw('COALESCE(latest_quotes.avg_latest_quote_amount, 0) AS averageQuoteAmount'),
                'lb.product_name as lob', 'c.email as customerEmail', 'c.phone as customerPhone', 'c.mobile as customerMobile', 'r.status as requestStatus');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('conversionrequestFilterCondition_' . Auth::user()->id), true);
            $resultArray = $this->generateQuery($conditionFilter, $quoteRequest);
        } else {
            $whereArray = [];
            $orWhereArray = [];
            $sessionWhereCondition = [];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $quoteRequest->whereBetween('r.created_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.created_date', '=', $request->get('startDate')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.created_date', '=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['r.customer_id', '=', $request->get('customerId')];
            }
            if ($request->get('request_status') != '') {
                $status = json_decode($request->get('request_status'));
                if (is_array($status)) {
                    $quoteRequest->whereIn('r.status', $status);
                    $sessionWhereCondition['inCondition']['r.status'] = json_encode($status);
                } else {
                    $whereArray[] = ['r.status', $status];
                }
            }

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
                
            } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $quoteRequest->where('r.user_id', Auth::user()->id)->orWhere('r.assigned_to', Auth::user()->id);
                $whereArray[] = ['r.user_id', Auth::user()->id];
                $orWhereArray[] = ['r.assigned_to', Auth::user()->id];
                $sessionWhereCondition['xorwhere'] = json_encode($orWhereArray);
            } else {
                
            }



            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('conversionrequestFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteRequest->get();
        }


        return $resultArray;
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    public function getCustomersurveysendReport($request, $filterflag = false) {
        $surveysendDetails = DB::table('customer_survey_send')->select('*');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('customersurveyFilterCondition_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $surveysendDetails);
            $resultArray = $requestObj->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
//Loss date
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $surveysendDetails->whereBetween('send_date', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
                $sessionWhereCondition['betweenCondition']['send_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['send_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['send_date', '>=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['send_date', '<=', $request->get('endDate')];
            } else {
                
            }




            if (count($whereArray) > 0) {
                $surveysendDetails->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('customersurveyFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $surveysendDetails->orderBy('send_date', 'desc')->get();
        }


        return $resultArray;
    }
}
