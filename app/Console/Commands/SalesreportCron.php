<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;

class SalesreportCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'salesreport:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sales report to sales person, sales manager and board members to review the performance';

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

        $now = Carbon::now();
        $now->setWeekStartsAt(0);
        $now->setWeekEndsAt(6);
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        //$monthEndDate = $now->endOfMonth()->format('Y-m-d');
        $weekdaynum = date('w');
        try {

            if ($weekdaynum != 5 && $weekdaynum != 6) {
                $this->sendWeeklyReport();
                \Log::info("Daily Sales report was send successfully!");
                $this->info('Daily Sales report was send successfully!');
            }

            if ($weekEndDate == date('Y-m-d')) {
                $this->sendMonthlyReport();

                \Log::info("Weekly Sales report was send successfully!");
                $this->info('Weekly Sales report was send successfully!');
            }
            \Log::info("Sales report cron successfully run!");
            $this->info('Sales report cron successfully run!');
        } catch (Exception $e) {
            $this->info('Monthly Sales report cron failed!');
        }
    }

    /**
     * Report send to sales person and sales manager
     */
    private function sendWeeklyReport() {

        $activeSalesperson = $this->getAllActiveSalesperson();
//        $now = Carbon::now();
//        $now->setWeekStartsAt(0);
//        $now->setWeekEndsAt(6);

        $newDate_start = date_create(date("Y-m-d") . " 00:01:00");
        $newDate_end = date_create(date("Y-m-d") . "23:59:00");

        $weekStartDate = date_format($newDate_start, 'Y-m-d H:i');
        $weekEndDate = date_format($newDate_end, 'Y-m-d H:i');

//        $weekStartDate = $now->startOfWeek()->format('Y-m-d H:i');
//        $weekEndDate = $now->endOfWeek()->format('Y-m-d H:i');
        
        $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();

        foreach ($activeSalesperson as $saleperson) {
            $salesPersonDetails = array();
            //collect lead and quotation details
            if (!in_array('ROLE_SALES_MANAGER', json_decode($saleperson->roles, true))) {
                $salesPersonDetails['totalLeads'] = DB::table('customers')->where('sales_person', $saleperson->id)->whereBetween('created_at', [$weekStartDate, $weekEndDate])->count();
                $salesPersonDetails['totalBOR'] = DB::table('crm_main_table as crm')->join('crm_request_saleperson as crs','crs.crm_id','=','crm.id')->where('crs.salesperson_id', $saleperson->id)->whereBetween('crm.created_date', [$weekStartDate, $weekEndDate])->count();
                $salesPersonDetails['totalIssuedPolicy'] = DB::table('policies as p')->join('policy_salesperson as ps','p.id','=','ps.policy_id')->where('ps.salesperson_id', $saleperson->id)->where('policy_status', 2)->whereBetween('issue_date', [$weekStartDate, $weekEndDate])->count();
                $salesPersonDetails['expectedPremium'] = DB::table('crm_main_table as crm')->join('crm_request_saleperson as crs','crs.crm_id','=','crm.id')->where('crs.salesperson_id', $saleperson->id)->whereBetween('crm.created_date', [$weekStartDate, $weekEndDate])->sum('expect_premium');
                $salesPersonDetails['grossPremium'] = DB::table('policies as p')->join('policy_salesperson as ps','p.id','=','ps.policy_id')->where('ps.salesperson_id', $saleperson->id)->where('policy_status', 2)->whereBetween('issue_date', [$weekStartDate, $weekEndDate])->sum('gross_amount');
                $salesPersonDetails['name'] = $saleperson->name;
                $salesPersonDetails['weekdates'] = date('d.m.Y', strtotime($weekStartDate));

                $user_data['subject'] = 'Daily sales report ' . date('d.m.Y');
                $user_data['to_data'] = $saleperson->email;
                $user_data['to_name'] = $saleperson->name;
                $user_data['cc_data'] = [$salesManager->email];
                Mail::send('emails.salesweeklyreport', ['salepersonDetails' => $salesPersonDetails], function ($m) use ($user_data) {
                    $m->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                    $m->to($user_data['to_data'], $user_data['to_name'])->subject($user_data['subject']);
                    if ($user_data['cc_data'] != '') {
                        $m->cc($user_data['cc_data']);
                    }
                });
            }
        }
    }

    /**
     * Report send to sales manager and board members
     */
    private function sendMonthlyReport() {
        $activeSalesperson = $this->getAllActiveSalesperson();
        $now = Carbon::now();
        $now->setWeekStartsAt(0);
        $now->setWeekEndsAt(6);

        $monthStartDate = $now->startOfWeek()->format('Y-m-d H:i');
        $monthEndDate = $now->endOfWeek()->format('Y-m-d H:i');
//        $monthStartDate = $now->startOfMonth()->format('Y-m-d H:i');
//        $monthEndDate = $now->endOfMonth()->format('Y-m-d H:i');
        $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
        $salesPersonDetails = array();
        foreach ($activeSalesperson as $saleperson) {

            //collect lead and quotation details
            if (!in_array('ROLE_SALES_MANAGER', json_decode($saleperson->roles, true))) {
                $salesPersonDetails[$saleperson->id]['totalLeads'] = DB::table('customers')->where('sales_person', $saleperson->id)->whereBetween('created_at', [$monthStartDate, $monthEndDate])->count();
                $salesPersonDetails[$saleperson->id]['totalBOR'] = DB::table('crm_main_table as crm')->join('crm_request_saleperson as crs','crs.crm_id','=','crm.id')->where('crs.salesperson_id', $saleperson->id)->whereBetween('crm.created_date', [$monthStartDate, $monthEndDate])->count();
                $salesPersonDetails[$saleperson->id]['totalIssuedPolicy'] =  DB::table('policies as p')->join('policy_salesperson as ps','p.id','=','ps.policy_id')->where('ps.salesperson_id', $saleperson->id)->where('policy_status', 2)->whereBetween('issue_date', [$monthStartDate, $monthEndDate])->count();
                $salesPersonDetails[$saleperson->id]['expectedPremium'] = DB::table('crm_main_table as crm')->join('crm_request_saleperson as crs','crs.crm_id','=','crm.id')->where('crs.salesperson_id', $saleperson->id)->whereBetween('crm.created_date', [$monthStartDate, $monthEndDate])->sum('expect_premium');
                $salesPersonDetails[$saleperson->id]['grossPremium'] =  DB::table('policies as p')->join('policy_salesperson as ps','p.id','=','ps.policy_id')->where('ps.salesperson_id', $saleperson->id)->where('policy_status', 2)->whereBetween('issue_date', [$monthStartDate, $monthEndDate])->sum('gross_amount');
                $salesPersonDetails[$saleperson->id]['name'] = $saleperson->name;
                $salesPersonDetails[$saleperson->id]['weekdates'] = date('d.m.Y', strtotime($monthStartDate)) . " - " . date('d.m.Y', strtotime($monthEndDate));
            }
        }
        if (count($salesPersonDetails) > 0) {
          

            
            $maildetails['to'] = $salesManager->email;
            $maildetails['name'] = $salesManager->name;
            
            $data['salepersonDetails'] = $salesPersonDetails;
            $data['startDate'] = date('d.m.Y', strtotime($monthStartDate));
            $data['endDate'] = date('d.m.Y', strtotime($monthEndDate));
            $data['salesManager'] = $salesManager->name;
            //$data['salesManager'] = $salesManager->name;
             
            
            $maildetails['template'] = 'emails.salesMonthlyreport';
            $maildetails['data'] = $data;            
            $maildetails['cc_data'] = ['b.alshaya@dbroker.com.sa'];           
            $maildetails['subject'] =  "Weekly sales report ". date('d.m.Y', strtotime($monthStartDate)) . " - " . date('d.m.Y', strtotime($monthEndDate));
            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
            

        }
    }

    private function getAllActiveSalesperson() {

        $salesperson = DB::table('users')->select('email', 'name', 'id', 'roles')->where('user_type','=','user')->where('roles', 'like', "%ROLE_SALES%")->whereNotIn('id', [4,11,85])->where('status', '1')->orderBy('id', 'desc')->get();

        return $salesperson;
    }

}
