<?php

namespace App\Http\Controllers\SLA;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Classes\Salesanalysis;
use Excel;
use PHPExcel_Style_Fill;

class SlaController extends Controller {

    public function getSlaDetails(Request $request) {
        $month1 = $request->get('month_1');
        $month2 = $request->get('month_2');
        $year = $request->get('year');
        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
            $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'),DB::raw('sum(commission) as commission'),'sales_type')->whereBetween('month', [$month1, $month2])->where('year', $year)->groupBy('sales_type')->get();
            $monthString = date('M',strtotime($startDate))."-".date('M',strtotime($endDate));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
            $targetDetails = DB::table('dpib_sales_target as t')->where('month', $month1)->where('year', $year)->get();
            $monthString = date('M',strtotime($startDate));
        }
        
        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $month1;
        $salesAnalysis->endmonth = $month2;
        $salesAnalysis->year = $year;
        
        $monthlyDetails = $salesAnalysis->getSalesCollection($startDate, $endDate);
        $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);



        foreach ($targetDetails as $targetDetail) {
            $targetArray[$targetDetail->sales_type] = floor($targetDetail->amount);
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['target'] = $targetDetail->amount;
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
        }
        $month = date('M', strtotime($startDate));
        $data = array('monthDetails' => $monthlyDetails['monthlyDetails']);
        $returnHTML = view('Dashboard/slatemplate', $data)->render();


        return response()->json(array('status' => true, 'content' => $returnHTML, 'target' => $targetArray, 'amount' => $monthlyDetails['amountDetails'], 'graphDetails' => $monthlyDetails['monthlyDetails'], 'month' => $monthString));
    }

    /**
     * 
     * @param type $month
     * @param type $year
     */
    public function exportSlaDetails($month1,$year,$month2) {
        if ($month1 !== $month2) {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $startDate_1 = date("Y-m-d", strtotime($year . "-" . $month2 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate_1));
            $targetDetails = DB::table('dpib_sales_target as t')->select(DB::raw('sum(amount) as amount'),DB::raw('sum(commission) as commission'),'sales_type')->whereBetween('month', [$month1, $month2])->where('year', $year)->groupBy('sales_type')->get();
            $monthString = date('M',strtotime($startDate))."-".date('M',strtotime($endDate));
        } else {
            $startDate = date("Y-m-d", strtotime($year . "-" . $month1 . "-01"));
            $endDate = date("Y-m-t", strtotime($startDate));
            $targetDetails = DB::table('dpib_sales_target as t')->where('month', $month1)->where('year', $year)->get();
            $monthString = date('M',strtotime($startDate));
        }
        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $month1;
        $salesAnalysis->endmonth = $month2;
        $salesAnalysis->year = $year;
        
        $monthlyDetails = $salesAnalysis->getSalesCollection($startDate, $endDate);
        
        $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
        //$targetDetails = DB::table('dpib_sales_target as t')->where('month', $month)->where('year', $year)->get();


        foreach ($targetDetails as $targetDetail) {
            $targetArray[$targetDetail->sales_type] = $targetDetail->amount;
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['target'] = round($targetDetail->amount, 0) ;
            $monthlyDetails['monthlyDetails'][$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
        }

        $data = array('monthDetails' => $monthlyDetails['monthlyDetails']);



       return Excel::create('monthlyproduction_' . date('Ymdhis'), function($excel) use ($data) {

            $excel->sheet('Collection', function($sheet) use($data) {

                $sheet->loadView('Dashboard/slaexporttemplate', $data);

                $sheet->getStyle('A1:G1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
//                      $sheet->getStyle('A8:L8')->applyFromArray(array(
//                    'fill' => array(
//                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
//                        'color' => array('rgb' => '03A9F3')
//                    )
//                ));
//                $sheet->setColumnFormat(array( //se formatea la columna a texto
//    'C' => \PHPExcel_Style_NumberFormat::FORMAT_NUMBER,
//    
//));
//                $sheet->getStyle("C")
//    ->getNumberFormat()
//    ->setFormatCode(\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
            });
            $excel->getActiveSheet()->setShowGridlines(False);
        })->download('xlsx');
    }

}
