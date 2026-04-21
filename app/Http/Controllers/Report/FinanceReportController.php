<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Classes\FinanceFiltter;
use PHPExcel_Style_Fill;
use Session;
use Excel;
use Illuminate\Support\Facades\Log;

class FinanceReportController extends Controller {
    private $filepath;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');
    }
    /**
     * 
     * @return type
     */
    public function invoiceDetails() {
        $statusArray = array('0' => 'Invoice created', '1' => 'Paid');
        Session::forget('invoicefilter_' . Auth::user()->id);

        return view('Reports/financeinvoice', array('statusArray' => $statusArray));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function invoiceFilter(Request $request) {

        $filterObj = new FinanceFiltter();
        $filteredResult = $filterObj->getFinanceRequest($request);

        $statusArray = array('0' => 'Invoice created', '1' => 'Paid');
        $data = array('statusArray' => $statusArray, "invoiceDetails" => $filteredResult);

        return view('Reports/financeinvoice', $data);
    }

    /**
     * 
     */
    public function invoiceExport() {

        $filterObj = new FinanceFiltter();
        $request = array();
        $filteredResult = $filterObj->getFinanceRequest($request, true);
        $requestArray[] = array('Invoice No:', 'Customer', 'Policy', 'Invoice date', 'Invoice amount', 'Status', 'Last action', 'Last action date', 'Remarks', 'Payment date');

        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Invoice No:' => $result->invoiceId,
                'Customer' => $result->name,
                'Policy' => $result->policy_number,
                'Invoice date' => date('d-m-Y', strtotime($result->invoice_due_date)),
                'Invoice amount' => round(floatval($result->invoice_sum), 2),
                'Status' => $result->invoiceStatusString,
                'Last action' => $result->lastAction,
                'Last action date' => ($result->lastactionDate != '') ? date('d-m-Y', strtotime($result->lastactionDate)) : '',
                'Remarks' => $result->remarks,
                'Payment date' => ($result->paymentDate != '') ? date('d-m-Y', strtotime($result->paymentDate)) : ''
            );
        }

        $filename = 'invoicerequestdata_' . date('YmdHis')."_".Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Invoice request details');
            $excel->sheet('Invoice', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);
       
        
         exportLogentry(20,$filename.".xlsx");
        
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    public function productionDetails() {
        $statusArray = array('0' => 'Policy', '1' => 'Endorsement');
        $form = array();
        Session::forget('financeproduction_' . Auth::user()->id);
        Session::forget('financeendorsement_' . Auth::user()->id);
        Session::forget('financeproductionall_' . Auth::user()->id);
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        //salesperson
        $salesPerson = DB::table('users')->distinct()->where('status', '1')->where('user_type', "=",'user')->where('roles', 'like', "%ROLE_SALES%")->where('department', 'like',  "sales%")   ->orderBy('name')->pluck('name', 'id')->toArray();
        //Products
        $products = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('product_name')->pluck('product_name', 'id')->toArray();
        return view('Reports/financeproduction', array('statusArray' => $statusArray, 'insuranceCompanies' => $insuranceCompany, 'formData' => $form, 'salesperson' => $salesPerson, 'products' => $products));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function productionFilter(Request $request) {

        $filterObj = new FinanceFiltter();
        $filterObj->officearray =  Auth::user()->getOfficeFlag();
        $form = array();
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $form['inceptionStart'] = $request->get('ins_startDate');
        $form['inceptionEnd'] = $request->get('ins_endDate');
        $form['endStart'] = $request->get('end_startDate');
        $form['endEnddate'] = $request->get('end_endDate');
        $form['customerId'] = $request->get('customerId');
        $form['status'] = ($request->has('post_status')) ? $request->get('post_status') : '';
        $form['insurer'] = ($request->has('insurer')) ? $request->get('insurer') : '';
        $form['startdate'] = ($request->has('startdate')) ? $request->get('startdate') : '';
        $form['enddate'] = ($request->has('enddate')) ? $request->get('enddate') : '';
        $form['salesperson'] = ($request->has('salesperson')) ? $request->get('salesperson') : '';
        $form['product'] = ($request->has('product')) ? $request->get('product') : '';

        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';
        $form['duedatecheck'] = ($request->has('duedatecheck')) ? $request->get('duedatecheck') : '';
        $form['enddatecheck'] = ($request->has('enddatecheck')) ? $request->get('enddatecheck') : '';

        if ($form['customerId'] > 0) {
            $customerDetails = DB::table('customers')->where('id', $form['customerId'])->select('name')->first();
            $form['customerName'] = $customerDetails->name;
        }

        if ($request->get('search') == '') {
            $form['customerId'] = 0;
        }

        $filteredResult = $filterObj->getProductionRequest($request, 'financeproduction_');
        $endorsementDetails = $filterObj->getEndorsementRequest($request, 'financeendorsement_');
        $mergeDetails = $filterObj->getAllInstallmentDetails($request, 'financeproductionall_');

        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $statusArray = array('0' => 'Policy', '1' => 'Endorsement');
        //salesperson
      
        $salesPerson = DB::table('users')->distinct()->where('status', '1')->where('user_type', "=",'user')->where('roles', 'like', "%ROLE_SALES%")->where('department', 'like',  "sales%")   ->orderBy('name')->pluck('name', 'id')->toArray();
        //Products
        $products = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('product_name')->pluck('product_name', 'id')->toArray();

        $data = array('statusArray' => $statusArray, "productionDetails" => $filteredResult, 'endorsementDetails' => $endorsementDetails, 'allDetails' => $mergeDetails, 'insuranceCompanies' => $insuranceCompany, 'formData' => $form, 'salesperson' => $salesPerson, 'products' => $products);

        return view('Reports/financeproduction', $data);
    }

    private function comparisondate($a, $b) {
        return strcmp($a["expirydate"], $b["expirydate"]);
    }

    /**
     * 
     */
    public function productionExport() {

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filterObj = new FinanceFiltter();
        $request = array();
        $filterObj->officearray =  Auth::user()->getOfficeFlag();
        Log::info('export calling', ['data' => 'calling']);
        $filteredResult = $filterObj->getProductionRequest($request, 'financeproduction_', true);
        $endorsementDetails = $filterObj->getEndorsementRequest($request, 'financeendorsement_', true);
        $mergeDetails = $filterObj->getAllInstallmentDetails($request, 'financeproductionall_', true);
        //find the maximum number of saleperson count
        $maxSalespersonCount = DB::table('policies as p')->join('policy_salesperson as ps', 'ps.policy_id', '=', 'p.id')->select(DB::raw("count(ps.salesperson_id) as maxCount"))->groupBy('ps.policy_id')->orderBy('maxCount', 'desc')->first();

        $requestArray[] = array('Policy no:', 'Type', 'Product','Product Arabic', 'Customer', 'Id code', 'Insurer', 'Insurer Arabic', 'Inception date', 'End date', 'Due date', 'Issue date', 'Gross amount', 'Additional fee', 'Vat', 'Total amount', 'Commission', 'Commision amount', 'Commission vat', 'Unpaid', 'Collects', 'Renewal status', 'No.of objects', 'Email', 'Phone', 'Mobile', 'Province', 'Region', 'City','Assigned By');
        $endorsementArray[] = array('Policy no:', 'Type', 'Product','Product Arabic', 'Endorsement number',  'Endorsement type'   ,'Customer', 'Insurer', 'Insurer Arabic', 'Inception date', 'End date', 'Due date', 'Issue date', 'Gross amount','Additional fee', 'Vat', 'Total amount', 'Commission', 'Commision amount', 'Commission vat', 'Unpaid', 'Collects', 'Renewal status', 'Province', 'Region', 'City','Assigned By');
        $AllListArray[] = array('Policy no:', 'Policy type', 'Product','Product Arabic', 'Endorsement number', 'Type', 'Customer', 'Insurer', 'Insurer Arabic', 'Inception date', 'Inception month', 'End date', 'Due date', 'Issue date', 'Issue month', 'Gross amount', 'Additional fee', 'Vat', 'Total amount', 'Commission', 'Commision amount', 'Commission vat', 'Unpaid', 'Collects', 'Renewal status', 'Province', 'Region', 'City', 'Assigned By');
        for ($i = 1; $i <= $maxSalespersonCount->maxCount; $i++) {
            array_push($requestArray[0], 'Saleperson_' . $i, 'Sale commission_' . $i, 'Commission amount_' . $i);
            array_push($endorsementArray[0], 'Saleperson_' . $i, 'Sale commission_' . $i, 'Commission amount_' . $i);
            array_push($AllListArray[0], 'Saleperson_' . $i, 'Sale commission_' . $i, 'Commission amount_' . $i);
        }
        

        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $loopCount = 1;
        foreach ($filteredResult as $result) {
            $commission = ($result->commision > 0) ? $result->commision : 0;
            $salepersonDetailArray = json_decode($result->salesPerson, true);

            $requestArray [$loopCount] = array(
                'Policy no:' => $result->policy_number,
                'Type' => $result->policyType,
                'Product' => $result->productName,
                'Product Arabic'=>$result->product_name_ar,
                'Customer' => $result->customerName,
                'Id code' => $result->idCode,
                'Insurer' => $result->insurer_name,
                'Insurer Arabic' =>$result->insurer_name_ar,
                'Inception date' => date('d-m-Y', strtotime($result->inceptiondate)),
                'End date' => date('d-m-Y', strtotime($result->expirydate)),
                'Due date' => date('d-m-Y', strtotime($result->endorsementDuedate)),
                'Issue date' => date('d-m-Y', strtotime($result->policyissuedate)),
                'Gross amount' => number_format(round(floatval($result->premiumAmount), 2), 2),
                'Additional fee' => number_format(round(floatval($result->additionalFee), 2), 2),
                'Vat' => number_format(round(floatval($result->policyvatAmount), 2), 2),
                'Total amount' => number_format(round(floatval($result->policyvatAmount) + floatval($result->premiumAmount) + floatval($result->additionalFee), 2), 2),
                'Commission' => $result->commision,
                'Commission amount' => $result->salesCommissionamount,
                'Commission vat' => number_format(round(floatval(($result->premiumAmount * $commission) / 100), 2) * .15, 2),
                'Unpaid' => number_format(round(floatval($result->policyvatAmount) + floatval($result->premiumAmount) + floatval($result->additionalFee), 2), 2),
                'Collects' => $result->collectionType,
                'Renewal status' => ($result->sales_type == 2) ? 'Renewal' : 'New',
                'No.of objects' => ($result->no_of_members !== null) ? $result->no_of_members : '',
                'Email' => $result->customerEmail,
                'Phone' => $result->customerPhone,
                'Mobile' => $result->customerMobile,
                'Province' => $result->province,
                'Region' => $result->region,
                'City' => $result->city,
                'Assigned By' =>$result->assignedby
            );
            $key = 1;
            if ($result->salesPerson != '' && count($salepersonDetailArray) > 0) {
                foreach ($salepersonDetailArray as $salepersons) {
                    $requestArray[$loopCount]['Saleperson_' . $key] = ($salepersons['status'] == 2) ? $salepersons['name'] : 'Waiting for approval';
                    $requestArray[$loopCount]['Sale commission_' . $key] = ($salepersons['status'] == 2) ? $salepersons['commission'] : 'Waiting for approval';
                    $requestArray[$loopCount]['Commission amount_' . $key] = ($salepersons['status'] == 2) ? number_format(round(floatval($salepersons['amount']), 2), 2) : 'Waiting for approval';
                    $key++;
                }
            }


            $loopCount++;
        }

        $eloopcount = 1;

        foreach ($endorsementDetails as $result) {
            
            $commission = ($result->commision > 0) ? $result->commision : 0;

            $endorsementArray [$eloopcount] = array(
                'Policy no:' => $result->policy_number,
                'Type' => $result->policyType,
                'Product' => $result->product_name,
                'Product Arabic'=>$result->product_name_ar,
                'Endorsement number' => ($result->endorsement_number != '') ? $result->endorsement_number : '',
                'Endorsement type' =>($result->typeString != '') ? $result->typeString : '',
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Insurer Arabic' =>$result->insurer_name_ar,
                'Inception date' => date('d-m-Y', strtotime($result->endorsementIssuedate)),
                'End date' => (date('d-m-Y', strtotime($result->expirydate))),
                'Due date' => date('d-m-Y', strtotime($result->endorsementDuedate)),
                'Issue date' => date('d-m-Y', strtotime($result->endorsementIssuedate)),
                'Gross amount' => number_format(round(floatval($result->premiumAmount), 2), 2),
                'Additional fee' => number_format(round(floatval($result->additional_amount), 2), 2), 
                'Vat' => number_format(round(floatval($result->endorsementvatAmount), 2), 2),
                'Total amount' => number_format(round(floatval($result->endorsementvatAmount) + floatval($result->premiumAmount)+floatval($result->additional_amount), 2), 2),
                'Commission' => $result->commision,
                'Commision amount' => $result->salesCommissionamount,
                'Commission vat' => number_format(round(floatval(($result->premiumAmount * $commission) / 100), 2) * .15, 2),
                'Unpaid' => number_format(round(floatval($result->endorsementvatAmount) + floatval($result->premiumAmount), 2), 2),
                'Collects' => $result->collectionType,
                'Renewal status' => ($result->sales_type == 2) ? 'Renewal' : 'New',
                'Province' => $result->province,
                'Region' => $result->region,
                'City' => $result->city,
                'Assigned By' =>$result->assignedby
            );
            $salepersonDetailArray = json_decode($result->salesPerson, true);

            $key = 1;
            if ($result->salesPerson != '' && count($salepersonDetailArray) > 0) {
                foreach ($salepersonDetailArray as $salepersons) {
                    $endorsementArray[$eloopcount]['Saleperson_' . $key] = ($salepersons['status'] == 2) ? $salepersons['name'] : 'Waiting for approval';
                    $endorsementArray[$eloopcount]['Sale commission_' . $key] = ($salepersons['status'] == 2) ? $salepersons['commission'] : 'Waiting for approval';
                    $endorsementArray[$eloopcount]['Commission amount_' . $key] = ($salepersons['status'] == 2) ? number_format(round(floatval($salepersons['amount']), 2), 2) : 'Waiting for approval';
                    $key++;
                }
            }


            $eloopcount++;
        }

        $i = 1;
        $mergeloopcount = 1;
        foreach ($mergeDetails as $result) {
            $commission = ($result->commision > 0) ? $result->commision : 0;
            $AllListArray [$mergeloopcount] = array(
                'Policy no:' => $result->policy_number,
                'Policy type' => $result->policyType,
                'Product' => $result->product_name,
                 'Product Arabic'=>$result->product_name_ar,
                'Endorsement number' => ($result->endorsementId != '') ? $result->endorsement_number : '',
                'Type' => ($result->insType == 2) ? 'Endorsement' : 'Installment',
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Insurer Arabic' =>$result->insurer_name_ar,
                'Inception date' => date('d-m-Y', strtotime($result->beginDate)),
                'Inception month' => date('F-Y', strtotime($result->beginDate)),
                'End date' => (date('d-m-Y', strtotime($result->expirydate))),
                'Due date' => date('d-m-Y', strtotime($result->dueDate)),
                'Issue date' => date('d-m-Y', strtotime($result->ppeIssue)),
                'Issue month' => date('F-Y', strtotime($result->ppeIssue)),
                'Gross amount' => number_format(round(floatval($result->premiumAmount), 2), 2),
                'Additional fee' => number_format(round(floatval($result->additionalFee), 2), 2),
                'Vat' => number_format(round(floatval($result->vatAmount), 2), 2),
                'Total amount' => number_format(round(floatval($result->premiumAmount) + floatval($result->vatAmount) + floatval($result->additionalFee), 2), 2),
                'Commission' => $result->commision,
                'Commision amount' => $result->salesCommissionamount,
                'Commission vat' => number_format(round(floatval(($result->premiumAmount * $commission) / 100), 2) * .15, 2),
                'Unpaid' => number_format(round(floatval($result->vatAmount) + floatval($result->premiumAmount) + floatval($result->additionalFee), 2), 2),
                'Collects' => $result->collectionType,
                'Renewal status' => ($result->sales_type == 2) ? 'Renewal' : 'New',
                'Province' => $result->province,
                'Region' => $result->region,
                'City' => $result->city,
                'Assigned By' =>$result->assignedby
            );

            $salepersonDetailArray = json_decode($result->salesPerson, true);

            $key = 1;
            if ($result->salesPerson != '' && count($salepersonDetailArray) > 0) {
                foreach ($salepersonDetailArray as $salepersons) {
                    $AllListArray[$mergeloopcount]['Saleperson_' . $key] = ($salepersons['status'] == 2) ? $salepersons['name'] : 'Waiting for approval';
                    $AllListArray[$mergeloopcount]['Sale commission_' . $key] = ($salepersons['status'] == 2) ? $salepersons['commission'] : 'Waiting for approval';
                    $AllListArray[$mergeloopcount]['Commission amount_' . $key] = ($salepersons['status'] == 2) ? number_format(round(floatval($salepersons['amount']), 2), 2) : 'Waiting for approval';
                    $key++;
                }
            }


            $mergeloopcount++;
        }

               
        $filename = 'financeproductiondata_' . round(microtime(true) * 1000)."_".Auth::user()->id;
        
        Excel::create($filename, function ($excel) use ($requestArray, $endorsementArray, $AllListArray) {
            $excel->setTitle('Production details');
            $excel->sheet('Policies', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));

                $sheet->row(1, function ($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
                      $sheet->setColumnFormat(array(//se formatea la columna a texto
                    'M' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'N' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'O' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'P' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'R' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'S' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'T' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'AG' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    
                ));
            });

            //Renewal sheet creation area
            $excel->sheet('Endorsement', function ($sheet) use ($endorsementArray) {
                $sheet->fromArray($endorsementArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
                      $sheet->setColumnFormat(array(//se formatea la columna a texto
                  'M' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'N' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'O' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'P' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'R' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'S' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'T' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'AC' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    
                ));
            });       //Renewal sheet creation area
            $excel->sheet('All', function ($sheet) use ($AllListArray) {
                $sheet->fromArray($AllListArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));

                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
                $sheet->setColumnFormat(array(//se formatea la columna a texto
                    'P' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'Q' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'R' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'S' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'U' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'V' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'W' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    'AF' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    
                ));
                
            });
        })->store('xlsx', $this->filepath);
        
       
        exportLogentry(6,$filename.".xlsx");
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return type
     */
    public function installmentDetails() {
        $statusArray = array('0' => 'Unpaid', '1' => 'Paid');
        $form = array();
        $policyTypeArray = array('1' => 'General', '2' => 'Medical', '3' => 'Motor');
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        Session::forget('financeinstallment_' . Auth::user()->id);

        return view('Reports/financeinstallment', array('statusArray' => $statusArray, 'typeArray' => $policyTypeArray, 'insurer' => $insuranceCompany, 'formData' => $form));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function installmentFilter(Request $request) {

        $filterObj = new FinanceFiltter();
        $form = array();

        $form['endStart'] = $request->get('startDate');
        $form['endEnd'] = $request->get('endDate');
        $form['customerId'] = $request->get('customerId');
        $form['ptype'] = ($request->has('policy_type')) ? $request->get('policy_type') : '';
        $form['insurer'] = ($request->has('insurer')) ? $request->get('insurer') : '';

        if ($form['customerId'] > 0) {
            $customerDetails = DB::table('customers')->where('id', $form['customerId'])->select('name')->first();
            $form['customerName'] = $customerDetails->name;
        }

        if ($request->get('search') == '') {
            $form['customerId'] = 0;
        }
        $policyTypeArray = array('1' => 'General', '2' => 'Medical', '3' => 'Motor');
        $filteredResult = $filterObj->getInstallmentRequest($request);
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $statusArray = array(0 => 'Unpaid', 1 => 'Paid');
        $data = array('statusArray' => $statusArray, "installmentDetails" => $filteredResult, 'typeArray' => $policyTypeArray, 'insurer' => $insuranceCompany, 'formData' => $form);

        return view('Reports/financeinstallment', $data);
    }

    /**
     * 
     */

    /**
     * 
     */
    public function installmentExport() {

        $filterObj = new FinanceFiltter();
        $request = array();
        $filteredResult = $filterObj->getInstallmentRequest($request, true);

        $requestArray[] = array('Policy no:', 'Installment No:', 'Insurer', 'Customer', 'Product', 'End date', 'Due date', 'Amount', 'Vat', 'Vat amount', 'Total amount', 'Status');

        //getall installment of policy
        $allInstallmentDetails = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($join) {
                            $join->on('im.policy_id', '=', 'p.id');
                            $join->whereIn('p.policy_status', [2, 4, 5]);
                        })
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'p.product_id')
                        ->select('p.id as mainId', 'im.id as insId')
                        ->where('im.installment_type', '=', 1)->orderBy('im.due_date')->get();

        $policyInstallmentArray = array();
        foreach ($allInstallmentDetails as $installment) {
            $policyInstallmentArray[$installment->mainId][] = $installment->insId;
        }

        foreach ($filteredResult as $result) {

            $policyarray = $policyInstallmentArray[$result->mainId];

            $installmentNo = array_search($result->insId, $policyarray); // $key = 2;


            $requestArray [] = array(
                'Policy no:' => $result->policy_number,
                'Installment No:' => $installmentNo + 1,
                'Insurer' => $result->insurer_name,
                'Customer' => $result->customerName,
                'Product' => $result->product_name,
                'End date' => ($result->instEnddate !== null) ? date('d-m-Y', strtotime($result->instEnddate)) : date('d-m-Y', strtotime($result->instEnddate)),
                'Due date' => ($result->instDuedate !== null) ? date('d-m-Y', strtotime($result->instDuedate)) : date('d-m-Y', strtotime($result->instDuedate)),
                'Amount' => number_format(round(floatval($result->instAmount), 2), 2),
                'Vat (Perventage)' => $result->instvatpercentage,
                'Vat  Amount' => ($result->instVatamount !== null) ? number_format(round(floatval($result->instVatamount), 2), 2) : number_format(round(floatval($result->instVatamount), 2), 2),
                'Total amount' => number_format(round(floatval($result->instAmount + $result->instVatamount), 2), 2),
                'Status' => ($result->instPaidstatus == 0) ? 'Unpaid' : 'Paid'
            );
        }

        $filename = 'financeinstallmentdata_' . date('YmdHis')."_".Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Installment details');
            $excel->sheet('Installment', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);
       
        
         exportLogentry(21,$filename.".xlsx");
        
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    public function postrequestDetails() {
        $statusArray = array('0' => 'Policy', '1' => 'Endorsement');
        $poststatusArray = array(1 => 'Waiting for approval', 2 => 'Approved', 3 => "Rejected");
        $form = array();
        Session::forget('postpolicyrequest_' . Auth::user()->id);
        Session::forget('postendorsementrequest_' . Auth::user()->id);

        return view('Reports/postrequest', array('statusArray' => $statusArray, 'poststatusArray' => $poststatusArray, 'formData' => $form));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function postrequestFilter(Request $request) {

        $filterObj = new FinanceFiltter();

        $form = array();
        $form['inceptionStart'] = $request->get('startdate');
        $form['inceptionEnd'] = $request->get('enddate');
        $form['endStart'] = $request->get('end_startDate');
        $form['endEnddate'] = $request->get('end_endDate');
        $form['customerId'] = $request->get('customerId');
        $form['status'] = ($request->has('post_status')) ? $request->get('post_status') : '';
        $form['endEnddate'] = $request->get('end_endDate');

        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';

        $form['enddatecheck'] = ($request->has('enddatecheck')) ? $request->get('enddatecheck') : '';
        $form['postStart'] = $request->get('poststartdate');
        $form['postEnd'] = $request->get('postenddate');
        $form['postcheck'] = ($request->has('postdatecheck')) ? $request->get('postdatecheck') : '';

        if ($form['customerId'] > 0) {
            $customerDetails = DB::table('customers')->where('id', $form['customerId'])->select('name')->first();
            $form['customerName'] = $customerDetails->name;
        }

        if ($request->get('search') == '') {
            $form['customerId'] = 0;
        }

        $filteredResult = $filterObj->getPostPolicyRequest($request, 'postpolicyrequest_');
        $endorsementDetails = $filterObj->getPostEndorsementRequest($request, 'postendorsementrequest_');

        $statusArray = array('0' => 'Policy', '1' => 'Endorsement');

        $poststatusArray = array(1 => 'Waiting for approval', 2 => 'Approved', 3 => "Rejected");

        $data = array('statusArray' => $statusArray, "productionDetails" => $filteredResult, 'endorsementDetails' => $endorsementDetails, 'poststatusArray' => $poststatusArray, 'formData' => $form);

        return view('Reports/postrequest', $data);
    }

    /**
     * 
     */
    public function postrequestExport() {

        $filterObj = new FinanceFiltter();
        $request = array();
        $filteredResult = $filterObj->getPostPolicyRequest($request, 'postpolicyrequest_', true);
        $endorsementDetails = $filterObj->getPostEndorsementRequest($request, 'postendorsementrequest_', true);
        $maxSalespersonCount = DB::table('policies as p')->join('policy_salesperson as ps', 'ps.policy_id', '=', 'p.id')->select(DB::raw("count(ps.salesperson_id) as maxCount"))->groupBy('ps.policy_id')->orderBy('maxCount', 'desc')->first();
        $requestArray[] = array('Policy no:', 'Validity', 'Type', 'Product', 'Customer', 'Insurer', 'Issue date', 'Posted date', 'Approved date','Approved by', 'Amount', 'Vat', 'Commission', 'Diamond commission', 'Status', 'Reason');
        $endorsementArray[] = array('Policy no:', 'Type', 'Product', 'Endorsement number', 'Validity', 'Customer', 'Insurer', 'Issue date', 'Posted date', 'Approved date', 'Approved by', 'Amount', 'Vat', 'Commission', 'Diamond commission', 'Status', 'Reason');
        for ($i = 1; $i <= $maxSalespersonCount->maxCount; $i++) {
            array_push($requestArray[0], 'Saleperson_' . $i, 'Sale commission_' . $i, 'Commission amount_' . $i);
            array_push($endorsementArray[0], 'Saleperson_' . $i, 'Sale commission_' . $i, 'Commission amount_' . $i);
        }
        $loopCount = 1;
        foreach ($filteredResult as $result) {
            $commission = ($result->commision > 0) ? $result->commision : 0;
            $diamondcommission = ($result->gross_amount * $result->commision) / 100;
            $salepersonDetailArray = json_decode($result->salesPerson, true);

            $requestArray [$loopCount] = array(
                'Policy no:' => $result->policy_number,
                'Validity' => (date('d-m-Y', strtotime($result->start_date))) . '-' . (date('d-m-Y', strtotime($result->end_date))),
                'Type' => $result->policyType,
                'Product' => $result->product_name,
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Issue date' => date('d-m-Y', strtotime($result->issue_date)),
                'Posted date' =>date('d-m-Y', strtotime($result->posted_date)),
                'Approved date' =>($result->policy_approved_date !='') ? date('d-m-Y', strtotime($result->policy_approved_date)):'',
                  'Approved by' =>($result->approvedBy !='') ? $result->approvedBy:'',
                'Amount' => number_format(round(floatval($result->premiumAmount), 2), 2),
                'Vat' => number_format(round(floatval($result->policyvatAmount), 2), 2),
                "Commission" => $commission,
                'Diamond commission' => number_format($diamondcommission, 2),
                "Status" => $result->statusString,
                "Reason" => ($result->policy_status == 6 || $result->policy_status == 1) ? $result->reject_reason : '',
            );

            $key = 1;
            if ($result->salesPerson != '' && count($salepersonDetailArray) > 0) {
                foreach ($salepersonDetailArray as $salepersons) {
                    $salescommission = ($diamondcommission * $salepersons['commission']) / 100;
                    $requestArray[$loopCount]['Saleperson_' . $key] = $salepersons['name'];
                    $requestArray[$loopCount]['Sale commission_' . $key] = ($salepersons['ctype'] == '0') ? $salepersons['commission'] : 'Fixed amount';
                    $requestArray[$loopCount]['Commission amount_' . $key] = number_format(round(floatval($salescommission), 2), 2);
                    $key++;
                }
            }


            $loopCount++;
        }
        $eloopCount = 1;
        foreach ($endorsementDetails as $result) {
            $commission = ($result->commision > 0) ? $result->commision : 0;
            $diamondcommission = $result->salesCommissionamount;
            $salepersonDetailArray = json_decode($result->salesPerson, true);

            $endorsementArray [$eloopCount] = array(
                'Policy no:' => $result->policy_number,
                'Type' => $result->policyType,
                'Product' => $result->product_name,
                'Endorsement number' => ($result->endorsement_number != '') ? $result->endorsement_number : '',
                'Validity' => (date('d-m-Y', strtotime($result->endorsementStart))) . '-' . (date('d-m-Y', strtotime($result->expirydate))),
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Issue date' => date('d-m-Y', strtotime($result->endorsementIssuedate)),
                'Posted date' => date('d-m-Y', strtotime($result->created_at)),
                'Approved date' => ($result->approved_date != '') ? date('d-m-Y', strtotime($result->approved_date)) : '',
                 'Approved by' =>($result->approvedBy !='') ? $result->approvedBy:'',
                'Amount' => number_format(round(floatval($result->premiumAmount), 2), 2),
                'Vat' => number_format(round(floatval($result->endorsementvatAmount), 2), 2),
                "Commission" => $commission,
                "Diamond commission" => number_format($result->salesCommissionamount, 2),
                "Status" => $result->endorsementStatus,
                "Reason" => ($result->endorsement_status == 3 || $result->endorsement_status == 1) ? $result->reject_reason : ''
            );
            $key = 1;
            if ($result->salesPerson != '' && count($salepersonDetailArray) > 0) {
                foreach ($salepersonDetailArray as $salepersons) {
                    $salescommission = ($diamondcommission * $salepersons['commission']) / 100;
                    $endorsementArray[$eloopCount]['Saleperson_' . $key] = $salepersons['name'];
                    $endorsementArray[$eloopCount]['Sale commission_' . $key] = ($salepersons['ctype'] == '0') ? $salepersons['commission'] : 'Fixed amount';
                    $endorsementArray[$eloopCount]['Commission amount_' . $key] = number_format(round(floatval($salescommission), 2), 2);
                    $key++;
                }
            }


            $eloopCount++;
        }


        $filename = 'postrequestdata_' . date('YmdHis')."_".Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray, $endorsementArray) {
            $excel->setTitle('Post request details');
            $excel->sheet('Policies', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });

            //Renewal sheet creation area
            $excel->sheet('Endorsement', function ($sheet) use ($endorsementArray) {
                $sheet->fromArray($endorsementArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);
       
        
         exportLogentry(22,$filename.".xlsx");
        
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * Generate the report of the active policies
     */
    public function activePoliciesDetails() {

        $activePolicyDetails = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('customer_contact_person_info', 'customer_contact_person_info.customer_id', '=', 'customers.id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->select('policies.*', 'customer_contact_person_info.person_name', 'customer_contact_person_info.email as contactEmail', 'customer_contact_person_info.mobile_phone as contactMob', 'customer_contact_person_info.phone as contactPhone', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', 'customers.email as customerEmail', 'customers.phone as customerPhone', 'customers.mobile as customerMobile')
                        ->orderBy('policies.issue_date', 'asc')->get();

        $requestArray[] = array('Policy no:', 'Customer', 'Insurer', 'Product', 'Customer phone', 'Customer email', 'Contact person', 'Email', 'Phone');

        foreach ($activePolicyDetails as $result) {
            $requestArray [] = array(
                'Policy no:' => $result->policy_number,
                'Customer' => $result->customerName,
                'Insurer' => $result->insurer_name,
                'Product' => $result->product_name,
                'Customer phone' => $result->customerPhone . "," . $result->customerMobile,
                'Customer email' => $result->customerEmail,
                'Contact person' => $result->person_name,
                'Email' => $result->contactEmail,
                'Phone' => $result->contactMob . ',' . $result->contactPhone,
            );
        }



        Excel::create('activepolicydetails_' . date('Ymdhis'), function ($excel) use ($requestArray) {
            $excel->setTitle('Post request details');
            $excel->sheet('Policies', function ($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function ($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->download('xlsx');
    }

}
