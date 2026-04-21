<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Dpibquoterequest extends Model {

    protected $table = 'crm_main_table';
    public $timestamps = false;

    public function getQuoterequestList($customerId, $statusArray) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id') 
                ->leftJoin('users as u', 'u.id', '=', 'r.assigned_to')              
                ->orderBy('c.updated_at', 'desc')
                ->where('r.customer_id', $customerId) 
                ->whereIn('r.status', $statusArray)
                ->select('r.*','r.id as mainId', 'c.name as customerName','u.name as assigned','t.*','rt.*',  DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales'  when '12' then 'Pending with client' else 'Under issuance' end) AS statusString"))
                ->groupBy('r.id')
                ->get();
        return $quoteRequest;
    }
/**
 * 
 * @param type $requestId
 * @return type
 */
    public function quoteRequestDetail($requestId) {
        $quoteRequest = DB::table('crm_main_table as r')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('policies as dp', 'dp.id', '=', 'r.renewal_policy_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')  
                ->leftJoin('users as u', 'r.user_id', '=', 'u.id')
                ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                ->leftJoin('users as su', 'r.policy_sales_person', '=', 'su.id')
                ->leftJoin('insurance_product as lb','lb.id','=','r.crm_product')               
                ->where('r.id', $requestId) 
                ->select('r.*','lb.product_name as requestproduct',DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle") ,DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle"),'du.name as assignedName','c.name as customerName','t.*','rt.*',  DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales'  when '12' then 'Pending with client' else 'Under issuance' end) AS statusString"), "u.name as userName",DB::raw("(case r.priority when '1' then 'Low' when '2' then 'Medium'  else 'High' end) AS priorityString"),"r.id as mainId","r.customer_id as customerId","r.crm_line_of_business as lineofbusiness","p.id as policyId","p.policy_number",'dp.id as renewalPolicyId','dp.policy_number as renewalPolicyNumber','dp.end_date as renewalPolicyenddate','lb.product_name as product',
                        DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
  GROUP BY crp.crm_id ORDER BY crp.id asc) as salepersonname"),
                        DB::raw("(SELECT 
   GROUP_CONCAT(sp.id SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
  GROUP BY crp.crm_id ORDER BY crp.id asc) as salepersonids"), DB::raw("(SELECT 
   name
FROM users as au  where au.id=r.assigned_by
  ) as assignedby"),
                        DB::raw("(SELECT id FROM quote where crm_id=r.id AND selection_flag =1
  GROUP BY crm_id ) as selectedQuote"))
                ->first();
 
        return $quoteRequest;
    }
    /**
     * 
     * @param type $requestId
     * @return type
     */
    public function quoteRequestLogDetail($requestId) {
        $quoteRequestLog = DB::table('dpib_quote_request as r')
                ->leftJoin('dp_quote_request_log as lg', 'lg.quote_request_id', '=', 'r.id')
                ->leftJoin('users as u', 'lg.edited_by', '=', 'u.id')
                ->orderBy('lg.edited_at', 'desc')
                ->where('lg.quote_request_id', $requestId)
                ->select('lg.*',  'u.name as userName')
                ->get();
        return $quoteRequestLog;
    }
    
    

}
