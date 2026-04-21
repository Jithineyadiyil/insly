<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Excel;
use File;
use App\Http\Classes\RequestFiltter;

class InsurerupdateCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Request:preferedInsurer';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create prefered insurer list of existing request';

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
        $preferdCompaniesDetails = DB::table('crm_main_table as r')->join('quote as q', 'q.crm_id', '=', 'r.id')->select('q.crm_id','q.company_id')->groupBy('q.crm_id','q.company_id')->orderBy('r.id')->get();
        $insertInsurer = [];
        $insurerDetails = [];
        foreach($preferdCompaniesDetails as $companies) {
            
            if(isset($insurerDetails[$companies->crm_id]) && isset($insurerDetails[$companies->crm_id][$companies->company_id])) {
               
            } else {
              $insurerDetails[$companies->crm_id][$companies->company_id]=$companies->company_id;
              $insertInsurer[] = array('crm_id' => $companies->crm_id, 'insurer_id' => $companies->company_id);  
            }
        }
       
        if(count($insertInsurer)>0){
         DB::table('crm_prefered_company')->insert($insertInsurer); 
         
        }
    }


}
