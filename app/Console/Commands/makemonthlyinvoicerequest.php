<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class makemonthlyinvoicerequest extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monthlyinvoicerequest:make';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make a monthly invoice request for medical insurance from Bupa and Tawuniya';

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
        // fetch all the medical policy details of bup and tawuniya 

        $policyDetails = DB::table('policies as p')
                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                ->select(
                        'p.id as policyId',
                        'p.customer_id',
                        'c.name as customername',
                        DB::raw("(select count(e.id) from crm_endorsement as e
                  where e.policy_id = p.id
                    and e.type in (1,3,4,9)
                    and e.status = 9 and e.delete_status=0
                    and e.type != 20) as endorsementcrmcount"),
                        DB::raw("(select count(e.id) from crm_endorsement as e
                  where e.policy_id = p.id
                    and e.type in (3,4)
                    and e.status = 9 and e.delete_status=0
                    and e.type != 20) as endorsementdeletecrmcount"),
                        'p.end_date as expirydate',
                        'p.start_date as inceptiondate',
                        'p.product_id',
                        'p.policy_type',
                        'c.customer_management_user',
                        'c.policy_admin',
                        'p.insurer_id',
                        DB::raw('TIMESTAMPDIFF(MONTH, p.start_date, NOW()) as monthdifference')
                )
                ->whereIn('p.policy_status', [2, 4, 5])
                ->whereIn('p.insurer_id', [1, 2, 42, 48])
                ->where('p.policy_type', 2)
                ->havingRaw("
        CASE
          WHEN p.insurer_id IN (1,2) THEN endorsementcrmcount
          WHEN p.insurer_id IN (42,48) THEN endorsementdeletecrmcount
          ELSE endorsementcrmcount
        END > 0
    ")
                ->get();
        
        $dateTime = date("Y-m-d H:i");
        try {
            \Log::info('Invoice request creation cron start!');

            foreach ($policyDetails as $policy) {
                $policystartdate = $policy->inceptiondate;

                $nextmonthDate = date('Y-m-d', strtotime("$policystartdate +{$policy->monthdifference} months"));

                if ($nextmonthDate == date("Y-m-d")) {
                    //Create a new endorsement request of type 'Monthly Invoice,' with the status set to 'Awaiting Invoice'.
                    $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));
                    //check the customer has assigned to a account handler
                    if ($policy->customer_management_user > 0) {
                        $userObj = DB::table('users')->select('email', 'id', 'name')->where('id', $policy->customer_management_user)->orderBy('id')->first();
                    } else {
                        $userObj = DB::table('users')->select('email', 'id', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->where('department', 'like', "%operation%")->orderBy('id')->first();
                    }



                    $insertArray = array('policy_id' => $policy->policyId,
                        'description' => "For monthly invoice update",
                        'type' => 20,
                        'status' => 9,
                        'created_at' => $dateTime,
                        'updated_at' => $dateTime,
                        'request_id' => $requestId,
                        'created_by' => $userObj->id,
                        'assign_to' => $userObj->id,
                        'processed_by' => $policy->policy_admin
                    );

                    $crmtId = DB::table('crm_endorsement')->insertGetId($insertArray);

                    //connect these id to every endorsement request that has status "awaiting invoice" 

                    DB::table('crm_endorsement')
                            ->where('policy_id', '=', $policy->policyId)
                            ->where('status', '=', 9)
                            ->where('type', "!=", 20)->update(array('is_invoice_related' => 1, 'status' => 9, 'updated_at' => $dateTime, 'related_request' => $crmtId . '###' . $requestId));

                    if ($policy->policy_admin > 0) {
                        $policyadminobj = DB::table('users')->select('email', 'id', 'name')->where('id', $policy->policy_admin)->first();
                    }

                    $endorsementSupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id')->first();

                    $policyAdminEmail = isset($policyadminobj->email) ? $policyadminobj->email : (isset($endorsementSupervisor->email) ? $endorsementSupervisor->email : null);

                    $url = route('overviewcustomerendorsementrequest', ['policyId' => $policy->policyId, 'requestId' => $crmtId]);
                    $customerUrl = route('customeroverview', ['customerId' => $policy->customer_id]);

                    $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestId, 'username' => $userObj->name, 'customerurl' => $customerUrl, 'customername' => $policy->customername);

                    $maildetails['template'] = 'emails.assignendorsementrequestnotification';
                    $maildetails['to'] = $userObj->email;
                    $maildetails['name'] = $userObj->name;
                    $maildetails['subject'] = "Endorsement request no: " . $requestId . " has been assigned";
                    $maildetails['data'] = $data;
                    $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';
                    if ($policyAdminEmail != null) {
                        $maildetails['cc_data'] = [$policyAdminEmail];
                    }


                    $job = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($job);
                }
            }

            \Log::info('Invoice request creation cron end!');
        } catch (\Exception $e) {
            \Log::info('Invoice request creation cron error!' . $e->getMessage());
        }
    }
}
