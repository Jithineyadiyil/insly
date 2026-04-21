<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferComplainttoclaims extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Transfer:complaints';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer some complaints to claim';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
         try {

           //fetch complaints from the database
             $complaintDetails = DB::table('policy_complaints')->select('*')->where('client_id', "=",1877)->where("policy_id","=",2715)->where("request_status","=",1)->get();
             
             foreach($complaintDetails as $complaint) {
                 $claimArray = array("customer_id"=>1877,
                     'policy_id'=>2715,'status'=>1,
                     'incident_date'=>date('Y-m-d',strtotime($complaint->requested_date)),
                     'submitted_broker_date'=>date('Y-m-d',strtotime($complaint->created_at)),
                     'claim_handler' =>$complaint->handle_user,
                     'created_date' =>date('Y-m-d',strtotime($complaint->created_at)),
                     'updated_date' =>date('Y-m-d',strtotime($complaint->updated_at)),
                     'created_by' =>date('Y-m-d',strtotime($complaint->created_by)),
                     'insurer_contact_name' => $complaint->remarks
                     );
         
                 DB::table('policy_claims')->insert($claimArray);
                 
             }
             
            
            $this->info('Transfer complaint to claim process has completed !');
        } catch (Exception $e) {
            var_dump($e);
        }
    }
}
