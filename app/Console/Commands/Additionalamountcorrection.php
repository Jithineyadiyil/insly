<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use App\Http\Classes\Balancesheet;

class Additionalamountcorrection extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'additionalamount:correction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the additional amount in installment';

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
        //DB::beginTransaction();

        try {
DB::beginTransaction();
            ini_set('max_execution_time', 0);
            $this->updateAdditionalAmount();
              DB::commit();
            $this->info('Additional amount details correction  was completed !');
        } catch (Exception $e) {
            var_dump($e);
            file_put_contents(storage_path() . "/app/installmentnum.txt", "#Install:" . var_dump($e) . "\n/n", FILE_APPEND);
            DB::rollBack();
        }
//delete old one
    }

    /**
     * 
     * @param type $details
     * @return type
     */
    private function updateAdditionalAmount() {



        $updatingEndorsements = DB::table('policy_intallment as im')
                        ->join('policies as p', 'p.id', '=', 'im.policy_id')
                        ->join('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select('pe.id as endId', 'im.id as instaId', 'pe.amount', 'pe.vat_amount', 'pe.additional_amount', 'pe.endorsement_type', 'p.policy_account_number')
                        ->whereRaw('im.additional_amount !=pe.additional_amount')
                        ->whereRaw(' (pe.endorsement_status = 2 or pe.endorsement_status is null)')
                        ->orderBy('im.id', 'asc')->get();

        foreach ($updatingEndorsements as $endorsementDetails) {

            $accountNumber = $endorsementDetails->policy_account_number;
            
                     DB::table('policy_intallment')->where('id',  $endorsementDetails->instaId)->update(array('amount' => $endorsementDetails->amount, 'additional_amount' =>$endorsementDetails->additional_amount   , 'vat_amount' =>$endorsementDetails->vat_amount));
$selectq = DB::table('policy_intallment')->where('id',  $endorsementDetails->instaId)->get();
echo "<prE>";
print_r($selectq);
       
            switch ($endorsementDetails->endorsement_type) {
                case 1:case 9:
                    //debit
                    $totalAmount = $endorsementDetails->amount + $endorsementDetails->additional_amount;
                    if ($totalAmount < 0) {
                        $amount = (-1 * $endorsementDetails->amount) + $endorsementDetails->additional_amount;
                        $vatAmount = -1 * $endorsementDetails->vat_amount;
                    } else {
                        $amount = $endorsementDetails->amount + $endorsementDetails->additional_amount;
                        $vatAmount = $endorsementDetails->vat_amount;
                    }
                    $updateinsArray = array();
                    $updateArray = array(
                        'debit_amount' => floatval($amount),
                        'debit_vat_amount' => floatval($vatAmount),
                    );
                    $updateinsArray['amount'] = $endorsementDetails->amount;
                    $updateinsArray['additional_amount'] = $endorsementDetails->additional_amount;
                    $updateinsArray['vat_amount'] = $endorsementDetails->vat_amount;

                    DB::table('customer_balance_sheet')->where('endorsement_id', $endorsementDetails->endId)->update($updateArray);

                    break;
                case 3:case 4:
                    //credit
                    $updateinsArray = array();
                    $totalAmount = $endorsementDetails->amount + $endorsementDetails->additional_amount + $endorsementDetails->vat_amount;
                    $updateArray = array();
                    if ($totalAmount < 0) {
                        $amount = (-1 * $endorsementDetails->amount) + $endorsementDetails->additional_amount;
                        $vatAmount = -1 * $endorsementDetails->vat_amount;
                        $updateArray['credit_amount'] = floatval($amount);
                        $updateArray['credit_vat_amount'] = floatval($vatAmount);
                    } else {
                        $amount = $endorsementDetails->amount + $endorsementDetails->additional_amount;
                        $vatAmount = $endorsementDetails->vat_amount;
                        $updateArray['debit_amount'] = floatval($amount);
                        $updateArray['debit_vat_amount'] = floatval($vatAmount);
                    }



                    DB::table('customer_balance_sheet')->where('endorsement_id', $endorsementDetails->endId)->update($updateArray);

                    break;
            }
  
            if ($accountNumber > 0) {
                $this->updateallBalanceentry($accountNumber);
            }
        }
    }

    public function updateallBalanceentry($accountnumber) {
        $query = "UPDATE customer_balance_sheet o
INNER JOIN (
    SELECT 
        o1.id, 
        @balance := @balance + IFNULL(o1.debit_amount, 0)+IFNULL(o1.debit_vat_amount, 0) -IFNULL(o1.credit_amount, 0)-IFNULL(o1.credit_vat_amount, 0)   AS balance
    FROM (
        SELECT id, credit_amount, credit_vat_amount,debit_amount,debit_vat_amount 
        FROM customer_balance_sheet
        WHERE account_number = " . $accountnumber . "
        ORDER BY  due_date ASC, id desc
    ) o1
    CROSS JOIN (SELECT @Balance := 0) AS v
) s ON o.id = s.id 
SET o.balance = s.balance";

        DB::statement($query);
    }

}
