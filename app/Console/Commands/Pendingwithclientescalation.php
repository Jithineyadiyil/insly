<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class Pendingwithclientescalation extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Operationrequest:pendingwithclientescalation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send an escalation mail if the request is continuing "pending with client" status over 3 business day or more';
    public $notificationFile = null;
    public $endorsementCrm = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {

        $nowExpr = "CONVERT_TZ(NOW(), @@session.time_zone, '+03:00')";
        $todayExpr = "DATE($nowExpr)"; // today's date in +03:00
// subquery: latest status=5 row per request
        $latestStatus5 = DB::table('er_request_sla as s')
                ->select('s.req_id', DB::raw('MAX(s.id) AS last_id'))
                ->where('s.new_status', 5)
                ->groupBy('s.req_id');

        $this->endorsementCrm = DB::table('crm_endorsement as r')
                // join to the latest status=5 id per request
                ->joinSub($latestStatus5, 'ls', function ($join) {
                    $join->on('ls.req_id', '=', 'r.id');
                })
                // bring the actual status row to get entry_time
                ->join('er_request_sla as sl', 'sl.id', '=', 'ls.last_id')
                ->join('users as u', 'u.id', '=', 'r.created_by')
                ->join('policies as p', 'p.id', '=', 'r.policy_id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->select(
                        'r.id', 'u.name', 'u.email', 'r.request_id', 'r.policy_id',
                        'c.name as customername', 'c.id as customerId','sl.entry_time',
                        DB::raw("(
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar cal
            WHERE cal.d > DATE(sl.entry_time)
              AND cal.d < {$todayExpr}
        ) AS biz_days_between")
                )
                ->where('r.status', 5)
                ->where('u.user_type','=' ,'customer')
                ->whereRaw("
        (
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar cal2
            WHERE cal2.d > DATE(sl.entry_time)
              AND cal2.d < {$todayExpr}
        ) >= 2
    ")
                ->orderBy('r.id', 'asc')
                ->get();
              

        foreach ($this->endorsementCrm as $endorsementrequest) {
            try {
                if ($endorsementrequest->biz_days_between >= 3 && $endorsementrequest->biz_days_between <= 5 && $endorsementrequest->email != '') {
                    $maildetails['to'] = $endorsementrequest->email;
                    $maildetails['name'] = $endorsementrequest->name;
                    $maildetails['subject'] = "Gentle Reminder – Request {$endorsementrequest->request_id}";
                    $data['creatorname'] = $endorsementrequest->name;
                    $data['Request_no'] = $endorsementrequest->request_id;
                    $data['lastupdateddate'] = date('d.m.Y',strtotime($endorsementrequest->entry_time));
                    $data['link'] = route('overviewendorsementcrmrequest', ['policyId' => $endorsementrequest->policy_id, 'requestId' => $endorsementrequest->id]);
                    $maildetails['data'] = $data;

                    \App\Http\Classes\Clientemail::clientnotifications('pendingwithclientescalation', $maildetails);
                }
            } catch (\Exception $ex) {
                \Log::info($ex->getMessage());
                continue; 
            }
        }
    }
}
