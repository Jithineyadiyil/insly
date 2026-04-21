<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class EndCommissionCorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Commission:CorrectendorsementCommission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Endorsement Commission correction of installments';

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

        //find all the commission details between the date without installment id
            DB::beginTransaction();
        try {
            $datetime = date('Y-m-d h:i:s');
            $insertArray = array();
            $policyDetails = DB::table('policies as p')
                            ->select('p.id')
                            ->where('p.policy_status', 2)
                            ->whereBetween('p.issue_date', ['2020-03-01', '2021-03-15'])->orderBy('p.id')->get();

            foreach ($policyDetails as $policy) {
                $this->recalculateCommission($policy->id);
            }
             DB::commit(); 

            $this->info('Endorsement commission details was update!');
        } catch (Exception $e) {
            \Log::info("Endorsement commission updates cron failed!");
            $this->info('Endorsement commission updates cron failed!');
            DB::rollBack(); 
        }
    }

    /**
     * To recalculate commission amount
     * @param type $request
     */
    private function recalculateCommission($policyId) {
        $policyObj = policy::find($policyId);
        $datetime = date('Y-m-d H:i:s');
        $percentage = floatval($policyObj->commision);
        $InstallmentDetails = DB::table('policy_intallment as pi')
                        ->select('pi.*')->where('pi.installment_type', 2)->where('pi.policy_id', $policyId)->get();

        $insertArray = array();
        $salespersonData = DB::table('policy_salesperson as pc')
                        ->select('pc.*')->where('pc.policy_id', $policyId)->where('pc.commission_type', '=', 0)->get();

        if (count($InstallmentDetails) > 0) {


            foreach ($InstallmentDetails as $installment) {

                $diamondcommissionAmount = floatval(($installment->amount * $percentage) / 100);

                $insertArray[] = array("policy_id" => $policyId,
                    "distributor_type" => 'diamond',
                    "commission_type" => '0',
                    "percentage" => $percentage,
                    "amount" => $diamondcommissionAmount,
                    "added_date" => $datetime,
                    "sales_person_id" => 3,
                    "installment_id" => $installment->id
                );

                //add sales person commission
                if (count($salespersonData) > 0) {

                    foreach ($salespersonData as $salepersondetails) {

                        $salespersonCommissionamount = floatval(($diamondcommissionAmount * $salepersondetails->commission) / 100);
                        $insertArray[] = array("policy_id" => $policyId,
                            "distributor_type" => 'sales person',
                            "commission_type" => '0',
                            "percentage" => floatval($salepersondetails->commission),
                            "amount" => $salespersonCommissionamount,
                            "added_date" => $datetime,
                            "sales_person_id" => $salepersondetails->salesperson_id,
                            "installment_id" => $installment->id
                        );
                    }
                }
            }
        }


        if (count($insertArray) > 0) {
            //remove all commission details
            DB::table('policy_commission')->where('policy_id', '=', $policyId)->delete();
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
            $logArray[] = array("policy_id" => $policyId,
                "kind" => 'Installment connission was recalculated ' . $percentage,
                "edited_by" => Auth::user()->id,
                "oldvalue" => $policyObj->commision,
                "edited_at" => $datetime);

            DB::table('policy_log')->insert($logArray);
        }
    }

}
