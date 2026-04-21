<?php

namespace App\Http\Controllers\Salesperson;

use Illuminate\Http\Request;
use Auth;
use App\Http\Controllers\Controller;
use File;
use Response;
use App\Http\Classes\Salesanalysis;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Description of targetController
 *
 * @author j.mani
 */
class targetController extends Controller {

    public function targetdashboardInfo() {
        $adminFlag = false;
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {
            $adminFlag = true;
        } else {
            $adminFlag = false;
        }
        $startmonth = date('n');
        $endmonth = date('n');

        $year = date("Y");

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $startmonth;
        $salesAnalysis->endmonth = $endmonth;
        $salesAnalysis->year = $year;
        $salesAnalysis->adminFlag = $adminFlag;
        $allTargetDetails = $salesAnalysis->targetDetails();

//dd($allTargetDetails['totalSalesAnalysis']);
        $data = array('monthlypremiumDetails' => $allTargetDetails['premiumtargetDetails'], 'monthlyBorDetails' => $allTargetDetails['borDetails'], 'salespersonArray' => $allTargetDetails['salepersonArray'], 'bargraphArray' => $allTargetDetails['bargraphPremiumArray'], 'borbargraph' => $allTargetDetails['bargraphborcount'], 'totalDetails' => $allTargetDetails['totalDetails'], 'totalBorDetails' => $allTargetDetails['totalBorDetails'], 'totalSalesAnalysis' => $allTargetDetails['totalSalesAnalysis'], 'totalBorAnalysis' => $allTargetDetails['totalBorAnalysis'],'leadcategorycount'=>$allTargetDetails['leadcategorycount']);
        return view('Salesperson/index', $data);
    }

    /**
     * To collect sales target details
     * @param Request $request
     * @return type
     */
    public function getSalestargets(Request $request) {


        $adminFlag = false;
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {
            $adminFlag = true;
        } else {
            $adminFlag = false;
        }



        $startmonth = $request->get('month_1');
        $endmonth = $request->get('month_2');
        $year = $request->get('year');

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $startmonth;
        $salesAnalysis->endmonth = $endmonth;
        $salesAnalysis->year = $year;
        $salesAnalysis->adminFlag = $adminFlag;

        $allTargetDetails = $salesAnalysis->targetDetails();
        $data = array('monthlypremiumDetails' => $allTargetDetails['premiumtargetDetails'], 'monthlyBorDetails' => $allTargetDetails['borDetails'], 'salespersonArray' => $allTargetDetails['salepersonArray'], 'bargraphArray' => $allTargetDetails['bargraphPremiumArray'], 'borbargraph' => $allTargetDetails['bargraphborcount'], 'totalDetails' => $allTargetDetails['totalDetails'], 'totalBorDetails' => $allTargetDetails['totalBorDetails'], 'totalSalesAnalysis' => $allTargetDetails['totalSalesAnalysis'], 'totalBorAnalysis' => $allTargetDetails['totalBorAnalysis'],'leadcategorycount'=>$allTargetDetails['leadcategorycount']);

        $returnHTML = view('Salesperson/salespersontemplate', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param type $month1
     * @param type $year
     * @param type $month2
     * @return type
     */
    public function generateExcelandExport($month1, $year, $month2) {

        $adminFlag = false;
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {
            $adminFlag = true;
        } else {
            $adminFlag = false;
        }

        $salesAnalysis = new Salesanalysis();
        $salesAnalysis->startmonth = $month1;
        $salesAnalysis->endmonth = $month2;
        $salesAnalysis->year = $year;
        $salesAnalysis->adminFlag = $adminFlag;
        $salesAnalysis->alltargetDetails = $salesAnalysis->targetDetails();

        $spreadsheet = $salesAnalysis->generateExcelgraph();

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->setIncludeCharts(true);
        File::isDirectory('downloads/salesanalysis') or File::makeDirectory('downloads/salesanalysis', 0777, true, true);
        $filename = 'salesanalysis_' . Auth::user()->id . time() . ".xlsx";

        $writer->save('downloads/salesanalysis/' . $filename);

        return Response::download(public_path() . '/downloads/salesanalysis/' . $filename, $filename, [], 'attachment');
    }

}
