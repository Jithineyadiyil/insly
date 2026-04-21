<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ExpectedpremiumupdateCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expectedpremium:correction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expected premium of the crm request correction';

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

        DB::beginTransaction();
        try {

           

           
            $this->recalculateExpectedpremium();
            DB::commit();
            $this->info('Expected premium of the request has been recalculated!');
        } catch (Exception $e) {


            DB::rollBack();
        }
    }



    /**
     * To recalculate commission amount
     * @param type $request
     */
    private function recalculateExpectedpremium() {
       
        $crmDetails = DB::table('crm_main_table')
                        ->select('id')->whereIn('status', [4,11,12])->get();

        if (count($crmDetails) > 0) {


            foreach ($crmDetails as $detail) {
    
              $lowestPremiumAmount = DB::table('quote as q')->select('q.quote_amount as minPremium')->where('crm_id', $detail->id)->whereRaw("quote_number= (select max(quote_number) from quote where company_id=q.company_id and crm_id=q.crm_id)") ->groupBy('q.company_id')->orderBy('q.quote_amount','asc')->first();
                  
              if($lowestPremiumAmount && count(get_object_vars($lowestPremiumAmount)) > 0){
                 file_put_contents(storage_path() . "/app/expectedpremium.txt", "#id:" .$detail->id . " amount:".$lowestPremiumAmount->minPremium ."\n/n", FILE_APPEND);
               DB::table('crm_main_table')->where('id', $detail->id)->update(array('expect_premium' => $lowestPremiumAmount->minPremium)); 
              }
              
              
                
            }
        }



    }

}
