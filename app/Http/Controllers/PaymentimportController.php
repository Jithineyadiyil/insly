<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Excel;
use Auth;
use Illuminate\Support\Facades\File;
use PHPExcel_Style_Fill;
use DateTime;
use Response;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PaymentimportController extends Controller {

    /**
     *
     */
    public function __construct() {
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user || (!in_array('ROLE_FINANCE_MANAGER', $user->roles) && !in_array('ROLE_FINANCE', $user->roles))) {
                abort(403, 'Access denied');
            }

            return $next($request);
        });
    }

    public function paymentImportform() {

        return view('Paymentimport/paymentimport', array('importId' => 0));
    }

    public function importpaymentdata(Request $request) {

        if ($request->has('submit_export')) {
            $importId = $request->get('exportId', 0);
            $filename = '';
            try {
                if ($importId > 0) {
                    $filedetails = DB::table("failed_import_data")->select('file_name')->where('import_id', $importId)->first();
                    if (is_object($filedetails) && count(get_object_vars($filedetails)) > 0) {
                        $filename = $filedetails->file_name;
                        $file = storage_path() . "/Paymentimport/" . date("dmY") . "/" . $filename;
                        if (!is_file($file)) {
                            throw new FileNotFoundException($file);
                        }
                    } else {
                        abort(404);
                    }
                }
            } catch (Exception $e) {

                if ($e instanceof \Illuminate\Contracts\Filesystem\FileNotFoundException) {
                    abort(404);
                }
                return parent::render($request, $exception);
            }

            $headers = array(
                'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            );
            return Response::download($file, $filename, [], 'attachment');
        }

        //fetch file
        $path = $request->file('document_file')->getRealPath();

        $data = Excel::selectSheetsByIndex(0)->load($path, function ($reader) {
                    $reader->setDateFormat('Y-m-d'); // Set the expected date format
                })->get();
                
                

        $datetime = date('Y-m-d H:i:s');
        $paymentArray = [];
        $filename = '';
        $importId = 0;
        $failedArray = [];
        $totalCount = 0;
        ini_set('max_execution_time', 0);
        try {
            DB::beginTransaction();
            if ($data->count() > 0) {
                if ($request->hasFile('document_file')) {
                    $filename = $this->uploadInvoiceFile($request);
                    $paymentarray['import_by'] = Auth::user()->id;
                    $paymentarray['imported_date'] = $datetime;
                    $paymentarray['total_count'] = $data->count();
                    $paymentarray['file_name'] = $filename;
                    $importId = DB::table("payment_import")->insertGetId($paymentarray);
                }
                $iCount = 0;
                $totalCount = $data->count();
                foreach ($data->toArray() as $key => $row) {
                    $faileddata = [];
                    $errorflag = false;
                    $errorArray = [];
                    \Log::info($row);
                    if (trim($row['policy']) == null || trim($row['policy']) == '') {
                        //insert into failed array
                        $errorArray[] = "Policy value is null";
                        $errorflag = true;
                    }
                    if (trim($row['customer']) == null || trim($row['customer']) == '') {
                        //insert into failed array
                        $errorArray[] = "Customer value is null";
                        $errorflag = true;
                    }
//                    if (isset($row['start_dateyyyy_mm_dd']) && (trim($row['start_dateyyyy_mm_dd']) == null || trim($row['start_dateyyyy_mm_dd']) == '')) {
//                        //insert into failed array
//                        $errorArray[] = "Policy start date value is null";
//                        $errorflag = true;
//                    }
//                    if (isset($row['start_dateyyyy_mm_dd']) && ($this->isValidDate(date('Y-m-d', strtotime($row['start_dateyyyy_mm_dd']))) == false)) {
//                        $errorArray[] = "Start date is not a valid date." . date('m/d/Y', strtotime($row['start_dateyyyy_mm_dd']));
//                        $errorflag = true;
//                    }


                    if (isset($row['start_dateyyyy_mm_dd']) && !empty(trim($row['start_dateyyyy_mm_dd']))) {
                        $startDate = is_numeric($row['start_dateyyyy_mm_dd']) ? Date::excelToDateTimeObject($row['start_dateyyyy_mm_dd'])->format('Y-m-d') : date('Y-m-d', strtotime($row['start_dateyyyy_mm_dd']));
                        $row['start_dateyyyy_mm_dd'] = $startDate;
                        if (!$this->isValidDate($startDate)) {
                            $errorArray[] = "Start date is not a valid date.";
                            $errorflag = true;
                        }
                    }

                    if (isset($row['bill_dateyyyy_mm_dd']) && !empty(trim($row['bill_dateyyyy_mm_dd']))) {


                        $startDate = is_numeric($row['bill_dateyyyy_mm_dd']) ? Date::excelToDateTimeObject($row['bill_dateyyyy_mm_dd'])->format('Y-m-d') : date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd']));
                        $row['bill_dateyyyy_mm_dd'] = $startDate;
                        if (!$this->isValidDate($startDate)) {
                            $errorArray[] = "Bill date is not a valid date.";
                            $errorflag = true;
                        }
                    } else {

                        $errorArray[] = "Bill date is null.";
                        $errorflag = true;
                    }



                    if (trim($row['amount']) == null || trim($row['amount']) == '') {
                        //insert into failed array
                        $errorArray[] = "Amount value is null";
                        $errorflag = true;
                    }
                    if (!is_numeric($row['amount'])) {
                        //insert into failed array
                        $errorArray[] = "Amount value must be numbers";
                        $errorflag = true;
                    }
                     if (!isset($row['description'])) {
                      $row['description'] = '';   
                     }

//                    if (trim($row['bill_datemmddyyyy']) == null || trim($row['bill_datemmddyyyy']) == '') {
//                        //insert into failed array
//                        $errorArray[] = "Bill date is null";
//                        $errorflag = true;
//                    }
//                    if (!$this->isValidDate(date('Y-m-d', strtotime($row['bill_datemmddyyyy'])))) {
//                        $errorArray[] = "Bill date is not a valid date." . date('m/d/Y', strtotime($row['bill_datemmddyyyy']));
//                        $errorflag = true;
//                    }


                    if ($errorflag) {
                        $row['error'] = implode(",", $errorArray);
                        if (isset($row['start_dateyyyy_mm_dd']) && !empty(trim($row['start_dateyyyy_mm_dd']))) {
                         $row['start_dateyyyy_mm_dd'] = date('Y-m-d', strtotime($row['start_dateyyyy_mm_dd']));   
                        }
                        
                        $row['bill_dateyyyy_mm_dd'] = date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd']));
                        $faileddata[] = $row;
                        $failedArray = array_merge($failedArray, $faileddata);
                        continue;
                    }

                    //check given data is coorect or not
                    if (isset($row['start_dateyyyy_mm_dd']) && (trim($row['start_dateyyyy_mm_dd']) !== null || trim($row['start_dateyyyy_mm_dd']) !== '')) {
                        $policyDetails = DB::table('policies as p')
                                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                                ->where('p.policy_number', "=", trim($row['policy']))
                                ->where('p.start_date', '=', date("Y-m-d", strtotime($row['start_dateyyyy_mm_dd'])))
                                ->select('p.*')
                                ->first();
                    } else {
                        $policyDetails = DB::table('policies as p')
                                ->join('customers as c', 'c.id', '=', 'p.customer_id')
                                ->where('p.policy_number', "=", trim($row['policy']))
                                ->whereRaw("? BETWEEN p.start_date AND p.end_date", date("Y-m-d", strtotime($row['bill_dateyyyy_mm_dd'])))
                                //->where('p.start_date', '=', date("Y-m-d", strtotime($row['start_dateyyyy_mm_dd'])))
                                ->select('p.*')
                                ->first();
                    }


                    if (is_object($policyDetails) && count(get_object_vars($policyDetails)) > 0) {
                        //insert customer payment entry
                        $paymentId = $this->CustomerpaymenttableEntry($filename, $row);
                        $parentId = $this->getParentId($policyDetails->customer_id);
                        $paymentArray[$iCount] = array('customer_id' => $policyDetails->customer_id,
                            'policy_id' => $policyDetails->id,
                            'insurer_id' => $policyDetails->insurer_id,
                            'created_by' => Auth::user()->id,
                            'created_date' => $datetime,
                            'description' => $row['description'],
                            'credit_amount' => floatval($row['amount']),
                            'entry_type' => '3',
                            'due_date' => date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd'])),
                            'issue_date' => date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd'])),
                            'amount_type' => 2,
                            'parent_customer_id' => $parentId,
                            'account_number' => $policyDetails->policy_account_number,
                            'transaction_date' => date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd'])),
                            'payment_id' => $paymentId,
                            'approved_status' => 1
                        );
                        $iCount++;
                    } else {
                        $row['error'] = "Given policy details are wrong";
                        if (isset($row['start_dateyyyy_mm_dd'])) {
                            $row['start_dateyyyy_mm_dd'] = date('Y-m-d', strtotime($row['start_dateyyyy_mm_dd']));
                        }

                        $row['bill_dateyyyy_mm_dd'] = date('Y-m-d', strtotime($row['bill_dateyyyy_mm_dd']));
                        $faileddata[] = $row;
                        $failedArray = array_merge($failedArray, $faileddata);
                        continue;
                    }
                }
                if (count($paymentArray) > 0) {
                    DB::table('customer_balance_sheet')->insert($paymentArray);
                    //Update the success count and failed count on the inserted raw
                    DB::table('payment_import')->where('id', $importId)->update(array('success_count' => count($paymentArray)));
                }
                if (count($failedArray) > 0) {
                    //create failed excel file and saved it in a folder
                    $failedexcelname = $this->failedDataExcelcreation($failedArray);
                    //save failed excel details into database
                    DB::table('failed_import_data')->insert(array("import_id" => $importId, "file_name" => $failedexcelname, "created_date" => $datetime, "created_by" => Auth::user()->id));
                }
            }
            DB::commit();

            if (count($failedArray) > 0) {
                $successcount = $totalCount - count($failedArray);
                return redirect()->route('paymentimportform')->with(['success' => "Successfully imported {$successcount} details out of {$totalCount}.", 'importId' => $importId]);
            } else {
                return redirect()->route('paymentimportform')->with(['success' => "Successfully import {$totalCount} payment details", 'importId' => 0]);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with(['error' => 'Importing process failed', 'importId' => 0]);
        }
    }

    /**
     * 
     * @param type $request
     * @return string
     */
    private function uploadInvoiceFile($request) {
        $uploadfile = $request->file('document_file');
        $destinationPath = storage_path() . "/Paymentimport/" . date("dmY") . "/";
        File::isDirectory($destinationPath) or File::makeDirectory($destinationPath, 0777, true, true);
        $path_parts = pathinfo($uploadfile->getClientOriginalName());
        $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        $uploadfile->move($destinationPath, $newfilename);
        return $newfilename;
    }

    /**
     * 
     * @param type $filename
     * @param type $dataArray
     * @return type
     */
    private function CustomerpaymenttableEntry($filename, $dataArray) {

        $insertArray = array('total_bill_amount' => floatval($dataArray['amount']),
            "bill_description" => $dataArray['description'],
            "bill_date" => date('Y-m-d', strtotime($dataArray['bill_dateyyyy_mm_dd'])),
            "created_date" => date('Y-m-d H:i:s'),
            "created_by" => Auth::user()->id,
            "file_name" => $filename);

        $insertArray['status'] = 1;

        $insertId = DB::table("customer_payments")->insertGetId($insertArray);

        return $insertId;
    }

    /**
     * 
     * @param type $filename
     * @param type $importId
     * @return type
     */
    private function insertfailedEntryDetails($filename, $importId) {
        $insertArray = array('import_id' => $importId,
            "created_date" => date('Y-m-d H:i:s'),
            "created_by" => Auth::user()->id,
            "file_name" => $filename);

        $insertId = DB::table("failed_import_data")->insertGetId($insertArray);

        return $insertId;
    }

    /**
     * Find parent of the particular customer if exist
     * @param type $customerId
     * @return type
     */
    private function getParentId($customerId) {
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
     * @param type $failedarray
     * @return type
     */
    private function failedDataExcelcreation($failedarray) {

        $filename = 'faileddatareport_' . round(microtime(true) * 1000);
        $destinationPath = storage_path() . "/Paymentimport/" . date("dmY") . "/";
        File::isDirectory($destinationPath) or File::makeDirectory($destinationPath, 0777, true, true);
        Excel::create($filename, function ($excel) use ($failedarray) {

            $excel->sheet('Payments', function ($sheet) use ($failedarray) {

                $sheet->loadView('Paymentimport/faileddataexcel', array("failedArray" => $failedarray));

                $sheet->getStyle('A1:G1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
                if (count($failedarray) > 0) {
                    $sheet->setColumnFormat(array(//se formatea la columna a texto
                        'D' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                    ));
                }
            });
            $excel->getActiveSheet()->setShowGridlines(true);
        })->store('xlsx', $destinationPath);

        return $filename . ".xlsx";
    }

    /**
     * Date validating date is correct or not
     * @param type $date
     * @param type $format
     * @return type
     */
    private function isValidDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    /**
     * Sample template for payment import
     * @return type
     */
    public function downloadSampletemplate() {
        $headers = array(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );
        $filename = "payment.xlsx";
        $file = public_path() . "/Sampletemplate/" . $filename;
        return Response::download($file, $filename, [], 'attachment');
    }
}
