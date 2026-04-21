<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use App\Http\Classes\Balancesheet;

class Customerbalancecorrection extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'customerbalancesheet:correction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Customer balance sheet correction';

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
            $this->correctInstallmentBalancesheet();
            //$this->correctEndorsementBalancesheet();
            // $this->updateBalance();
            DB::commit();
            $this->info('Installment and Endorsement balance sheet entry correction  was completed !');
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
    private function correctEndorsementBalancesheet() {



        $installmentDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', 'p.id', '=', 'im.policy_id')
                        ->join('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select('pe.id as endorsementId', 'im.amount', 'im.vat_amount', 'im.additional_amount', 'pe.issue_date', 'p.policy_account_number', 'im.start_date', 'im.due_date', 'p.customer_id', 'im.policy_id', 'p.insurer_id', 'pe.added_by', 'pe.created_at', 'pe.endorsement_number', 'pe.endorsement_type')
                        ->where('im.installment_type', '=', 2)
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereRaw(' (pe.endorsement_status = 2 or pe.endorsement_status is null)')
                        ->whereBetween('pe.issue_date', ['2023-01-01', '2023-11-22'])
                        ->orderBy('im.id', 'asc')->get();

        if (count($installmentDetails) > 0) {
            //all of them debitted
            $insertArray = array();

            foreach ($installmentDetails as $key => $installmentDetail) {
                DB::table('customer_balance_sheet')->where('endorsement_id', $installmentDetail->endorsementId)->delete();

                $parentId = DB::table('customers_connection as pc')->select('pc.related_customer_id')->where('pc.customer_id', $installmentDetail->customer_id)->where('pc.relation_type', '=', 'parent')->first();

                switch ($installmentDetail->endorsement_type) {
                    case 1:case 9:
                        //debit
                        $totalAmount = $installmentDetail->amount + $installmentDetail->additional_amount;
                        if ($totalAmount < 0) {
                            $amount = (-1 * $installmentDetail->amount) + $installmentDetail->additional_amount;
                            $vatAmount = -1 * $installmentDetail->vat_amount;
                        } else {
                            $amount = $installmentDetail->amount + $installmentDetail->additional_amount;
                            $vatAmount = $installmentDetail->vat_amount;
                        }

                        $insertArray[] = array('customer_id' => $installmentDetail->customer_id,
                            'policy_id' => $installmentDetail->policy_id,
                            'insurer_id' => $installmentDetail->insurer_id,
                            'debit_amount' => floatval($installmentDetail->amount + $installmentDetail->additional_amount),
                            'debit_vat_amount' => floatval($installmentDetail->vat_amount),
                            'created_by' => $installmentDetail->added_by,
                            'created_date' => $installmentDetail->created_at,
                            'description' => 'Debit Pol Increase' . $installmentDetail->endorsement_number,
                            'entry_type' => '2',
                            'due_date' => $installmentDetail->issue_date,
                            'issue_date' => date('Y-m-d', strtotime($installmentDetail->issue_date)),
                            'amount_type' => 1,
                            'parent_customer_id' => ($parentId && count(get_object_vars($parentId)) > 0) ? $parentId->related_customer_id : null,
                            'account_number' => $installmentDetail->policy_account_number,
                            'endorsement_id' => $installmentDetail->endorsementId,
                            'endorsement_number' => $installmentDetail->endorsement_number,
                            'transaction_date' => date('Y-m-d', strtotime($installmentDetail->issue_date)),
                            'approved_status' => 1,
                            'credit_amount' =>0,
                            'credit_vat_amount'=>0
                           
                        );

                        break;
                    case 3:case 4:
                        //credit

                        $totalAmount = $installmentDetail->amount + $installmentDetail->additional_amount + $installmentDetail->vat_amount;
                        $insertArray[$key] = array('customer_id' => $installmentDetail->customer_id,
                            'policy_id' => $installmentDetail->policy_id,
                            'insurer_id' => $installmentDetail->insurer_id,
                            'created_by' => $installmentDetail->added_by,
                            'created_date' => $installmentDetail->created_at,
                            'entry_type' => '2',
                            'due_date' => $installmentDetail->issue_date,
                            'issue_date' => date('Y-m-d', strtotime($installmentDetail->issue_date)),
                            'parent_customer_id' => ($parentId && count(get_object_vars($parentId)) > 0) ? $parentId->related_customer_id : '',
                            'account_number' => $installmentDetail->policy_account_number,
                            'endorsement_id' => $installmentDetail->endorsementId,
                            'transaction_date' => date('Y-m-d', strtotime($installmentDetail->issue_date)),
                            'endorsement_number' => $installmentDetail->endorsement_number,
                            'approved_status' => 1,
                            'credit_amount' =>0,
                            'credit_vat_amount'=>0,
                            'debit_amount' =>0,
                            'debit_vat_amount' =>0
                        );
                        if ($totalAmount < 0) {
                            $amount = (-1 * $installmentDetail->amount) + $installmentDetail->additional_amount;
                            $vatAmount = -1 * $installmentDetail->vat_amount;
                            $insertArray[$key]['credit_amount'] = floatval($amount);
                            $insertArray[$key]['credit_vat_amount'] = floatval($vatAmount);
                            $insertArray[$key]['description'] = 'Credit Pol Decrease' . $installmentDetail->endorsement_number;
                            $insertArray[$key]['amount_type'] = 2;
                        } else {
                            $amount = $installmentDetail->amount + $installmentDetail->additional_amount;
                            $vatAmount = $installmentDetail->vat_amount;
                            $insertArray[$key]['debit_amount'] = floatval($amount);
                            $insertArray[$key]['debit_vat_amount'] = floatval($vatAmount);
                            $insertArray[$key]['description'] = 'Debit Pol Increase' . $installmentDetail->endorsement_number;
                            $insertArray[$key]['amount_type'] = 1;
                        }




                        break;
                }
            }

            if (count($insertArray) > 0) {

                DB::table('customer_balance_sheet')->insert($insertArray);

            }
        }
    }

    private function correctInstallmentBalancesheet() {

        $installmentDetails = DB::table('policy_intallment as im')
                        ->leftJoin('customer_balance_sheet as b', 'b.installment_id','=','im.id')
                        ->join('policies as p', 'p.id', '=', 'im.policy_id')
                        ->select('im.id as installmentId', 'im.amount', 'im.vat_amount', 'im.additional_amount', 'p.issue_date', 'p.policy_account_number', 'im.start_date', 'im.due_date', 'p.customer_id', 'im.policy_id', 'p.insurer_id', 'p.created_by', 'p.created_at')
                        ->where('im.installment_type', '=', 1)
                       ->whereNull('b.id')
                        ->whereBetween('p.issue_date', ['2023-01-01', '2025-12-31'])
                        ->orderBy('im.id', 'asc')->get();
       
        
        $insertArray = array();
        foreach ($installmentDetails as $installmentDetail) {
            DB::table('customer_balance_sheet')->where('installment_id', $installmentDetail->installmentId)->delete();
            $parentId = DB::table('customers_connection as pc')->select('pc.related_customer_id')->where('pc.customer_id', $installmentDetail->customer_id)->where('pc.relation_type', '=', 'parent')->first();
            $insertArray[] = array('customer_id' => $installmentDetail->customer_id,
                'policy_id' => $installmentDetail->policy_id,
                'insurer_id' => $installmentDetail->insurer_id,
                'debit_amount' => floatval($installmentDetail->amount + $installmentDetail->additional_amount),
                'debit_vat_amount' => floatval($installmentDetail->vat_amount),
                'created_by' => $installmentDetail->created_by,
                'created_date' => $installmentDetail->created_at,
                'description' => 'New policy issued',
                'entry_type' => '1',
                'due_date' => $installmentDetail->due_date,
                'issue_date' => $installmentDetail->start_date,
                'amount_type' => 1,
                'parent_customer_id' => ($parentId && count(get_object_vars($parentId)) > 0) ? $parentId->related_customer_id : null,
                'account_number' => $installmentDetail->policy_account_number,
                'installment_id' => $installmentDetail->installmentId,
                'transaction_date' => $installmentDetail->issue_date,
                'approved_status' => 1
            );
        }

        if (count($insertArray) > 0) {
            DB::table('customer_balance_sheet')->insert($insertArray);
        }
    }

    private function updateBalance() {
        $policies = DB::table('policies')->select('policy_account_number')->whereIn('policy_status', [2, 4, 5])->get();
        foreach ($policies as $policy) {
            if ($policy->policy_account_number > 0) {
                $this->updateallBalanceentry($policy->policy_account_number);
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
