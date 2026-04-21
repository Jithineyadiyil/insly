<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Mail;

class RequestNotificationCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Requestnotification:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send renewal request notification ';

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
                        ->join('customers as c', 'c.id', '=', 'r.customer_id')
                        ->leftJoin('users as u', 'u.id', '=', 'r.assigned_to')
                        ->select('r.*', 'r.id as mainId', 'r.customer_id', 'r.crm_request_id as requestId', DB::raw("DATEDIFF(r.notification_start_date,now()) as daydifference"), 'c.name as customerName', 'u.email as assignUseremail', 'u.department as department')->where('r.status', '!=', 9)->where('r.type', 3)->whereRaw('DATEDIFF(r.notification_start_date,now())<0')->get();
        $datetime = date('Y-m-d H:i');

        //dd($policyDetails);
        $insert_data = array();
        $renewalRequstArray = array();
        $customerArray = array();
        if ($requestDetails && count($requestDetails) > 0) {
            foreach ($requestDetails as $requestDetail) {
                $maildetails = array();
                //Current department head
                if ($requestDetail->department == 'sales') {
                    $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
                    $maildetails['to'] = $salesManager->email;
                    $maildetails['name'] = $salesManager->name;
                } else if ($requestDetail->department == 'technical') {
                    $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id', 'desc')->first();
                    $maildetails['to'] = $technicalManager->email;
                    $maildetails['name'] = $technicalManager->name;
                } else {
                    $operationSupervisor = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('id', 'desc')->first();
                    $maildetails['to'] = $operationSupervisor->email;
                    $maildetails['name'] = $operationSupervisor->name;
                }

                //Assigned user
                if ($requestDetail->assigned_to != '') {

                    if ($requestDetail->assignUseremail == 'operationperson@dbroker.com.sa') {
                        $maildetails['cc_data'][] = 'diamondoperations@dbroker.com.sa';
                    } else if ($requestDetail->assignUseremail == 'technicalperson@dbroker.com.sa') {
                        $maildetails['cc_data'][] = 'h.hashem@dbroker.com.sa';
                    } else if ($requestDetail->assignUseremail == 'salesperson@dbroker.com.sa') {
                        $maildetails['cc_data'][] = 'm.alrasheed@dbroker.com.sa';
                    } else {
                        $maildetails['cc_data'][] = $requestDetail->assignUseremail;
                    }
                }


                //Sales person

                $salepersonDetails = $this->findSaleperson($requestDetail->mainId);
                $salepersonArray = $salepersonDetails['salepersondetails'];
                $salepersonIds = $salepersonDetails['salepersonId'];

         
                if (count($salepersonArray) > 0) {
                    foreach ($salepersonArray as $sname => $email) {
                        if ($email == 'operationperson@dbroker.com.sa') {
                            $semail = 'diamondoperations@dbroker.com.sa';
                        } else if ($email == 'technicalperson@dbroker.com.sa') {
                            $semail = 'h.hashem@dbroker.com.sa';
                        } else if ($email == 'salesperson@dbroker.com.sa') {
                            $semail = 'm.alrasheed@dbroker.com.sa';
                        } else {
                            $semail = $email;
                        }


                        $maildetails['cc'][] = $semail;
                    }
                    
                }





                $template = 'emails.renewalnochangenotification';
                 
                
                $requestUrl = route('crmrequestOverview', ['requestId' => $requestDetail->mainId], true);                   
                $requestUrl = str_replace(parse_url($requestUrl, PHP_URL_HOST), env('FIREWALL_URL'), $requestUrl);
                $data['link'] = $requestUrl;
                $data['Request_no'] = $requestDetail->requestId;
                $data['customerName'] = $requestDetail->customerName;
                $data['notificationdate'] = $requestDetail->notification_start_date;

                //Renewal request creation mail send area
                Mail::send($template, $data, function ($message) use ($maildetails, $data) {
                    $message->to($maildetails['to'], $maildetails['name'])->subject
                            ('No action has been taken for the request' . $data['Request_no']);

                    if (array_key_exists("cc_data", $maildetails) && $maildetails['cc_data'] != '') {
                        $message->cc($maildetails['cc_data']);
                    }

                    $message->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                });
            }
        }

        $this->info('Renewal request no-change cron run successfully!');
    }

    /**
     * 
     * @param type $policyId
     * @return type
     */
    private function findSaleperson($requestId) {
        $salepersonIds = array();
        $salepersonArray = array();

        $salepersonDetails = DB::table('crm_request_saleperson as rsp')
                        ->join('crm_main_table as r', function ($join) use ($requestId) {
                            $join->on('r.id', '=', 'rsp.crm_id');
                            $join->where('rsp.crm_id', '=', $requestId);
                        })
                        ->join('users as u', 'u.id', '=', 'rsp.salesperson_id')
                        ->where('rsp.crm_id', $requestId)->whereNotNull('u.email')->select('u.email', 'u.name', 'u.id')->get();
        foreach ($salepersonDetails as $saleperson) {
            $salepersonIds[] = $saleperson->id;
            $salepersonArray[$saleperson->name] = $saleperson->email;
        }

        return array('salepersondetails' => $salepersonArray, 'salepersonId' => $salepersonIds);
    }

}
