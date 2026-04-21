<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use File;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class RenewalFollowUpCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Renewal:followup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Follow up of renewal request by the system';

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

        $requestDetails = DB::table('crm_main_table as mt')
                        ->join('customers as c', function ($ejoin) {
                            $ejoin->on('c.id', '=', 'mt.customer_id');
                            $ejoin->where('mt.type', 3);
                            $ejoin->where('mt.status', '<', 2);
                        })
                        ->join('policies as p', 'p.id', '=', 'mt.renewal_policy_id')
                        ->leftJoin('insurance_product as pr', 'pr.id', '=', 'p.product_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                        ->where('mt.type', '=', 3)
                        ->where('p.policy_status', 2)
                        ->where('p.renewal_status', 1)
                        ->whereRaw('DATEDIFF(p.end_date,now()) BETWEEN 0 AND 69')->select(DB::raw("(case p.policy_type when 2 then 'Medical' when 3 then 'Motor' else 'General'  end) AS lobdata"), DB::raw(" DATEDIFF(p.end_date,now()) as daydifference"), 'c.channel', 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'c.name as customerName', 'pr.product_name as productName', 'ins.insurer_name', 'p.policy_number as policynumber', 'c.email as customerEmail', DB::raw('DATEDIFF(p.end_date,now()) as datediff'), 'p.id as renewal_policy_id', 'c.id as customerId', 'mt.crm_request_id as requestnumber', 'mt.id as requestId', 'p.product_id as productId','c.customer_management_user')->get();

        $datetime = date('Y-m-d H:i');

        if ($requestDetails && count($requestDetails) > 0) {

            foreach ($requestDetails as $requestDetail) {

                try {
                    // Send follow-up mail to each customer, whose policy request was created before 5,10, or 15 days

                    if ($requestDetail->productId != 19) {
                        $salepersonArray = $this->findSaleperson($requestDetail->renewal_policy_id);
                        if ($requestDetail->datediff < 70 && $requestDetail->datediff >= 40 && $requestDetail->datediff % 5 == 0) {

                            $documentName = DB::table('operation_renewal_notification')->where('policy_id', $requestDetail->renewal_policy_id)->select('id', 'notificationfile_name')->first();
                            if ($documentName && count(get_object_vars($documentName)) > 0) {

                                $this->customerMail($documentName->notificationfile_name, $requestDetail, $salepersonArray);
                                \Log::info("Successfully send renewal notification to " . $requestDetail->customerName);
                                $this->info("Successfully send renewal notification to " . $requestDetail->customerName);
                            }
                        } else if ($requestDetail->datediff < 40 && $requestDetail->datediff >= 0 && $requestDetail->datediff % 5 == 0) {
                            //To the salesperson
                            $this->SalespersonMail($requestDetail, $salepersonArray);
                            \Log::info("Successfully send renewal reminder to " . array_key_first($salepersonArray));
                            $this->info("Successfully send renewal reminder to " . array_key_first($salepersonArray));
                        } else {
                            
                        }
                    }
                } catch (\Exception $e) {
                    \Log::info($e->getMessage());
                    continue;
                }
            }
        }


        $this->info('Renewal follow up cron run successfully!');

//delete old one
    }

    /**
     * 
     * @param type $documentName
     * @param type $policyDetail
     */
    private function customerMail($documentfile, $policyDetail, $salepersonArray) {
        $template = 'emails.renewalnotification_customer';
        $filedata = array();
        $documentName = base_path() . '/uploads/renewnotification/' . $documentfile;
        $customers = Customer::with(['crmemails' => function ($query) {
                        $query->where('status', 1);
                        $query->where('type', '=','renewal');
                    }])->where('id', $policyDetail->customerId)->first();
        if (($policyDetail->customerEmail != '' ||   $customers->crmemails->isNotEmpty()) && file_exists($documentName)) {       
            $filedata[0]['filename'] = $documentName;
            $filedata[0]['mime'] = File::mimeType($documentName);
            $filedata[0]['as'] = $policyDetail->customerName . "_RENEWAL.pdf";
            $borfile = public_path() . "/BOR/BOR.docx";
            $filedata[1]['filename'] = $borfile;
            $filedata[1]['mime'] = File::mimeType($borfile);
            $filedata[1]['as'] = "BOR.docx";
            $maildetails['subject'] = $policyDetail->customerName . "/ YOUR " . $policyDetail->productName . " WITH " . $policyDetail->insurer_name . " DUE FOR RENEWAL  AS ON " . date('d/m/Y', strtotime($policyDetail->expirydate));
            $data['policyDetail'] = $policyDetail;
            
            if ($customers && $customers->crmemails && $customers->crmemails->isNotEmpty()) {
                $emailArray = $customers->crmemails->pluck('email')->toArray();                
                $maildetails['to'] = array_unique($emailArray); 
            } else {
                $maildetails['to'] = $policyDetail->customerEmail; 
            }
           
            //$maildetails['to'] = 'jineshmmani1985@gmail.com';
            $maildetails['name'] = $policyDetail->customerName;
            $maildetails['attach'] = $filedata;
            $maildetails['cc'][] = 'diamondoperations@dbroker.com.sa';
            $maildetails['hosttype'] = 'renewal'; //For identify the sender email
            
            $salesManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            if ($salesManager && count(get_object_vars($salesManager)) > 0) {
                $maildetails['cc'][] = $salesManager->email;
            }
            if (count($salepersonArray) > 0) {
                foreach ($salepersonArray as $sname => $semail) {
                    $maildetails['cc'][] = $semail;
                }
            }
            $operationManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            if ($operationManager && count(get_object_vars($operationManager)) > 0) {
                $maildetails['cc'][] = $operationManager->email;
            }
            
            //To accound handler customer_management_user
            
            if($policyDetail->customer_management_user != '') {
                $accountHandler = DB::table('users')->select('email')->where('status', '1')->where('id',$policyDetail->customer_management_user )->first(); 
                if ($accountHandler && count(get_object_vars($accountHandler)) > 0) {
                    $maildetails['cc'][] = $accountHandler->email;
                }
            }
            
            $maildetails['cc'][] = env('RENEWAL_CREATED_EMAIL');
            

            //Renewal request creation mail send area


            $maildetails['template'] = $template;
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';
            $maildetails['cc_data'] =  array_unique(array_diff($maildetails['cc'], [$maildetails['to']]));  
            

            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
        }
    }

    /**
     * Send mail to Salesperson of the each policy  that will expire within 45 days or less
     * @param type $policyDetail
     */
    private function SalespersonMail($policyDetail, $salepersonArray) {

        $policyId = $policyDetail->renewal_policy_id;

        if (count($salepersonArray) > 0) {
            $template = 'emails.renewalnotification_reminder';
            $maildetails['subject'] = "Reminder  notice  for  the renewal of the policy of the customer " . $policyDetail->customerName . " -" . date('d/m/Y');
            $data['policyDetail'] = $policyDetail;
            $data['salesPerson'] = array_key_first($salepersonArray);
            $data['customerName'] = $policyDetail->customerName;
            $data['expiryDate'] = date('d.m.Y', strtotime($policyDetail->expirydate));
            $data['requrl'] = route('crmrequestOverview', ['requestId' => $policyDetail->requestId]);
            $data['Requestnumber'] = $policyDetail->requestnumber;
            $url = route('customeroverview', ['customerId' => $policyDetail->customerId]);
            $data['customerUrl'] = $url;
            $maildetails['to'] = "diamondoperations@dbroker.com.sa";
            $maildetails['name'] = "Operation";

            foreach ($salepersonArray as $sname => $semail) {
                $maildetails['cc'][] = $semail;
            }


            $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            if ($salesManager && count(get_object_vars($salesManager)) > 0) {
                $maildetails['cc'][] = $salesManager->email;
            }
            
            //To accound handler customer_management_user
            
            if($policyDetail->customer_management_user != '') {
                $accountHandler = DB::table('users')->select('email')->where('status', '1')->where('id',$policyDetail->customer_management_user )->first(); 
                if ($accountHandler && count(get_object_vars($accountHandler)) > 0) {
                    $maildetails['cc'][] = $accountHandler->email;
                }
            }

            //Renewal request creation mail send area

            $maildetails['template'] = $template;
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';
            $maildetails['cc_data'] = array_unique(array_diff($maildetails['cc'], [$maildetails['to']]));
            $maildetails['hosttype'] = 'renewal'; //For identify the sender email

            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
        }
    }

    /**
     * 
     * @param type $policyId
     * @return type
     */
    private function findSaleperson($policyId) {
        $salepersonArray = DB::table('policy_salesperson as sp')
                        ->join('policies as p', function ($join) use ($policyId) {
                            $join->on('p.id', '=', 'sp.policy_id');
                            $join->where('sp.policy_id', '=', $policyId);
                        })
                        ->join('users as u', 'u.id', '=', 'sp.salesperson_id')
                        ->where('sp.policy_id', $policyId)->whereNotNull('u.email')->pluck('u.email', 'u.name')->toArray();
        return $salepersonArray;
    }
}
