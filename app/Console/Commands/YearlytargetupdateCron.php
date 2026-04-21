<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class YearlytargetupdateCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Target:yearlytarget';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Active salesperson's yearly target insertion";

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

        $activeuserDetails = DB::table("users")->where('department', '=', 'sales')->where('status', '1')->whereNotIn('id', [4])->orderBy('name')->select('id')->get();

        /*         * ************************************************************************ Company traget insertion ************************************************************************* */
        $salestargetArray = $this->createSalestargetArray();
        $sql = "INSERT INTO  dpib_sales_target (amount, commission, month, year, sales_type) VALUES " . implode(',', $salestargetArray);

        DB::statement($sql);

        /*         * ************************************************************************ Company target insertion ************************************************************************* */
        $insertarray = [];
        $leadtargetarray = [];

        foreach ($activeuserDetails as $activeuser) {
            //array_push($insertarray, $this->createTargetarray($activeuser->id));
            $insertarray = array_merge($insertarray, $this->createTargetarray($activeuser->id));
            $leadtargetarray = array_merge($leadtargetarray, $this->createLeadTarget($activeuser->id));
        }

        if (count($activeuserDetails) > 0) {
            $sql = "INSERT INTO  dib_salesperson_targets (premium_target, commission_target, bor_target, target_year, target_month,created_by,modified_by,created_date,modified_date,user_id,lob_type) VALUES " . implode(',', $insertarray);

            DB::statement($sql);

            $query = "INSERT INTO  lead_category_count_setting (saleperson_id, call_count,visit_count, month, year) VALUES " . implode(',', $leadtargetarray);

            DB::statement($query);
        }

        $this->info('Yeraly target insertion  cron run successfully!');

//delete old one
    }

    private function createTargetarray($userId) {

        $datetime = date('Y-m-d H:i');
        $salespersonTargetArray = [];
        for ($j = 1; $j <= 3; $j++) {
            for ($i = 1; $i <= 12; $i++) {


                $salespersonTargetArray[] = sprintf(
                        "(%f, %f, %d, %d, %d,%d,%d,%s,%s,%d,%d)",
                        "83333.33",
                        "25000.000",
                        4,
                        date('Y'),
                        $i,
                        1,
                        1,
                        $datetime,
                        $datetime,
                        $userId,
                        $j
                );
            }
        }
        return $salespersonTargetArray;
    }

    private function createLeadTarget($userId) {
        $leadtargetarray = [];
        for ($i = 1; $i <= 12; $i++) {
            $leadtargetarray[] = sprintf(
                    "(%d, %d, %d, %d, %d)",
                    $userId,
                    110,
                    110,
                    $i,
                    date("Y")
            );
        }
        return $leadtargetarray;
    }

    private function createSalestargetArray() {


        $salespersonTargetArray = [];
        for ($j = 1; $j <= 3; $j++) {
            for ($i = 1; $i <= 12; $i++) {
                if ($j == 1) {
                    $amount = "1203732.8562";
                    $commission = "180559.9284";
                } else if ($j == 2) {
                    $amount = "23171021.1341";
                    $commission = "1621971.4790";
                } else {
                    $amount = "3073929.2770";
                    $commission = "368871.5132";
                }
                $salespersonTargetArray[] = sprintf(
                        "(%f, %f, %d, %d, %d)",
                        $amount,
                        $commission,
                        $i,
                        date("Y"),
                        $j
                );
            }
        }
        return $salespersonTargetArray;
    }
}
