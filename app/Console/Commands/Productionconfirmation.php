<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;

class Productionconfirmation extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Confirmation:production';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notificatin about to confirm each month production details';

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
            $currentDate = date("Y-m-d");
            $previousstartMonth = date('Y-m-d', strtotime($currentDate . " -1 month"));
            $month = intval(date('m', strtotime($previousstartMonth)));
            $year = date('Y', strtotime($previousstartMonth));

            $this->technicalconfirm($month, $year, $previousstartMonth);
            $this->operationconfirm($month, $year, $previousstartMonth);

            $this->info('Production confirmation notification was send !!!!');
        } catch (Exception $e) {
            var_dump($e);
        }
//delete old one
    }

    private function technicalconfirm($month, $year, $previousstartMonth) {

        $enterCount = DB::table('production_policy_confirm')->where('confirmation_month', $month)->where('confirmation_year', $year)->count();
        if ($enterCount == 0 && intval(date('d')) > 5) {
           // $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
             $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_LEAD%")->orderBy('id')->first();
            $templatename = 'emails.productionconfirmation';
            $maidetails['to'] = $technicalManager->email;
            $maidetails['name'] = $technicalManager->name;
            $maidetails['subject'] = "Notification - Technical production confirmation - ". date('F-Y',strtotime($previousstartMonth));
      
            $insideContent = "Technical production details of the month " . date('F-Y',strtotime($previousstartMonth))." is not confirmed until now. Please verify";

            $data = array('content' => $insideContent);


            sendDibEmail($maidetails, $data, $templatename);
        }
    }

    private function operationconfirm($month, $year, $previousstartMonth) {
        $enterCount = DB::table('production_endorsement_confirm')->where('confirmation_month', $month)->where('confirmation_year', $year)->count();
        if ($enterCount == 0 && intval(date('d')) > 5) {
            $operationManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id','desc')->first();
            $templatename = 'emails.productionconfirmation';
            $maidetails['to'] = $operationManager->email;
            $maidetails['name'] = $operationManager->name;
            $maidetails['subject'] = "Notification - Operation production confirmation - ". date('F-Y',strtotime($previousstartMonth));
        
            $insideContent ="Operation production details of the month " . date('F-Y',strtotime($previousstartMonth))." is not confirmed until now. Please verify";

            $data = array('content' => $insideContent);


            sendDibEmail($maidetails, $data, $templatename);
        }
    }

}
