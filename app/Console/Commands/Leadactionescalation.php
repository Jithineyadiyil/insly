<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class Leadactionescalation extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Lead:escalationaction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send an escalation email if no action is taken';
    public $notificationFile = null;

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


        $leadDetails = DB::table('customers as c')
                        ->select( DB::raw("DATEDIFF(now(),c.updated_at) AS daydiff"),  "c.name", "c.created_at", "c.updated_at", "c.id",DB::raw("(select count(id) from policies where policy_status in (2,4,5) and customer_id=c.id) as policycount"),DB::raw("(select count(id) from crm_main_table where customer_id=c.id) as requestno"))
                        ->whereRaw('DATEDIFF(c.updated_at,c.created_at) <=1')
                        ->whereRaw('(select count(id) from crm_main_table where customer_id=c.id) =0')
                        ->get();
        $duputyceouser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_VICE_CEO%")->orderBy('id', 'desc')->first();
        $ceouser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_MANAGEMENT_LEAD%")->orderBy('id', 'desc')->first();

        if ($leadDetails && count($leadDetails) > 0) {

            foreach ($leadDetails as $key => $leads) {
                try {

                    if ($leads->daydiff == 3 && $duputyceouser && count(get_object_vars($duputyceouser)) > 0) {
                        //Send email to Deputy ceo
                        $maildetails['to'] = $duputyceouser->email;
                        $maildetails['name'] = $duputyceouser->name;
                    } else {
                        //Send email to CEO  
                        $maildetails['to'] = $ceouser->email;
                        $maildetails['name'] = $ceouser->name;
                    }
                    
                                    
                    $customerUrl = route('customeroverview', ['customerId' => $leads->id], true);
                    $customerUrl = str_replace(parse_url($customerUrl, PHP_URL_HOST), env('FIREWALL_URL'), $customerUrl);
                    
                    $data = array('name' => $maildetails['name'], 'customerName' => $leads->name,  'customerurl' => $customerUrl,'lastmodifieddate'=>$leads->updated_at);
                    $maildetails['template'] = 'emails.leadnoactionnotification';
                    $maildetails['subject'] = 'No action has been taken on the lead :'.$leads->name;
                    $maildetails['data'] = $data;
                    
    

                    $job = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($job);
                } catch (\Exception $e) {
                    \Log::info($e->getMessage());
                    $this->info('exception is happend' . $e->getMessage());
                    continue;
                }

               
            }
        }

        $this->info('Lead no action escalation send!');
    }

}
