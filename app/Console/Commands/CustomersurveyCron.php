<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class CustomersurveyCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'customer:survey';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send customer survey link to active customer';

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



        try {
            \Log::info("Survey cron start!!!");
            //collect all active policy client details
            $customerDetails = DB::table('policies as p')
                    ->join('customers as c', 'c.id', '=', 'p.customer_id')
                    ->join('insurance_product as pd', 'pd.id', '=', 'p.product_id')
                    ->select('p.customer_id', 'c.name as customerName', 'p.policy_number as policynumber', 'pd.product_name', 'c.email as customerEmail', DB::raw(" IF(c.mobile,c.mobile,c.phone) as customerPhone"), DB::raw(" DATEDIFF(now(),p.issue_date) as daydifference"), 'p.end_date as expirydate', 'c.customer_management_user')
                    ->where('p.policy_status', 2)
                    ->groupBy('c.id')
                    ->get();

            //lost customerdetails
            $previousDate = date('Y-m-d', strtotime('-1 day'));

            $lostcustomerDetails = DB::table('crm_main_table as m')
                    ->join('insurance_product as lb', 'lb.id', '=', 'm.crm_product')
                    ->join('crm_request_sla as sl', function ($join) {
                        $join->on('sl.crm_req_id', '=', 'm.id');
                        $join->whereIn('sl.new_status', [10]);
                    })
                    ->join('customers as c', 'c.id', '=', 'm.customer_id')
                    ->select('m.customer_id', 'c.name as customerName', 'c.email as customerEmail', DB::raw(" IF(c.mobile,c.mobile,c.phone) as customerPhone"), 'lb.product_name', 'm.crm_request_id')
                    ->where('m.status', 10)
                    ->where('sl.new_status', 10)
                    ->whereRaw('date(sl.entry_time) = ?', $previousDate)
                    ->groupBy('m.customer_id')
                    ->get();

            $changeflag = false;

            $survayurl = "https://forms.office.com/r/aB89UCwLqY";
            if ($changeflag) {

                //$maildetails['to'] = 'j.mani@dbroker.com.sa';
                $maildetails['to'] = 'jineshmmani1985@gmail.com';
                $maildetails['name'] = "Jinesh";
                $maildetails['subject'] = "Customer survey";

                Mail::send('emails.customersurvay', ['survayUrl' => $survayurl], function ($m) use ($maildetails) {
                    $m->from('info@dbroker.com.sa', 'Diamond insurance broker');
                    $m->to($maildetails['to'], $maildetails['name'])->subject($maildetails['subject']);
                });
            } else {
                //   QUALITY OFFICERS EMAIL AREA
                $qualityOfficers = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_QUALITY_MANAGER%")->orderBy('id', 'desc')->first();
                $qualityemail = '';
                if ($qualityOfficers && count(get_object_vars($qualityOfficers)) > 0) {
                    $qualityemail = $qualityOfficers->email;
                }
                $surveytype = 'firstmonth';
                foreach ($customerDetails as $customer) {
                    $survayurl = "https://forms.office.com/r/aB89UCwLqY";
                    $surveytype = 'firstmonth';
                    if (trim($customer->customerEmail) == '') {
                        continue;
                    }


                    if ($customer->daydifference < 30) {
                        continue;
                    } else if ($customer->daydifference > 30 && $customer->daydifference % 90 != 0) {
                        continue;
                    }
                    if ($customer->daydifference % 90 == 0) {
                        $survayurl = "https://forms.office.com/r/JbjWh87TZi";
                        $surveytype = 'quarter';
                    }



                    $maildetails['to'] = trim($customer->customerEmail);
                    $maildetails['name'] = $customer->customerName;
                    $maildetails['subject'] = "Customer survey: " . $customer->customerName;
                    $maildetails['template'] = "emails.customersurvay";
                    $maildetails['data']['survayUrl'] = $survayurl;
                    $operationManager = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
                    $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id', 'desc')->first();
                    $cc = array();
                    if ($qualityemail != '') {
                        $cc[] = 'diamondquality@dbroker.com.sa';
                    }

                    if ($operationManager && !empty($operationManager->email)) {
                        $cc[] = $operationManager->email;
                    }
                    if ($salesManager && !empty($salesManager->email)) {
                        $cc[] = $salesManager->email;
                    }
                    $handlerId = (int) ($customer->customer_management_user ?? 0);
                    if ($handlerId > 0 && ($surveytype == 'firstmonth' || $surveytype == 'quarter')) {
                        $accounthandler = DB::table('users')->where('status', '1')->where('id', $customer->customer_management_user)->value('email');
                        if (!empty($accounthandler)) {
                            $cc[] = $accounthandler;
                        }
                    }

                    $cc = array_values(array_unique(array_filter($cc)));
                    $maildetails['cc_data'] = $cc;
                    $job = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($job);
                    //save send log
                    $senddetails = array('name' => $customer->customerName, 'email' => trim($customer->customerEmail), 'mobile' => $customer->customerPhone, 'type' => $surveytype, 'policy_number' => $customer->policynumber, 'request_number' => '', 'product' => $customer->product_name);
                    $this->saveSenddetails($senddetails);
                }
                \Log::info("Successfully send customer survey link!!!");
                $this->info('Successfully send  customer survey link!!!');
                //lost customer survey

                foreach ($lostcustomerDetails as $lostcustomer) {
                    $lostsurvayurl = "https://forms.office.com/r/7FnktQM8py";

                    if (trim($lostcustomer->customerEmail) == '') {
                        continue;
                    }

                    $maildetails['to'] = trim($lostcustomer->customerEmail);
                    $maildetails['name'] = $lostcustomer->customerName;
                    $maildetails['subject'] = "Sales survey: " . $lostcustomer->customerName;
                    $maildetails['template'] = "emails.customersurvay";
                    $maildetails['data']['survayUrl'] = $lostsurvayurl;
                    if ($qualityemail != '') {
                        $maildetails['cc_data'] = [$qualityemail];
                    }

                    $newjob = (new SendEmailJob($maildetails))
                            ->delay(Carbon::now()->addMinutes(1));

                    dispatch($newjob);

                    //Save send details

                    $senddetails = array('name' => $lostcustomer->customerName, 'email' => trim($lostcustomer->customerEmail), 'mobile' => $lostcustomer->customerPhone, 'type' => 'lost', 'policy_number' => '', 'request_number' => $lostcustomer->crm_request_id, 'product' => $lostcustomer->product_name);
                    $this->saveSenddetails($senddetails);
                }
            }

            \Log::info("Successfully send lost customer survey link!!!");
            $this->info('Successfully send lost customer survey link!!!');
            \Log::info("Survey cron end !!!!");
        } catch (\Exception $e) {
            \Log::error('Survey cron failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'exception' => $e, // lets the handler log stack trace
            ]);
            \Log::error('Survey cron error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            \Log::info("Survey cron error!!!");
        }
    }

    /**
     * 
     * @param type $senddetails
     */
    private function saveSenddetails($senddetails) {

        DB::table('customer_survey_send')->insert([
            'customer_name' => $senddetails['name'],
            'email' => $senddetails['email'],
            'mobile_number' => $senddetails['mobile'],
            'survey_type' => $senddetails['type'],
            'policy_number' => $senddetails['policy_number'],
            'request_number' => $senddetails['request_number'],
            'product_name' => $senddetails['product'],
            'send_date' => now() // more readable and uses Laravel helper
        ]);
    }
}
