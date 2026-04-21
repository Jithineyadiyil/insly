<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use App\Http\Classes\Balancesheet;

class Updatebalancesheet extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'balancesheet:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the balance sheet entry of policies';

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


        try {

            ini_set('max_execution_time', 0);
            $this->updateBalancesheet();

            $this->info('Policy account number detail has been updated !');
        } catch (Exception $e) {
            var_dump($e);
            file_put_contents(storage_path() . "/app/installmentnum.txt", "#Install:" . var_dump($e) . "\n/n", FILE_APPEND);
        }
//delete old one
    }

    /**
     * 
     * @param type $details
     * @return type
     */
    private function updateBalancesheet() {




        $query1 = DB::table('policies as p')->join('policy_endorsement as pe', function ($ejoin) {
                    $ejoin->on('p.id', '=', 'pe.policy_id');
                    $ejoin->where('pe.endorsement_status', '=', 2);
                    $ejoin->whereIn('p.policy_status', [2, 4, 5]);
                })->select('p.id', 'p.customer_id', 'p.insurer_id', 'p.policy_account_number', 'pe.id as insertId', 'pe.endorsement_type as insertType', 'pe.issue_date as dueDate', 'pe.created_at', 'pe.amount', 'pe.vat_amount', DB::raw("'endorsement' as paymenttype"), 'pe.start_date', 'pe.endorsement_number')->whereIn('p.policy_status', [2, 4, 5])->orderBy('pe.issue_date', 'asc');
        $query2 = DB::table('policies as p')->join('policy_intallment as ins', function ($ejoin) {
                    $ejoin->on('p.id', '=', 'ins.policy_id');
                    $ejoin->where('ins.installment_type', '=', 1);
                    $ejoin->whereIn('p.policy_status', [2, 4, 5]);
                })->select('p.id', 'p.customer_id', 'p.insurer_id', 'p.policy_account_number', 'ins.id as insertId', DB::raw("'99' as insertType"), 'ins.due_date as dueDate', 'ins.start_date', 'ins.amount', 'ins.vat_amount', DB::raw("'installment' as paymenttype"), 'ins.start_date', DB::raw("'installment' as endorsement_number"))->whereIn('p.policy_status', [2, 4, 5])->orderBy('ins.due_date', 'asc');

        $unionQuery = $query1->union($query2);

        $combineResults = DB::table(DB::raw("({$unionQuery->toSql()}) as combined"))
                ->mergeBindings($unionQuery)  // Merge bindings to prevent errors
                ->orderBy('dueDate', 'asc') // Order by due_date DESC
                ->get();
        
        
        $policyIdarray = [];
        $balancesheet = new Balancesheet();

        $endorsementArray = array();
        
        

        foreach ($combineResults as $key => $result) {
            $parentId = $balancesheet->getParentId($result->customer_id);
            $insertArray = array();
            $accountNumber = $result->policy_account_number;
            if( !in_array($result->id,$policyIdarray)) {
                $policyIdarray[] =  $result->id;  
             //delete all the entry of policies except payment
               DB::table('customer_balance_sheet')->where('policy_id', $result->id)->whereIn('entry_type',[1,2])->delete();  
            }
            
            switch ($result->insertType) {
                case 1:case 3:case 4:case 9:
                    if ($result->insertType == 1 || $result->insertType == 9) {
                        //debit
                        $amount = $result->amount;
                        $vatAmount = $result->vat_amount;
                        if ($amount < 0) {
                            $amount = -1 * $result->amount;
                        }
                        if ($vatAmount < 0) {

                            $vatAmount = -1 * $result->vat_amount;
                        }
                        $insertArray = array('customer_id' => $result->customer_id,
                            'policy_id' => $result->id,
                            'insurer_id' => $result->insurer_id,
                            'debit_amount' => floatval($amount),
                            'debit_vat_amount' => floatval($vatAmount),
                            'credit_amount' => 0,
                            'credit_vat_amount' => 0,
                            'created_by' => 1,
                            'created_date' => date('Y-m-d H:i'),
                            'description' => 'Policy Endorsement',
                            'entry_type' => '2',
                            'due_date' => ($result->dueDate !='0000-00-00 00:00:00')? $result->dueDate :$result->start_date,
                            'issue_date' => ($result->dueDate !='0000-00-00 00:00:00')? $result->dueDate :$result->start_date,
                            'amount_type' => 1,
                            'parent_customer_id' => $parentId,
                            'account_number' => $result->policy_account_number,
                            'endorsement_id' => $result->insertId,
                            'installment_id' => null,
                            'transaction_date' => $result->dueDate,
                            'endorsement_number' => $result->endorsement_number
                        );
                    } else {
                        //credit 
                        $amount = $result->amount;
                        $vatAmount = $result->vat_amount;
                        if ($amount < 0) {
                            $amount = -1 * $result->amount;
                        }
                        if ($vatAmount < 0) {

                            $vatAmount = -1 * $result->vat_amount;
                        }

                        $insertArray = array('customer_id' => $result->customer_id,
                            'policy_id' => $result->id,
                            'insurer_id' => $result->insurer_id,
                            'credit_amount' => floatval($amount),
                            'credit_vat_amount' => floatval($vatAmount),
                            'debit_amount' => 0,
                            'debit_vat_amount' => 0,
                            'created_by' => 1,
                            'created_date' => date('Y-m-d H:i'),
                            'description' => 'Credit Pol Decrease',
                            'entry_type' => '2',
                            'due_date' => ($result->dueDate !='0000-00-00 00:00:00')? $result->dueDate :$result->start_date,
                            'issue_date' => ($result->dueDate !='0000-00-00 00:00:00')? $result->dueDate :$result->start_date,
                            'amount_type' => 2,
                            'parent_customer_id' => $parentId,
                            'account_number' => $result->policy_account_number,
                            'endorsement_id' => $result->insertId,
                            'installment_id' => null,
                            'transaction_date' => $result->dueDate,
                            'endorsement_number' => $result->endorsement_number
                        );
                    }
                    DB::table('customer_balance_sheet')->insert($insertArray);
                    if ($accountNumber > 0) {
                        $balancesheet->updateallBalanceentry($accountNumber);
                    }
                    break;

                case '99':

                    $insertArray = array('customer_id' => $result->customer_id,
                        'policy_id' => $result->id,
                        'insurer_id' => $result->insurer_id,
                        'debit_amount' => floatval($result->amount),
                        'debit_vat_amount' => floatval($result->vat_amount),
                        'credit_amount' => 0,
                        'credit_vat_amount' => 0,
                        'created_by' => 1,
                        'created_date' => date('Y-m-d H:i'),
                        'description' => 'New Policy Issued',
                        'entry_type' => '1',
                        'due_date' => $result->dueDate,
                        'issue_date' => $result->start_date,
                        'amount_type' => 1,
                        'parent_customer_id' => $parentId,
                        'account_number' => $result->policy_account_number,
                        'installment_id' => $result->insertId,
                        'transaction_date' => $result->dueDate
                    );
                    DB::table('customer_balance_sheet')->insert($insertArray);
                    if ($accountNumber > 0) {
                        $balancesheet->updateallBalanceentry($accountNumber);
                    }
                    file_put_contents(storage_path() . "/app/installmentnum.txt",  "#Install:" . $parentId   . "\n/n", FILE_APPEND);
                    break;
            }
        }
    }
}
