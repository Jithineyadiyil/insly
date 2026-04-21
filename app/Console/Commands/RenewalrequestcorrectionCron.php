<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use Elibyy\TCPDF\Facades\TCPDF;

class RenewalrequestcorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'RenewalrequestCorrection:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Renewal request correction';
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

        try {

            $policyDetails = DB::table('crm_main_table as mt')
                            ->join('policies as p','p.id','=','mt.renewal_policy_id')
                            ->select('mt.id as reqId','p.product_id','p.policy_type', 'p.end_date as expirydate','p.gross_amount','p.no_of_members')
                            ->where('mt.type',3)
                            ->whereIn('mt.status',[0,8])
                            ->get();
            $datetime = date('Y-m-d H:i');


            $renewalRequstArray = array();

            if ($policyDetails && count($policyDetails) > 0) {
                
                foreach ($policyDetails as $key => $policyDetail) {

               

                    $renewalRequstArray = array(
                        'crm_line_of_business' =>$policyDetail->policy_type ,                       
                        'crm_product' => $policyDetail->product_id,
                        'policy_expiry_date' => $policyDetail->expirydate,
                        'updated_date' => $datetime,
                        'expect_premium'=>$policyDetail->gross_amount,
                        'no_of_objects'=>$policyDetail->no_of_members
                        
                        
                    );


                  


                    //Insert request details
                  DB::table('crm_main_table')->where('id', '=', $policyDetail->reqId)->update($renewalRequstArray);


                    
                }
            }
            
            $this->info('Renewal request correction cron run successfully!');
        } catch (Exception $e) {
            
        }
    }



}
