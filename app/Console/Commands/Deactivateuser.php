<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;

class Deactivateuser extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:deactivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate users whose customers have had no active policies in the past year.';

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


        $today = Carbon::today();

        $today = Carbon::today();

        $latestPolicies = DB::table('policies')
                ->select('customer_id', DB::raw('MAX(end_date) as last_expiry_date'))
                ->whereIn('policy_status', [2, 4, 5])
                ->groupBy('customer_id');

        $customers = DB::table('customers as c')
                ->joinSub($latestPolicies, 'lp', function ($join) {
                    $join->on('c.id', '=', 'lp.customer_id');
                })
                ->join('users as u', 'u.customer_id', '=', 'c.id')
                ->select(
                        'c.*',
                        'u.id as user_id',
                        'u.name as user_name',
                        'u.email as user_email',
                        'u.user_type',
                        'u.status as user_status',
                        'lp.last_expiry_date',
                        DB::raw('TIMESTAMPDIFF(YEAR, lp.last_expiry_date, CURDATE()) as year_diff')
                )
                ->where('lp.last_expiry_date', '<', $today)
                ->where('u.status', '=', '1')
                ->havingRaw('TIMESTAMPDIFF(YEAR, lp.last_expiry_date, CURDATE()) >= ?', [1])
                ->get();
        $template = 'emails.Client.userdeactivate_customer';
        foreach ($customers as $userdetail) {
           \Log::info("User id is : ".$userdetail->user_id);
                DB::table('users')
                        ->where('id', $userdetail->user_id)
                        ->update(['status' => '0']);
                $maildetails['to'] = $userdetail->user_email;
                //$maildetails['to'] = 'j.mani@dbroker.com.sa';
                $maildetails['name'] = $userdetail->user_name;

                $maildetails['subject'] = "Important: Account Status Update " . $userdetail->user_name;
                $maildetails['cc'][] = 'diamondoperations@dbroker.com.sa';
                $maildetails['hosttype'] = 'other'; //For identify the sender email
                $maildetails['template'] = $template;
                $data['name'] = $userdetail->user_name;
                $maildetails['data'] = $data;
                $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';

                $job = (new SendEmailJob($maildetails))
                        ->delay(Carbon::now()->addMinutes(1));

                dispatch($job);
            
        }
    }
}
