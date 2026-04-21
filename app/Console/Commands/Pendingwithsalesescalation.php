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

class Pendingwithsalesescalation extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Salerequest:pendingwithsalesescalation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send an escalation mail if the request is continuing "pending with sales" status over 3 day or more';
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


        $requestDetails = DB::table('crm_main_table as r')
                ->join('crm_request_sla as sl', 'sl.crm_req_id', '=', 'r.id')
                ->select('r.crm_request_id', 'r.id', 'r.customer_id', DB::raw("DATEDIFF(now(),max(entry_time)) as daydiff"), DB::raw("max(entry_time) as lastupdateddate"), DB::raw("(select name from customers where id=r.customer_id) as customername"), DB::raw("(select email from crm_request_saleperson as sp inner join users as u on u.id=sp.salesperson_id where sp.crm_id=r.id limit 1) as salepersonemail"), DB::raw("(select email from users where id=r.user_id) as createduseremail"))
                ->where('sl.new_status', 11)
                ->where('r.status', 11)
                ->groupBy('sl.crm_req_id', 'sl.new_status')
                ->havingRaw('DATEDIFF(now(),max(entry_time)) >=3')
                ->get();

        $duputyceouser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_VICE_CEO%")->orderBy('id', 'desc')->first();
        $salesmanager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
        $avoidarray[] = "m.ezzat@dbroker.com.sa";
        $avoidarray[] = "m.alrasheed@dbroker.com.sa";
        if ($requestDetails && count($requestDetails) > 0) {

            foreach ($requestDetails as $key => $request) {
                try {
                    $maildetails = array();
                    $maildetails['cc_data'] = array();
                    if ($request->daydiff >= 3 && $request->daydiff <= 5) {
                        //Send email to Deputy ceo
                        if ($salesmanager && count(get_object_vars($salesmanager)) > 0) {
                            $maildetails['to'] = $salesmanager->email;
                            $maildetails['name'] = $salesmanager->name;
                        }
                    } else if ($request->daydiff > 5 && $duputyceouser && count(get_object_vars($duputyceouser)) > 0) {
                        $maildetails['to'] = $duputyceouser->email;
                        $maildetails['name'] = $duputyceouser->name;
                        if ($salesmanager && count(get_object_vars($salesmanager)) > 0) {
                            $maildetails['cc_data'] = [$salesmanager->email];
                        }
                    } else {
                        //Send email to CEO 
                        continue;
                    }
                    if (in_array($request->salepersonemail, $avoidarray)) {

                        if (!in_array($request->createduseremail, $maildetails['cc_data'])) {
                            $maildetails['cc_data'][] = $request->createduseremail;
                        }
                    } else if ($request->salepersonemail != '' && !in_array($request->salepersonemail, $maildetails['cc_data'])) {
                        $maildetails['cc_data'][] = $request->salepersonemail;
                    } else if (!in_array($request->createduseremail, $maildetails['cc_data'])) {
                        $maildetails['cc_data'][] = $request->createduseremail;
                    }
                    $customerUrl = route('customeroverview', ['customerId' => $request->customer_id], true);                   
                    $customerUrl = str_replace(parse_url($customerUrl, PHP_URL_HOST), env('FIREWALL_URL'), $customerUrl);
                    $requestUrl = route('crmrequestOverview', ['requestId' => $request->id], true);                   
                    $requestUrl = str_replace(parse_url($requestUrl, PHP_URL_HOST), env('FIREWALL_URL'), $requestUrl);
                    
                    $data = array('name' => $maildetails['name'], 'customerName' => $request->customername, 'customerurl' => $customerUrl, 'requestNo' => $request->crm_request_id, 'requestUrl' => $requestUrl, 'lastupdateddate' => $request->lastupdateddate);
                    $maildetails['template'] = 'emails.pendingwithsalesescalation';
                    $maildetails['subject'] = 'No action has been taken on the request :' . $request->crm_request_id;
                    $maildetails['data'] = $data;

                    $job = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($job);
                    \Log::info("Successfully send pending with escalation to " . $request->crm_request_id . "### " . json_encode($maildetails['cc_data']));
                    $this->info("Successfully send pending with escalation to " . $request->crm_request_id . "### " . json_encode($maildetails['cc_data']));
                } catch (\Exception $e) {
                    \Log::info($e->getMessage());
                    $this->info('exception is happend' . $e->getMessage());
                    continue;
                }
            }
        }

        $this->info('Pending with sales  no action escalation send!');
    }
}
