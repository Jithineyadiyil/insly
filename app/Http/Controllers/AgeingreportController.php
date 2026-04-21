<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Classes\Salesanalysis;
use App\Http\Classes\Portfolio;
use Illuminate\Support\Facades\DB;
use Excel;
use File;
use PHPExcel_Style_Fill;
//use Barryvdh\DomPDF\Facade as PDF;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

class AgeingreportController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {
        $form = array();
        $allCustomers = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')
                        ->where('c.status', '1')
                        ->whereIn('p.policy_status', [2, 4, 5])
                        ->whereNotNull('p.policy_number')
                        ->distinct()->orderBy('c.name')->pluck('c.name', 'c.id')->toArray();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        return view('Ageing/index', array('formData' => $form, 'allCustomers' => $allCustomers, 'insuranceCompanies' => $insuranceCompany));
    }

    /**
     * 
     * @param Request $request
     */
    public function exportAgeingreport(Request $request) {

        $customerId = $request->get('customer_id', 0);
        $policyId = $request->get('customer_policies', 0);
        $duedate = $request->get('due_date', date('Y-m-d'));
        $downloadtype = $request->get('download_type', 1);
        $policystatus = $request->get('policy_status', '');

        $insurerId = ($request->has('insurer')) ? $request->get('insurer', 0) : 0;
        $bindmainArray = [];
        $bindmainArray[] = $duedate;
        $querypart = " SELECT c.name,p.policy_number,ins.insurer_name, 
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) <= 0, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS current,
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) BETWEEN 1 AND 30, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days30,
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) BETWEEN 31 AND 60, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days60,
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) BETWEEN 61 AND 90, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days90,
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) BETWEEN 91 AND 120, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days120,
    SUM(IF(DATEDIFF(CURDATE(),b.due_date) BETWEEN 121 AND 365, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days365,
    SUM(IF(DATEDIFF(CURDATE(), b.due_date) > 365, ((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)), 0)) AS days365plus,
    SUM((debit_amount+debit_vat_amount)-(credit_amount+credit_vat_amount)) AS totaloutstanding,
     b.due_date,(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end ) as policyType
FROM customer_balance_sheet as b 
join customers as c on c.id=b.customer_id
join insurer_details as ins on ins.id=b.insurer_id
join policies as p on p.id=b.policy_id  where b.due_date <= ? and  b.approved_status=1";

        if ($customerId > 0) {
            $querypart .= " and b.customer_id=?";
            $bindmainArray[] = $customerId;
        }

        if ($policyId > 0) {
            $querypart .= " and b.policy_id=?";
            $bindmainArray[] = $policyId;
        }
        if ($insurerId > 0) {
            $querypart .= " and b.insurer_id = ?";
            $bindmainArray[] = $insurerId;
        }

        if ($policystatus != '') {

            if ($policystatus == 0) {
                $querypart .= " and p.policy_status IN(?,?)";
                $bindmainArray[] = 4;
                $bindmainArray[] = 5;
            } else {
                $querypart .= " and p.policy_status =?";
                $bindmainArray[] = 2;
            }
        }
        $querypart .= " GROUP BY b.customer_id, b.policy_id ORDER BY c.name asc";

        $transactions = DB::select($querypart, $bindmainArray);

        $totalOutstanding = collect($transactions)->sum(function ($transaction) {

            return (float) $transaction->totaloutstanding;
        });

        $duedate = date("d.m.Y", strtotime($duedate));
        $filepath = storage_path('app/public/uploads/Ageingreport');

        $dateobj = date('Ymdhis');
        ini_set('max_execution_time', 0);

        if ($downloadtype == 2) {
            /*             * ***************************************************************PDF creation************************************************************************************************ */
            try {
                File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
                $filename = 'Ageingreport' . "_" . $dateobj . '.pdf';

                $data = array("ageingDetails" => $transactions, 'customerId' => $customerId, 'policyId' => $policyId, 'duedate' => $duedate, 'outstandingamount' => $totalOutstanding);

                // PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])->loadView('Ageing/ageingreportpdf', $data)->setPaper('a4', 'landscape')->save($filepath . '/' . $filename);


                PDF::loadView('Ageing/ageingreportpdf', $data)
                        ->setPaper('a4', 'landscape')
                        ->save($filepath . '/' . $filename);
            } catch (\Exception $e) {

                var_dump($e);
            }
            return response()->download($filepath . '/' . $filename)->deleteFileAfterSend(true);
        } else {

            /*             * ***************************************************************Excel creation************************************************************************************************ */
            Excel::create('ageingreport_' . $dateobj, function ($excel) use ($transactions, $customerId, $policyId, $duedate) {

                $excel->sheet('Analysis', function ($sheet) use ($transactions, $customerId, $policyId, $duedate) {

                    $sheet->loadView('Ageing/ageingreport', array("ageingDetails" => $transactions, 'customerId' => $customerId, 'policyId' => $policyId, 'duedate' => $duedate));

                    $sheet->getStyle('A1:K1')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));
                    $sheet->getStyle('A4:K4')->applyFromArray(array(
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '03A9F3')
                        )
                    ));
                    if (count($transactions) > 0) {
                        $sheet->setColumnFormat(array(//se formatea la columna a texto
                            'A' => \PHPExcel_Style_NumberFormat::FORMAT_TEXT,
                            'E' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'F' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'G' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'H' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'I' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'J' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                            'K' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00,
                        ));
                        $rangemax = count($transactions) + 4;
                        $range = "E5:K$rangemax";
                        $sheet->getStyle($range)->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => 'E5E4E2')
                            )
                        ));
                        $range1 = "B5:B$rangemax";
                        $sheet->getStyle($range1)->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => 'E5E4E2')
                            )
                        ));
                        //find and update outstanding amount of each customer
                        for ($row = 5; $row <= $rangemax; $row++) {
                            $startColumn = 'F';  // Start of the dynamic range
                            $endColumn = 'K';    // End of the dynamic range
                            $sumColumn = 'E';    // Column where the SUM formula will be placed
                            // Set the formula dynamically in column 'D' for each row
                            $sheet->setCellValue("{$sumColumn}{$row}", "=SUM({$startColumn}{$row}:{$endColumn}{$row})");
                        }


                        //update the total outstanding of the company
                        $range2 = "E5:E$rangemax";
                        $sheet->setCellValue('E3', "=SUM({$range2})");

                        $newcolumnnum = $rangemax + 1;
                        //day60 sum
                        $range3 = "F5:F$rangemax";

                        $sheet->setCellValue('F' . $newcolumnnum, "=SUM({$range3})");

                        //day60 sum
                        $range4 = "G5:G$rangemax";
                        $sheet->setCellValue('G' . $newcolumnnum, "=SUM({$range4})");
                        //day90 sum
                        $range5 = "H5:H$rangemax";
                        $sheet->setCellValue('H' . $newcolumnnum, "=SUM({$range5})");
                        //day120 sum
                        $range6 = "I5:I$rangemax";
                        $sheet->setCellValue('I' . $newcolumnnum, "=SUM({$range6})");

                        //day365 sum
                        $range7 = "J5:J$rangemax";
                        $sheet->setCellValue('J' . $newcolumnnum, "=SUM({$range7})");

                        //day365 sum
                        $range8 = "K5:K$rangemax";
                        $sheet->setCellValue('K' . $newcolumnnum, "=SUM({$range8})");
                    }
                });
                $excel->getActiveSheet()->setShowGridlines(true);
            })->download('xlsx');
        }
    }
}
