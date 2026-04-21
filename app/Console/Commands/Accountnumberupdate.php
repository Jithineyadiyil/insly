<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;

class Accountnumberupdate extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accountnumber:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the account number of policy';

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

            $this->changePolicyType();
            $this->correctPolicyType();
            $this->updateAccountNumber();

            $this->info('Policy account number detail has been updated !');
        } catch (Exception $e) {
            var_dump($e);
        }
//delete old one
    }

    /**
     * 
     * @param type $details
     * @return type
     */
    private function generateAccountCode($details) {
        $customerDetails = DB::table('customers as c')->leftJoin('customers_connection as pc', function($join) use($details) {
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

        $checkAlreadyExist = DB::table('policies')->where('policy_number', '=', trim($details->policy_number))->where('customer_id', $details->customer_id)->where('start_date', '<', $details->start_date)->where('product_id', $details->product_id)->where('id', '!=', $details->policyId)->whereIn('policy_status', [2, 4, 5])->select('policy_account_number', 'policy_count')->first();

        if ($checkAlreadyExist && count(get_object_vars($checkAlreadyExist)) > 0) {
            $accountNumber = $checkAlreadyExist->policy_account_number;
            $count = $checkAlreadyExist->policy_count;
        } else {

            $newCount = DB::table('policies')->where('customer_id', $details->customer_id)->where('product_id', $details->product_id)->select(DB::raw('max(policy_count) as endNum'))->whereIn('policy_status', [2, 4, 5])->first();
            if (count(get_object_vars($newCount)) > 0) {
                $count = $newCount->endNum + 1;
            } else {
                $count = 1;
            }
            $accountNumber = $customerCode . $details->policy_type . $details->product_id . $count;
        }

        return array('accountNumber' => $accountNumber, 'parentId' => $parentId, 'policy_count' => $count);
    }

    /**
     * 
     */
    private function correctPolicyType() {
        $duplicateDetails = DB::table('policies')
                        ->select('policy_number', DB::raw('count(policy_number) as count'))->groupBy('policy_number')->havingRaw('count(policy_number)>1')->get();


        foreach ($duplicateDetails as $duplicate) {
            $latestPolicy = DB::table('policies')
                            ->select('policy_type', 'product_id')->where('policy_number', '=', $duplicate->policy_number)->orderBy('start_date', 'desc')->first();
            DB::table('policies')->where('policy_number', '=', $duplicate->policy_number)->update(array('policy_type' => $latestPolicy->policy_type, 'product_id' => $latestPolicy->product_id));
        }
    }

    /**
     * 
     */
    private function changePolicyType() {
        $policyDetails = DB::table('policies')
                        ->select('policy_number', 'id', 'product_id')->whereNotNull('policy_number')->whereIn('policy_status', [2, 4, 5])->get();


        foreach ($policyDetails as $detail) {
            if ($detail->product_id == 56) {
                DB::table('policies')->where('id', $detail->id)->update(array('product_id' => 37));
            }
            if (in_array($detail->product_id, [34, 35, 67])) {
                DB::table('policies')->where('id', $detail->id)->update(array('product_id' => 35));
            }

            $policytype = DB::table('insurance_product')
                            ->select('category')->where('id', $detail->product_id)->first();

            DB::table('policies')->where('id', $detail->id)->update(array('policy_type' => $policytype->category));
        }
    }

    /**
     * 
     */
    private function updateAccountNumber() {
$policyDetails = DB::table('policies as p')
                        ->select('p.customer_id', 'p.insurer_id', 'p.policy_number', 'p.id as policyId', 'p.policy_type', 'p.product_id', 'p.policy_count', 'p.start_date','p.policy_account_number')->whereIn('p.policy_status', [2, 4, 5])->orderBy('p.start_date')->get();


        foreach ($policyDetails as $details) {
            $accountDetails = $this->generateAccountCode($details);
            file_put_contents(storage_path() . "/app/policyaccounts.txt", $accountDetails['accountNumber'] . "#Policy:" . $details->policy_number . "##Count:" . $accountDetails['policy_count'] . "\n/n", FILE_APPEND);

            DB::table('policies')->where('id', $details->policyId)->update(array('policy_account_number' => $accountDetails['accountNumber'], 'policy_count' => $accountDetails['policy_count']));
        }
    }

}
