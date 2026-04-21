<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class pendingwithclientdocmissingnotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pendingwithclient:docmissingnotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification to the client if the status of request is "pending with client"';
    public $notificationFile = null;
    public $endorsementCrm = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //Collect all requests with the status ‘Pending with Client’ that were created by the client.
        $nowExpr = "CONVERT_TZ(NOW(), @@session.time_zone, '+03:00')";
        $todayExpr = "DATE($nowExpr)"; // today's date in +03:00
       // subquery: latest status=5 row per request
        $latestStatus5 = DB::table('er_request_sla as s')
                ->select('s.req_id', DB::raw('MAX(s.id) AS last_id'))
                ->where('s.new_status', 5)
                ->groupBy('s.req_id');
        
        $latestNonCustomerComment = DB::table('crm_endorsement_comments as cm')
                ->join('users as cu', 'cu.id', '=', 'cm.created_by')
                ->where('cu.user_type', '!=', 'customer') // exclude customer comments
                ->where('cm.pending_with_client_flag', 1)
                ->select('cm.request_id', DB::raw('MAX(cm.id) as last_comment_id'),'cm.comments','cm.id as commentId')
                ->groupBy('cm.request_id');

        $this->endorsementCrm = DB::table('crm_endorsement as r')
                // join to the latest status=5 id per request
                ->joinSub($latestStatus5, 'ls', function ($join) {
                    $join->on('ls.req_id', '=', 'r.id');
                })
                ->joinSub($latestNonCustomerComment, 'lcm', function ($join) {
    $join->on('lcm.request_id', '=', 'r.id');
})
                // bring the actual status row to get entry_time
                ->join('er_request_sla as sl', 'sl.id', '=', 'ls.last_id')
                ->join('users as u', 'u.id', '=', 'r.created_by')
                ->join('policies as p', 'p.id', '=', 'r.policy_id')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->join('crm_endorsement_comments as cm', 'r.id', '=', 'cm.request_id')
                        
                ->select(
                        'r.id', 'u.name', 'u.email', 'r.request_id', 'r.policy_id',
                        'c.name as customername', 'c.id as customerId','sl.entry_time','lcm.comments','lcm.commentId',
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
        ) >= 5
    ")
                ->orderBy('r.id', 'asc')
                ->get();
              dd($this->endorsementCrm);
              
        //
        
    }
}
