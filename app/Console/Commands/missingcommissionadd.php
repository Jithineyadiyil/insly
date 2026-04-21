<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class missingcommissionadd extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Commission:addmissingcommission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add commission for endorsements with an amount of zero, but only if the entry is missing';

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

        $endorsementDetails = DB::table('policy_endorsement as ed')
                        ->join('policy_intallment as it', function ($join) {
                            $join->on('it.endorsement_id', '=', 'ed.id');
                        })
                        ->leftJoin('policy_commission as pc', 'pc.installment_id', "=", "it.id")
                        ->select('ed.id as endorsementId', 'ed.policy_id', 'it.id', 'ed.amount', 'ed.created_at', 'ed.added_by')->whereNull('pc.id')->groupBy('ed.id')->get();
        foreach ($endorsementDetails as $endorsementdetail) {
            try {
                \Log::info('Add commission detail of Endorsement id:' . $endorsementdetail->endorsementId);

                $this->calculateEndorsementCommission($endorsementdetail->policy_id, $endorsementdetail->id, $endorsementdetail->amount, $endorsementdetail->added_by, $endorsementdetail->created_at);
                \Log::info('Added commission for the  Endorsement id:' . $endorsementdetail->endorsementId);
            } catch (\Exception $e) {
                \Log::info('Error detail of Endorsement id:' . $endorsementdetail->endorsementId . $e->getMessage());
            }
        }
    }

    private function calculateEndorsementCommission($policyId, $installmentId, $amount, $createdby, $createdtime) {

        $policyCommissionDetails = DB::table('policy_commission')->select('*')->where('policy_id', '=', $policyId)->groupBy('sales_person_id')->orderBy('distributor_type', 'ASC')->get();
        $insertArray = [];

        $diamondCommission = 0;
        $actualAmount = abs($amount);
        if (count($policyCommissionDetails) > 0) {

            foreach ($policyCommissionDetails as $commissionDetails) {
                if ($commissionDetails->commission_type == 0) {
                    $percentage = floatval($commissionDetails->percentage);
                    $commissionAmount = 0;
                    if ($actualAmount > 0) {
                        $commissionAmount = ($commissionDetails->distributor_type == 'diamond') ? floatval(($amount * $percentage) / 100) : floatval(($diamondCommission * $percentage) / 100);
                    }

                    if ($commissionDetails->distributor_type == 'diamond') {
                        $diamondCommission = $commissionAmount;
                    }

                    $insertArray[] = array("policy_id" => $policyId,
                        "distributor_type" => $commissionDetails->distributor_type,
                        "commission_type" => $commissionDetails->commission_type,
                        "percentage" => $percentage,
                        "amount" => $commissionAmount,
                        "added_date" => $createdtime,
                        "sales_person_id" => $commissionDetails->sales_person_id,
                        "installment_id" => $installmentId
                    );
                }
            }

            if (count($insertArray) > 0) {
                DB::table('policy_commission')->insert($insertArray);
                $logArray[] = array("policy_id" => $policyId,
                    "kind" => 'New commission for endorsement is added',
                    "edited_by" => $createdby,
                    "oldvalue" => '',
                    "edited_at" => $createdtime);

                DB::table('policy_log')->insert($logArray);
            }
        }
    }
}
