<?php

namespace App\Http\Controllers\Collection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Controllers\Controller;
use Session;
use File;
use Excel;
use PHPExcel_Style_Fill;
use App\Http\Classes\Balancesheet;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

//use Barryvdh\DomPDF\Facade as PDF;

/**
 * Entry type - 1(Installment), 2(Endorsement),3(Payment),4(Open balance)
 */
class CollectionController extends Controller {

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function collectionfilter(Request $request) {
        $form['customerId'] = $request->get('customerId', 0);

        $form['customercode'] = trim($request->get('customercode') ?? 0);
        $form['insurer'] = ($request->has('insurer')) ? $request->get('insurer', 0) : 0;
        $form['startdate'] = ($request->has('startdate')) ? $request->get('startdate') : '';
        $form['enddate'] = ($request->has('enddate')) ? $request->get('enddate') : '';
        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';
        $form['policy'] = $request->get('policynumber', 0);
        $form['policyId'] = ($request->has('policyId')) ? $request->get('policyId') : '';
        $form['status'] = ($request->has('policy_status')) ? $request->get('policy_status') : '';
        $policyId = $form['policyId'];

        $allCustomers = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->where('c.status', '1')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('c.name')->pluck('c.name', 'c.id')->toArray();

        $allPolicies = DB::table('policies as p')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('p.id')->pluck('p.policy_number', 'p.policy_account_number')->toArray();

        $allClientcode = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->where('c.status', '1')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('c.name')->pluck('c.id', 'c.id')->toArray();

        $whereArray[] = '`balanceCalculation`.approved_status=1';
        $wheremainArray[] = '`customer_balance_sheet`.approved_status=1';
        $sessionWhereCondition = [];
        $bindmainArray = [];

        $bindArray = array();

        if ($form['customerId'] > 0 && $form['customerId'] != '') {
            // $query = $query->where('bs.customer_id', $form['customerId']);
            $whereArray[] = '`balanceCalculation`.customer_id=?';
            $wheremainArray[] = '`customer_balance_sheet`.customer_id=?';
            $bindArray[] = $form['customerId'];
            $bindmainArray[] = $form['customerId'];
            // $openBalance = $openBalance->where('bs.customer_id', $form['customerId']);
        }

        if ($form['customercode'] > 0 && $form['customercode'] != '') {
            // $query = $query->where('bs.customer_id', $form['customerId']);
            $whereArray[] = '`balanceCalculation`.customer_id=?';
            $wheremainArray[] = '`customer_balance_sheet`.customer_id=?';
            $bindArray[] = $form['customercode'];
            $bindmainArray[] = $form['customercode'];
            // $openBalance = $openBalance->where('bs.customer_id', $form['customerId']);
        }

        if ($policyId > 0 && $policyId != '') {
            // $query = $query->where('bs.customer_id', $form['customerId']);
            $whereArray[] = '`balanceCalculation`.account_number=?';
            $wheremainArray[] = '`customer_balance_sheet`.account_number=?';
            $bindArray[] = $policyId;
            $bindmainArray[] = $policyId;
            // $openBalance = $openBalance->where('bs.customer_id', $form['customerId']);
        }


        if ($form['startdate'] != '' && $form['enddate'] != '' && $form['inceptioncheck'] != '') {
            // $query = $query->whereBetween('bs.due_date', [date('Y-m-d', strtotime($form['startdate'])), date('Y-m-d', strtotime($form['enddate']))]);
            $sessionWhereCondition['betweenCondition']['bs.due_date'][] = $request->get('startdate');
            $sessionWhereCondition['betweenCondition']['bs.due_date'][] = $request->get('enddate');
            //  $openBalance = $openBalance->whereDate('bs.due_date', '<=', date('Y-m-d', strtotime($form['enddate'])));
            $whereArray[] = '`balanceCalculation`.due_date between ? and ?';
            $wheremainArray[] = '`customer_balance_sheet`.due_date between ? and ?';
            $bindArray[] = $request->get('startdate');
            $bindArray[] = $request->get('enddate');
            $bindmainArray[] = $form['startdate'];
            $bindmainArray[] = $form['enddate'];
        }
        if ($form['insurer'] > 0) {
            //$query = $query->where('bs.amount_type', $form['insurer']);
            //$openBalance = $openBalance->where('bs.amount_type', $form['insurer']);

            $whereArray[] = '`balanceCalculation`.insurer_id = ?';
            $wheremainArray[] = '`customer_balance_sheet`.insurer_id = ?';
            $bindArray[] = $form['insurer'];
            $bindmainArray[] = $form['insurer'];
        }

        if ($form['status'] != '') {

            if ($form['status'] == 0) {

                $whereArray[] = 'p.policy_status IN(?,?)';
                $wheremainArray[] = 'dp.policy_status IN(?,?)';
                $bindArray[] = 4;
                $bindArray[] = 5;
                $bindmainArray[] = 4;
                $bindmainArray[] = 5;
            } else {

                $whereArray[] = 'p.policy_status IN(?)';
                $wheremainArray[] = 'dp.policy_status IN(?)';
                $bindArray[] = 2;
                $bindmainArray[] = 2;
            }
        }



        //$collectionDetails= $openBalance->union($query)->get();
        if (count($whereArray) > 0) {
            $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
        }

        $querypart = "SELECT
  `balanceCalculation`.`id`,
    `balanceCalculation`.`credit_amount`,
        `balanceCalculation`.`credit_vat_amount`,
        `balanceCalculation`.`debit_amount`,
        `balanceCalculation`.`debit_vat_amount`,
        `balanceCalculation`.`due_date`,
        `balanceCalculation`.`Balance`,
        `balanceCalculation`.`balance1`,
        `balanceCalculation`.`transaction_date`,
        `balanceCalculation`.`entry_type`,
        `balanceCalculation`.`amount_type`,
        `balanceCalculation`.`description`,
        `balanceCalculation`.`account_number`,
         `balanceCalculation`.`endorsement_number`,
        `balanceCalculation`.`insurer_id`,
        `balanceCalculation`.`policy_id`,
        `balanceCalculation`.`approved_status`,
        `p`.`policy_number`,
        `c`.`name`,
        `c`.`id` as customerId,
        ins.insurer_name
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
        `customer_balance_sheet`.`transaction_date`,
        `customer_balance_sheet`.`entry_type`,
        `customer_balance_sheet`.`amount_type`,
        `customer_balance_sheet`.`description`,
        `customer_balance_sheet`.`account_number`,
        `customer_balance_sheet`.`endorsement_number`,
        `customer_balance_sheet`.`insurer_id`,
        `customer_balance_sheet`.`balance` as balance1,
         @balance := ifnull(@balance,0) 
                    + IFNULL(`customer_balance_sheet`.`debit_amount`, 0) 
                    + IFNULL(`customer_balance_sheet`.`debit_vat_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_vat_amount`, 0) AS Balance,

        `customer_balance_sheet`.`approved_status`
         
    FROM `customer_balance_sheet` CROSS JOIN (SELECT @balance := 0) AS var_init JOIN policies as dp on dp.id=`customer_balance_sheet`.policy_id ";

        if (count($whereArray) > 0) {

            $querypart .= " WHERE ";
            foreach ($wheremainArray as $key => $where) {
                if ($key == 0) {
                    $querypart .= $where;
                } else {
                    $querypart .= " AND " . $where;
                }
            }
            $querypart .= "  ORDER BY `customer_balance_sheet`.`due_date`,`customer_balance_sheet`.`id` desc
) AS `balanceCalculation` JOIN  policies as p ON p.id = `balanceCalculation`.policy_id JOIN customers as c ON c.id=`balanceCalculation`.customer_id JOIN insurer_details as ins on ins.id=`balanceCalculation`.insurer_id";

            $querypart .= " WHERE ";
            foreach ($whereArray as $key => $where) {
                if ($key == 0) {
                    $querypart .= $where;
                } else {
                    $querypart .= " AND " . $where;
                }
            }
        } else {
            $querypart .= "  ORDER BY `customer_balance_sheet`.`due_date`,`customer_balance_sheet`.`id` desc
) AS `balanceCalculation` JOIN  policies as p ON p.id = `balanceCalculation`.policy_id JOIN customers as c ON c.id=`balanceCalculation`.customer_id JOIN insurer_details as ins on ins.id=`balanceCalculation`.insurer_id";
        }

        $querypart .= " ORDER BY `balanceCalculation`.`due_date`,`balanceCalculation`.`id` desc";

        $bindMergeArray = array_merge($bindmainArray, $bindArray);

//echo $querypart;
//echo "###################";
//print_r($bindMergeArray);exit;

        $transactions = DB::select($querypart, $bindMergeArray);

        Session::put('collection_' . Auth::user()->id, $querypart);
        Session::put('collection_bind' . Auth::user()->id, json_encode($bindMergeArray));
        Session::put('collection_formdata' . Auth::user()->id, json_encode($form));

        ($form['inceptioncheck'] != '') ? Session::put('collection_end_date' . Auth::user()->id, $request->get('enddate')) : Session::put('collection_end_date' . Auth::user()->id, '');

        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Collection/collectionfilter', array('insuranceCompanies' => $insuranceCompany, 'formData' => $form, "collectionDetails" => collect($transactions), "allCustomers" => $allCustomers, 'allpolicies' => $allPolicies, 'allcodes' => $allClientcode));
    }

    /**
     * 
     * @return type
     */
    public function collectionfilterform() {
        Session::forget('collection_' . Auth::user()->id);
        Session::forget('collection_bind' . Auth::user()->id);
        Session::forget('collection_formdata' . Auth::user()->id);

        $allCustomers = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->where('c.status', '1')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('c.name')->pluck('c.name', 'c.id')->toArray();

        $allPolicies = DB::table('policies as p')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('p.id')->pluck('p.policy_number', 'p.policy_account_number')->toArray();

        $allClientcode = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->where('c.status', '1')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('c.name')->pluck('c.id', 'c.id')->toArray();

        $form = array();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Collection/collectionfilter', array('insuranceCompanies' => $insuranceCompany, 'formData' => $form, "allCustomers" => $allCustomers, 'allpolicies' => $allPolicies, 'allcodes' => $allClientcode));
    }

    /**
     * 
     * @return type
     */
    public function collectionExport() {

        $querypart = Session::get('collection_' . Auth::user()->id);
        $bindArray = json_decode(Session::get('collection_bind' . Auth::user()->id), true);
        $formData = json_decode(Session::get('collection_formdata' . Auth::user()->id), true);

        //$collectionDetails = $query->orderBy('bs.due_date')->get();
        if ($querypart != '') {

            $collectionDetails = DB::select($querypart, $bindArray);
        } else {
            $collectionDetails = DB::select("SELECT
  `balanceCalculation`.`id`,
    `balanceCalculation`.`credit_amount`,
        `balanceCalculation`.`credit_vat_amount`,
        `balanceCalculation`.`debit_amount`,
        `balanceCalculation`.`debit_vat_amount`,
        `balanceCalculation`.`due_date`,
        `balanceCalculation`.`Balance`,
        `balanceCalculation`.`balance1`,
        `balanceCalculation`.`transaction_date`,
        `balanceCalculation`.`entry_type`,
        `balanceCalculation`.`amount_type`,
        `balanceCalculation`.`description`,
        `balanceCalculation`.`account_number`,
         `balanceCalculation`.`endorsement_number`,
        `balanceCalculation`.`insurer_id`,
        `balanceCalculation`.`policy_id`,
        `balanceCalculation`.`approved_status`,
        `p`.`policy_number`,
        `c`.`name`,
        `c`.`id` as customerId,
        ins.insurer_name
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
        `customer_balance_sheet`.`transaction_date`,
        `customer_balance_sheet`.`entry_type`,
        `customer_balance_sheet`.`amount_type`,
        `customer_balance_sheet`.`description`,
        `customer_balance_sheet`.`account_number`,
        `customer_balance_sheet`.`endorsement_number`,
        `customer_balance_sheet`.`insurer_id`,
        `customer_balance_sheet`.`balance` AS `balance1`,
        @balance := ifnull(@balance,0) 
                    + IFNULL(`customer_balance_sheet`.`debit_amount`, 0) 
                    + IFNULL(`customer_balance_sheet`.`debit_vat_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_vat_amount`, 0) AS Balance,
        `customer_balance_sheet`.`approved_status`
    FROM `customer_balance_sheet` CROSS JOIN (SELECT @balance := 0) AS var_init WHERE `customer_balance_sheet`.`approved_status` = 1 
    ORDER BY `customer_balance_sheet`.`due_date`,`customer_balance_sheet`.`id` desc
) AS `balanceCalculation` JOIN  policies as p ON p.id = `balanceCalculation`.policy_id JOIN customers as c ON c.id=`balanceCalculation`.customer_id  JOIN insurer_details as ins on ins.id=`balanceCalculation`.insurer_id ORDER BY `balanceCalculation`.`due_date`,`balanceCalculation`.`id` desc");
        }

        Excel::create('collectiondata_' . date('Ymdhis'), function ($excel) use ($collectionDetails, $formData) {

            $excel->sheet('Collection', function ($sheet) use ($collectionDetails, $formData) {

                $sheet->loadView('Collection/collectiontable', array("collectionDetails" => $collectionDetails, 'formdata' => $formData));

                if (($formData['customerId'] > 0 || $formData['customercode'] > 0 || $formData['policyId'] > 0) && $formData["inceptioncheck"] == '') {


                    $sheet->getStyle('A8:M8')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));

                    $sheet->getStyle('A4:M4')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));
                } else if (($formData['customerId'] > 0 || $formData['customercode'] > 0 || $formData['policyId'] > 0) && $formData["inceptioncheck"] != '') {


                    $sheet->getStyle('A9:M9')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));

                    $sheet->getStyle('A5:M5')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));
                } else {

                    if ($formData["inceptioncheck"] != '') {

                        $sheet->getStyle('A8:M8')->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => '03A9F3')
                            )
                        ));
                    } else {

                        $sheet->getStyle('A7:M7')->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => '03A9F3')
                            )
                        ));
                    }
                }



                $sheet->setColumnFormat(array(//se formatea la columna a texto
                    'C' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER,
                    'D' => \PHPExcel_Style_NumberFormat::FORMAT_TEXT,
                    'G' => \PHPExcel_Style_NumberFormat::FORMAT_TEXT
                ));
            });
            $excel->getActiveSheet()->setShowGridlines(False);
        })->download('xlsx');
    }

    /**
     * Generate the pdf of the soa
     */
    public function collectionExportPdf() {
        ini_set('max_execution_time', 0);
        $querypart = Session::get('collection_' . Auth::user()->id);
        $bindArray = json_decode(Session::get('collection_bind' . Auth::user()->id), true);
        $formData = json_decode(Session::get('collection_formdata' . Auth::user()->id), true);

        //$collectionDetails = $query->orderBy('bs.due_date')->get();
        if ($querypart != '') {

            $collectionDetails = DB::select($querypart, $bindArray);
        } else {
            $collectionDetails = DB::select("SELECT
  `balanceCalculation`.`id`,
    `balanceCalculation`.`credit_amount`,
        `balanceCalculation`.`credit_vat_amount`,
        `balanceCalculation`.`debit_amount`,
        `balanceCalculation`.`debit_vat_amount`,
        `balanceCalculation`.`due_date`,
        `balanceCalculation`.`Balance`,
        `balanceCalculation`.`transaction_date`,
        `balanceCalculation`.`entry_type`,
        `balanceCalculation`.`amount_type`,
        `balanceCalculation`.`description`,
        `balanceCalculation`.`account_number`,
         `balanceCalculation`.`endorsement_number`,
        `balanceCalculation`.`insurer_id`,
        `balanceCalculation`.`policy_id`,
        `balanceCalculation`.`approved_status`,
        `p`.`policy_number`,
        `c`.`name`,
        `c`.`id` as customerId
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
        `customer_balance_sheet`.`transaction_date`,
        `customer_balance_sheet`.`entry_type`,
        `customer_balance_sheet`.`amount_type`,
        `customer_balance_sheet`.`description`,
        `customer_balance_sheet`.`account_number`,
        `customer_balance_sheet`.`endorsement_number`,
        `customer_balance_sheet`.`insurer_id`,
       
        `customer_balance_sheet`.`approved_status`,
        @balance := ifnull(@balance,0) 
                    + IFNULL(`customer_balance_sheet`.`debit_amount`, 0) 
                    + IFNULL(`customer_balance_sheet`.`debit_vat_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_amount`, 0) 
                    - IFNULL(`customer_balance_sheet`.`credit_vat_amount`, 0) AS Balance
    FROM `customer_balance_sheet` CROSS JOIN (SELECT @balance := 0) AS var_init WHERE `customer_balance_sheet`.`approved_status` = 1 
    ORDER BY `customer_balance_sheet`.`due_date`,`customer_balance_sheet`.`id` desc
) AS `balanceCalculation` JOIN  policies as p ON p.id = `balanceCalculation`.policy_id JOIN customers as c ON c.id=`balanceCalculation`.customer_id ORDER BY `balanceCalculation`.`due_date`,`balanceCalculation`.`id` desc");
        }
        $filepath = storage_path('app/public/uploads/Collectionreport');
        $dateobj = date('Ymdhis');
        File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
        $filename = 'SOAreport' . "_" . $dateobj . '.pdf';

        $data = array("collectionDetails" => $collectionDetails, 'formData' => $formData);
        ini_set('memory_limit', '512M');

        PDF::loadView('Collection/collectiondatapdf', $data)
                ->setPaper('a4', 'landscape')
                ->save($filepath . '/' . $filename);

        return response()->download($filepath . '/' . $filename)->deleteFileAfterSend(true);
    }

    /**
     * 
     */
    public function customerCollectionData() {
        $query = DB::table('customer_balance_sheet as bs')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->leftJoin('policies as p', 'p.id', '=', 'bs.policy_id')->select('bs.customer_id as customerId', 'c.name as customerName', 'ins.insurer_name', 'p.policy_number', DB::raw("SUM(bs.credit_amount) as creditAmount"), DB::raw("SUM(bs.debit_amount) as debitAmount"), DB::raw("SUM(bs.credit_vat_amount) as creditvatAmount"), DB::raw("SUM(bs.debit_vat_amount) as debitvatAmount"), 'bs.description', 'bs.due_date', 'bs.paid_date', DB::raw("(case bs.amount_type when 1 then 'Debit' when 2 then 'Credit'  end) AS amountType"), 'bs.amount_type', 'p.policy_number')->groupBy('bs.customer_id')->get();
    }

    /**
     * 
     * @return type
     */
    public function listOpenBalanceEntry() {
        $openbalanceDetails = DB::table('customer_balance_sheet as bs')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'bs.description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id')->where('bs.entry_type', '=', '4')->orderBy('bs.transaction_date')->get();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $form = array();
        return view('Collection/openbalancelist', array('insuranceCompanies' => $insuranceCompany, 'openbalancedetails' => $openbalanceDetails, 'formData' => $form));
    }

    /**
     * 
     * @return type
     */
    public function listpayments() {
        $paymentDetails = DB::table('customer_balance_sheet as bs')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'bs.description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id')->where('bs.entry_type', '=', '3')->orderBy('bs.transaction_date')->get();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Collection/paymentlist', array('insuranceCompanies' => $insuranceCompany, 'paymentdetails' => $paymentDetails));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function deleteBalancesheet(Request $request) {
        $deleteId = $request->get('deleteId');
        $deleteValue = DB::table('customer_balance_sheet')->where('id', $deleteId)->first();
        DB::table('customer_balance_sheet')->where('id', $deleteId)->delete();
        $logArray[] = array("policy_id" => $deleteValue->policy_id,
            "kind" => 'Policy payment entry  detail was deleted',
            "edited_by" => Auth::user()->id,
            "oldvalue" => 'Amount:' . number_format($deleteValue->credit_amount, 2),
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);

        Session::flash('success', 'Successfully deleted entry!!!!');
        return response()->json(array('status' => true));
    }

    public function openbalanceentryForm() {

        return view('Collection/openbalanceenterform');
    }

    /**
     * 
     * @return type
     */
    public function paymententryForm() {

        return view('Collection/paymententerform');
    }

    /**
     * Save payment details
     * @param Request $request
     * @return type
     */
    public function savepaymentEntry(Request $request) {

        try {
            DB::beginTransaction();
            $balancesheet = new Balancesheet();
            $parentId = $balancesheet->getParentId($request->get('customerId'));
            if ($request->get('policynumber') > 0 && $request->get('customerId') > 0 && is_numeric($request->get('amount'))) {
                $installmentDetail = DB::table('policy_intallment as pi')->join('policies as p', 'p.id', '=', 'pi.policy_id')->join('customers as c', 'c.id', '=', 'p.customer_id')->where('pi.policy_id', $request->get('policynumber'))->where('installment_type', 1)->select('pi.amount', 'p.customer_id', 'pi.due_date', 'pi.vat_amount', 'p.insurer_id', 'pi.policy_id', 'pi.start_date', 'p.policy_number', 'p.id as policyId', 'p.policy_type', 'p.product_id', 'p.policy_count', 'p.start_date', 'pi.id as installmentId', 'p.issue_date', 'p.policy_account_number')->where('pi.installment_type', 1)->first();
                $insertArray = array('customer_id' => $installmentDetail->customer_id,
                    'policy_id' => $installmentDetail->policy_id,
                    'insurer_id' => $installmentDetail->insurer_id,
                    'created_by' => Auth::user()->id,
                    'created_date' => date('Y-m-d H:i'),
                    'description' => $request->get('description'),
                    'credit_amount' => floatval($request->get('amount')),
                    'entry_type' => '3',
                    'due_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                    'issue_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                    'amount_type' => 2,
                    'parent_customer_id' => $parentId,
                    'account_number' => $installmentDetail->policy_account_number,
                    'transaction_date' => date('Y-m-d', strtotime($request->get('transactiondate')))
                );
                DB::table('customer_balance_sheet')->insert($insertArray);
                $balancesheet->updateallBalanceentry($installmentDetail->policy_account_number);
                return back()->with(['success' => 'Successfully insert payment entry for ' . $request->get('customername')]);
            } else {
                return back()->with(['error' => 'Something went wrong!!! ']);
            }
            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            \Log::error('Payment entry error: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
            return back()->with(['error' => 'Something went wrong!!! ']);
        }
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveopenbalanceEntry(Request $request) {
        try {
            DB::beginTransaction();
            $balancesheet = new Balancesheet();
            $parentId = $balancesheet->getParentId($request->get('customerId'));
            if ($request->get('policynumber') > 0 && $request->get('customerId') > 0) {
                $installmentDetail = DB::table('policy_intallment as pi')->join('policies as p', 'p.id', '=', 'pi.policy_id')->join('customers as c', 'c.id', '=', 'p.customer_id')->where('pi.policy_id', $request->get('policynumber'))->where('installment_type', 1)->select('pi.amount', 'p.customer_id', 'pi.due_date', 'pi.vat_amount', 'p.insurer_id', 'pi.policy_id', 'pi.start_date', 'p.policy_number', 'p.id as policyId', 'p.policy_type', 'p.product_id', 'p.policy_count', 'p.start_date', 'pi.id as installmentId', 'p.issue_date', 'p.policy_account_number')->where('pi.installment_type', 1)->first();

                if ($request->get('debit_amount') > 0 && is_numeric($request->get('debit_amount'))) {
                    $insertArray = array('customer_id' => $installmentDetail->customer_id,
                        'policy_id' => $installmentDetail->policy_id,
                        'insurer_id' => $installmentDetail->insurer_id,
                        'created_by' => Auth::user()->id,
                        'created_date' => date('Y-m-d H:i'),
                        'description' => $request->get('description'),
                        'debit_amount' => floatval($request->get('debit_amount')),
                        'entry_type' => '4',
                        'due_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                        'issue_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                        'amount_type' => 1,
                        'parent_customer_id' => $parentId,
                        'account_number' => $installmentDetail->policy_account_number,
                        'transaction_date' => date('Y-m-d', strtotime($request->get('transactiondate')))
                    );
                } else if ($request->get('credit_amount') > 0 && is_numeric($request->get('credit_amount'))) {
                    $insertArray = array('customer_id' => $installmentDetail->customer_id,
                        'policy_id' => $installmentDetail->policy_id,
                        'insurer_id' => $installmentDetail->insurer_id,
                        'created_by' => Auth::user()->id,
                        'created_date' => date('Y-m-d H:i'),
                        'description' => $request->get('description'),
                        'credit_amount' => floatval($request->get('credit_amount')),
                        'entry_type' => '4',
                        'due_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                        'issue_date' => date('Y-m-d', strtotime($request->get('transactiondate'))),
                        'amount_type' => 2,
                        'parent_customer_id' => $parentId,
                        'account_number' => $installmentDetail->policy_account_number,
                        'transaction_date' => date('Y-m-d', strtotime($request->get('transactiondate')))
                    );
                }
                DB::table('customer_balance_sheet')->insert($insertArray);
                $balancesheet->updateallBalanceentry($installmentDetail->policy_account_number);
                return back()->with(['success' => 'Successfully insert open balance entry for ' . $request->get('customername')]);
            } else {
                return back()->with(['error' => 'Something went wrong!!! ']);
            }
            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            \Log::error('Balancesheet update error after payment entry: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
            return back()->with(['error' => 'Something went wrong!!! ']);
        }
    }

    /**
     * 
     * @param Request $request
     */
    public function openBalanceFilter(Request $request) {
        $form['customerId'] = $request->get('customerId', 0);

        $form['startdate'] = ($request->has('startdate')) ? $request->get('startdate') : '';
        $form['enddate'] = ($request->has('enddate')) ? $request->get('enddate') : '';
        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';
        $policyId = $request->get('policynumber', 0);
        $query = DB::table('customer_balance_sheet as bs')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'bs.description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id')->where('bs.entry_type', '=', '4');
        if ($form['customerId'] > 0) {
            $query = $query->where('bs.customer_id', $form['customerId']);
        }
        if ($policyId > 0) {
            $query = $query->where('bs.account_number', $policyId);
        }


        if ($form['startdate'] != '' && $form['enddate'] != '' && $form['inceptioncheck'] != '') {
            $query = $query->whereBetween('bs.transaction_date', [date('Y-m-d', strtotime($form['startdate'])), date('Y-m-d', strtotime($form['enddate']))]);
        }

        $openbalanceDetails = $query->orderBy('bs.transaction_date')->get();

        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Collection/openbalancelist', array('insuranceCompanies' => $insuranceCompany, 'openbalancedetails' => $openbalanceDetails, 'formData' => $form));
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
        $policyId = $request->get('policynumber', 0);
        $query = DB::table('customer_balance_sheet as bs')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'bs.description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id')->where('bs.entry_type', '=', '3');
        if ($form['customerId'] > 0) {
            $query = $query->where('bs.customer_id', $form['customerId']);
        }
        if ($policyId > 0) {
            $query = $query->where('bs.account_number', $policyId);
        }


        if ($form['startdate'] != '' && $form['enddate'] != '' && $form['inceptioncheck'] != '') {
            $query = $query->whereBetween('bs.transaction_date', [date('Y-m-d', strtotime($form['startdate'])), date('Y-m-d', strtotime($form['enddate']))]);
        }

        $paymentDetails = $query->orderBy('bs.transaction_date')->get();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Collection/paymentlist', array('insuranceCompanies' => $insuranceCompany, 'paymentdetails' => $paymentDetails, 'formData' => $form));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getPolicyaccount(Request $request) {

        $whereArray[] = ['customer_id', '=', $request->get('customer_id')];
        $allFlag = $request->get('allFlag', false);
        $activeFlag = $request->get('activeFlag', false);

        $selectedOption = $request->get('selectedoption');
        if ($activeFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2, 4, 5])->groupBy('policy_account_number')->get();
        } else if ($allFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2])->get();
        } else {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [1, 2, 4, 5])->get();
        }


        $optionstring = '<option value="">-- Select policy--</option>';
        if (count($allPolicies) > 0) {
            foreach ($allPolicies as $policies) {
                if ($selectedOption == $policies->id) {
                    $optionstring .= "<option value='" . $policies->policy_account_number . "' selected='selected'>" . $policies->policy_number . "</option>";
                } else {
                    $optionstring .= "<option value='" . $policies->policy_account_number . "'>" . $policies->policy_number . "</option>";
                }
            }
        }

        return response()->json(array('status' => true, 'optionstring' => $optionstring));
    }

    /**
     * To get the policies account number of a client
     * @param Request $request
     * @return type
     */
    public function getClientPoliciesaccountnumber(Request $request) {

        $whereArray[] = ['customer_id', '=', $request->get('customer_id')];
        $allFlag = $request->get('allFlag', false);
        $activeFlag = $request->get('activeFlag', false);

        $selectedOption = $request->get('selectedoption');
        if ($activeFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2])->get();
        } else if ($allFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2, 4, 5])->get();
        } else {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [1, 2, 4, 5])->get();
        }


        $optionstring = '<option value="">-- Select policy--</option>';
        if (count($allPolicies) > 0) {
            foreach ($allPolicies as $policies) {
                if ($selectedOption == $policies->id) {
                    $optionstring .= "<option value='" . $policies->policy_account_number . "' selected='selected'>" . $policies->policy_number . "</option>";
                } else {
                    $optionstring .= "<option value='" . $policies->policy_account_number . "'>" . $policies->policy_number . "</option>";
                }
            }
        }

        return response()->json(array('status' => true, 'optionstring' => $optionstring));
    }
}
