<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class EndoresementRequestNotificationCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'EndorsementRequestnotification:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send endorsement request no update notification ';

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


        $requestDetails = DB::table('crm_endorsement as r')
                        ->join('policies as p', 'p.id', '=', 'r.policy_id')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->leftJoin('users as u', 'u.id', '=', 'r.assign_to')
                        ->leftJoin('users as pu', 'pu.id', '=', 'r.processed_by')
                        ->select('r.*', 'r.id as mainId', 'r.request_id as requestId', DB::raw("DATEDIFF(now(),r.updated_at) as daydifference"), 'c.name as customerName', 'u.email as assignUseremail', 'u.name as assignedUser','pu.email as processBy' ,'p.policy_number', 'p.id as policyId', 'p.customer_id as customerId')
                ->whereIn('r.status', [1, 2, 4])
                ->where('r.delete_status','=',0)
                ->whereRaw('DATEDIFF(now(),r.updated_at)>=2')->get();

        $datetime = date('Y-m-d H:i');

        //dd($policyDetails);
        $insert_data = array();
        $renewalRequstArray = array();
        $customerArray = array();
        if ($requestDetails && count($requestDetails) > 0) {
            $operationHead = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_HEAD%")->orderBy('id', 'desc')->first();
            foreach ($requestDetails as $requestDetail) {
                $maildetails = array();
                //Current department head
                $existflag = false;
                //Assigned user
                if ($requestDetail->assign_to != '') {

                    if ($requestDetail->daydifference == 2) {
                        $maildetails['to'] = $requestDetail->assignUseremail;
                        $maildetails['name'] = $requestDetail->assignedUser;
                    } else if ($requestDetail->daydifference >= 3) {
                        if ($operationHead && count(get_object_vars($operationHead)) > 0) {
                            $maildetails['to'] = $operationHead->email;
                            $maildetails['name'] = $operationHead->name;
                            $existflag = true;
                        }
                        $maildetails['cc_data'][] = $requestDetail->assignUseremail;
                    }

                    if ($operationHead && count(get_object_vars($operationHead)) > 0 && $existflag == false) {
                        $maildetails['cc_data'][] = $operationHead->email;
                    }
                }






                $template = 'emails.operationrequestnochangenotification';
                $url = route('overviewendorsementcrmrequest', ['policyId' => $requestDetail->policyId, 'requestId' => $requestDetail->mainId]);
                $policyUrl = route('policyoverview', ['policyId' => $requestDetail->policyId]);
                $customerUrl = route('customeroverview', ['customerId' => $requestDetail->customerId]);
                $data['link'] = $url;
                $data['policyurl'] = $policyUrl;
                $data['customerurl'] = $customerUrl;
                $data['Request_no'] = $requestDetail->requestId;
                $data['customerName'] = $requestDetail->customerName;
                $data['notificationdate'] = $requestDetail->updated_at;

                $maildetails['template'] = $template;
                $maildetails['data'] = $data;
                $maildetails['subject'] = 'No action has been taken for the request: ' . $data['Request_no'];

                $job = (new SendEmailJob($maildetails))
                        ->delay(Carbon::now()->addMinutes(1));

                dispatch($job);
            }
        }

        $this->info('Operation request no-change notification cron run successfully!');
        \Log::info('Operation request no-change notification cron run successfully!');
    }
}
