<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Excel;
use PHPExcel_Style_Fill;
use PHPExcel_Style_Border;
use App\Http\Classes\Salesrevenueanalysis;

class RevenueAnalysisController extends Controller {

    private $salesanalysisobj;

    public function __construct() {
        $this->middleware('auth');
        $this->salesanalysisobj = new Salesrevenueanalysis();
    }

    public function index() {
        $this->salesanalysisobj->createnewsalesanalysisArray();
        $this->salesanalysisobj->createProductwiseArray();
        $this->salesanalysisobj->createrenewalanalysisArray();
        $data = array('firstarray' => $this->salesanalysisobj->firstarray, 'secondarray' => $this->salesanalysisobj->secondarray, 'thirdarray' => $this->salesanalysisobj->thirdarray);
        return view('RevenueAnalysis/index', $data);
    }

    public function analysisFilter(Request $request) {
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');

        try {
            $this->salesanalysisobj->createnewsalesanalysisArray($startdate, $enddate);
            $this->salesanalysisobj->createProductwiseArray($startdate, $enddate);
            $this->salesanalysisobj->createrenewalanalysisArray($startdate, $enddate);

            $data = array('firstarray' => $this->salesanalysisobj->firstarray, 'secondarray' => $this->salesanalysisobj->secondarray, 'thirdarray' => $this->salesanalysisobj->thirdarray);
            $returnHTML = view('RevenueAnalysis/revenuetemplate', $data)->render();
            $status = true;
        } catch (\Exception $e) {
            \Log::error('Error generating revenue analysis: ' . $e->getMessage(), ['exception' => $e]); // Log the error
            $status = false;
            $returnHTML = '';
        }



        return response()->json([
                    'status' => $status,
                    'content' => $returnHTML
        ]);
    }

    public function analysisexport(Request $request) {

        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');

        try {
            $this->salesanalysisobj->createnewsalesanalysisArray($startdate, $enddate);
            $this->salesanalysisobj->createProductwiseArray($startdate, $enddate);
            $this->salesanalysisobj->createrenewalanalysisArray($startdate, $enddate);

            $data = array('firstarray' => $this->salesanalysisobj->firstarray, 'secondarray' => $this->salesanalysisobj->secondarray, 'thirdarray' => $this->salesanalysisobj->thirdarray);

            return Excel::create('revenueanalysis_' . now()->format('YmdHis'), function ($excel) use ($data) {
                        $excel->sheet('Sales revenue', function ($sheet) use ($data) {
                            // Load view
                            $sheet->loadView('RevenueAnalysis/revenuetemplate', $data);

                            // Auto-size columns
                            $columns = range('A', 'M'); // Adjust based on your data
                            foreach ($columns as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }

                            // Define background color
                            $highlightedRows = ['A3:M3', 'A10:M10', 'A17:J17', 'A4:M4', 'A11:M11', 'A18:J18'];
                            foreach ($highlightedRows as $row) {
                                $sheet->getStyle($row)->applyFromArray([
                                    'fill' => [
                                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                        'color' => ['rgb' => '03A9F3']
                                    ]
                                ]);
                            }

                            // Define border styles
                            $borderStyle = [
                                'borders' => [
                                    'top' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                    'bottom' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                    'left' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                    'right' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                ],
                            ];

                            // Apply border to highlighted areas
                            $highlightedAreas = ['A3:M6', 'A10:M13', 'A17:J20'];
                            foreach ($highlightedAreas as $area) {
                                $sheet->getStyle($area)->applyFromArray($borderStyle);
                            }

                            // Apply bottom border to specific columns and rows
                            $bottomBorderStyle = [
                                'borders' => [
                                    'bottom' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                ],
                            ];
                            $highlightedcols = ['A3:M3', 'A10:M10', 'A17:J17'];
                            foreach ($highlightedcols as $column) {
                                $sheet->getStyle($column)->applyFromArray($bottomBorderStyle);
                            }

                            // Apply right border to specific cells
                            $rightBorderStyle = [
                                'borders' => [
                                    'right' => [
                                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                                        'color' => ['rgb' => '000000'],
                                    ],
                                ],
                            ];
                            $rightbordercolumns = [
                                'D3', 'D4', 'D5', 'D6', 'D10', 'D11', 'D12', 'D13', 'D17', 'D18', 'D19', 'D20',
                                'G3', 'G4', 'G5', 'G6', 'G10', 'G11', 'G12', 'G13', 'G17', 'G18', 'G19', 'G20',
                                'A3', 'A4', 'A5', 'A6', 'A10', 'A11', 'A12', 'A13', 'A17', 'A18', 'A19', 'A20',
                                'J3', 'J4', 'J5', 'J6', 'J10', 'J11', 'J12', 'J13',
                                'B3', 'B10', 'B17',
                                'E3', 'E10', 'E17',
                                'H3', 'H10', 'H17'
                            ];
                            foreach ($rightbordercolumns as $column) {
                                $sheet->getStyle($column)->applyFromArray($rightBorderStyle);
                            }

                            // Ensure gridlines are visible
                            $sheet->setShowGridlines(true);
                        });
                    })->download('xlsx');
        } catch (\Exception $e) {
            \Log::error('Error generating revenue analysis: ' . $e->getMessage(), ['exception' => $e]); // Log the error
        }
    }
}
