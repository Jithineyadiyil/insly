<?php

namespace App\Http\Classes;

use Excel;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;

/**
 * Description of Export
 *
 * @author j.mani
 */
class Export {

    public $basicdata = array();
    public $filename = '';
    public $graphkey = '';

    public function create() {

        try {
            switch ($this->graphkey) {
                case 1:
                    $this->addPremiumBarChartToExcel();
                    break;
                case 2:
                    $this->addRevenueBarChartToExcel();
                    break;

                case 3:
                    $this->addDiversificationPieChartToExcel();
                    break;

                case 4:
                    $this->addInsurerPieChartToExcel();
                    break;

                case 5:
                    $this->addRenewalPieChartToExcel();
                    break;

                case 6:
                    $this->addConversionPieChartToExcel();
                    break;

                case 7:

                    $this->addSaleperformanceBarChartToExcel();
                    break;
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    public function addPremiumBarChartToExcel() {
        // Load the stored Excel file using PHPExcel directly
        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();

        $lobtype = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'Type');
        $targets = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'target');
        $amounts = array_values($this->basicdata['currentmonth']['amountDetails']);

        $dataSeriesLabels = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']),
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $lobtype), // Q1 to Q4
        ];
        $dataSeriesValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $targets),
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $amounts),
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Clustered grouping
                [0, count($dataSeriesValues) - 1], // Plot order
                $dataSeriesLabels, // No series labels
                $xAxisTickValues, // X-axis categories
                $dataSeriesValues                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Total Vs Actual Premium');

        $yAxisLabel = new \PHPExcel_Chart_Title('Value (SAR)');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G2');
        $chart->setBottomRightPosition('N15');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */


        $currentyearamounts = array_values($this->basicdata['currentmonth']['amountDetails']);
        $previousyearamounts = array_values($this->basicdata['lastyearsametime']['amountDetails']);
        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Current year']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Previous Year']),
        ];

        $dataSeriesValues2 = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $currentyearamounts),
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $previousyearamounts),
        ];

        // Create chart data series
        $series2 = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Clustered grouping
                [0, count($dataSeriesValues2) - 1], // Plot order
                $dataSeriesLabels2, // No series labels
                $xAxisTickValues, // X-axis categories
                $dataSeriesValues2                                       // Y-axis values
        );

        // Create the plot area
        $plotArea2 = new \PHPExcel_Chart_PlotArea(null, [$series2]);

        // Create the chart legend
        $legend2 = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title2 = new \PHPExcel_Chart_Title('Current Years Vs Previous Year');

        $yAxisLabel2 = new \PHPExcel_Chart_Title('Value (SAR)');

        // Create the chart object
        $chart2 = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title2, // Chart title
                $legend2, // Chart legend
                $plotArea2, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel2        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart2->setTopLeftPosition('B16');
        $chart2->setBottomRightPosition('H32');

        // Add chart to the worksheet
        $sheet->addChart($chart2);

        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */


        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart
    }

    public function addRevenueBarChartToExcel() {
        // Load the stored Excel file using PHPExcel directly
        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();

        $lobtype = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'Type');
        $targets = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'commission_target');
        $amounts = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'commissionAmount');
        $dataSeriesLabels = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Target']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Achieved']),
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $lobtype), // Q1 to Q4
        ];
        $dataSeriesValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $targets),
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $amounts),
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Clustered grouping
                [0, count($dataSeriesValues) - 1], // Plot order
                $dataSeriesLabels, // No series labels
                $xAxisTickValues, // X-axis categories
                $dataSeriesValues                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Total Vs Actual Revenue');

        $yAxisLabel = new \PHPExcel_Chart_Title('Value (SAR)');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G2');
        $chart->setBottomRightPosition('N15');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */


        $currentyearamounts = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'commissionAmount');
        $previousyearamounts = array_column($this->basicdata['lastyearsametime']['monthlyDetails'], 'commissionAmount');
        $dataSeriesLabels2 = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Current year']),
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 1, ['Previous Year']),
        ];

        $dataSeriesValues2 = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $currentyearamounts),
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $previousyearamounts),
        ];

        // Create chart data series
        $series2 = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Clustered grouping
                [0, count($dataSeriesValues2) - 1], // Plot order
                $dataSeriesLabels2, // No series labels
                $xAxisTickValues, // X-axis categories
                $dataSeriesValues2                                       // Y-axis values
        );

        // Create the plot area
        $plotArea2 = new \PHPExcel_Chart_PlotArea(null, [$series2]);

        // Create the chart legend
        $legend2 = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title2 = new \PHPExcel_Chart_Title('Current Years Vs Previous Year');

        $yAxisLabel2 = new \PHPExcel_Chart_Title('Value (SAR)');

        // Create the chart object
        $chart2 = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title2, // Chart title
                $legend2, // Chart legend
                $plotArea2, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel2        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart2->setTopLeftPosition('B16');
        $chart2->setBottomRightPosition('H32');

        // Add chart to the worksheet
        $sheet->addChart($chart2);

        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */


        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart
    }

    public function addDiversificationPieChartToExcel() {
        // Load the stored Excel file using PHPExcel directly
        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();

        $lobtype = array_column($this->basicdata['currentmonth']['monthlyDetails'], 'Type');

        $totaldiversification = floatval($this->basicdata['currentmonth']['amountDetails'][4]) + floatval($this->basicdata['currentmonth']['amountDetails'][3]) + floatval($this->basicdata['currentmonth']['amountDetails'][2]) + floatval($this->basicdata['currentmonth']['amountDetails'][1]);

        $dataArray = [(int) round(floatval($this->basicdata['currentmonth']["amountDetails"][1]) / $totaldiversification * 100, 0), (int) round(floatval($this->basicdata['currentmonth']['amountDetails'][2]) / $totaldiversification * 100, 0), (int) round(floatval($this->basicdata['currentmonth']['amountDetails'][3]) / $totaldiversification * 100, 0), (int) round(floatval($this->basicdata['currentmonth']['amountDetails'][4]) / $totaldiversification * 100, 0)];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $dataArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $lobtype), // Q1 to Q4
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Diversification');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G2');
        $chart->setBottomRightPosition('N15');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart
    }

    public function addInsurerPieChartToExcel() {
        // Load the stored Excel file using PHPExcel directly
        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();

        $labelarray = [];
        $percentageArray = [];

        $thisyear = date('Y');
        $thisyeartotal = $this->basicdata['thisyear'];
        $i = 0;
        $otheramount = 0;
        foreach ($this->basicdata['allinsurerdetails'] as $key => $value) {
            if ($i > 4) {
                $labelarray[5] = 'Others';
                if (isset($value[$thisyear])) {
                    $otheramount = $otheramount + $value[$thisyear];
                }
                $percentageArray[5] = (int) round(floatval($otheramount) / $thisyeartotal * 100);
            } else {
                $labelarray[$i] = $key;
                $percentageArray[$i] = (int) round(floatval($value[$thisyear]) / $thisyeartotal * 100);
            }

            $i++;
        }

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 4, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 4, $labelarray), // Q1 to Q4
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Insurer portfolio');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G2');
        $chart->setBottomRightPosition('N15');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart  
    }

    public function addRenewalPieChartToExcel() {
        // Load the stored Excel file using PHPExcel directly

        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();
        $ratiodata = $this->basicdata["firstarray"];
        $securedata = $this->basicdata["secondarray"];

        /*         * ******************************************************************************* FIRST GRAPH  ********************************************************************************** */
        $percentageArray = [(int) round(floatval(100 - $ratiodata['renewalamountper'])), (int) round(floatval($ratiodata['renewalamountper']))];
        $labelarray = ["New amount%", "Renewal amount%"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];
        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B10');
        $chart->setBottomRightPosition('E22');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * ******************************************************************************* FIRST GRAPH END ********************************************************************************** */



        /*         * ******************************************************************************* SECOND GRAPH  ********************************************************************************** */
        $percentageArray = [(int) round(floatval($securedata['total']['ratio'])), (int) round(floatval(100 - $securedata['total']['ratio']))];
        $labelarray = ["Secured renewals", "Lost renewals"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('DIB');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G10');
        $chart->setBottomRightPosition('L22');

        // Add chart to the worksheet
        $sheet->addChart($chart);
        /*         * ******************************************************************************* SECOND GRAPH END ********************************************************************************** */

        /*         * ******************************************************************************* THIRD GRAPH  ********************************************************************************** */

        $percentageArray = [(int) round(floatval($securedata['direct']['ratio'])), (int) round(floatval(100 - $securedata['direct']['ratio']))];
        $labelarray = ["Secured renewals", "Lost renewals"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];
        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Direct');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B24');
        $chart->setBottomRightPosition('E36');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * ******************************************************************************* THIRD GRAPH END ********************************************************************************** */

        /*         * ******************************************************************************* FOURTH GRAPH  ********************************************************************************** */
        $percentageArray = [(int) round(floatval($securedata['sales']['ratio'])), (int) round(floatval(100 - $securedata['sales']['ratio']))];
        $labelarray = ["Secured renewals", "Lost renewals"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];
        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Sales');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G24');
        $chart->setBottomRightPosition('L36');

        // Add chart to the worksheet
        $sheet->addChart($chart);
        /*         * ******************************************************************************* FOURTH GRAPH END ********************************************************************************** */

        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart  
    }

    /**
     * 
     */
    public function addConversionPieChartToExcel() {
        // Load the stored Excel file using PHPExcel directly

        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();
        $securedata = $this->basicdata["firstarray"];
        $lostdata = $this->basicdata["secondarray"];

        $directratio = 0;
        $saleratio = 0;
        $totalratio = 0;
        if (($securedata['direct']['amount'] + $lostdata['direct']['amount'] ) > 0) {
            $directratio = (int) round(floatval($securedata['direct']['amount'] / ($lostdata['direct']['amount'] + $securedata['direct']['amount'] )) * 100);
        }

        if (($securedata['sales']['amount'] + $lostdata['sales']['amount'] ) > 0) {
            $saleratio = (int) round(floatval($securedata['sales']['amount'] / ($lostdata['sales']['amount'] + $securedata['sales']['amount'] )) * 100);
        }


        if (($securedata['sales']['amount'] + $lostdata['sales']['amount'] + $securedata['direct']['amount'] + $lostdata['direct']['amount'] ) > 0) {
            $totalratio = (int) round(floatval(($securedata['sales']['amount'] + $securedata['direct']['amount']) / ($securedata['sales']['amount'] + $lostdata['sales']['amount'] + $securedata['direct']['amount'] + $lostdata['direct']['amount'] )) * 100);
        }



        /*         * ******************************************************************************* FIRST GRAPH  ********************************************************************************** */
        $percentageArray = [$directratio, 100 - $directratio];
        $labelarray = ["Secured SAR", "Lost SAR"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];
        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Direct');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B16');
        $chart->setBottomRightPosition('E28');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * ******************************************************************************* FIRST GRAPH END ********************************************************************************** */



        /*         * ******************************************************************************* SECOND GRAPH  ********************************************************************************** */
        $percentageArray = [$saleratio, 100 - $saleratio];
        $labelarray = ["Secured SAR", "Lost SAR"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];

        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Sales');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('G16');
        $chart->setBottomRightPosition('L28');

        // Add chart to the worksheet
        $sheet->addChart($chart);
        /*         * ******************************************************************************* SECOND GRAPH END ********************************************************************************** */

        /*         * ******************************************************************************* THIRD GRAPH  ********************************************************************************** */

        $percentageArray = [$totalratio, 100 - $totalratio];
        $labelarray = ["Secured SAR%", "Lost SAR%"];

        $xAxisVales = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, null, null, 2, $percentageArray), // Q1 to Q4
        ];

        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, null, null, 2, $labelarray), // Q1 to Q4
        ];
        // Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Bar chart type
                null, // Clustered grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories
                $xAxisVales                                       // Y-axis values
        );

        // Create the plot area
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);

        // Create the chart legend
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

        // Create the chart title
        $title = new \PHPExcel_Chart_Title('Total');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Chart title
                $legend, // Chart legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                null        // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B30');
        $chart->setBottomRightPosition('E42');

        // Add chart to the worksheet
        $sheet->addChart($chart);

        /*         * ******************************************************************************* THIRD GRAPH END ********************************************************************************** */



        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart     
    }

    public function addSaleperformanceBarChartToExcel() {

        $labelArray = [];
        $monthlyaverage = [];
        $conversionratio = [];
        $retentionratio = [];
        $newrenewalratio = [];
        $newarray = [];
        $renewarray = [];
        $i = 0;

        foreach ($this->basicdata['salesdetails'] as $salepersons) {

            $labelArray[$i] = $salepersons['name'];
            $monthlyaverage[$i] = ($salepersons['securedamount'] > 0) ? (int) round(floatval($salepersons['securedamount'] / 3)) : 0;
            $conversionratio[$i] = (($salepersons['securedamount'] + $salepersons['lostamount']) > 0 && $salepersons['securedamount'] > 0) ? (int) round((floatval($salepersons['securedamount']) / floatval($salepersons['securedamount'] + $salepersons['lostamount'])) * 100) : 0;
            $retentionratio[$i] = (($salepersons['securedrenewalamount'] + $salepersons['lostrenewalamount']) > 0 && $salepersons['securedrenewalamount'] > 0) ? (int) round(floatval($salepersons['securedrenewalamount'] / $salepersons['securedrenewalamount'] + $salepersons['lostrenewalamount'])) * 100 : 0;

            $renewarray[$i] = ($salepersons['securedamount'] > 0 && $salepersons['securedrenewalamount'] > 0) ? (int) round((floatval($salepersons['securedrenewalamount']) / floatval($salepersons['securedrenewalamount'] + $salepersons['securedamount'])) * 100) : 0;
            $newarray[$i] = ($salepersons['securedamount'] > 0 && $salepersons['securedrenewalamount'] > 0) ? (int) (100 - round((floatval($salepersons['securedrenewalamount']) / floatval($salepersons['securedrenewalamount'] + $salepersons['securedamount'])) * 100)) : 0;
            $i++;
        }




        // Load the stored Excel file using PHPExcel directly
        $filePath = storage_path('app/exports/' . $this->filename);
        $excel = \PHPExcel_IOFactory::load($filePath);

        // Select the first sheet
        $sheet = $excel->getActiveSheet();
        $xAxisTickValues = [
            new \PHPExcel_Chart_DataSeriesValues('String', null, null, count($labelArray), $labelArray)
        ];

        $dataSeriesValues = [
            new \PHPExcel_Chart_DataSeriesValues('Number', null, null, count($monthlyaverage), $monthlyaverage)
        ];

// Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories (labels)
                $dataSeriesValues  // Y-axis values (data)
        );

// Create the plot area and chart legend
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

// Create the chart title and Y-axis label
        $title = new \PHPExcel_Chart_Title('Monthly Average');
        $yAxisLabel = new \PHPExcel_Chart_Title('Value (SAR)');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Title
                $legend, // Legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('A42');
        $chart->setBottomRightPosition('M60');
        $sheet->addChart($chart);
        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */

        $dataSeriesValues2 = [
            new \PHPExcel_Chart_DataSeriesValues('Number', null, null, count($conversionratio), $conversionratio)
        ];

// Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories (labels)
                $dataSeriesValues2  // Y-axis values (data)
        );

// Create the plot area and chart legend
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

// Create the chart title and Y-axis label
        $title = new \PHPExcel_Chart_Title('Conversion ratio');
        $yAxisLabel = new \PHPExcel_Chart_Title('Percentage');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Title
                $legend, // Legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B62');
        $chart->setBottomRightPosition('G74');
        $sheet->addChart($chart);

        /*         * *******************************************************************   SECOND GRAPH                           ************************************************************************************************ */

        /*         * *******************************************************************   THIRD GRAPH                           ************************************************************************************************ */

        $dataSeriesValues3 = [
            new \PHPExcel_Chart_DataSeriesValues('Number', null, null, count($retentionratio), $retentionratio)
        ];

// Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories (labels)
                $dataSeriesValues3  // Y-axis values (data)
        );

// Create the plot area and chart legend
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

// Create the chart title and Y-axis label
        $title = new \PHPExcel_Chart_Title('Retention ratio');
        $yAxisLabel = new \PHPExcel_Chart_Title('Percentage');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Title
                $legend, // Legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('H62');
        $chart->setBottomRightPosition('P74');
        $sheet->addChart($chart);

        /*         * *******************************************************************   THIRD GRAPH                           ************************************************************************************************ */

        /*         * *******************************************************************   FOURTH GRAPH                           ************************************************************************************************ */

        $dataSeriesValues4 = [
            new \PHPExcel_Chart_DataSeriesValues('Number', null, null, count($renewarray), $renewarray),
            new \PHPExcel_Chart_DataSeriesValues('Number', null, null, count($newarray), $newarray)
        ];

// Create chart data series
        $series = new \PHPExcel_Chart_DataSeries(
                \PHPExcel_Chart_DataSeries::TYPE_BARCHART, // Bar chart type
                \PHPExcel_Chart_DataSeries::GROUPING_STANDARD, // Grouping
                [0], // Plot order
                [], // No series labels
                $xAxisTickValues, // X-axis categories (labels)
                $dataSeriesValues4  // Y-axis values (data)
        );

// Create the plot area and chart legend
        $plotArea = new \PHPExcel_Chart_PlotArea(null, [$series]);
        $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, null, false);

// Create the chart title and Y-axis label
        $title = new \PHPExcel_Chart_Title('Renewal Vs New');
        $yAxisLabel = new \PHPExcel_Chart_Title('Percentage');

        // Create the chart object
        $chart = new \PHPExcel_Chart(
                'chart1', // Chart name
                $title, // Title
                $legend, // Legend
                $plotArea, // Plot area
                true, // Plot visible only
                'gap', // Display blanks as gaps
                null, // X-axis label
                $yAxisLabel // Y-axis label
        );

        // Set chart position within the worksheet
        $chart->setTopLeftPosition('B78');
        $chart->setBottomRightPosition('G88');
        $sheet->addChart($chart);

        /*         * *******************************************************************   FOURTH GRAPH                           ************************************************************************************************ */







        // Step 3: Save the file with the chart
        $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $writer->setIncludeCharts(true);  // Enable chart rendering
        $writer->save($filePath);  // Save the file with the chart
    }
}
