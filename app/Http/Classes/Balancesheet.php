<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Illuminate\Support\Carbon;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of RequestFiltter
 *
 * @author j.mani
 */
class Balancesheet {

    /**
     * insert balance sheet entry of customer
     * @param type $policyId
     */
    public function balancesheetUpdate($policyId) {
        $installmentDetails = DB::table('policy_intallment as pi')->join('policies as p', 'p.id', '=', 'pi.policy_id')->join('customers as c', 'c.id', '=', 'p.customer_id')->where('pi.policy_id', $policyId)->whereIn('pi.installment_type', [1, 3])->select('pi.amount', 'p.customer_id', 'pi.due_date', 'pi.vat_amount', 'p.insurer_id', 'pi.policy_id', 'pi.start_date', 'p.policy_number', 'p.id as policyId', 'p.policy_type', 'p.product_id', 'p.policy_count', 'p.start_date', 'pi.id as installmentId', 'p.issue_date', 'p.policy_account_number','pi.additional_amount')->get();
        $insertArray = array();
        $accountDetails = '';
        if (count($installmentDetails) > 0) {
            //all of them debitted

            $accountDetails = $this->generateAccountCode($installmentDetails[0]);
            DB::table('policies')->where('id', $installmentDetails[0]->policyId)->update(array('policy_account_number' => $accountDetails['accountNumber']));

            // $balance = $this->insertOpenBalance($accountDetails['accountNumber'], $installmentDetails[0]->policyId, $installmentDetails[0]->customer_id, $installmentDetails[0]->insurer_id, $accountDetails['parentId']);

            foreach ($installmentDetails as $installmentDetail) {
                DB::table('customer_balance_sheet')->where('installment_id', $installmentDetail->installmentId)->delete();
                $insertArray[] = array('customer_id' => $installmentDetail->customer_id,
                    'policy_id' => $installmentDetail->policy_id,
                    'insurer_id' => $installmentDetail->insurer_id,
                    'debit_amount' => floatval($installmentDetail->amount+$installmentDetail->additional_amount),
                    'debit_vat_amount' => floatval($installmentDetail->vat_amount),
                    'created_by' => Auth::user()->id,
                    'created_date' => date('Y-m-d H:i'),
                    'description' => 'New policy issued',
                    'entry_type' => '1',
                    'due_date' => $installmentDetail->due_date,
                    'issue_date' => $installmentDetail->start_date,
                    'amount_type' => 1,
                    'parent_customer_id' => $accountDetails['parentId'],
                    'account_number' => $accountDetails['accountNumber'],
                    'installment_id' => $installmentDetail->installmentId,
                    'transaction_date' => $installmentDetail->issue_date,
                    'approved_status' => 1
                );
            }
        }

        if (count($insertArray) > 0) {
            DB::table('customer_balance_sheet')->insert($insertArray);
            $this->updateallBalanceentry($accountDetails['accountNumber']);
        }
    }

    /**
     * Function to generate account number of a policy
     * @param type $details
     * @return type
     */
    private function generateAccountCode($details) {
        $customerDetails = DB::table('customers as c')->leftJoin('customers_connection as pc', function ($join) use ($details) {
                    $join->on('pc.customer_id', '=', 'c.id');
                    $join->where('pc.relation_type', '=', 'parent');
                    $join->where('pc.customer_id', '=', $details->customer_id);
                })->select('pc.related_customer_id')->where('c.id', $details->customer_id)->first();
        $parentId = null;
        $customerCode = $details->customer_id;
        if ($customerDetails && count(get_object_vars($customerDetails)) > 0) {
            $customerCode = $customerDetails->related_customer_id . $details->customer_id;
            $parentId = $customerDetails->related_customer_id;
        }
        if ($details->policy_account_number == '' && $details->policy_account_number === null) {
            $checkAlreadyExist = DB::table('policies')->where('policy_number', '=', trim($details->policy_number))->where('customer_id', $details->customer_id)->where('start_date', '<', $details->start_date)->where('product_id', $details->product_id)->where('id', '!=', $details->policyId)->whereIn('policy_status', [2, 4, 5])->select('policy_account_number', 'policy_count')->first();

            if ($checkAlreadyExist && count(get_object_vars($checkAlreadyExist)) > 0) {
                $accountNumber = $checkAlreadyExist->policy_account_number;
            } else {
                $accountNumber = $customerCode . $details->policy_type . $details->product_id . $details->policy_count;
            }
        } else {
            $accountNumber = $details->policy_account_number;
        }


        return array('accountNumber' => $accountNumber, 'parentId' => $parentId);
    }

    /**
     * Insert open balance
     * @param type $accountNumber
     * @param type $policyId
     * @param type $customerId
     * @param type $insurerId
     * @param type $parentId
     */
    private function insertOpenBalance($accountNumber, $policyId, $customerId, $insurerId, $parentId) {
        //select last entry of the same account number
        $insertArray = array();
        $balanceData = DB::table('customer_balance_sheet')->where('account_number', '=', $accountNumber)->orderBy('due_date', 'desc')->first();
        $balance = 0;
        $policyDetails = DB::table('policies')->where('id', $policyId)->select('issue_date')->first();
        if ($balanceData && count(get_object_vars($balanceData)) > 0) {
            if ($balanceData->entry_type == '1') {
                //debit

                $insertArray = array('customer_id' => $customerId,
                    'policy_id' => $policyId,
                    'insurer_id' => $insurerId,
                    'debit_amount' => floatval($balanceData->debit_amount + $balanceData->debit_vat_amount),
                    'debit_vat_amount' => 0,
                    'created_by' => Auth::user()->id,
                    'created_date' => date('Y-m-d H:i'),
                    'description' => 'Open balance',
                    'entry_type' => '4',
                    'due_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'issue_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'amount_type' => 1,
                    'parent_customer_id' => $parentId,
                    'account_number' => $accountNumber,
                    'transaction_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'approved_status' => 1
                );

                $balance = -1 * floatval($balanceData->debit_amount + $balanceData->debit_vat_amount);
            } else {
                //credit
                $insertArray = array('customer_id' => $customerId,
                    'policy_id' => $policyId,
                    'insurer_id' => $insurerId,
                    'credit_amount' => floatval($balanceData->credit_amount + $balanceData->credit_vat_amount),
                    'credit_vat_amount' => 0,
                    'created_by' => Auth::user()->id,
                    'created_date' => date('Y-m-d H:i'),
                    'description' => 'Open balance',
                    'entry_type' => '4',
                    'due_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'issue_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'amount_type' => 2,
                    'parent_customer_id' => $parentId,
                    'account_number' => $accountNumber,
                    'transaction_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                    'approved_status' => 1
                );
                $balance = floatval($balanceData->debit_amount + $balanceData->debit_vat_amount);
            }
        } else {
            $insertArray = array('customer_id' => $customerId,
                'policy_id' => $policyId,
                'insurer_id' => $insurerId,
                'credit_amount' => 0,
                'credit_vat_amount' => 0,
                'debit_amount' => 0,
                'debit_vat_amount' => 0,
                'created_by' => Auth::user()->id,
                'created_date' => date('Y-m-d H:i'),
                'description' => 'Open balance',
                'entry_type' => '4',
                'due_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                'issue_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                'amount_type' => 1,
                'parent_customer_id' => $parentId,
                'account_number' => $accountNumber,
                'transaction_date' => date('Y-m-d', strtotime($policyDetails->issue_date)),
                'approved_status' => 1
            );
        }

        DB::table('customer_balance_sheet')->insert($insertArray);
        return $balance;
    }

    public function updateBalanceSheetAfterDate($accountNumber, $date, $amount, $entryType, $tranactionType) {

        $query = "SELECT
    `balanceCalculation`.`id`,
    `balanceCalculation`.`credit_amount`,
        `balanceCalculation`.`credit_vat_amount`,
        `balanceCalculation`.`debit_amount`,
    	`balanceCalculation`.`debit_vat_amount`,
    	`balanceCalculation`.`due_date`,
        `balanceCalculation`.`Balance`,
        `p`.`policy_number`,
        `c`.`name`
FROM (
    SELECT 
        `customer_balance_sheet`.`id`,
        `customer_balance_sheet`.`credit_amount`,
        `customer_balance_sheet`.`credit_vat_amount`,
        `customer_balance_sheet`.`debit_amount`,
    	`customer_balance_sheet`.`debit_vat_amount`,
    	`customer_balance_sheet`.`due_date`,
        `customer_balance_sheet`.`policy_id`,
        `customer_balance_sheet`.`customer_id`,
        @Balance := @Balance + `customer_balance_sheet`.`credit_amount`+`customer_balance_sheet`.`credit_vat_amount` - `customer_balance_sheet`.`debit_amount`-`customer_balance_sheet`.`debit_vat_amount` AS `Balance`
    FROM `customer_balance_sheet`, (SELECT @Balance := 0) AS variableInit
    ORDER BY `customer_balance_sheet`.`due_date`,`customer_balance_sheet`.`id` desc
) AS `balanceCalculation` JOIN  policies as p ON p.id = `balanceCalculation`.policy_id JOIN customers as c ON c.id=`balanceCalculation`.customer_id
ORDER BY `balanceCalculation`.`due_date`,`balanceCalculation`.`id` desc";
    }

    /**
     * insert balance sheet entry of customer
     * @param type $policyId
     */
    public function endorsementDataUpdate($endorsementId) {
        $installmentDetails = DB::table('policy_endorsement as pe')->join('policies as p', 'p.id', '=', 'pe.policy_id')->where('pe.id', $endorsementId)->where('endorsement_status', 2)->select('pe.amount', 'p.customer_id', 'pe.due_date', 'pe.vat_amount', 'p.insurer_id', 'pe.policy_id', 'pe.endorsement_type', 'pe.endorsement_number', 'pe.due_date', 'p.policy_account_number', 'pe.issue_date', 'pe.id as endorseId', 'pe.additional_amount')->get();
        $insertArray = array();
        if (count($installmentDetails) > 0) {
            //all of them debitted
            $parentId = $this->getParentId($installmentDetails[0]->customer_id);
            $checkExist = DB::table('customer_balance_sheet')->where('endorsement_id', $endorsementId)->count();
            $accountNumber = 0;
            foreach ($installmentDetails as $installmentDetail) {
                $accountNumber = $installmentDetail->policy_account_number;
                switch ($installmentDetail->endorsement_type) {
                    case 1:case 9:
                        //debit
                        $totalAmount = $installmentDetail->amount + $installmentDetail->additional_amount;
                        if ($totalAmount < 0) {
                            $amount =(-1 * $installmentDetail->amount) + $installmentDetail->additional_amount;
                            $vatAmount = -1 * $installmentDetail->vat_amount;
                        } else {
                            $amount = $installmentDetail->amount + $installmentDetail->additional_amount;
                            $vatAmount = $installmentDetail->vat_amount;
                        }

                        $insertArray = array('customer_id' => $installmentDetail->customer_id,
                            'policy_id' => $installmentDetail->policy_id,
                            'insurer_id' => $installmentDetail->insurer_id,
                            'debit_amount' => floatval($amount),
                            'debit_vat_amount' => floatval($vatAmount),
                            'created_by' => Auth::user()->id,
                            'created_date' => date('Y-m-d H:i'),
                            'description' => 'Policy Endorsement' . $installmentDetail->endorsement_number,
                            'entry_type' => '2',
                            'due_date' => $installmentDetail->issue_date,
                            'issue_date' => $installmentDetail->issue_date,
                            'amount_type' => 1,
                            'parent_customer_id' => $parentId,
                            'account_number' => $installmentDetail->policy_account_number,
                            'endorsement_id' => $installmentDetail->endorseId,
                            'transaction_date' => $installmentDetail->issue_date,
                            'endorsement_number' => $installmentDetail->endorsement_number,
                            'approved_status' => 1
                        );
                        if($checkExist ==0)
                        DB::table('customer_balance_sheet')->insert($insertArray);
                        break;
                    case 3:case 4:
                        //credit

                        $totalAmount = $installmentDetail->amount + $installmentDetail->additional_amount + $installmentDetail->vat_amount;
                        $insertArray = array('customer_id' => $installmentDetail->customer_id,
                            'policy_id' => $installmentDetail->policy_id,
                            'insurer_id' => $installmentDetail->insurer_id,
                            'created_by' => Auth::user()->id,
                            'created_date' => date('Y-m-d H:i'),
                            'entry_type' => '2',
                            'due_date' => $installmentDetail->issue_date,
                            'issue_date' => $installmentDetail->issue_date,                          
                            'parent_customer_id' => $parentId,
                            'account_number' => $installmentDetail->policy_account_number,
                            'endorsement_id' => $installmentDetail->endorseId,
                            'transaction_date' => $installmentDetail->issue_date,
                            'endorsement_number' => $installmentDetail->endorsement_number,
                            'approved_status' => 1
                        );
                        if ($totalAmount < 0) {
                            $amount = (-1 * $installmentDetail->amount) + $installmentDetail->additional_amount;
                            $vatAmount = -1 * $installmentDetail->vat_amount;
                            $insertArray['credit_amount'] = floatval($amount);
                            $insertArray['credit_vat_amount'] = floatval($vatAmount);
                            $insertArray['description'] = 'Credit Pol Decrease' . $installmentDetail->endorsement_number;
                            $insertArray['amount_type'] = 2;
                        } else {
                            $amount = $installmentDetail->amount + $installmentDetail->additional_amount;
                            $vatAmount = $installmentDetail->vat_amount;
                            $insertArray['debit_amount'] = floatval($amount);
                            $insertArray['debit_vat_amount'] = floatval($vatAmount);
                            $insertArray['description'] = 'Debit Pol Increase' . $installmentDetail->endorsement_number;
                            $insertArray['amount_type'] = 1;
                        }

                        if($checkExist ==0)
                        DB::table('customer_balance_sheet')->insert($insertArray);

                        break;
                }
            }
            if ($accountNumber > 0) {
                $this->updateallBalanceentry($accountNumber);
            }
        }
    }

    /**
     * Find parent of the particular customer if exist
     * @param type $customerId
     * @return type
     */
    public function getParentId($customerId) {
        $customerDetails = DB::table('customers as c')->leftJoin('customers_connection as pc', function ($join) use ($customerId) {
                    $join->on('pc.customer_id', '=', 'c.id');
                    $join->where('pc.relation_type', '=', 'parent');
                    $join->where('pc.customer_id', '=', $customerId);
                })->select('pc.related_customer_id')->where('c.id', $customerId)->first();
        $parentId = null;

        if ($customerDetails && count(get_object_vars($customerDetails)) > 0) {

            $parentId = $customerDetails->related_customer_id;
        }
        return $parentId;
    }

    /**
     * Update the balance sheet entry of the particular installment
     * @param type $installmentId
     */
    public function updateInstallmentData($installmentId) {

        $installmentDetail = DB::table('policy_intallment as pi')->join('policies as p', 'p.id', '=', 'pi.policy_id')->join('customers as c', 'c.id', '=', 'p.customer_id')->where('pi.id', $installmentId)->select('pi.amount', 'p.customer_id', 'pi.due_date', 'pi.vat_amount', 'p.insurer_id', 'pi.policy_id', 'pi.start_date', 'p.policy_number', 'p.id as policyId', 'p.policy_type', 'p.product_id', 'p.policy_count', 'p.start_date', 'pi.id as installmentId', 'p.issue_date', 'p.policy_account_number')->first();

        $updateArray = array(
            'debit_amount' => floatval($installmentDetail->amount),
            'debit_vat_amount' => floatval($installmentDetail->vat_amount),
            'created_by' => Auth::user()->id,
            'created_date' => date('Y-m-d H:i'),
            'due_date' => $installmentDetail->due_date,
            'issue_date' => $installmentDetail->start_date,
            'amount_type' => 1,
            'transaction_date' => $installmentDetail->issue_date
        );
        DB::table('customer_balance_sheet')->where('installment_id', $installmentId)->update($updateArray);

        if ($installmentDetail->policy_account_number > 0) {
            $this->updateallBalanceentry($installmentDetail->policy_account_number);
        }
    }

    /**
     * 
     * @param type $accountnumber
     */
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
         AND approved_status=1 ORDER BY  due_date ASC, id desc
    ) o1
    CROSS JOIN (SELECT @Balance := 0) AS v
) s ON o.id = s.id 
SET o.balance = s.balance";

        DB::statement($query);
    }

}
