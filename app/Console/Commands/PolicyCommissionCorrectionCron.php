<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PolicyCommissionCorrectionCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Commission:policycommissioncorrection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Policy commisssion correction';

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

        $policyId = 3666;
        $InstallmentDetails = DB::table('policy_intallment as pi')
                        ->join('policies as p', 'p.id', '=', 'pi.policy_id')
                        ->select('pi.id as mainId', 'policy_number', 'p.customer_id', 'pi.end_date', 'pi.due_date', 'p.start_date', 'pi.amount', 'pi.vat_amount', 'p.id as policyId', 'p.sales_person_id', 'p.sales_person_id', 'p.sales_commission', 'p.commision')->whereIn('pi.installment_type', [1, 2])->where('p.id', $policyId)->first();

        $this->saveCommissionData($policyId, $InstallmentDetails->commision);

        $this->info('Installment commission details was updated!');
    }

    private function saveCommissionData($policyId, $diamondCommission) {
        //calcualte company commission
        DB::table('policy_commission as pc')
                ->join('policy_intallment as pi', function ($join) use ($policyId) {
                    $join->on('pc.installment_id', '=', 'pi.id');
                    $join->where('pi.policy_id', $policyId);
                })
                ->whereIn('pi.installment_type', [1, 2])->delete();

        $salepersonDetails = DB::table('policy_salesperson as ps')->join('policies as p', 'p.id', '=', 'ps.policy_id')->select('ps.salesperson_id','ps.commission_type','ps.commission')->where('ps.policy_id', $policyId)->get();

        $percentage = floatval($diamondCommission);
        $datetime = date('Y-m-d H:i:s');

        $insertArray = array();
//collect all installment 
        $installmentDetails = DB::table('policy_intallment')->where('policy_id', $policyId)->whereIn('installment_type', [1, 2])->select('id', 'amount')->get();

        if (count($installmentDetails) > 0) {

            $icount = 0;
            foreach ($installmentDetails as $installment) {

                $diamondcommissionAmount = floatval(($installment->amount * $percentage) / 100);
                $insertArray[] = array("policy_id" => $policyId,
                    "distributor_type" => 'diamond',
                    "commission_type" => '0',
                    "percentage" => $percentage,
                    "amount" => $diamondcommissionAmount,
                    "added_date" => $datetime,
                    "sales_person_id" => env('DIAMOND_USER_ID'),
                    "installment_id" => $installment->id
                );
                //add sales person commission


                if (count($salepersonDetails) > 0) {


                    foreach ($salepersonDetails as $key => $psaleperson) {
                        $salespersonCommissionamount = floatval(($diamondcommissionAmount * $psaleperson->commission) / 100);
                        if ($psaleperson->commission_type == 0) {
                            $insertArray[] = array("policy_id" => $policyId,
                                "distributor_type" => 'sales person',
                                "commission_type" => '0',
                                "percentage" => floatval($psaleperson->commission),
                                "amount" => $salespersonCommissionamount,
                                "added_date" => $datetime,
                                "sales_person_id" => $psaleperson->salesperson_id,
                                "installment_id" => $installment->id
                            );
                        } else if ($icount == 0 && $psaleperson->commission_type == 1) {
                            $insertArray[] = array("policy_id" => $policyId,
                                "distributor_type" => 'sales person',
                                "commission_type" => '1',
                                "percentage" => 0,
                                "amount" => floatval($psaleperson->commission),
                                "added_date" => $datetime,
                                "sales_person_id" => $psaleperson->salesperson_id,
                                "installment_id" => $installment->id
                            );
                        }
                    }
                    $icount + 1;
                }
            }
        }


        if (count($insertArray) > 0) {
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
        }
    }
}
