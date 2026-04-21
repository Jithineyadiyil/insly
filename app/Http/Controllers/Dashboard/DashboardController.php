<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Taskreminder;
use App\Http\Controllers\Controller;
use Session;
use App\User;
use App\Customer;

class DashboardController extends Controller {

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboardInfo() {

        if (isset(Auth::user()->user_type) && Auth::user()->user_type == 'customer') {
            return redirect()->route('customerdashboard');
        }


        $type = 0;
        $reminderDetails = array();
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $type = 1;

            $reminderDetails = DB::table('dpib_notification_details')->select('*')->whereRaw('created_date >= DATE_ADD(CURDATE(), INTERVAL -3 DAY)')->orderBy('id', 'asc')->get();
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $type = 2;
            //return redirect()->action('Dashboard\DashboardController@customerList');
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $type = 3;
            //return redirect()->action('Dashboard\DashboardController@customerList');
        } else {
            $type = 0;
        }


        $generalValues = $this->generalValues();
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        $individualFlag = false;
        if (in_array('ROLE_SALES', Auth::user()->roles) && (!in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && !in_array('ROLE_SALES_HEAD', Auth::user()->roles) && !in_array('ROLE_SALES_LEAD', Auth::user()->roles))) {
            $individualFlag = true;
        }


        $crmRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->orderBy('c.updated_at', 'desc')
                ->whereIn('r.status', $generalValues['statusKey'])
                ->select('cs.title as statusString', 'r.*', 'r.id as mainId', 'c.name as customerName', 'rt.*', DB::raw("(case r.status when '0' then 'open' when '1' then 'under process' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales' else 'Pending with client' end) AS oldstatusString"));

        $whereArray[] = ['quotes_notification_flag', '1'];
        $whereArray[] = ['reminder_flag', '1'];

        $notificationDetails = DB::table('crm_main_table as r')
                ->join('broking_slip_info as br', 'r.id', '=', 'br.crm_id')
                ->join('customers as c', 'c.id', '=', 'r.customer_id')
                ->join('insurer_details as ins', 'ins.id', '=', 'br.company_id')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->where($whereArray)
                ->whereNull('quotes_id')
                ->select('r.*', 'br.*', 'br.id as brokenId', 'c.name as client', 'ins.insurer_name as insurer', 'r.id as crmId', 'br.updated_date as updatedDate');

        if ($individualFlag) {

            $quoteRequest = $crmRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")")->groupBy('r.id')->orderBy('c.updated_at', 'desc')->get();
            $crmDetails = $notificationDetails->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")")->groupBy('r.id')->get();
        } else {
            $quoteRequest = $crmRequest->groupBy('r.id')->orderBy('c.updated_at', 'desc')->get();
            $crmDetails = $notificationDetails->groupBy('r.id')->get();
        }



        $taskDetails = DB::table('reminders_details as r')
                ->leftJoin('users', 'users.id', '=', 'r.created_by')
                ->where('r.reminder_type', $type)
                ->where('r.reminder_date', '=', date('Y-m-d'))
                ->select('r.*', 'users.name as createdUser', DB::raw("(case r.priority when 0 then 'High' when 1 then 'Medium' when 2 then 'Low'  else 'low' end) AS priorityString"), DB::raw('DATE_FORMAT(r.reminder_date, "%d.%m.%Y") as formattedate '))
                ->get();

        $priorityArray = [0 => 'High', 1 => 'Medium', 2 => 'Low'];
        $generalValues['notificationCount'] = count($taskDetails);

        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();

        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();

        $dashboardDetails = array();
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $dashboardDetails = $this->currentMonthDetailsTechnical();
        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles)) {
            $dashboardDetails = $this->currentMonthDetailsSales();
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $dashboardDetails = $this->currentYearDetailsOperation();

            $dashboardDetails['unassignedcustomers'] = \App\Customer::whereHas('policies', function ($q) {
                        $q->where('policy_status', 2);
                    })
                    ->where(function ($q) {
                        $q->whereNull('customer_management_user')
                        ->orWhereHas('customerrelationofficer', function ($sub) {
                            $sub->where('status', '!=', '1');
                        });
                    })
                    ->with([
                        'customerrelationofficer' => function ($q) {
                            $q->select('id', 'name', 'status');
                        },
                    ])
                    ->distinct('id')
                    ->count('id');

            $dashboardDetails['unassignedpolicycount'] = DB::table('policies as p')
                    ->join('customers as c', 'c.id', '=', 'p.customer_id')
                    ->leftJoin('users as u', 'u.id', '=', 'c.customer_management_user')
                    ->where('p.policy_status', 2)
                    ->where(function ($q) {
                        $q->whereNull('c.customer_management_user')  // no assigned handler
                        ->orWhere('u.status', '!=', '1');          // handler inactive
                    })
                    ->count('p.id');
        } else {
            $dashboardDetails = $this->currentYearDetailsFinance();
        }

        // EVENT COUNT DETAILS

        $allEventDetails = array();

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('"ROLE_SALES_HEAD', Auth::user()->roles)) {
            $allEventDetails = $this->eventDetails();
        }

        $ownEventDetails = $this->ownEventDetails();

        $data = array("title" => 'Customers',
            "requestData" => $quoteRequest,
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationDetails' => $crmDetails,
            'taskDetails' => $taskDetails,
            'priorityArray' => $priorityArray,
            'reminderType' => $type,
            'notificationCount' => $generalValues['notificationCount'],
            'customerDetails' => $customerDetails,
            'userDetails' => $users,
            'taskFlag' => true,
            'dashboardDetails' => $dashboardDetails,
            'lineofbusiness' => $lineofbusiness,
            'reminderDetails' => $reminderDetails,
            'countDetails' => isset($dashboardDetails['countDetails']) ? $dashboardDetails['countDetails'] : 0,
            'eventDetails' => $allEventDetails,
            'owneventDetails' => $ownEventDetails,
            'sladetails' => isset($dashboardDetails['statussla']) ? $dashboardDetails['statussla'] : 0,
            'technicalstatus' => isset($dashboardDetails['mainstatus']) ? $dashboardDetails['mainstatus'] : 0
        );

        return view('Dashboard/index', $data);
    }

    /**
     * To display crm request of a customer according to the status
     * @param string $status
     * @return type
     */
    public function listCustomerRequest($rtype = 'new', $status = '') {
        $generalValues = $this->generalValues();
        $priorityArray = [0 => 'High', 1 => 'Medium', 2 => 'Low'];
        $type = 0;

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $type = 1;
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $type = 2;
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $type = 3;
        } else {
            $type = 0;
        }


        $slaPerRow = DB::table('crm_request_sla as m')
                ->select(
                        'm.crm_req_id',
                        DB::raw("
        FLOOR(
            (
                (
                    CASE
                        WHEN (
                            SELECT is_business_day
                            FROM calendar
                            WHERE d = DATE(m.entry_time)
                            LIMIT 1
                        ) = 1
                        AND DATE(m.entry_time) = DATE(
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )
                        THEN TIMESTAMPDIFF(
                            HOUR,
                            m.entry_time,
                            CASE
                                WHEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                ) IS NOT NULL
                                THEN (
                                    SELECT t1.entry_time
                                    FROM crm_request_sla t1
                                    WHERE t1.crm_req_id = m.crm_req_id
                                      AND t1.id > m.id
                                    ORDER BY t1.id ASC
                                    LIMIT 1
                                )
                                WHEN m.new_status IN (7,9,10)
                                THEN m.entry_time
                                ELSE NOW()
                            END
                        )
                        ELSE (
                            (
                                SELECT COUNT(*) * 24
                                FROM calendar c
                                WHERE c.is_business_day = 1
                                  AND c.d > DATE(m.entry_time)
                                  AND c.d < DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                  )
                            )
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(m.entry_time)
                                    LIMIT 1
                                ) = 1
                                THEN (24 - HOUR(m.entry_time))
                                ELSE 0
                            END
                            +
                            CASE
                                WHEN (
                                    SELECT is_business_day
                                    FROM calendar
                                    WHERE d = DATE(
                                        CASE
                                            WHEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            ) IS NOT NULL
                                            THEN (
                                                SELECT t1.entry_time
                                                FROM crm_request_sla t1
                                                WHERE t1.crm_req_id = m.crm_req_id
                                                  AND t1.id > m.id
                                                ORDER BY t1.id ASC
                                                LIMIT 1
                                            )
                                            WHEN m.new_status IN (7,9,10)
                                            THEN m.entry_time
                                            ELSE NOW()
                                        END
                                    )
                                    LIMIT 1
                                ) = 1
                                THEN HOUR(
                                    CASE
                                        WHEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        ) IS NOT NULL
                                        THEN (
                                            SELECT t1.entry_time
                                            FROM crm_request_sla t1
                                            WHERE t1.crm_req_id = m.crm_req_id
                                              AND t1.id > m.id
                                            ORDER BY t1.id ASC
                                            LIMIT 1
                                        )
                                        WHEN m.new_status IN (7,9,10)
                                        THEN m.entry_time
                                        ELSE NOW()
                                    END
                                )
                                ELSE 0
                            END
                        )
                    END
                ) / 24
            )
        ) AS sla_days
        ")
                )
                ->whereIn('m.new_status', [2, 3, 4, 5, 6, 7, 9, 13, 15]);

        $technicalSlaAgg = DB::query()
                ->fromSub($slaPerRow, 'x')
                ->select(
                        'x.crm_req_id',
                        DB::raw('SUM(x.sla_days) AS totaldays')
                )
                ->groupBy('x.crm_req_id');

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoinSub($technicalSlaAgg, 'sla', function ($join) {
                    $join->on('sla.crm_req_id', '=', 'r.id');
                })
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('users as su', 'su.id', '=', 'rsp.salesperson_id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                ->leftJoin('users as mu', 'r.policy_sales_person', '=', 'mu.id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('quote as q', 'q.crm_id', '=', 'r.id')
                ->select('cs.title as statusString', 'r.*', 'du.name as assignedName',
                DB::raw("(select  sl.entry_time  from crm_request_sla as sl where sl.crm_req_id = r.id and sl.new_status=r.status order by sl.id desc limit 1) as sla_entry"),
                DB::raw("DATEDIFF(now(), r.updated_date) as delay_time"),
                DB::raw("(SELECT GROUP_CONCAT(sp.name SEPARATOR ', ') as salepersonname FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id GROUP BY crp.crm_id) AS salesperson"),
                DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle"), 'r.id as mainId', 'c.name as customerName', 't.*', 'rt.*',
                DB::raw("(case r.status when '0' then 'open' when '1' then 'under process' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote uploaded'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy uploaded'  when '8' then 'Rejected'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales'  when '12' then 'Pending with client' when '13' then 'Under issuance' end) AS oldstatusString"), "p.id as policyId", "p.policy_number", 'lb.product_name as product',
                DB::raw("IF(q.created_at > r.updated_date,q.created_at,r.updated_date) as lastmodifiedDate"),
                DB::raw('COALESCE(sla.totaldays, 0) as sla_time')
        );

        if ($rtype == 'renewal') {
            $quoteRequest->where('r.type', 3);
        } else {
            $quoteRequest->where('r.type', 1);
        }
        $officeflag = Auth::user()->getOfficeFlag();

        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_DATA_ENTRY', Auth::user()->roles) || in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {
                $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . " or su.office_flag like 2)");
            }
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")");
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) {
            //$quoteRequest->where('r.user_id', Auth::user()->id)->orWhere('r.assigned_to', Auth::user()->id);
        } else {
            
        }


        if ($status != '') {
            if ($status == 0) {
                if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
                    $quoteRequest->whereIn('r.status', ['2', '3', '4', '5', '6', '11', '12', '13']);
                } else if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                    $quoteRequest->whereIn('r.status', ['2', '3', '4', '5', '6', '11', '12', '13']);
                } else {
                    $quoteRequest->whereIn('r.status', ['0', '1', '2', '3', '4', '5', '6', '11', '12', '13']);
                }
            } else if ($status == 1) {
                $quoteRequest->whereIn('r.status', ['7', '9']);
            } else if ($status == 3) {
                $quoteRequest->where('r.status', 8);
            } else {
                $quoteRequest->where('r.status', '=', 10);
            }
        }



        $quoteRequests = $quoteRequest->groupBy('r.id')->orderBy('c.updated_at', 'desc')->get();

        $taskDetails = DB::table('reminders_details as r')
                ->join('users', 'users.id', '=', 'r.created_by')
                ->where('r.reminder_type', $type)
                ->where('r.reminder_date', '=', date('Y-m-d'))
                ->select('r.*', 'users.name as createdUser', DB::raw("(case r.priority when 0 then 'High' when 1 then 'Medium' when 2 then 'Low'  else 'low' end) AS priorityString"), DB::raw('DATE_FORMAT(r.reminder_date, "%d.%m.%Y") as formattedate '))
                ->get();

        $generalValues['notificationCount'] = count($taskDetails);

        $data = array("title" => 'Customers',
            "requestData" => $quoteRequests,
            'notificationDetails' => array(),
            'priorityArray' => $priorityArray,
            'notificationCount' => $generalValues['notificationCount'],
        );

        return view('Dashboard/requestFilter', $data);
    }

    /**
     * To collect the general values
     * @return type
     */
    public function generalValues() {
        $generalValues = array();

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $statusArray = [2, 3, 4, 5, 6];
            $satatus = array("2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Firm order recieved");
        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles)) {
            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            $satatus = array("0" => "New", "2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Firm order recieved", "7" => "Policy uploaded", "9" => "Completed");
        } else {
            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            $satatus = array("0" => "New", "1" => "Under process", "2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Firm order recieved", "7" => "Policy uploaded", "8" => "Reject", "9" => "Completed");
        }

        $generalValues['quotecount'] = DB::table('quote')->count();
        $generalValues['policycount'] = DB::table('policies')->where('policy_number', "!=", null)->whereIn('policy_status', [2, 4, 5])->count();
        $generalValues['customercount'] = DB::table('customers')->where('approve_status', 1)->count();
        $generalValues['premium'] = DB::table('policies')->select(DB::raw("sum(total_premium) as premium"))->where('policy_number', "!=", null)->get();
        $generalValues['statusDetails'] = $satatus;
        $generalValues['statusKey'] = $statusArray;
        $generalValues['statusCount'] = DB::table('crm_main_table as r')->select(DB::raw("count(id) as count"), 'status')->groupBy('status')->get();

        $monthlypolicyamount = DB::table('policies')->select(DB::raw("sum(gross_amount) as premium"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->where('policy_number', "!=", null)->groupby('year', 'month')->get();
        $customerreport = DB::table('customers')->select(DB::raw("count(id) as customercount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->groupby('year', 'month')->get();
        $policycountReport = DB::table('policies')->select(DB::raw("count(id) as policycount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->where('policy_number', "!=", null)->groupby('year', 'month')->get();
        $quotecountReport = DB::table('quote')->select(DB::raw("count(id) as quotecount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->groupby('year', 'month')->get();
        $generalValues['monthlypolicyamount'] = $monthlypolicyamount->pluck('premium', 'monthname')->toArray();
        $generalValues['customercountreport'] = $customerreport->pluck('monthname', 'customercount')->toArray();
        $generalValues['policycountreport'] = $policycountReport->pluck('monthname', 'policycount')->toArray();
        $generalValues['quotecountreport'] = $quotecountReport->pluck('monthname', 'quotecount')->toArray();

        return $generalValues;
    }

    /**
     * To add task reminder
     * @param Request $request
     * @return type
     */
    public function addTaskReminder(Request $request) {
        $reminderId = $request->get('reminder_Id', 0);
        if ($reminderId > 0) {
            $taskReminderObj = Taskreminder::find($reminderId);
        } else {
            $taskReminderObj = new Taskreminder();
        }
        $taskReminderObj->reminder_date = date('Y-m-d', strtotime($request->get('reminder_date')));
        $taskReminderObj->created_date = date('Y-m-d H:i');
        $taskReminderObj->priority = $request->get('reminder_priority');
        $taskReminderObj->description = $request->get('reminder_description');
        $taskReminderObj->reminder_type = $request->get('reminder_type');
        $taskReminderObj->created_by = Auth::user()->id;
        $taskReminderObj->save();
        $message = ($reminderId > 0) ? "Successfully update reminder details!" : "Successfully add reminder!";
        return back()->with(['success' => $message]);
    }

    /**
     * To display appointment display
     * @return type
     */
    public function appointmentList() {

        $appointmentDetails = DB::table('dpib_appointments as ap')
                        ->join('dpib_events as e', 'e.id', '=', 'ap.event_id')
                        ->leftJoin('users as u', 'u.id', '=', 'ap.created_by')
                        ->where('ap.created_by', Auth::user()->id)
                        ->select('ap.*', 'u.name as appointmentHandler', 'e.color_selection')
                        ->orderBy('ap.appointment_date', 'asc')->get();

        $events = DB::table('dpib_events')->where('created_by', Auth::user()->id)->select('*')->orderBy('id', 'desc')->get();

        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $data = array("title" => 'Claims',
            "sidemenustatus" => $generalValues['statusDetails'],
            "countDetails" => $generalValues['statusCount'],
            'appointmentDetail' => $appointmentDetails,
            'notificationCount' => $taskDetails,
            'eventsDetails' => $events
        );

        return view('Dashboard/appointment', $data);
    }

    /**
     * To save appointment details
     * @param Request $request
     */
    public function appointmentAdd(Request $request) {

        $formData = $request->get('formData');
        if ($formData[5]['value'] === null) {
            $appointmentArray['event_id'] = $formData[2]['value'];
            $appointmentArray['appointment_end_date'] = null;
            $appointmentArray['description'] = $formData[1]['value'];
            $appointmentArray['appointment_date'] = date('Y-m-d H:i', strtotime($formData[3]['value']));
            $appointmentArray['created_by'] = Auth::user()->id;

            DB::table('dpib_appointments')->insert($appointmentArray);
        } else {
            $appointmentArray['description'] = $formData[1]['value'];
            DB::table('dpib_appointments')->where('id', $formData[5]['value'])->update($appointmentArray);
        }



        return response()->json(array('status' => true));
    }

    /**
     * To add events
     * @param Request $request
     * @return type
     */
    public function createEvents(Request $request) {
        $insertArray['created_date'] = date('Y-m-d H:i');
        $insertArray['title'] = $request->get('category-name');
        $insertArray['color_selection'] = $request->get('category-color', 0);
        $insertArray['created_by'] = Auth::user()->id;
        DB::table('dpib_events')->insert($insertArray); // Query Builder approach
        return back()->with(['success' => 'Successfully add events!']);
    }

    /**
     * To delete notification
     * @param Request $request
     * @return type
     */
    public function deleteNotification(Request $request) {

        DB::table('reminders_details')->where('id', $request->get('notificationId'))->delete(); // Query Builder approach
        return back()->with(['success' => 'Successfully delete reminder!']);
    }

    /**
     * To display the sales crm list
     * @return type
     */
    public function salesCrmList() {

        Session::forget('requestfilterform_' . Auth::user()->id);
        $quoteSqlObj = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('users as u', 'u.id', '=', 'r.assigned_to')
                ->leftJoin('users as mu', 'r.policy_sales_person', '=', 'mu.id')
                ->leftJoin('quote as q', 'q.crm_id', '=', 'r.id')
                ->where('r.status', '>=', 0)
                ->select('cs.title as statusString', 'r.*', 'r.id as mainId', DB::raw("(SELECT GROUP_CONCAT(sp.name SEPARATOR ', ') as salepersonname FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id GROUP BY crp.crm_id) AS salesperson"), DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle"), 'c.id as customerId', 'c.name as customerName', 'u.name as assigned', 't.*', 'rt.*', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote uploaded'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy uploaded'  when '8' then 'Rejected'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales' when '12' then 'Pending with client' else 'Under issuance' end) AS oldstatusString"), "p.id as policyId", "p.policy_number", 'lb.product_name as product', DB::raw("IF(q.created_at > r.updated_date,q.created_at,r.updated_date) as lastmodifiedDate"));

        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
            
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $quoteSqlObj->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")");
        } else {
            
        }

        $quoteRequest = $quoteSqlObj->orderBy('r.updated_date', 'desc')->groupBy('r.id')->get();

        $data = $this->getRequestlistdata();
        $data['requestData'] = $quoteRequest;

        return view('Dashboard/salescrmlist', $data);
    }

    /**
     * To show the customer data
     * @return type
     */
    public function customerList() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sales team' => 'Sales Team', 'wsale' => 'Wsale');

        $data = array("title" => 'Customers',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            'users' => $users,
            'usergroup' => $userGroup
        );
        return view('Dashboard/customerlist', $data);
    }

    /**
     * to show the customer in the dashboard
     * @return type
     */
    public function dashboardCustomerlist() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sales team' => 'Sales Team', 'wsale' => 'Wsale');

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Customers',
            'users' => $users,
            'usergroup' => $userGroup
        );

        return view('Dashboard/listcustomer', $data);
    }

    /**
     * To display dashboard complaints
     * @return type
     */
    public function dashboardComplaintList($status = '') {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $customerId = Auth::user()->customer_id;
        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();

        $complaintQuery = DB::table('policy_complaints as pc')
                ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                ->join('complaint_types as ct', 'pc.compliant_type', '=', 'ct.id')
                ->join('complaint_status as s', 's.id', '=', 'pc.request_status')
                ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                ->leftJoin('customers as c', 'c.id', '=', 'pc.client_id')
                ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                ->select('pc.*', 'u.name as handleUser', 'us.name as userName', 's.status_en as statusString', DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', 'ct.title_en AS complaintType', "c.name as clientName");

        if ($status != '') {
            if ($status == 1) {
                $complaintQuery->whereIn('pc.request_status', [1, 3, 4]);
            } else {
                $complaintQuery->where('pc.request_status', 2);
            }
        }

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            $complaintQuery->whereIn('pc.client_id', $subcompanyData);
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $complaintQuery->where('pc.created_by', Auth::user()->id);
            $complaintQuery->where('pc.client_id', $customerId);
        } else {
            
        }


        $allComplaintsDetails = $complaintQuery->orderBy('p.updated_at')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Complaints',
            'complaintDetails' => $allComplaintsDetails
        );

        return view('Dashboard/complaintlist', $data);
    }

    /**
     * To display endorsement list
     * @return type
     */
    public function dashboardEndorsementList($status = '') {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];
        ini_set('memory_limit', '256M');
        $endorsementQuery = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                ->leftJoin('users as su', 'su.id', '=', 'ecr.assign_to')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->where('ecr.delete_status', "=", 0)
                ->select('ecr.id', 'ecr.request_id', 'ecr.type', 'ecr.type', 'ecr.policy_id', 'ecr.description', 'ecr.updated_at', 'ecr.updated_at', 'su.name as AssignName', 'u.name as userName', 'pu.name as processBy', 's.title as statusString', 'p.policy_number', 'c.name as customerName', 'c.id as customerId', 'ecr.assign_to');

        if ($status != '') {

            if ($status == 0) {
                $endorsementQuery->whereIn('ecr.status', [1, 2, 4, 5, 14]);
            } else if ($status == 2) {
                $endorsementQuery->whereIn('ecr.status', [6]);
            } else if ($status == 3) {
                $endorsementQuery->whereIn('ecr.status', [9]);
            } else if ($status == 4) {
                $endorsementQuery->whereIn('ecr.status', [15]);
            } else {
                $endorsementQuery->whereIn('ecr.status', [3, 7, 8, 10, 11, 12, 13]);
            }
        }




        if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) ) {
            
        } else if (in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles)) {
            $endorsementQuery->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)->orWhere('ecr.processed_by', Auth::user()->id);
            });
        } else if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
            $endorsementQuery->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                        ->orwhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
            // only the user role has finance 

            $endorsementQuery->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
        } else if (in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_APPROVAL_OFFICER', Auth::user()->roles)) {
            $endorsementQuery->where(function ($query) {

                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
        } else {
            
        }

        $endorsementRequest = $endorsementQuery->orderBy('ecr.updated_at')->get();

        $users = DB::table('users')
                ->where('status', '=', '1')
                ->where('user_type', 'user')
                ->where(function ($query) {
                    $query->where('roles', 'like', '%ROLE_ACCOUNT_HANDLER%');
                })
                ->whereNotIn('id', [6, 8])
                ->orderBy('name', 'asc')
                ->pluck('name', 'id');

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Endorsement',
            'endorsementDetails' => $endorsementRequest,
            'assignUsers' => $users
        );
        return view('Dashboard/endorsementlist', $data);
    }

    /**
     * To display finance policy list
     * @return type
     */
    public function dashboardFinancePolicyList($status = '') {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $policyQuery = DB::table('policies')
                ->join('customers', 'customers.id', '=', 'policies.customer_id')
                ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"));

        $title = 'Policies';
        if ($status != '') {

            if ($status == 0) {
                $policyQuery->where('policies.policy_status', 1);
                $title = 'Awaiting Approval';
            } else if ($status == 1) {
                $policyQuery->where('policies.policy_status', 6);
                $title = 'Rejected policies';
            } else {
                $policyQuery->where('policies.policy_status', 2);
                $title = 'Approved policies';
            }
        } else {
            $policyQuery->where('policies.policy_status', 1);
        }



        $postPolicies = $policyQuery->orderBy('policies.updated_at', 'desc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => $title,
            'allpolicies' => $postPolicies,
            'status' => $status
        );
        return view('Dashboard/policyTable', $data);
    }

    /**
     * To display dashbaord finance policy details
     * @return type
     */
    public function dashboardFinancePolicyDetail() {

        $postPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->where('policies.policy_status', 1)
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"))
                        ->orderBy('policies.updated_at', 'desc')->get();

        $approvedPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->where('policies.policy_status', 2)
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"))
                        ->orderBy('policies.updated_at', 'desc')->get();

        $data = array(
            'allpolicies' => $postPolicies,
            'customerId' => 0,
            "title" => 'Policy',
            "approvedPolicies" => $approvedPolicies
        );
        return view('Dashboard/policyList', $data);
    }

    /**
     * To display finance endorsement list
     * @return type
     */
    public function financeEndorsementList($status = '') {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $endorsementQuery = DB::table('policy_endorsement as pe')
                ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('insurer_details as ind', 'ind.id', '=', 'p.insurer_id')
                ->join('users as u', 'u.id', '=', 'pe.added_by')
                ->select('pe.*', 'c.name as customerName', 'ind.insurer_name', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), DB::raw("(case pe.endorsement_status when 2 then 'Approved' when 3 then 'Rejected' when 1 then 'Waiting for approval' end) AS statusString"), 'p.policy_number', 'p.end_date as expiry_date', 'u.name as createdby');

        $title = 'Endorsements';
        if ($status != '') {

            if ($status == 0) {
                $endorsementQuery->where('pe.endorsement_status', 1);
                $title = 'Awaiting Approval';
            } else if ($status == 1) {

                $endorsementQuery->where('pe.endorsement_status', 3);
                $title = 'Rejected endorsements';
            } else {
                $endorsementQuery->where('pe.endorsement_status', 2);
                $title = 'Approved endorsements';
            }
        } else {

            $endorsementQuery->where('pe.endorsement_status', 2);
        }
        $endorsementDetails = $endorsementQuery->orderBy('pe.created_at')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => $title,
            'endorsementDetails' => $endorsementDetails,
            'status' => $status
        );
        return view('Dashboard/financeendorsementTable', $data);
    }

    /**
     * To display finance endorsement details
     * @return type
     */
    public function financeEndorsementDetail() {


        $endorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number')
                        ->where('pe.endorsement_status', 1)->orderBy('pe.created_at')->get();

        $approvedEndorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number')
                        ->where('pe.endorsement_status', 2)->orderBy('pe.created_at')->get();

        $data = array('endorsementDetails' => $endorsementDetails, "title" => 'Endorsements', 'approvedEndorsement' => $approvedEndorsementDetails);

        return view('Dashboard/financeEndorsementList', $data);
    }

    /**
     * To display technical policy details
     * @return type
     */
    public function technicalPolicyDetails() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];
        $taskDetails = $sidebarValues['taskDetails'];
        $officeflag = Auth::user()->getOfficeFlag();
        $policies = DB::table('policies as p')
                ->join('customers', 'customers.id', '=', 'p.customer_id')
                ->join('insurer_details', 'insurer_details.id', '=', 'p.insurer_id')
                ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'p.id')
                ->leftJoin('insurance_product', 'insurance_product.id', '=', 'p.product_id')
                ->select('p.*', DB::raw('DATE_FORMAT(p.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(p.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'p.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = p.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case p.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' when 7 then 'Under review' when 8 then 'Rejected'
                                 end) AS statusString"));
        if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) ) && count($officeflag) == 1 && in_array(2, $officeflag)) {

            $policies->whereRaw('EXISTS (
    SELECT 1
    FROM policy_salesperson sp
    JOIN users u ON u.id = sp.salesperson_id
    WHERE sp.policy_id = p.id AND u.office_flag = 2
)');
        }


        if (in_array('ROLE_SALES', Auth::user()->roles) && (!in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && !in_array('ROLE_SALES_HEAD', Auth::user()->roles) && !in_array('ROLE_SALES_LEAD', Auth::user()->roles))) {

            $allPolicies = $policies->whereRaw('EXISTS (
    SELECT 1
    FROM policy_salesperson sp
    JOIN users u ON u.id = sp.salesperson_id
    WHERE sp.policy_id = p.id AND sp.salesperson_id =' . Auth::user()->id . '
)')->groupBy('p.id')->orderBy('p.updated_at', 'desc')->get();
        } else {
            $allPolicies = $policies->groupBy('p.id')->orderBy('p.updated_at', 'desc')->get();
        }




        // dd($allPolicies->toSql(),$allPolicies->getBindings());

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Policy', 'allpolicies' => $allPolicies, 'customerId' => 0
        );
        return view('Dashboard/technicalPolicyTable', $data);
    }

    /**
     * To list the invoice from the sidebar
     *
     */
    public function invoiceList() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $invoiceDetails = DB::table('policy_invoice as iv')
                        ->join('policies', 'policies.id', '=', 'iv.policy_id')
                        ->leftJoin('customers as c', 'c.id', '=', 'policies.customer_id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'policies.product_id')
                        ->select('iv.*', 'policies.*', 'c.*', 'ip.product_name as productName', DB::raw("(case iv.paid_status when '0' then 'Invoice Created' when '1' then 'Paid'  end) AS invoiceStatusString"), 'policies.customer_id as customerId', 'iv.id as invoiceId')
                        ->orderBy('iv.generated_date', 'asc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Invoice',
            "invoicedetails" => $invoiceDetails
        );
        return view('Invoice/invoicelist', $data);
    }

    /**
     *
     * @return type
     */
    public function sidebarMenurelatedData() {
        $generalValues = $this->generalValues();
        $type = 0;
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $type = 1;
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $type = 2;
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $type = 3;
        } else {
            $type = 0;
        }
        $taskDetails = DB::table('reminders_details as r')
                ->join('users', 'users.id', '=', 'r.created_by')
                ->where('r.reminder_type', $type)
                ->where('r.reminder_date', '=', date('Y-m-d'))
                ->select('r.id')
                ->count();

        $data = array('generalValues' => $generalValues, 'taskDetails' => $taskDetails);
        return $data;
    }

    /**
     * To list the payment in the dashboard
     *
     */
    public function paymentList() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $paymentDetails = DB::table('policy_invoice_payment as pm')
                        ->join('policy_invoice as iv', 'iv.id', '=', 'pm.invoice_id')
                        ->join('policies as p', 'p.id', '=', 'iv.policy_id')
                        ->select('pm.*', 'p.customer_id', DB::raw("(case pm.payment_transfer_type when 1 then 'bank transfer' when 2 then 'cash payment'  when 3 then 'credit card payment' when 4 then 'cheque' when 5 then 'rounding payment' when 6 then 'insurer payment'   else 'offsetting entry'   end) AS paymentmethodString"))
                        ->orderBy('pm.created_date', 'desc')->get();
        $paymentMode = [1 => 'bank transfer', 2 => 'cash payment', 3 => 'credit card payment', 4 => 'cheque', 5 => 'rounding payment', 6 => 'insurer payment', 7 => 'offsetting entry'];

        $unpaidInvoice = DB::table('policy_invoice as iv')->where('iv.paid_status', 0)->orderBy('id')->pluck('id', 'id')->toArray();

        $customers = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->groupBy('p.customer_id')
                        ->pluck('c.name', 'c.id')->toArray();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Invoice',
            "paymentData" => $paymentDetails,
            "paymentMode" => $paymentMode,
            "unpaidInvoice" => $unpaidInvoice,
            "customers" => $customers
        );
        return view('Dashboard/payments', $data);
    }

    /**
     *
     * @return type
     */
    public function leadsDetails() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $paymentDetails = DB::table('policy_invoice_payment as pm')
                        ->join('policy_invoice as iv', 'iv.id', '=', 'pm.invoice_id')
                        ->join('policies as p', 'p.id', '=', 'iv.policy_id')
                        ->select('pm.*', 'p.customer_id', DB::raw("(case pm.payment_transfer_type when 1 then 'bank transfer' when 2 then 'cash payment'  when 3 then 'credit card payment' when 4 then 'cheque' when 5 then 'rounding payment' when 6 then 'insurer payment'   else 'offsetting entry'   end) AS paymentmethodString"))
                        ->orderBy('pm.created_date', 'desc')->get();
        $paymentMode = [1 => 'bank transfer', 2 => 'cash payment', 3 => 'credit card payment', 4 => 'cheque', 5 => 'rounding payment', 6 => 'insurer payment', 7 => 'offsetting entry'];

        $unpaidInvoice = DB::table('policy_invoice as iv')->where('iv.paid_status', 0)->orderBy('id')->pluck('id', 'id')->toArray();

        $customers = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->groupBy('p.customer_id')
                        ->pluck('c.name', 'c.id')->toArray();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Invoice',
            "paymentData" => $paymentDetails,
            "paymentMode" => $paymentMode,
            "unpaidInvoice" => $unpaidInvoice,
            "customers" => $customers
        );
        return view('Dashboard/leads', $data);
    }

    /**
     * Sales team dashboard data
     * @return type
     */
    private function currentMonthDetailsSales() {
        $customerCount = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->select('c.id')
                ->whereMonth('c.created_at', '=', date('m'))
                ->whereYear('c.created_at', '=', date('Y'))
                ->where('p.policy_status', 2)
                ->groupBy('c.id')
                ->get();

        $leadsCount = DB::table('customers as c')
                ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                ->whereMonth('c.created_at', '=', date('m'))
                ->whereYear('c.created_at', '=', date('Y'))
                ->whereNull('p.id')
                ->count();

        $policySumDetails = DB::table('policy_intallment as im')
                ->join('policies as p', function ($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [2, 4, 5]);
                })
                ->whereIn('im.installment_type', [1, 3])->whereRaw("YEAR(p.issue_date) = ?", [date('Y')])
                ->whereMonth('p.issue_date', '=', date('m'))
                ->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'))
                ->first();

        $policySum = $policySumDetails->amount;

        $renewalCount = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->select(DB::raw('sum(p.total_premium)'))
                ->whereMonth('p.created_at', '=', date('m'))
                ->whereYear('p.created_at', '=', date('Y'))
                ->where('p.renewal_status', 1)
                ->whereNotNull('p.previous_policy_id')
                ->count();
        $leadsData = DB::table('customers as c')
                        ->leftJoin('policies as p', 'p.customer_id', '=', 'c.id')
                        ->whereYear('c.created_at', '=', date('Y'))
                        ->whereNull('p.id')
                        ->select(DB::raw('count(c.id) as count'), DB::raw(' MONTH(c.created_at) month'))
                        ->groupBy('month')
                        ->get()->pluck('count', 'month')->toArray();

        //CRM REQUEST GROUP WISE

        $countArray = $this->getRequestgroupwisecount();

        $customerData = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->whereYear('c.created_at', '=', date('Y'))
                        ->where('p.policy_status', 2)
                        ->select(DB::raw('count(c.id) as count'), DB::raw(' MONTH(c.created_at) month'))
                        ->groupBy('month')
                        ->get()->pluck('count', 'month')->toArray();

        $monthArray = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
        $newArray = [];
        $existingMonth = (count($leadsData) > 0) ? array_keys($leadsData) : [];
        $customerExistingMonth = (count($customerData) > 0) ? array_keys($customerData) : [];
        foreach ($monthArray as $key => $month) {

            if (in_array($month, $existingMonth)) {
                $newArray[$key] = ['y' => $month, 'a' => $leadsData[$month]];
            } else {
                $newArray[$key] = ['y' => $month, 'a' => 0];
            }
            if (in_array($month, $customerExistingMonth)) {
                $newArray[$key]['b'] = $customerData[$month];
            } else {
                $newArray[$key]['b'] = 0;
            }
        }

        $monthlyDetails = getSalesCollection();

        return array('renewalCount' => $renewalCount, 'policySum' => round(floatval($policySum), 2), 'leadsCount' => $leadsCount, 'customerCount' => count($customerCount), 'graphData' => $newArray, 'customerType' => 'leads', 'countDetails' => $countArray, 'monthlyDetails' => $monthlyDetails['monthlyDetails'], 'currentmonth' => date('M'), 'target' => $monthlyDetails['target']);
    }

    /**
     * Technical team dashboard data
     * @return type
     */
    private function currentMonthDetailsTechnical() {
        $customerCount = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->select('c.id')
                ->whereMonth('c.created_at', '=', date('m'))
                ->whereYear('c.created_at', '=', date('Y'))
                ->where('p.policy_status', 2)
                ->groupBy('c.id')
                ->get();

        $policyCount = DB::table('policies as p')
                ->whereMonth('p.issue_date', '=', date('m'))
                ->whereYear('p.issue_date', '=', date('Y'))
                ->where('p.policy_status', 2)
                ->count();
        $quoteCount = DB::table('quote as q')
                ->whereMonth('q.created_at', '=', date('m'))
                ->whereYear('q.created_at', '=', date('Y'))
                ->where('q.status', '1')
                ->count();

        $policySum = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->whereIn('im.installment_type', [1, 3])->whereRaw("(year(`p`.`issue_date`) =" . date('Y') . ")")->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'))->first();

        $policySum = $policySum->amount;

        $endorsementData = DB::table('policy_endorsement as e')
                        ->leftJoin('policy_intallment as im', 'e.id', '=', 'im.endorsement_id')
                        ->whereYear('e.issue_date', '=', date('Y'))
                        ->where(function ($query) {
                            $query->where('e.endorsement_status', '=', 2)
                            ->orWhere('e.endorsement_status', '=', null);
                        })
                        ->select(DB::raw('(SUM(e.amount)+SUM(e.additional_amount)+SUM(e.vat_amount)) as sum'), DB::raw(' MONTH(e.created_at) month'))
                        ->groupBy('month')
                        ->get()->pluck('sum', 'month')->toArray();

        $productionData = DB::table('policies as p')
                        ->whereYear('p.issue_date', '=', date('Y'))
                        ->where('p.policy_status', 2)
                        ->select(DB::raw('SUM(p.total_premium) as sum'), DB::raw(' MONTH(p.issue_date) month'))
                        ->groupBy('month')
                        ->orderBy('month')
                        ->get()->pluck('sum', 'month')->toArray();

        $countArray = $this->getRequestgroupwisecount();

        $slaofEachStatus = $this->getSlaofeachstatus();

        $monthArray = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
        $newArray = [];
        $existingMonth = (count($endorsementData) > 0) ? array_keys($endorsementData) : [];
        $productionExistingMonth = (count($productionData) > 0) ? array_keys($productionData) : [];
        foreach ($monthArray as $key => $month) {

            if (in_array($month, $existingMonth)) {
                $newArray[$key] = ['y' => $month, 'b' => round(floatval($endorsementData[$month]), 2)];
            } else {
                $newArray[$key] = ['y' => $month, 'b' => 0];
            }
            if (in_array($month, $productionExistingMonth)) {
                $newArray[$key]['a'] = round(floatval($productionData[$month]), 2);
            } else {
                $newArray[$key]['a'] = 0;
            }
        }

        //endorsemets

        $allPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"))
                        ->orderBy('policies.updated_at', 'desc')->get();

        $quoteData = DB::table('quote')
                        ->join('customers as c', 'c.id', '=', 'quote.customer_id')
                        ->join('broking_slip_info', 'broking_slip_info.quotes_id', '=', 'quote.id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'quote.company_id')
                        ->join('insurance_product', 'insurance_product.id', '=', 'broking_slip_info.product_id')
                        ->leftJoin('users as u', 'quote.upload_by', '=', 'u.id')
                        ->select('quote.*', 'insurer_details.insurer_name', 'quote.id as mainId', 'insurance_product.product_name', 'u.name as uploadedBy', 'c.name as customerName')
                        ->orderBy('quote.created_at', 'desc')->get();

        $monthlyDetails = getSalesCollection();
        $slaSalesArray = array();

        $slaSalesArray[0] = 'new';
        $slaSalesArray[1] = 'under process';
        $slaSalesArray[2] = 'pending with sales';
        $slaSalesArray[3] = 'pending with client';
        $slaSalesArray[4] = 'reject';

        $slaTechnicalArray = array();
        $slaTechnicalArray[0] = 'technical review';
        $slaTechnicalArray[1] = 'approved submissions';
        $slaTechnicalArray[2] = 'quote uploaded';
        $slaTechnicalArray[3] = 'revise quotation';
        $slaTechnicalArray[4] = 'firm order recieved';
        $slaTechnicalArray[5] = 'under issuance';

        return array('policyCount' => $policyCount, 'policySum' => $policySum, 'quoteCount' => $quoteCount, 'customerCount' => count($customerCount), 'graphData' => $newArray, 'customerType' => 'customers', 'quoteData' => $quoteData, 'allpolicies' => $allPolicies, 'countDetails' => $countArray, 'monthlyDetails' => $monthlyDetails['monthlyDetails'], 'currentmonth' => date('M'), 'target' => $monthlyDetails['target'], 'statussla' => $slaofEachStatus, 'salessla' => $slaSalesArray, 'technicalsla' => $slaTechnicalArray);
    }

    /**
     *
     */
    private function currentYearDetailsOperation() {

        $endorsementCount = DB::table('policy_endorsement as pe')
                ->whereMonth('pe.issue_date', '=', date('m'))
                ->whereYear('pe.issue_date', '=', date('Y'))
                ->where('pe.endorsement_status', 0)
                ->count();
        $claimCount = DB::table('policy_claims as pc')
                ->whereMonth('pc.submitted_broker_date', '=', date('m'))
                ->whereYear('pc.submitted_broker_date', '=', date('Y'))
                ->count();

        $complaintCount = DB::table('policy_complaints as c')
                ->whereMonth('c.requested_date', '=', date('m'))
                ->whereYear('c.requested_date', '=', date('Y'))
                ->count();

        $endorsementSum = DB::table('policy_endorsement as e')
                ->join('policies as p', 'p.id', '=', 'e.policy_id')
                ->where('e.endorsement_status', 2)
                ->whereYear('e.issue_date', '=', date('Y'))
                ->sum('e.amount');

        $claimDetails = DB::table('policy_claims as pc')
                        ->join('policies as p', 'p.id', '=', 'pc.policy_id')
                        ->join('customers as c', 'pc.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'pc.claim_handler')
                        ->select('pc.*', 'c.name as customerName', 'p.policy_number', 'c.id_code', 'c.customer_code', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('name',pci.name,'type',(case pci.claimant_type when 1 then 'Policy holder' when 2 then 'Death claim' when 3 then 'Medical claim' when 4 then 'Motor claim' else 'Travel claim' end))),
  ']'
) AS list FROM policy_claimant_info pci
                                WHERE pci.claim_id = pc.id
                                GROUP BY pci.claim_id) as claimant"), 'u.name as claimHandler', DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then 'Issue policy' when 6 then 'Issue policy' when 7 then 'Issue policy' when 8 then 'Issue policy' when 9 then 'Issue policy' when 10 then 'Issue policy' when 11 then 'Issue policy' when 12 then 'Issue policy' when 13 then 'Issue policy' end) AS statusString"))
                        ->orderBy('pc.updated_date', 'desc')->get();
        $endorsementTypeArray = [1, 4, 5, 11];
        $endorsementGroupDetails = DB::table('policy_endorsement as pe')
                        ->whereYear('pe.issue_date', '=', date('Y'))
                        ->whereIn('pe.endorsement_type', $endorsementTypeArray)
                        ->select(DB::raw('count(pe.id) as count'), 'pe.endorsement_type as eType', DB::raw(' MONTH(pe.created_at) month'))
                        ->groupBy('pe.endorsement_type', 'month')
                        ->orderBy('month')
                        ->get()->toArray();

        $endorsementTypeArray = [1, 4, 5, 11];
        $monthArray = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

        $newArray = [];
        $monthwiseArray = [];
        foreach ($monthArray as $key => $month) {
            $monthwiseArray[$month] = ['y' => $month, 1 => 0, 4 => 0, 5 => 0, 11 => 0];

            if (count($endorsementGroupDetails) > 0) {

                foreach ($endorsementGroupDetails as $details) {
                    if ($month == $details->month) {
                        $newArray[$details->month][$details->eType] = $details->count;
                        $newArray[$details->month]['y'] = $details->month;
                    }
                }
            } else {
                $newArray[$month] = ['y' => $month, 1 => 0, 4 => 0, 5 => 0, 11 => 0];
            }
        }


        $mergedArray = $this->createMergeArray($monthwiseArray, $newArray);

        $countArray = $this->getOperationrequestgroupwisecount();

        $operationemployeehandlingDetails = $this->getOperationemployeehandlingdetails();

        $allComplaintsDetails = DB::table('policy_complaints as pc')
                        ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                        ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                        ->leftJoin('customers as c', 'c.id', '=', 'pc.client_id')
                        ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                        ->select('pc.*', 'u.name as handleUser', 'us.name as userName', DB::raw("(case pc.request_status when 1 then 'Open'  else 'Closed'   end) AS statusString"), DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', DB::raw("(case pc.compliant_type when 1 then 'Deletion delay' when 2 then 'Treatment rejection by provider' else 'Others'   end) AS complaintType"), "c.name as clientName")
                        ->orderBy('p.updated_at')->get();

        return array('endorsementcount' => $endorsementCount, 'endorsemetsum' => round(floatval($endorsementSum), 2), 'claimcount' => $claimCount, 'complaintcount' => $complaintCount, 'graphData' => $mergedArray, 'customerType' => 'customers', 'claimDetails' => $claimDetails, 'complaintDetails' => $allComplaintsDetails, 'countDetails' => $countArray, 'clientofficerdetails' => $operationemployeehandlingDetails);
    }

    /**
     *
     * @param type $array1
     * @param type $array2
     * @return type
     */
    private function createMergeArray($array1, $array2) {
        $resultArray = [];
        foreach ($array1 as $key => $val) { // Loop though one array
            if (array_key_exists($key, $array2)) {
                $val2 = $array2[$key]; //Get the values from the other array
                $differnce = array_diff_assoc($val, $val2);
                if (count($differnce) > 0) {
                    $array2[$key] = $val2 + $differnce;
                }
                $resultArray[] = $array2[$key];  // combine 'em
            } else {
                $resultArray[] = $array1[$key];
            }
        }
        return $resultArray;
    }

    /**
     *
     * @return type
     */
    private function currentYearDetailsFinance() {
        $customerCount = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->whereMonth('p.issue_date', '=', date('m'))
                ->whereYear('p.issue_date', '=', date('Y'))
                ->where('p.policy_status', 2)
                ->count();

        $policyCount = DB::table('policies as p')
                ->whereMonth('p.issue_date', '=', date('m'))
                ->whereYear('p.issue_date', '=', date('Y'))
                ->where('p.policy_status', 2)
                ->count();

        $currentpolicyproductionDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($innerjoin) {
                            $innerjoin->on('p.id', '=', 'im.policy_id');
                            $innerjoin->whereIn('p.policy_status', [2, 4, 5]);
                            $innerjoin->whereIn('im.installment_type', [1, 3]);
                        })
                        ->whereIn('im.installment_type', [1, 3])->whereIn('p.policy_status', [2, 4, 5])->whereRaw("(year(`p`.`issue_date`) =" . date('Y') . ")")->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'), DB::raw('SUM(im.vat_amount) as vat_amount'), DB::raw('count(im.amount) as count'))->first();

        $currentendorseproductionDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($innerjoin) {
                            $innerjoin->on('p.id', '=', 'im.policy_id');
                            $innerjoin->whereIn('p.policy_status', [2, 4, 5]);
                            $innerjoin->whereIn('im.installment_type', [2]);
                        })
                        ->join('policy_endorsement as e', function ($ejoin) {
                            $ejoin->on('e.id', '=', 'im.endorsement_id');
                            $ejoin->whereRaw('(e.endorsement_status=2 or e.endorsement_status is null  )');
                        })->join('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->whereIn('im.installment_type', [2])->whereRaw("(year(`e`.`issue_date`) =" . date('Y') . ")")->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'), DB::raw('SUM(im.vat_amount) as vat_amount'), DB::raw('count(im.amount) as count'))->first();

        $productionSum = $currentpolicyproductionDetails->amount + $currentendorseproductionDetails->amount;

        $vatSum = $currentpolicyproductionDetails->vat_amount + $currentendorseproductionDetails->vat_amount;

        $productionDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($innerjoin) {
                            $innerjoin->on('p.id', '=', 'im.policy_id');
                            $innerjoin->whereIn('p.policy_status', [1, 2, 4, 5]);
                        })
                        ->leftJoin('policy_endorsement as e', function ($ejoin) {
                            $ejoin->on('e.id', '=', 'im.endorsement_id');
                            $ejoin->where('e.endorsement_status', 2);
                        })->join('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->whereRaw("(year(`im`.`start_date`) =" . date('Y') . " or year(`im`.`start_date`)=" . date('Y') . ") ")->select(DB::raw('sum(im.amount)+ SUM(im.additional_amount) as production'), DB::raw('sum(im.vat_amount) as vatAmount'), DB::raw(' MONTH(im.due_date) month'))
                        ->groupBy('month')
                        ->orderBy('month')
                        ->get()->toArray();

        $monthArray = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

        $newArray = [];
        $monthwiseArray = [];
        foreach ($monthArray as $key => $month) {
            $monthwiseArray[$month] = ['y' => $month, 'production' => 0, 'vat' => 0];

            if (count($productionDetails) > 0) {

                foreach ($productionDetails as $details) {
                    if ($month == $details->month) {
                        $newArray[$details->month]['production'] = round(floatval($details->production), 2);
                        $newArray[$details->month]['vat'] = round(floatval($details->vatAmount), 2);
                        $newArray[$details->month]['y'] = $details->month;
                    }
                }
            } else {
                $newArray[$month] = ['y' => $month, 'production' => 0, 'vat' => 0];
            }
        }

        $mergedArray = $this->createMergeArray($monthwiseArray, $newArray);

        $postPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->where('policies.policy_status', 1)
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"))
                        ->orderBy('policies.updated_at', 'desc')->get();

        $postendorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number')
                        ->where('pe.endorsement_status', 1)->orderBy('pe.created_at')->get();

        $monthlyDetails = getSalesCollection();

        return array('customercount' => $customerCount, 'policycount' => $policyCount, 'productionsum' => $productionSum, 'vatsum' => $vatSum, 'graphData' => $mergedArray, 'customerType' => 'customers', 'postpolicy' => $postPolicies, 'postendorsementdetails' => $postendorsementDetails, 'monthlyDetails' => $monthlyDetails['monthlyDetails'], 'currentmonth' => date('M'), 'target' => $monthlyDetails['target']);
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function createMultiDayEvents(Request $request) {

        $formData = $request->get('formData');
        $insertArray['created_date'] = date('Y-m-d H:i');
        $insertArray['title'] = $formData[1]['value'];
        $insertArray['color_selection'] = $formData[2]['value'];
        $insertArray['created_by'] = Auth::user()->id;

        $insertId = DB::table('dpib_events')->insertGetId($insertArray); // Query Builder approach

        $appointmentArray['event_id'] = $insertId;
        $appointmentArray['appointment_end_date'] = date('Y-m-d H:i', strtotime($formData[4]['value']));
        $appointmentArray['description'] = $formData[1]['value'];
        $appointmentArray['appointment_date'] = date('Y-m-d H:i', strtotime($formData[3]['value']));
        $appointmentArray['created_by'] = Auth::user()->id;

        DB::table('dpib_appointments')->insert($appointmentArray);

        return response()->json(array('status' => true, 'redirect' => action('Dashboard\DashboardController@appointmentList')));
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function deleteAppointments(Request $request) {
        $appointmentId = $request->get('id', 0);
        if ($appointmentId > 0) {
            DB::table('dpib_appointments')->where('id', $appointmentId)->delete();
            return response()->json(array('status' => true));
        }
    }

    /**
     *
     * @return type
     */
    public function endorsementDetailList() {

        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $approvedEndorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                        ->select('pe.*', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number', 'p.end_date as expiryDate')
                        ->where('pe.endorsement_status', 2)->orderBy('pe.created_at')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Endorsements',
            'endorsementDetails' => $approvedEndorsementDetails
        );

        return view('Dashboard/endorsementDetailTable', $data);
    }

    public function quoteDetailList() {

        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $quoteData = DB::table('quote')
                        ->join('customers as c', 'c.id', '=', 'quote.customer_id')
                        ->join('broking_slip_info', 'broking_slip_info.quotes_id', '=', 'quote.id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'quote.company_id')
                        ->join('insurance_product', 'insurance_product.id', '=', 'broking_slip_info.product_id')
                        ->leftJoin('users as u', 'quote.upload_by', '=', 'u.id')
                        ->select('quote.*', 'insurer_details.insurer_name', 'quote.id as mainId', 'insurance_product.product_name', 'u.name as uploadedBy', 'c.name as customerName')
                        ->orderBy('quote.created_at', 'desc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Quotes',
            'quoteData' => $quoteData
        );

        return view('Dashboard/quoteDetailTable', $data);
    }

    /**
     * To get quote sending pop up form
     * @param type $customerId
     * @param type $crmId
     * @param type $docId
     * @return type
     */
    public function sendRemindermailForm($reminderId) {
        $data['rId'] = $reminderId;

        $returnHTML = view('Dashboard/sendmailpopup', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To send mail to specified mail ids
     * @param Request $request
     * @param integer $rId
     *
     */
    public function sendReminderMail(Request $request, $rId) {

        $user_data = array();
        $user_data['to_data'] = $request->get('to_data');
        $user_data['cc_data'] = $request->get('cc_data');
        $user_data['subject'] = $request->get('subject');
        $user_data['message'] = $request->get('message');

        Mail::send('emails.brokesliptemplate', ['maildata' => $user_data], function ($m) use ($user_data) {
            $m->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            $m->to($user_data['to_data'], $user_data['to_data'])->subject($user_data['subject']);
            if ($user_data['cc_data'] != '') {
                $m->cc($user_data['cc_data']);
            }
        });
        // check for failures


        return back()->with(['success' => 'successfully send reminder mail']);
    }

    public function operationRequestlist() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                        ->join('customers as c', 'p.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'c.name as customerName', 'c.id as customerId', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed with invoice' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed' else 'Open'   end) AS statusString"), 'p.policy_number')
                        ->whereIn('ecr.type', [1, 3, 4, 9])
                        ->where('ecr.delete_status', "=", 0)
                        ->orderBy('ecr.updated_at', 'desc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Endorsement',
            'endorsementDetails' => $endorsementRequest
        );
        return view('Dashboard/financeoperationrequestlist', $data);
    }

    /**
     *
     * @return type
     */
    public function incompleteRequest() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                        ->join('customers as c', 'p.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'c.name as customerName', 'c.id as customerId', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed with invoice' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'  when 9 then 'Awaiting invoice' when 10 then 'Closed'  else 'Open'   end) AS statusString"), 'p.policy_number')
                        ->whereIn('ecr.type', [1, 3, 4, 9])
                        ->where('ecr.is_insly_entered', 0)
                        ->where('ecr.delete_status', "=", 0)
                        ->orderBy('ecr.updated_at', 'desc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Endorsement',
            'endorsementDetails' => $endorsementRequest
        );
        return view('Dashboard/incompleteoperationrequestlist', $data);
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function requestFilter(Request $request) {

        $filtername = $request->get('filter_request_number', '');
        $filterstatus = $request->get('filter_request_status', '');

        $quoteSqlObj = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('policies as p', 'p.id', '=', 'r.policy_id')
                ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('insurance_product as lb', 'lb.id', '=', 'r.crm_product')
                ->leftJoin('users as u', 'u.id', '=', 'r.assigned_to')
                ->leftJoin('users as mu', 'r.policy_sales_person', '=', 'mu.id')
                ->where('r.status', '>=', 0)
                ->select('cs.title as statusString', 'r.*', 'r.id as mainId', 'mu.name as salesperson', DB::raw("(case r.crm_line_of_business when 1 then 'General'  when 2 then 'Medical' when 3 then 'Motor' else 'Life' end) AS lineofbusinesstitle"), 'c.id as customerId', 'c.name as customerName', 'u.name as assigned', 't.*', 'rt.*', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote uploaded'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy uploaded'  when '8' then 'Rejected'  when '9' then 'Completed' when '10' then 'Lost' when '11' then 'Pending with sales' when '12' then 'Pending with client' else 'Under issuance' end) AS oldstatusString"), "p.id as policyId", "p.policy_number", 'lb.product_name as product');

        $whereArray = [];
        $formData = [];
        if ($filtername != '') {
            $whereArray[] = ['r.crm_request_id', $filtername];

            $formData['filterrequestnumber'] = $filtername;
        }
        if ($filterstatus != '') {

            $whereArray[] = ['r.status', '=', $filterstatus];
            $formData['filterstatus'] = $filterstatus;
        }


        if (count($whereArray) > 0) {
            $quoteSqlObj->where($whereArray);
            Session::put('requestfilter_' . Auth::user()->id, json_encode($whereArray));
            // Session::put('requestfilterform_' . Auth::user()->id, json_encode($formData));
        }
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $quoteSqlObj->whereRaw("(r.user_id=" . Auth::user()->id . "   OR r.assigned_to =" . Auth::user()->id . ")");
        } else {
            
        }

        //dd($quoteSqlObj->orderBy('r.updated_date', 'desc')->toSql(), $quoteSqlObj->getBindings());
        $quoteRequest = $quoteSqlObj->orderBy('r.updated_date', 'desc')->get();

        $data = $this->getRequestlistdata();
        $data['requestData'] = $quoteRequest;
        $data['formData'] = $formData;
        return view('Dashboard/salescrmlist', $data);
    }

    /**
     * Customer crm request list datas
     * @return type
     */
    private function getRequestlistdata() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];
        $taskDetails = $sidebarValues['taskDetails'];
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        // $statusArray = ['Open', 'Under process', 'Technical review', 'Approved submissions', 'Quote uploaded', 'Revise quotation', 'Firm order recieved', 'Policy uploaded', 'Reject', 'Completed', 'Lost', 'Pending with sales', 'Pending with client'];
        $statusArray = config('crm_statusdetails');
        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            'customerDetails' => $customerDetails,
            'userDetails' => $users,
            'lineofbusiness' => $lineofbusiness,
            'statusArray' => $statusArray
        );
        return $data;
    }

    /**
     *
     * @return type
     */
    public function financeapprovedEndorsementList() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $approvedEndorsementDetails = DB::table('policy_endorsement as pe')
                        ->join('policies as p', 'p.id', '=', 'pe.policy_id')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->select('pe.*', 'c.name as customerName', DB::raw("(case pe.endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw('DATE_FORMAT(pe.start_date, "%d.%m.%Y") as formatted_startDate'), DB::raw('DATE_FORMAT(pe.issue_date, "%d.%m.%Y") as formatted_issueDate'), 'p.policy_number', 'p.end_date as expiry_date')
                        ->where('pe.endorsement_status', 2)->orderBy('pe.created_at')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Policy',
            'approvedEndorsement' => $approvedEndorsementDetails,
        );
        return view('Dashboard/financeapprovedendorsementTable', $data);
    }

    /**
     *
     * @return type
     */
    private function getRequestgroupwisecount() {
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles)) {
            $countArray = $this->getTechnicalrequestgroupwisecount();
            return $countArray;
        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
            //show all request count
            $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.user_id')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name', DB::raw('(select count(dc.id) from customers as dc inner join policies as dp on dp.customer_id=dc.id where dp.sales_person_id=r.user_id and dp.policy_status in (2,4,5)) as customercount'), DB::raw('(select count(dc.id) from  customers as dc  where dc.policy_flag=0 and dc.sales_person=r.user_id) as leadcount'))->where('r.type', 1)
                            ->where('u.roles', 'like', "%ROLE_SALES%")->where('u.status', '=', '1')->where('r.user_id', '!=', 4)->groupBy('r.status', 'r.user_id')->orderBy('r.user_id', 'asc')->get();
        } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
            //individual request count
            $allrequest = DB::table('crm_main_table as r')
                    ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                    ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                    ->select(DB::raw('count(distinct r.id) as count'), 'r.status', 'r.user_id', 'u.name', DB::raw('(select count(dc.id) from customers as dc inner join policies as dp on dp.customer_id=dc.id where dp.sales_person_id=r.user_id and dp.policy_status in (2,4,5)) as customercount'), DB::raw('(select count(dc.id) from  customers as dc  where dc.policy_flag=0 and dc.sales_person=r.user_id) as leadcount'));

            $allrequestCount = $allrequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")")->groupBy('r.status')->get();
        }
        $countArray = array();
        $underprocessArray = [1, 2, 3, 4, 5, 6, 8, 11, 12, 13];
        $completeArray = [7, 9];
        $salepersonnamearray = array();

        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $key => $individual) {

                if (in_array('ROLE_SALES', Auth::user()->roles)) {
                    $individual->name = Auth::user()->name;
                }

                if (!in_array($individual->name, $salepersonnamearray)) {

                    $salepersonnamearray[] = $individual->name;
                    $countArray[$individual->name] = array(0 => 0, 1 => 0, 7 => 0, 10 => 0);
                    if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
                        
                    } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
                        $individual->name = $salepersonnamearray[0];
                    }
                }

                if (in_array($individual->status, $underprocessArray)) {

                    $individual->status = 1;
                }
                if (in_array($individual->status, $completeArray)) {
                    $individual->status = 7;
                }

                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
                $countArray[$individual->name]['customercount'] = $individual->customercount;
                $countArray[$individual->name]['leadscount'] = $individual->leadcount;
            }
        }

        return $countArray;
    }

    /**
     *
     * @return type
     */
    public function getTechnicalrequestgroupwisecount() {

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles)) {
            //show all request count
            $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.assigned_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name')->whereIn('r.type', [1, 3])->where('r.status', ">", 1)
                            ->where('roles', 'like', "%ROLE_TECHNICAL%")->where('u.status', '=', '1')->where('u.department', 'like', "%technical%")->where('r.user_id', '!=', 9)->groupBy('r.status', 'r.assigned_to')->orderBy('r.id', 'asc')->get();
        } else if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            //individual request count
            $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.assigned_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name')
                            ->where('assigned_to', Auth::user()->id)->whereIn('r.type', [1, 3])->where('r.status', ">", 1)->groupBy('r.status')->get();
//            dd($allrequestCount->toSql(),$allrequestCount->getBindings());
        }
        $slaArray = $this->getUserwiseslaavg();

        $countArray = array();
        $underprocessArray = [3, 4, 5, 6, 11, 12, 13];
        $completeArray = [7, 9];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if ($individual->status == 2) {
                    $individual->status = 0;
                } else if (in_array($individual->status, $underprocessArray)) {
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

        if (count($slaArray) > 0) {
            foreach ($slaArray as $sladetails) {
                if (isset($countArray[$sladetails->name])) {
                    $countArray[$sladetails->name]['sla'] = $sladetails->slaavg;
                }
            }
        }

        return $countArray;
    }

    /**
     *
     * @return type
     */
    public function getOperationrequestgroupwisecount() {
        $uid = Auth::user()->id;
        if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
            //show all request count

            $countArray = \App\Http\Classes\Dashboard::getOperationrequestcount();
        } else if (in_array('ROLE_OPERATION', Auth::user()->roles)) {
            //individual request count
            $allrequestCount = DB::table('crm_endorsement as r')
                            ->leftJoin('users as u', 'u.id', '=', 'r.assign_to')
                            ->leftJoin('users as du', 'du.id', '=', 'r.processed_by')
                            ->select(DB::raw('count(r.id) as count'), 'r.status', 'r.assign_to', DB::raw("
            CASE
                WHEN r.assign_to = $uid THEN u.id
                WHEN r.processed_by = $uid THEN du.id
                ELSE 0
            END AS userId
        "), DB::raw("
            CASE
                WHEN r.assign_to = $uid THEN u.name
                WHEN r.processed_by = $uid THEN du.name
                ELSE 'noname'
            END AS username
        ")
                            )
                            ->where(function ($query) {
                                $query->where('assign_to', Auth::user()->id)
                                ->orWhere('processed_by', Auth::user()->id);
                            })
                            ->where('r.delete_status', "=", 0)
                            ->groupBy('r.status')->get();

            $countArray = array();
            $underprocessArray = [2, 4, 5];
            $completeArray = [3, 6, 7, 8, 9];
            $closedArray = [4, 10];
            if (count($allrequestCount) > 0) {
                foreach ($allrequestCount as $key => $individual) {

                    if ($individual->status == 1) {
                        $individual->status = 1;
                    } else if (in_array($individual->status, $underprocessArray)) {
                        $individual->status = 2;
                    } else if (in_array($individual->status, $completeArray)) {
                        $individual->status = 3;
                    } else if (in_array($individual->status, $closedArray)) {
                        $individual->status = 4;
                    } else {
                        $individual->status = 4;
                    }

                    if ($key === 0) {
                        $countArray[$individual->username] = array('id' => $individual->userId, 'name' => $individual->username, 'counts' => array(1 => 0, 2 => 0, 3 => 0, 4 => 0));
                    }
                    $countArray[$individual->username]['counts'][$individual->status] = $countArray[$individual->username]['counts'][$individual->status] + $individual->count;
                }
            }
        }

        return $countArray;
    }

    /**
     *
     * @return type
     */
    private function eventDetails() {
        $currentDate = date('Y-m-d');
        $viewdate = date('Y-m-d', strtotime('+1 week', strtotime($currentDate)));

        $query = DB::table('dib_activity as at')
                ->leftJoin('users as u', 'u.id', '=', 'at.created_by')
                ->select(DB::raw('count(at.id) as count'), 'u.name as username', 'u.id as userId', 'at.activity_type');

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) {
            if (Auth::user()->department == 'sales') {
                $query->where('at.department', 1);
            } else if (Auth::user()->department == 'operation') {
                $query->where('at.department', 3);
            } else if (Auth::user()->department == 'technical') {
                $query->where('at.department', 2);
            } else {
                $query->where('at.department', 4);
            }
        } else {
            $query->where('at.created_by', Auth::user()->id);
        }

        $query->whereRaw('DATE(at.event_start_date)<="' . $viewdate . '"')->whereRaw('DATE(at.event_end_date)>="' . $currentDate . '"');
        $query->orWhereRaw('json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\')');
        $allEventsInthemonth = $query->where('at.status', '!=', 2)->groupBy('at.created_by', 'at.activity_type')->orderBy('u.id', 'asc')
                        ->orderBy('at.activity_type', 'asc')->get();
        // dd($allEventsInthemonth->toSql(),$allEventsInthemonth->getBindings());
        $evendetails = array();

        foreach ($allEventsInthemonth as $userEvents) {

            $evendetails[$userEvents->userId][$userEvents->activity_type] = array('name' => $userEvents->username, 'count' => $userEvents->count);
        }


        return $evendetails;
    }

    /**
     *
     * @return type
     */
    private function ownEventDetails() {
        $currentDate = date('Y-m-d');

        $eventDetails = DB::table('dib_activity as at')
                        ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                        ->leftJoin('users as u', 'u.id', '=', 'at.created_by')
                        ->select('at.*', 'c.id as customerId', 'c.name as customername', 'ins.insurer_name as insurername', 'u.name as username')->where('at.status', '!=', 2)->whereRaw('json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\') or at.created_by=' . Auth::user()->id)->whereRaw('DATE(at.event_start_date)<="' . $currentDate . '"')->whereRaw('DATE(at.event_end_date)>="' . $currentDate . '"')->orderBy('at.event_start_date', 'asc')->get();

        return $eventDetails;
    }

    /**
     *
     * @return type
     */
    private function getUserwiseslaavg() {
        $slaDetails = DB::table('crm_request_sla as m')
                        ->join('crm_main_table as mt', 'mt.id', '=', 'm.crm_req_id')
                        ->join('users as u', 'u.id', '=', 'mt.assigned_to')
                        ->select("m.new_status", "u.name",
                                "mt.assigned_to",
                                DB::raw("AVG(datediff(COALESCE((select t1.entry_time from `crm_request_sla` as `t1`  inner join crm_main_table as cmt on cmt.id=t1.crm_req_id   left join `crm_request_sla` as `t2` on  t2.crm_req_id=t1.crm_req_id  where  t1.id > m.id and t2.old_status=t1.new_status and m.crm_req_id=t1.crm_req_id order by t1.id asc limit 1),now()),m.entry_time)) as slaavg")
                        )
                        ->whereIn('m.new_status', [2, 3, 4, 5, 6, 13])->groupBy('mt.assigned_to')->orderBy('mt.assigned_to', 'asc')->get();

        return $slaDetails;
    }

    /**
     *
     * @return type
     */
    private function getSlaofeachstatus() {
        $slaDetails = DB::table('crm_request_sla as m')
                        ->join('crm_main_table as mt', 'mt.id', '=', 'm.crm_req_id')
                        ->join('users as u', 'u.id', '=', 'mt.assigned_to')
                        ->select("m.new_status",
                                DB::raw("AVG(datediff(COALESCE((select t1.entry_time from `crm_request_sla` as `t1`  inner join crm_main_table as cmt on cmt.id=t1.crm_req_id   left join `crm_request_sla` as `t2` on  t2.crm_req_id=t1.crm_req_id  where  t1.id > m.id and t2.old_status=t1.new_status and m.crm_req_id=t1.crm_req_id order by t1.id asc limit 1),now()),m.entry_time)) as slaavg")
                        )
                        ->whereIn('m.new_status', [0, 1, 2, 3, 4, 5, 6, 8, 11, 12, 13])->groupBy('m.new_status')->orderBy('m.new_status', 'asc')->get();

        $slaArray = array('new' => 0,
            'under process' => 0,
            'technical review' => 0,
            'approved submissions' => 0,
            'quote uploaded' => 0,
            'revise quotation' => 0,
            'firm order recieved' => 0,
            'reject' => 0,
            'pending with sales' => 0,
            'pending with client' => 0,
            'under issuance' => 0
        );

        foreach ($slaDetails as $sla) {
            switch ($sla->new_status) {
                case 0:
                    $slaArray['new'] = $sla->slaavg;
                    break;
                case 1:
                    $slaArray['under process'] = $sla->slaavg;
                    break;
                case 2:
                    $slaArray['technical review'] = $sla->slaavg;
                    break;
                case 3:
                    $slaArray['approved submissions'] = $sla->slaavg;
                    break;
                case 4:
                    $slaArray['quote uploaded'] = $sla->slaavg;
                    break;
                case 5:
                    $slaArray['revise quotation'] = $sla->slaavg;
                    break;
                case 6:
                    $slaArray['firm order recieved'] = $sla->slaavg;
                    break;
                case 8:
                    $slaArray['reject'] = $sla->slaavg;
                    break;
                case 11:
                    $slaArray['pending with sales'] = $sla->slaavg;
                    break;
                case 12:
                    $slaArray['pending with client'] = $sla->slaavg;
                    break;
                case 13:
                    $slaArray['under issuance'] = $sla->slaavg;
                    break;
            }
        }

        return $slaArray;
    }

    /**
     *
     * @return type
     */
    public function inActiveleadsDetails() {
        $sidebarValues = $this->sidebarMenurelatedData();
        $generalValues = $sidebarValues['generalValues'];

        $taskDetails = $sidebarValues['taskDetails'];

        $paymentDetails = DB::table('policy_invoice_payment as pm')
                        ->join('policy_invoice as iv', 'iv.id', '=', 'pm.invoice_id')
                        ->join('policies as p', 'p.id', '=', 'iv.policy_id')
                        ->select('pm.*', 'p.customer_id', DB::raw("(case pm.payment_transfer_type when 1 then 'bank transfer' when 2 then 'cash payment'  when 3 then 'credit card payment' when 4 then 'cheque' when 5 then 'rounding payment' when 6 then 'insurer payment'   else 'offsetting entry'   end) AS paymentmethodString"))
                        ->orderBy('pm.created_date', 'desc')->get();
        $paymentMode = [1 => 'bank transfer', 2 => 'cash payment', 3 => 'credit card payment', 4 => 'cheque', 5 => 'rounding payment', 6 => 'insurer payment', 7 => 'offsetting entry'];

        $unpaidInvoice = DB::table('policy_invoice as iv')->where('iv.paid_status', 0)->orderBy('id')->pluck('id', 'id')->toArray();

        $customers = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->groupBy('p.customer_id')
                        ->pluck('c.name', 'c.id')->toArray();

        $data = array("title" => 'Dashboard',
            'quotecount' => $generalValues['quotecount'],
            'policycount' => $generalValues['policycount'],
            'customercount' => $generalValues['customercount'],
            'premium' => $generalValues['premium'][0],
            'monthlyPremium' => $generalValues['monthlypolicyamount'],
            'customercountreport' => $generalValues['customercountreport'],
            'policycountreport' => $generalValues['policycountreport'],
            'quotecountreport' => $generalValues['quotecountreport'],
            'notificationCount' => $taskDetails,
            "title" => 'Invoice',
            "paymentData" => $paymentDetails,
            "paymentMode" => $paymentMode,
            "unpaidInvoice" => $unpaidInvoice,
            "customers" => $customers
        );
        return view('Dashboard/inactiveleads', $data);
    }

    /**
     * To find the details of the client officers and policyadmins
     */
    private function getOperationemployeehandlingdetails() {
//
//        $handledetails = User::query()
//                        ->where(function ($q) {
//                            $q->where('roles', 'like', "%ROLE_ACCOUNT_HANDLER%")
//                            ->orWhere('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%");
//                        })->where('status', "=", '1')
//                        ->with([
//                            'customers' => function ($q) {
//                                $q->select('id', 'name', 'customer_management_user', 'policy_admin')
//                                ->withCount([
//                                    'policies as active_policies_count' => function ($qq) {
//                                        $qq->where('policy_status', 2);
//                                    },
//                                ]);
//                            },
//                            'customers.customerrelationofficer' => function ($q) {
//                                $q->select('id', 'name');
//                            },
//                            'customers.policyadmin' => function ($q) {
//                                $q->select('id', 'name');
//                            },
//                            'customers.policies' => function ($q) {
//                                $q->select('id', 'policy_number', 'customer_id')->where('policy_status', 2);
//                            },
//                        ])->withCount([
//                    'policiesThroughCustomers as total_active_policies' => function ($q) {
//                        $q->where('policy_status', 2);
//                    },
//                    'customers as total_customers',
//                    'activeCustomersForCount as total_active_customers',
//                ])->orderBy('name', 'asc')->get();



        $handledetails = User::query()
                ->where(function ($q) {
                    $q->where('department', 'like', '%operation%');
                    $q->where('roles', 'like', '%ROLE_ACCOUNT_HANDLER%')
                    ->orWhere('roles', 'like', '%ROLE_ENDORSEMENT_SUPERVISOR%');
                })
                ->where('status', '=', "1")
                ->select('users.*')

                // total_active_policies
                ->selectSub(function ($q) {
                    $q->from('policies')
                    ->join('customers', 'customers.id', '=', 'policies.customer_id')
                    ->where(function ($qq) {
                        $qq->whereColumn('customers.customer_management_user', 'users.id')
                        ->orWhereColumn('customers.policy_admin', 'users.id');
                    })
                    ->where('policies.policy_status', 2)
                    ->selectRaw('COUNT(*)');
                }, 'total_active_policies')

                // total_customers
                ->selectSub(function ($q) {
                    $q->from('customers')
                    ->where(function ($qq) {
                        $qq->whereColumn('customers.customer_management_user', 'users.id')
                        ->orWhereColumn('customers.policy_admin', 'users.id');
                    })
                    ->selectRaw('COUNT(*)');
                }, 'total_customers')

                // total_active_customers
                ->selectSub(function ($q) {
                    $q->from('customers')
                    ->where(function ($qq) {
                        $qq->whereColumn('customers.customer_management_user', 'users.id')
                        ->orWhereColumn('customers.policy_admin', 'users.id');
                    })
                    ->whereExists(function ($sub) {
                        $sub->from('policies')
                        ->whereColumn('policies.customer_id', 'customers.id')
                        ->where('policies.policy_status', 2);
                    })
                    ->selectRaw('COUNT(*)');
                }, 'total_active_customers')
                ->orderBy('name', 'asc')
                ->get();

        $accountHandlerDetail = [];
        foreach ($handledetails as $key => $handler) {
            $firstCustomer = ($handler && $handler->customers) ? $handler->customers->first() : null;
            $policyAdminName = ($firstCustomer && $firstCustomer->policyadmin) ? $firstCustomer->policyadmin->name : null;

            $accountHandlerDetail[$handler->id]['customerrelationofficer'] = $handler->name;
            $accountHandlerDetail[$handler->id]['policyadmin'] = $policyAdminName;
            $accountHandlerDetail[$handler->id]['customercount'] = $handler->total_active_customers;
            $accountHandlerDetail[$handler->id]['policycount'] = $handler->total_active_policies;
        }

        return $accountHandlerDetail;
    }

    /**
     * 
     * @param type $status
     * @param type $userId
     */
    public function operationrequeststatuscountfilter($status, $userId) {

        $endorsementQuery = \App\EndorsementCrm::query()
                ->with([
                    'policy:id,policy_number,customer_id',
                    'policy.customer:id,name',
                    'endorsementstatus:id,title',
                    'creater:id,name',
                    'assignee:id,name',
                    'processor:id,name',
                ])
                ->where('delete_status', 0)
                ->where(function ($q) use ($userId) {
            $q->where('assign_to', $userId)
            ->orWhere('processed_by', $userId);
        });

        if ($status !== '' && $status !== null) {
            if ($status == 1) {
                $endorsementQuery->whereIn('status', [1]);
            } elseif ($status == 2) {
                $endorsementQuery->whereIn('status', [2, 4, 5]);
            } elseif ($status == 3) {
                $endorsementQuery->whereIn('status', [3, 6, 7, 8, 9]);
            } elseif ($status == 4) {
                $endorsementQuery->whereIn('status', [4, 10]);
            } else {
                $endorsementQuery->whereIn('status', [3, 7, 8, 10, 11, 12, 13]);
            }
        }

        $endorsementrequestDetails = $endorsementQuery
                ->select([
                    'id',
                    'request_id',
                    'type',
                    'policy_id',
                    'description',
                    'updated_at',
                    'assign_to',
                    'created_by',
                    'processed_by',
                    'status'
                ])
                ->get();

        $data = array("endorsementscrm" => $endorsementrequestDetails);
        return view('Dashboard/endorsementcrmcountfilter', $data);
    }

    /**
     * 
     * @param type $userId
     * @return type
     */
    public function operationuserhandlecustomers($userId) {

        if ($userId > 0) {
            $user = \App\User::find($userId);

            $customers = Customer::query()
                            ->where(function ($q) use ($userId) {
                                $q->where('customer_management_user', $userId)
                                ->orWhere('policy_admin', $userId);
                            })
                            ->whereHas('policies', function ($q) {
                                $q->where('policy_status', 2);
                            })
                            ->select('id', 'name', 'customer_code', 'type', 'email', 'phone', 'customer_group', 'created_at')->get();
        } else {




            $customers = \App\Customer::whereHas('policies', function ($q) {
                        $q->where('policy_status', 2);
                    })
                    ->where(function ($q) {
                        $q->whereNull('customer_management_user')
                        ->orWhereHas('customerrelationofficer', function ($sub) {
                            $sub->where('status', '!=', '1');
                        });
                    })
                    ->with([
                        'customerrelationofficer' => function ($q) {
                            $q->select('id', 'name', 'status');
                        },
                    ])
                    ->select('id', 'name', 'customer_code', 'type', 'email', 'phone', 'customer_group', 'created_at', 'customer_management_user')
                    ->get();
        }


        $data = array("customers" => $customers);
        return view('Dashboard/crohandlecustomers', $data);
    }
}
