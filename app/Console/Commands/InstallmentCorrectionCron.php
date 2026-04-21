<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InstallmentCorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'installment:correction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Installment due date correction';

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

            $policyId = 2741;

            //$this->saveCommissionData($policyId,$InstallmentDetails->sales_person_id,$InstallmentDetails->commision,$InstallmentDetails->sales_commission);
            $this->recalculateCommission($policyId);
            DB::commit();
            $this->info('Installment commission details was recalculated!');
        } catch (Exception $e) {


            DB::rollBack();
        }
    }

    private function saveCommissionData($policyId, $salesperson, $diamondCommission, $salescommission) {
        //calcualte company commission

        $percentage = floatval($diamondCommission);
        $datetime = date('Y-m-d H:i:s');

        $insertArray = array();
//collect all installment 
        $installmentDetails = DB::table('policy_intallment')->where('policy_id', $policyId)->where('installment_type', 1)->select('id', 'amount')->get();

        if (count($installmentDetails) > 0) {

            $icount = 0;
            foreach ($installmentDetails as $installment) {

                $diamondcommissionAmount = floatval(($installment->amount * $percentage) / 100);
                $salespersonCommissionamount = floatval(($diamondcommissionAmount * $salescommission) / 100);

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
                if ($salesperson != '') {


                    $insertArray[] = array("policy_id" => $policyId,
                        "distributor_type" => 'sales person',
                        "commission_type" => '0',
                        "percentage" => floatval($salescommission),
                        "amount" => $salespersonCommissionamount,
                        "added_date" => $datetime,
                        "sales_person_id" => $salesperson,
                        "installment_id" => $installment->id
                    );
                }
            }
        }


        if (count($insertArray) > 0) {
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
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
                        ->select('pi.*')->where('pi.policy_id', $policyId)->get();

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
