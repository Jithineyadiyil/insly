<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Classes\Salesanalysis;
use App\Http\Classes\Portfolio;
use Illuminate\Support\Facades\DB;
use Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPExcel_Style_Border;
use PHPExcel_Style_Fill;
use App\Http\Classes\Export;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller {
    private $filepath;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
        $this->filepath = storage_path('app/userexport/');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {
        $month1 = date('n');
        $month2 = date('n');
        $year = date('Y');

        $portfoliodetails = new Portfolio();
        $premiumdetails = $portfoliodetails->grosspremiumfilter($month1, $month2, $year);

        $quarterDetails = DB::table('dpib_sales_target as t')->select(DB::raw('quarter("' . $portfoliodetails->start . '") as quarter'))->where('month', $month1)->where('year', $year)->first();

        /**  previous year data * */
        $data = array('currentmonth' => $premiumdetails['currentmonth'], 'lastyearsametime' => $premiumdetails['lastyearsametime'], 'quarter' => $quarterDetails->quarter);

        return view('Portfolio/index', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function premiumfilter(Request $request) {

        $month1 = $request->get('month_1');
        $month2 = $request->get('month_2');
        $year = $request->get('year');
        $portfoliodetails = new Portfolio();
        $premiumdetails = $portfoliodetails->grosspremiumfilter($month1, $month2, $year);

        return response()->json(array('status' => $premiumdetails['status'], 'currentmonth' => $premiumdetails['currentmonth'], 'lastyearsametime' => $premiumdetails['lastyearsametime']));
    }

    /**
     * 
     * @param type $month1
     * @param type $month2
     * @param type $year
     * @return type
     */
    public function getInsurerwisepremiumDetails(Request $request, $month1, $month2, $year) {

        $portfoliodetails = new Portfolio();
        $insurerpremiumdetails = $portfoliodetails->insurerpremiumdetails($month1, $month2, $year);
        $data = array('motordetails' => $insurerpremiumdetails['motordetails'], 'medicaldetails' => $insurerpremiumdetails['medicaldetails'], 'generaldetails' => $insurerpremiumdetails['generaldetails'], 'lifedetails' => $insurerpremiumdetails['lifedetails'], 'generaltotal' => $insurerpremiumdetails['generaltotal'], 'medicaltotal' => $insurerpremiumdetails['medicaltotal'], 'motortotal' => $insurerpremiumdetails['motortotal'], 'lifetotal' => $insurerpremiumdetails['lifetotal'], 'allinsurerdetails' => $insurerpremiumdetails['allinsurerdetails'], 'thisyear' => $insurerpremiumdetails['thisyear'], 'previousyear' => $insurerpremiumdetails['previousyear'], 'currentyear' => $insurerpremiumdetails['currentyear']);

        if ($request->has('filter')) {
            $returnHTML = view('Portfolio/insurerfilter', $data)->render();
        } else {
            $returnHTML = view('Portfolio/insurer', $data)->render();
        }



        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @param type $month1
     * @param type $month2
     * @param type $year
     */
    public function getrenewalsDetails(Request $request, $month1, $month2, $year) {

        $portfoliodetails = new Portfolio();
        $renewalratiodetails = $portfoliodetails->renewalratiodetails($month1, $month2, $year);

        if ($request->has('filter')) {
            $returnHTML = view('Portfolio/renewalratiofilter', $renewalratiodetails)->render();
        } else {
            $returnHTML = view('Portfolio/renewalratio', $renewalratiodetails)->render();
        }

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @param type $month1
     * @param type $month2
     * @param type $year
     * @return type
     */
    public function conversionratioDetails(Request $request, $month1, $month2, $year) {

        $portfoliodetails = new Portfolio();
        $conversiondetails = $portfoliodetails->conversionratiodetails($month1, $month2, $year);

        if ($request->has('filter')) {
            $returnHTML = view('Portfolio/conversionratiofilter', $conversiondetails)->render();
        } else {
            $returnHTML = view('Portfolio/conversionratio', $conversiondetails)->render();
        }

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @param type $quarter
     * @return type
     */
    public function salesperformancedetails(Request $request, $quarter) {

        $portfoliodetails = new Portfolio();
        $salespersonperformancedetails = $portfoliodetails->salespersonperformanceratio($quarter);

        if ($request->has('filter')) {
            $returnHTML = view('Portfolio/salesperformancefilter', $salespersonperformancedetails)->render();
        } else {
            $returnHTML = view('Portfolio/salesperform', $salespersonperformancedetails)->render();
        }

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @return type
     */
    public function exportpremiumtargetData(Request $request) {
        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();
        $premiumdetails = $portfoliodetails->grosspremiumfilter($month1, $month2, $year);
        $filename = 'premiumportfolio_' . date('YmdHis');
        Excel::create($filename, function ($excel) use ($premiumdetails) {

            $excel->sheet('Target premium', function ($sheet) use ($premiumdetails) {

                $sheet->loadView('Portfolio/exporttargetpremium', $premiumdetails);

                $sheet->getStyle('A1:E1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));

                $sheet->getStyle('A8:E8')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $premiumdetails;
        $export->graphkey = 1;

        $export->create();
        
        Storage::copy('exports/' . $filename . ".xlsx", 'userexport/' . $filename . ".xlsx");
        
        exportLogentry(12,$filename . ".xlsx");
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportrevenueData(Request $request) {
        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();
        $premiumdetails = $portfoliodetails->grosspremiumfilter($month1, $month2, $year);
        $filename = 'revenueportfolio_' . date('Ymdhis');

        Excel::create($filename, function ($excel) use ($premiumdetails) {

            $excel->sheet('Revenue', function ($sheet) use ($premiumdetails) {

                $sheet->loadView('Portfolio/exportrevenuedata', $premiumdetails);

                $sheet->getStyle('A1:E1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));

                $sheet->getStyle('A8:E8')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $premiumdetails;
        $export->graphkey = 2;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportdiversificationData(Request $request) {
        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();
        $premiumdetails = $portfoliodetails->grosspremiumfilter($month1, $month2, $year);
        $filename = 'diversificationportfolio_' . date('Ymdhis');
        Excel::create($filename, function ($excel) use ($premiumdetails) {

            $excel->sheet('Diversification', function ($sheet) use ($premiumdetails) {

                $sheet->loadView('Portfolio/exportdivesificationdata', $premiumdetails);

                $sheet->getStyle('A1:C1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $premiumdetails;
        $export->graphkey = 3;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportrenewalData(Request $request) {
        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();
        $renewalratiodetails = $portfoliodetails->renewalratiodetails($month1, $month2, $year);
        $filename = 'renewalportfolio_' . date('Ymdhis');
        Excel::create('renewalportfolio_' . date('Ymdhis'), function ($excel) use ($renewalratiodetails) {

            $excel->sheet('Renewal', function ($sheet) use ($renewalratiodetails) {

                $sheet->loadView('Portfolio/exportrenewaldata', $renewalratiodetails);
                $sheet->getStyle('A1:I1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));

                $sheet->getStyle('A2:I2')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));

                $sheet->getStyle('A5:D5')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $renewalratiodetails;
        $export->graphkey = 5;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportconversionratioData(Request $request) {
        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();
        $conversiondetails = $portfoliodetails->conversionratiodetails($month1, $month2, $year);
        $filename = 'conversionportfolio_' . date('Ymdhis');
        Excel::create('conversionportfolio_' . date('Ymdhis'), function ($excel) use ($conversiondetails) {

            $excel->sheet('Conversion', function ($sheet) use ($conversiondetails) {

                $sheet->loadView('Portfolio/exportconversionratiodata', $conversiondetails);
                $sheet->getStyle('A1:D1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));

                $sheet->getStyle('A6:D6')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));

                $sheet->getStyle('A11:D11')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $conversiondetails;
        $export->graphkey = 6;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportsalesperformanceData(Request $request) {

        $quarter = $request->get('dpib_quarter');
        $portfoliodetails = new Portfolio();

        $salepersondetails = $portfoliodetails->salespersonperformanceratio($quarter);
        $filename = 'salesperformanceportfolio_' . date('Ymdhis');
        Excel::create('salesperformanceportfolio_' . date('Ymdhis'), function ($excel) use ($salepersondetails) {

                    $excel->sheet('Performance', function ($sheet) use ($salepersondetails) {

                        $sheet->loadView('Portfolio/exportsaleperformancedata', $salepersondetails);
                        $sheet->getStyle('A1:H1')->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => 'fb9678')
                            )
                        ));

                        $sheet->getStyle('A7:D7')->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => 'fb9678')
                            )
                        ));

                        $sheet->getStyle('A13:C13')->applyFromArray(array(
                            'fill' => array(
                                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                                'color' => array('rgb' => '03A9F3')
                            )
                        ));
                    });
                })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $salepersondetails;
        $export->graphkey = 7;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportinsurerratioData(Request $request) {

        $month1 = $request->get('dpib_month');
        $month2 = $request->get('dpib_month_1');
        $year = $request->get('dpib_Year');
        $portfoliodetails = new Portfolio();

        $insurerpremiumdetails = $portfoliodetails->insurerpremiumdetails($month1, $month2, $year);

        $medicaltablecount = (count($insurerpremiumdetails["motordetails"]) >= 5) ? 5 : count($insurerpremiumdetails["motordetails"]);
        $motortablecount = (count($insurerpremiumdetails["medicaldetails"]) >= 5) ? 5 : count($insurerpremiumdetails["medicaldetails"]);
        $generaltablecount = (count($insurerpremiumdetails["generaldetails"]) >= 5) ? 5 : count($insurerpremiumdetails["generaldetails"]);
        $lifetablecount = (count($insurerpremiumdetails["lifedetails"]) >= 5) ? 5 : count($insurerpremiumdetails["lifedetails"]);
        $allinsurancetablecount = (count($insurerpremiumdetails["allinsurerdetails"]) >= 5) ? 5 : count($insurerpremiumdetails["allinsurerdetails"]);

        $filename = 'insurerportfolio_' . date('Ymdhis');

        Excel::create($filename, function ($excel) use ($insurerpremiumdetails, $medicaltablecount, $motortablecount, $generaltablecount, $lifetablecount, $allinsurancetablecount) {

            $excel->sheet('Insurer details', function ($sheet) use ($insurerpremiumdetails, $medicaltablecount, $motortablecount, $generaltablecount, $lifetablecount, $allinsurancetablecount) {

                $sheet->loadView('Portfolio/exportinsurerratiodata', $insurerpremiumdetails);
                $number1 = 1;
                $sheet->getStyle('A1:E1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));
                $number2 = 0;
                if ($medicaltablecount >= 5) {
                    $number2 = $number1 + 9;
                } else {
                    $number2 = $number1 + $medicaltablecount + 2;
                }
                $motorstring = "A" . $number2 . ":E" . $number2;

                $sheet->getStyle($motorstring)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'fb9678')
                    )
                ));
                $number3 = 0;

                if ($motortablecount >= 5) {
                    $number3 = $number2 + 9;
                } else {
                    $number3 = $number2 + $motortablecount + 2;
                }
                $generalstring = "A" . $number3 . ":E" . $number3;
                $sheet->getStyle($generalstring)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));

                $number4 = 0;

                if ($generaltablecount >= 5) {
                    $number4 = $number3 + 9;
                } else {
                    $number4 = $number3 + $generaltablecount + 2;
                }

                $lifestring = "A" . $number4 . ":E" . $number4;
                $sheet->getStyle($lifestring)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
                $number5 = 0;

                if ($lifetablecount >= 5) {
                    $number5 = $number4 + 9;
                } else if ($lifetablecount == 0) {
                    $number5 = $number4 + $lifetablecount + 3;
                } else {
                    $number5 = $number4 + $lifetablecount + 2;
                }

                $totalstring = "A" . $number5 . ":E" . $number5;
                $sheet->getStyle($totalstring)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
        })->store('xlsx', storage_path('app/exports'));

        $export = new Export();
        $export->filename = $filename . ".xlsx";
        $export->basicdata = $insurerpremiumdetails;
        $export->graphkey = 4;

        $export->create();
        return response()->download(storage_path('app/exports/' . $filename . ".xlsx"))->deleteFileAfterSend(true);
    }
}
