<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use Illuminate\Support\Facades\Date;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class LeadpolicyexpiryNotificationCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Leadpolicy:expirynotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications if the difference in the lead policy expiry date is 30 or 60 days';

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
         \Log::info("Lead expiry cron start!!!");
        $requestDetails = DB::table('customers as c')
                        ->leftJoin('crm_main_table as mt', function ($ejoin) {
                            $ejoin->on('c.id', '=', 'mt.customer_id');
//                            $ejoin->where('mt.type', 1);
//                            $ejoin->where('mt.status', '<', 2);
                        })
                        ->whereNull("mt.id")
                        ->whereNotNull("c.policy_inception_date")
                        ->whereRaw('IF(c.policy_inception_date !="",DATEDIFF(c.policy_inception_date,now()),0)  BETWEEN 30 AND 60')
                        ->select(DB::raw(" IF (c.policy_inception_date !='',DATEDIFF(c.policy_inception_date,now()),0) as daydifference"), 'c.channel', 'c.name as customerName', 'c.email as customerEmail', DB::raw('DATEDIFF(c.policy_inception_date,now()) as datediff'), 'c.id as customerId', 'mt.crm_request_id as requestnumber', 'mt.id as requestId', 'c.policy_inception_date', 'c.created_user', 'c.sales_person as saleperson')->get();

        $template = 'emails.leadpolicyexpirynotification';
        foreach ($requestDetails as $detail) {
            try {
                if (in_array($detail->daydifference, [30, 60])) {
                    // Send notification
                    $maildetails = array();
                    $data = array();
                    $salesPerson = DB::table('users')->select('email', 'name')->where('id', $detail->created_user)->first();
                    $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
                    $allEmail = array();
                    $salespersonArray = array();
                    if ($salesPerson && count(get_object_vars($salesPerson)) > 0) {
                        
                        $maildetails['to'] = $salesPerson->email;
                        $maildetails['name'] = $salesPerson->name;
                        
                        
                    } else {
                        //$maildetails['to'] = 'jineshmmani1985@gmail.com';
                        $maildetails['to'] = $salesManager->email;
                        //$maildetails['to'] = 'j.mani@dbroker.com.sa';
                        $maildetails['name'] = $salesManager->name;
                    }

                    $salespersonArray[] = $salesManager->email;

                    $salespersonDetails = DB::table('users')->select('email', 'name')->where('id', $detail->saleperson)->first();
                    if ($salespersonDetails && count(get_object_vars($salespersonDetails)) > 0) {
                        if ($salespersonDetails->email != '') {
                            $salespersonArray[] = $salespersonDetails->email;
                        }
                    }

                    $data['endorsementrequest'] = $detail->requestnumber;
                    $data['customerName'] = $detail->customerName;
                    $customerUrl = route('customeroverview', ['customerId' => $detail->customerId], true);
                    $data['customerurl'] = str_replace(parse_url($customerUrl, PHP_URL_HOST), env('FIREWALL_URL'), $customerUrl);
                                        
                    $data['expirydate'] = $detail->policy_inception_date;
                    $data['days'] = $detail->daydifference;
                    $data['salesPerson'] = $salesPerson->name;

                    $maildetails['template'] = $template;
                    $maildetails['data'] = $data;
                    $maildetails['subject'] = "Lead policy expiry notification " . $detail->customerName;
                    $maildetails['cc_data'] = array_unique(array_diff($salespersonArray, [$maildetails['to']]));
                    $job = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($job);
                    
                   
                }
            } catch (\Exception $e) {
                \Log::info($e->getMessage());
                \Log::info("Lead expiry cron error!!!");
            }
        }
        $this->info('Lead policy expiry notification cron run successfully!');
        \Log::info("Successfully run lead policy expiry notification");
    }
}
