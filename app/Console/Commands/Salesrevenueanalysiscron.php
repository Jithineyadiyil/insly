<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Classes\Salesrevenueanalysis;
use Excel;
use File;
use Carbon\Carbon;
use PHPExcel_Style_Border;
use PHPExcel_Style_Fill;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\DB;

class Salesrevenueanalysiscron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Salesrevenue:analysis';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create and send the sales revenue analysis report monthly';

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
            $salesanalysisobj = new Salesrevenueanalysis();
            $startdate = date('Y-m-01'); // First day of the month in correct format
            $enddate = date('Y-m-t');

            $salesanalysisobj->createnewsalesanalysisArray($startdate, $enddate);
            $salesanalysisobj->createProductwiseArray($startdate, $enddate);
            $salesanalysisobj->createrenewalanalysisArray($startdate, $enddate);

            $data = array('firstarray' => $salesanalysisobj->firstarray, 'secondarray' => $salesanalysisobj->secondarray, 'thirdarray' => $salesanalysisobj->thirdarray);
            $filename = 'salesrevenueanalysis_' . now()->format('YmdHis');
            Excel::create($filename, function ($excel) use ($data) {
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
            })->store('xlsx', storage_path('app/salesrevenueanalysis'));
            $documentName = base_path() . '/storage/app/salesrevenueanalysis/' . $filename . ".xlsx";
            $filedata = array();
            $filedata[0]['filename'] = $documentName;
            $filedata[0]['mime'] = File::mimeType($documentName);
            $filedata[0]['as'] = 'Salesrequestanalysis_' . date('F') . "_" . date('Y') . ".xlsx";
            //Send sales revenue analysis report to Management and Sales manager

            $salesManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            $maildetails['to'] = $salesManager->email;
            $maildetails['name'] = $salesManager->name;

            $maildata['salesManager'] = $salesManager->name;

            $maildetails['template'] = 'emails.salesrequestanalysisreport';
            $maildetails['data'] = $maildata;
            $maildetails['cc_data'] = ['b.alshaya@dbroker.com.sa'];
            $maildetails['subject'] = "Monthly sales request analysis " . date('F Y');
            if (File::exists($documentName)) {
                $maildetails['attach'] = $filedata;

                $job = (new SendEmailJob($maildetails))
                        ->delay(Carbon::now()->addMinutes(1));

                dispatch($job);
            }


            \Log::info('Successfully run the salesrevenue analysis cron');
        } catch (\Exception $ex) {
            \Log::info($ex->getMessage());
        }
    }
}
