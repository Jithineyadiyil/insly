<?php

namespace App\Http\Classes;

use File;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend as ChartLegend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;

/**
 * Description of Salesanalysis
 *
 * @author j.mani
 */
class Convertionratio {

    public function generateReport($form) {

        $spreadsheet = new Spreadsheet();
        $reportArray = array();
        $reportArray['documentapprove'] = $this->documentapprovedetails($form);
        $reportArray['pendingwithsales'] = $this->pendingwithsalesdetails($form);
        $reportArray['pendingwithclient'] = $this->pendingwithclientsdetails($form);
        $reportArray['lost'] = $this->lostdetails($form);
        $reportArray['policyupload'] = $this->policydetails($form);

        $dataArray = $this->createDataArray($reportArray);

        $worksheet = $spreadsheet->getActiveSheet();
        $worksheet->setTitle('Report');
        $this->cellBorderStyling($worksheet);
        //$this->cellBorderStyling($worksheet, $salespersonCount);

        $worksheet->fromArray($dataArray);

        /*         * ************************************************************ REQUEST COUNTWISE ANALYSIS ****************************************************************************** */
        $dataSeriesLabels1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Total count']), // 2010
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Policy count']), // 2011
        ];

        $xAxisTickValues1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, array('Conversion ratio count policy')), // Q1 to Q4
        ];
        $dataSeriesValues1 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, array($dataArray[7][1])),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, array($dataArray[4][1])),
        ];

        $series1 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues1) - 1), // plotOrder
                $dataSeriesLabels1, // plotLabel
                $xAxisTickValues1, // plotCategory
                $dataSeriesValues1        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series1->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea1 = new PlotArea(null, [$series1]);
// Set the chart legend
        $legend1 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title1 = new Title('Conversion ratio policy count analysis');
        $yAxisLabel1 = new Title('Count');
//
// Create the chart
        $chart1 = new Chart(
                'chart1', // name
                $title1, // title
                $legend1, // legend
                $plotArea1, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel1 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $chart1->setTopLeftPosition('C12');
        $chart1->setBottomRightPosition('F23');

// Add the chart to the worksheet
        $worksheet->addChart($chart1);

        /*         * ************************************************************ REQUEST PREMIUMWISE ANALYSIS ****************************************************************************** */

        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Total premium']), // 2010
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Policy premium']), // 2011
        ];

        $xAxisTickValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, array('Conversion ratio premium policy')), // Q1 to Q4
        ];

        $dataSeriesValues2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, array($dataArray[7][2])),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, array($dataArray[4][2])),
        ];

        $series2 = new DataSeries(
                DataSeries::TYPE_BARCHART, // plotType
                DataSeries::GROUPING_STANDARD, // plotGrouping
                range(0, count($dataSeriesValues2) - 1), // plotOrder
                $dataSeriesLabels2, // plotLabel
                $xAxisTickValues2, // plotCategory
                $dataSeriesValues2        // plotValues
        );
// Set additional dataseries parameters
//     Make it a vertical column rather than a horizontal bar graph
        $series2->setPlotDirection(DataSeries::DIRECTION_COL);

// Set the series in the plot area
        $plotArea2 = new PlotArea(null, [$series2]);
// Set the chart legend
        $legend2 = new ChartLegend(ChartLegend::POSITION_RIGHT, null, false);
//
        $title2 = new Title('Conversion ratio policy premium analysis');
        $yAxisLabel2 = new Title('Amount (SAR)');
//
// Create the chart
        $chart2 = new Chart(
                'chart2', // name
                $title2, // title
                $legend2, // legend
                $plotArea2, // plotArea
                true, // plotVisibleOnly
                DataSeries::EMPTY_AS_GAP, // displayBlanksAs
                null, // xAxisLabel
                $yAxisLabel2 // yAxisLabel
        );

// Set the position where the chart should appear in the worksheet
        $chart2->setTopLeftPosition('C25');
        $chart2->setBottomRightPosition('F36');

// Add the chart to the worksheet
        $worksheet->addChart($chart2);

        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->setIncludeCharts(true);
        $filepath = storage_path() . '/app/downloads/conversionratioreport';
        File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);

        $filename = 'conversionratioreport_' . time() . ".xlsx";

        $writer->save($filepath . '/' . $filename);
        
        Storage::copy('downloads/conversionratioreport/' . $filename , 'userexport/' . $filename );
        
         exportLogentry(10,$filename);
        return $filepath . '/' . $filename;
    }

    /**
     * 
     * @param type $form
     * @return type
     */
    private function documentapprovedetails($form) {


        if ($form['inceptioncheck'] != '') {
            $documentapproveArray['sum'] = DB::table('crm_main_table')->where('status', 3)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->sum('expect_premium');
            $documentapproveArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 3)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->count();
        } else {
            $documentapproveArray['sum'] = DB::table('crm_main_table')->where('status', 3)->sum('expect_premium');
            $documentapproveArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 3)->count();
        }


        return $documentapproveArray;
    }

    /**
     * 
     * @param type $form
     * @return type
     */
    private function pendingwithsalesdetails($form) {


        if ($form['inceptioncheck'] != '') {
            $pendingwithsalesArray['sum'] = DB::table('crm_main_table')->where('status', 11)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->sum('expect_premium');
            $pendingwithsalesArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 11)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->count();
        } else {
            $pendingwithsalesArray['sum'] = DB::table('crm_main_table')->where('status', 11)->sum('expect_premium');
            $pendingwithsalesArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 11)->count();
        }


        return $pendingwithsalesArray;
    }

    /**
     * 
     * @param type $form
     * @return type
     */
    private function pendingwithclientsdetails($form) {


        if ($form['inceptioncheck'] != '') {
            $pendingwithclientArray['sum'] = DB::table('crm_main_table')->where('status', 12)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->sum('expect_premium');
            $pendingwithclientArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 12)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->count();
        } else {
            $pendingwithclientArray['sum'] = DB::table('crm_main_table')->where('status', 12)->sum('expect_premium');
            $pendingwithclientArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 12)->count();
        }


        return $pendingwithclientArray;
    }

    /**
     * 
     * @param type $form
     * @return type
     */
    private function lostdetails($form) {


        if ($form['inceptioncheck'] != '') {
            $lostArray['sum'] = DB::table('crm_main_table')->where('status', 10)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->sum('expect_premium');
            $lostArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 10)->whereBetween('created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->count();
        } else {
            $lostArray['sum'] = DB::table('crm_main_table')->where('status', 10)->sum('expect_premium');
            $lostArray['count'] = DB::table('crm_main_table')->select('id')->where('status', 10)->count();
        }


        return $lostArray;
    }

    /**
     * 
     * @param type $form
     * @return type
     */
    private function policydetails($form) {
        if ($form['inceptioncheck'] != '') {
            $policyArray['sum'] = DB::table('crm_main_table as m')->join('policies as p', 'p.crm_id', '=', 'm.id')->whereIn('m.status', [7, 9])->whereBetween('m.created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->sum('p.gross_amount');
            $policyArray['count'] = DB::table('crm_main_table as m')->join('policies as p', 'p.crm_id', '=', 'm.id')->whereIn('m.status', [7, 9])->whereBetween('m.created_date', [$form['startdate'] . ' 00:00', $form['enddate'] . ' 23:59'])->count();
        } else {
            $policyArray['sum'] = DB::table('crm_main_table as m')->join('policies as p', 'p.crm_id', '=', 'm.id')->whereIn('m.status', [7, 9])->sum('p.gross_amount');
            $policyArray['count'] = DB::table('crm_main_table as m')->join('policies as p', 'p.crm_id', '=', 'm.id')->whereIn('m.status', [7, 9])->select('m.id')->count();
        }
        return $policyArray;
    }

    /**
     *
     * @param type $premiumDetails
     * @param type $type
     * @return string
     */
    private function createDataArray($detailsArray) {


        $dataArray = array();
        $dataArray[0][0] = 'CRM Status (A)';
        $dataArray[0][1] = 'Count(B)';
        $dataArray[0][2] = 'Premium (C)';
        $dataArray[0][3] = '';
        $dataArray[0][4] = '';

        $grandcountTotal = $detailsArray['lost']['count'] + $detailsArray['policyupload']['count'] + $detailsArray['pendingwithclient']['count'] + $detailsArray['pendingwithsales']['count'] + $detailsArray['documentapprove']['count'];
        $grandpremiumTotal = $detailsArray['lost']['sum'] + $detailsArray['policyupload']['sum'] + $detailsArray['pendingwithclient']['sum'] + $detailsArray['pendingwithsales']['sum'] + $detailsArray['documentapprove']['sum'];

        $dataArray[1][0] = 'Document approved';
        $dataArray[1][1] = $detailsArray['documentapprove']['count'];
        $dataArray[1][2] = $detailsArray['documentapprove']['sum'];
        $dataArray[1][3] = '';
        $dataArray[1][4] = '';

        $dataArray[2][0] = 'Pending with Sales';
        $dataArray[2][1] = $detailsArray['pendingwithsales']['count'];
        $dataArray[2][2] = $detailsArray['pendingwithsales']['sum'];
        $dataArray[2][3] = '';
        $dataArray[2][4] = '';

        $dataArray[3][0] = 'Pending with Client';
        $dataArray[3][1] = $detailsArray['pendingwithclient']['count'];
        $dataArray[3][2] = $detailsArray['pendingwithclient']['sum'];
        $dataArray[3][3] = '';
        $dataArray[3][4] = '';

        $dataArray[4][0] = 'Policy uploaded';
        $dataArray[4][1] = $detailsArray['policyupload']['count'];
        $dataArray[4][2] = $detailsArray['policyupload']['sum'];
        $dataArray[4][3] = '';
        $dataArray[4][4] = '';

        $dataArray[5][0] = 'Lost';
        $dataArray[5][1] = $detailsArray['lost']['count'];
        $dataArray[5][2] = $detailsArray['lost']['sum'];
        $dataArray[5][3] = '';
        $dataArray[5][4] = '';

        $dataArray[6][0] = '';
        $dataArray[6][1] = '';
        $dataArray[6][2] = '';
        $dataArray[6][3] = 'Conversion Ratio Count Policy uploaded (B5) / Total (B8)';
        $dataArray[6][4] = 'Conversion Ratio Premium Policy uploaded (C5) / Total (C8)';

        $dataArray[7][0] = 'Total';
        $dataArray[7][1] = $grandcountTotal;
        $dataArray[7][2] = $grandpremiumTotal;
        $dataArray[7][3] = sprintf("%.2f%%", ($detailsArray['policyupload']['count'] * 100) / $grandcountTotal);
        $dataArray[7][4] = sprintf("%.2f%%", ($detailsArray['policyupload']['sum'] * 100) / $grandpremiumTotal);

        return $dataArray;
    }

    /**
     *
     * @param type $worksheet
     * @param type $salespersonCount
     */
    private function cellBorderStyling(&$worksheet) {

        $worksheet->getColumnDimension('E')->setWidth(250, 'pt');
        $worksheet->getColumnDimension('D')->setWidth(250, 'pt');

        $worksheet->mergeCells('A7:C7');

        $worksheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('03A9F3');
        $worksheet->getStyle('C1:C8')->getBorders()->getRight()->setBorderStyle(Border::BORDER_MEDIUM)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A1:E1')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_MEDIUM)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('A8:E8')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_MEDIUM)->setColor(new Color('FFFF0000'));
        $worksheet->getStyle('E1:E8')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_MEDIUM)->setColor(new Color('FFFF0000'));
    }
}
