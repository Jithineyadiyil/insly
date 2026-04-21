<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use App\Http\Classes\Balancesheet;

class Salepersonmigration extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Salepersonmigration:request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move the saleperson details of the request and policies to new table';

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

            ini_set('max_execution_time', 0);
            $this->migrateRequestSaleperson();
            $this->migratePolicySaleperson();
            //$this->expiredpolicySaleperson();

            DB::commit();
            $this->info('Saleperson migration completed !');
        } catch (Exception $e) {

            file_put_contents(storage_path() . "/app/saleperson.txt", "#Install:" . var_dump($e) . "\n/n", FILE_APPEND);
            DB::rollBack();
        }
//delete old one
    }

    /**
     * 
     * @param type $details
     * @return type
     */
    private function migrateRequestSaleperson() {
        $requestDetails = DB::table('crm_main_table')->where('policy_sales_person', '!=', '')->orWhereNotNull('policy_sales_person')->get();
        $insertArray = [];
        $datetime = date('Y-m-d H:i');
        foreach ($requestDetails as $key => $request) {
            $insertArray[$key]['crm_id'] = $request->id;
            $insertArray[$key]['salesperson_id'] = $request->policy_sales_person;
            $insertArray[$key]['created_date'] = $datetime;
        }
        if (count($insertArray) > 0) {
            DB::table('crm_request_saleperson')->insert($insertArray);
        }
    }

    private function migratePolicySaleperson() {

        $policyDetails = DB::table('policies')->WhereNotNull('sales_person_id')->get();
        $insertArray = [];
        $datetime = date('Y-m-d H:i');
        foreach ($policyDetails as $key => $request) {
            $insertArray[$key]['policy_id'] = $request->id;
            $insertArray[$key]['salesperson_id'] = $request->sales_person_id;
            $insertArray[$key]['commission_type'] = 0;
            $insertArray[$key]['commission'] = $request->sales_commission;
            $insertArray[$key]['approved_status'] = $request->sales_person_flag;
            $insertArray[$key]['created_date'] = $datetime;
        }
        if (count($insertArray) > 0) {
            DB::table('policy_salesperson')->insert($insertArray);
        }
    }

    private function expiredpolicySaleperson() {

        $policyDetails = DB::table('policies as p')
                ->join('policy_commission as c', function ($join) {
                    $join->on('c.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [4, 5]);
                })
                ->leftJoin('policy_salesperson as sp', 'sp.policy_id', '=', 'p.id')
                ->select('p.id', 'c.sales_person_id', 'c.sales_person_id', 'c.percentage as sales_commission')
                ->whereIn('p.policy_status', [4, 5])
                ->where("c.distributor_type", "=", "sales person")
                ->where("c.sales_person_id", "!=", "")
                ->whereNull('sp.id')
                ->groupBy('p.id', 'c.sales_person_id')
                ->get();

        $insertArray = [];
        $datetime = date('Y-m-d H:i');
        foreach ($policyDetails as $key => $request) {
            $insertArray[$key]['policy_id'] = $request->id;
            $insertArray[$key]['salesperson_id'] = $request->sales_person_id;
            $insertArray[$key]['commission_type'] = 0;
            $insertArray[$key]['commission'] = $request->sales_commission;
            $insertArray[$key]['approved_status'] = 2;
            $insertArray[$key]['updated_date'] = $datetime;
            $insertArray[$key]['created_date'] = $datetime;
        }

        if (count($insertArray) > 0) {
            DB::table('policy_salesperson')->insert($insertArray);
        }
    }
}
