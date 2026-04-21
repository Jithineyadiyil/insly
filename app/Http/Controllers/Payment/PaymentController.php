<?php

namespace App\Http\Controllers\Payment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\policy;
use Auth;
use File;
use Session;

class PaymentController extends Controller {

    /**
     * 
     * @return type
     */
    public function addform() {

        return view('payment/addform');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getCustomer(Request $request) {
        $policyNumber = $request->get('policynumber');

        $policyObj = policy::join('customers as c', 'c.id', '=', 'policies.customer_id')->where('policies.policy_number', trim($policyNumber))->select('c.name', 'policies.policy_number', 'policies.id', 'policies.customer_id', 'policies.policy_account_number')->whereIn('policies.policy_status', [2, 4, 5])->orderBy('policies.id', 'desc')->first();
        if ($policyObj) {
            return response()->json(array('status' => true, 'customerId' => $policyObj->customer_id, 'customerName' => $policyObj->name, 'policyId' => $policyObj->id, 'accountNumber' => $policyObj->policy_account_number));
        } else {
            return response()->json(array('status' => false));
        }
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function savePayment(Request $request) {

        //customer_payments
        $filename = '';
        if ($request->hasFile('invoice_file')) {
            $filename = $this->uploadInvoiceFile($request);
        }
        $insertArray = array('total_bill_amount' => $request->get('bill_amount'),
            "bill_description" => $request->get('bill_description'),
            "bill_date" => date('Y-m-d', strtotime($request->get('bill_date'))),
            "created_date" => date('Y-m-d H:i:s'),
            "created_by" => Auth::user()->id,
            "file_name" => $filename);
        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $insertArray['status'] = 1;
        } else {
            $insertArray['status'] = 0;
        }
        $insertId = DB::table("customer_payments")->insertGetId($insertArray);

        $policyIdArray = $request->get('policy_id');
        $customerIdArray = $request->get('policy_customer_id');
        $amountArray = $request->get('policy_payment');
        $paymentArray = array();
        foreach ($policyIdArray as $key => $policy) {
            $parentId = $this->getParentId($customerIdArray[$key]);
            $policyObj = policy::find($policy);
            $paymentArray[$key] = array('customer_id' => $customerIdArray[$key],
                'policy_id' => $policy,
                'insurer_id' => $policyObj->insurer_id,
                'created_by' => Auth::user()->id,
                'created_date' => date('Y-m-d H:i'),
                'description' => $request->get('bill_description'),
                'credit_amount' => floatval($amountArray[$key]),
                'entry_type' => '3',
                'due_date' => date('Y-m-d', strtotime($request->get('bill_date'))),
                'issue_date' => date('Y-m-d', strtotime($request->get('bill_date'))),
                'amount_type' => 2,
                'parent_customer_id' => $parentId,
                'account_number' => $policyObj->policy_account_number,
                'transaction_date' => date('Y-m-d', strtotime($request->get('bill_date'))),
                'payment_id' => $insertId
            );

            if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
                $paymentArray[$key]['approved_status'] = 1;
            } else {
                $paymentArray[$key]['approved_status'] = 0;
            }
        }
        if (count($paymentArray) > 0) {
            DB::table('customer_balance_sheet')->insert($paymentArray);
            return back()->with(['success' => 'Successfully insert payment entry']);
        } else {
            return back()->with(['error' => 'Something went wrong!!! ']);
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
     * 
     * @param type $request
     * @return string
     */
    private function uploadInvoiceFile($request) {
        $uploadfile = $request->file('invoice_file');
        $destinationPath = storage_path() . "/Paymentimport/" . date("dmY") . "/";
        File::isDirectory($destinationPath) or File::makeDirectory($destinationPath, 0777, true, true);
        $path_parts = pathinfo($uploadfile->getClientOriginalName());
        $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        $uploadfile->move($destinationPath, $newfilename);
        return $newfilename;
    }

    /**
     * 
     * @return type
     */
    public function listpayments() {
        $query = DB::table('customer_payments as cp')->join('customer_balance_sheet as bs', 'cp.id', '=', 'bs.payment_id')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'cp.bill_description as description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id', 'cp.file_name', 'cp.created_date', 'bs.approved_status', 'bs.created_by', 'bs.policy_id as policyId')->where('bs.entry_type', '=', '3');

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $query->orderBy('bs.transaction_date')->get();
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles)) {
            return redirect()->route('dashboard');
            $query->orderBy('bs.transaction_date')->get();
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $query->orderBy('bs.transaction_date')->get();
        } else {
            $query->where('bs.created_by', Auth::user()->id);
        }
        $paymentDetails = $query->orderBy('bs.transaction_date')->get();

        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('payment/paymentlist', array('insuranceCompanies' => $insuranceCompany, 'paymentdetails' => $paymentDetails));
    }

    /**
     * 
     * @param Request $request
     */
    public function paymentFilter(Request $request) {


        $form['customerId'] = $request->get('customerId', 0);

        $form['startdate'] = ($request->has('startdate')) ? $request->get('startdate') : '';
        $form['enddate'] = ($request->has('enddate')) ? $request->get('enddate') : '';
        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';
        $form['policynumber'] = ($request->has('policynumber')) ? $request->get('policynumber') : '';

        $policyNumber = $request->get('policynumber', '');
        //$query = DB::table('customer_balance_sheet as bs')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'bs.description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id')->where('bs.entry_type', '=', '3');

        $query = DB::table('customer_payments as cp')->join('customer_balance_sheet as bs', 'cp.id', '=', 'bs.payment_id')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'cp.bill_description as description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id', 'cp.file_name', 'cp.created_date', 'bs.approved_status', 'bs.created_by')->where('bs.entry_type', '=', '3');

        if ($form['customerId'] > 0) {
            $query = $query->where('bs.customer_id', $form['customerId']);
        }

        if ($policyNumber != '') {

            $policyObj = policy::where('policy_number', '=', trim($policyNumber))->select('policy_account_number')->first();

            if ($policyObj) {
                $query = $query->where('bs.account_number', $policyObj->policy_account_number);
            }
        }


        if ($form['startdate'] != '' && $form['enddate'] != '' && $form['inceptioncheck'] != '') {
            $query = $query->whereBetween('bs.transaction_date', [date('Y-m-d', strtotime($form['startdate'])), date('Y-m-d', strtotime($form['enddate']))]);
        }

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $query->orderBy('bs.transaction_date')->get();
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles)) {
            $query->orderBy('bs.transaction_date')->get();
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $query->orderBy('bs.transaction_date')->get();
        } else {
            $query->where('bs.created_by', Auth::user()->id);
        }


        $paymentDetails = $query->orderBy('bs.transaction_date')->get();

        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('payment/paymentlist', array('insuranceCompanies' => $insuranceCompany, 'paymentdetails' => $paymentDetails, 'formData' => $form));
    }

    /**
     * To approve the payment entry of the policies
     * @param Request $request
     * @return type
     */
    public function approveBalancesheet(Request $request) {
        $approvedId = $request->get('approveId');
        $approvedValue = DB::table('customer_balance_sheet')->where('id', $approvedId)->first();
        DB::table('customer_balance_sheet')->where('id', $approvedId)->update(array('approved_status' => 1));
        $logArray[] = array("policy_id" => $approvedValue->policy_id,
            "kind" => 'Policy payment was approved. amount: ' . number_format($approvedValue->credit_amount, 2),
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);

        Session::flash('success', 'Successfully approved payment entry!!!!');
        return response()->json(array('status' => true));
    }

    /**
     * To approve the payment entry of the policies
     * @param Request $request
     * @return type
     */
    public function editPaymentdetails(Request $request) {
        $policy = $request->get('policy_id');
        $customerID = $request->get('policy_customer_id');
        $parentId = $this->getParentId($customerID);
        $amount = $request->get('policy_payment');
        $paymentId = $request->get('payment_id');
        $policyObj = policy::find($policy);
        $paymentArray = array('customer_id' => $customerID,
            'policy_id' => $policy,
            'insurer_id' => $policyObj->insurer_id,
            'created_date' => date('Y-m-d H:i'),
            'credit_amount' => floatval($amount),
            'due_date' => date('Y-m-d', strtotime($request->get('bill_date'))),
            'issue_date' => date('Y-m-d', strtotime($request->get('bill_date'))),
            'amount_type' => 2,
            'parent_customer_id' => $parentId,
            'account_number' => $policyObj->policy_account_number,
            'transaction_date' => date('Y-m-d', strtotime($request->get('bill_date')))
        );

        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $paymentArray['approved_status'] = 1;
        } else {
            $paymentArray['approved_status'] = 0;
        }

        DB::table('customer_balance_sheet')->where('id', $paymentId)->update($paymentArray);

        $logArray[] = array("policy_id" => $policy,
            "kind" => 'Policy payment was edited and approved by ' . Auth::user()->name . ' and amount is : ' . number_format($amount, 2),
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);

        $balancesheetEntry = DB::table('customer_balance_sheet')->where('id', $paymentId)->first();
        $mainArray = array('total_bill_amount' => floatval($amount),
            'bill_date' => date('Y-m-d', strtotime($request->get('bill_date'))));
        if ($balancesheetEntry && count(get_object_vars($balancesheetEntry)) > 0) {
            DB::table('customer_payments')->where('id', $balancesheetEntry->payment_id)->update($mainArray);
        }

        return back()->with(['success' => 'Successfully editited and approved  payment entry']);
    }
}
