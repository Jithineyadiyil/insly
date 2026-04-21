<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Classes\SamaFiltter;
use Session;
use Excel;
use Illuminate\Support\Facades\Storage;
use PHPExcel_Style_Border;
use PHPExcel_Style_Fill;
use App\Http\Classes\Balancesheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class SamaReportController extends Controller {

    private $filepath;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');
    }
    public function samareportDetails() {

        $form = array();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        //salesperson
        //Products
        $products = DB::table('insurance_product')->distinct()->where('status', '1')->orderBy('product_name')->pluck('product_name', 'id')->toArray();
        return view('Samareport/samareport', array('insuranceCompanies' => $insuranceCompany, 'formData' => $form, 'products' => $products));
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function samareportFilter(Request $request) {

        $filterObj = new SamaFiltter();
        $form = array();
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $form['inceptionStart'] = $request->get('ins_startDate');
        $form['inceptionEnd'] = $request->get('ins_endDate');
        $form['endStart'] = $request->get('end_startDate');
        $form['endEnddate'] = $request->get('end_endDate');

        $form['insurer'] = ($request->has('insurer')) ? $request->get('insurer') : '';
        $form['startdate'] = ($request->has('startdate')) ? $request->get('startdate') : '';
        $form['enddate'] = ($request->has('enddate')) ? $request->get('enddate') : '';

        $form['product'] = ($request->has('product')) ? $request->get('product') : '';

        $form['inceptioncheck'] = ($request->has('inceptioncheck')) ? $request->get('inceptioncheck') : '';
        $form['duedatecheck'] = ($request->has('duedatecheck')) ? $request->get('duedatecheck') : '';
        $form['enddatecheck'] = ($request->has('enddatecheck')) ? $request->get('enddatecheck') : '';

        $premiumDetails = $filterObj->getAllInstallmentDetails($request);

        $companyArray = array();
        $totalArray = array('new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $policyIds = array();
        $allPolicyIds = array();

        //FOR SHEET2


        $generalLOB1 = [19, 20, 21];
        $generalLOB2 = [18, 7, 6, 5, 4, 3];
        $generalLOB3 = [35];
        $generalLOB4 = [68];
        $generalLOB5 = [81];
        $generalLOB6 = [82];
        $motorLOB1 = [26, 27];
        $motorLOB2 = [24, 25, 76];
        $medicalLOB = [11, 22];
        $lifeLOB1 = [75];
        $lifeLOB2 = [10, 74];

        $generalArray = $this->createInitialArray();
        
        foreach ($premiumDetails as $premiumDetail) {

            if($premiumDetail->insurerId ==36){
                // AXA to GIG Merge related change
              $premiumDetail->insurerId = 49;  
            }
            
            if (!array_key_exists($premiumDetail->insurerId, $companyArray)) {
                $companyArray[$premiumDetail->insurerId] = array('name' => '', 'name_ar' => '', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
            }
            
            
            $companyArray[$premiumDetail->insurerId]['name'] = ($premiumDetail->insurerId==49) ? 'GIG':$premiumDetail->insurer_name;
            $companyArray[$premiumDetail->insurerId]['name_ar'] = ($premiumDetail->insurerId==49) ? 'شركة جي أي جي':$premiumDetail->insurer_name_ar; 
            if ($premiumDetail->previous_policy_id != '') {
                //renewal   
                $companyArray[$premiumDetail->insurerId]['renewal_amount'] = $companyArray[$premiumDetail->insurerId]['renewal_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $companyArray[$premiumDetail->insurerId]['renewal_commission'] = $companyArray[$premiumDetail->insurerId]['renewal_commission'] + $premiumDetail->salesCommissionamount;
                if (!in_array($premiumDetail->policyId, $policyIds)) {
                    $companyArray[$premiumDetail->insurerId]['renewal_count'] = $companyArray[$premiumDetail->insurerId]['renewal_count'] + 1;
                    $policyIds[] = $premiumDetail->policyId;
                    $totalArray['total_count'] = $totalArray['total_count'] + 1;
                    $totalArray['renewal_count'] = $totalArray['renewal_count'] + 1;
                    
                    $companyArray[$premiumDetail->insurerId]['total_count'] = $companyArray[$premiumDetail->insurerId]['total_count'] + 1;
                }

                $companyArray[$premiumDetail->insurerId]['total_amount'] = $companyArray[$premiumDetail->insurerId]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $companyArray[$premiumDetail->insurerId]['total_commission'] = $companyArray[$premiumDetail->insurerId]['total_commission'] + $premiumDetail->salesCommissionamount;
                

                $totalArray['renewal_amount'] = $totalArray['renewal_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $totalArray['renewal_commission'] = $totalArray['renewal_amount'] + $premiumDetail->salesCommissionamount;

                $totalArray['total_amount'] = $totalArray['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;

                $totalArray['total_commission'] = $totalArray['total_commission'] + $premiumDetail->salesCommissionamount;
            } else {
                //new policies
                $companyArray[$premiumDetail->insurerId]['new_amount'] = $companyArray[$premiumDetail->insurerId]['new_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $companyArray[$premiumDetail->insurerId]['new_commission'] = $companyArray[$premiumDetail->insurerId]['new_commission'] + $premiumDetail->salesCommissionamount;
                if (!in_array($premiumDetail->policyId, $policyIds)) {
                    $companyArray[$premiumDetail->insurerId]['new_count'] = $companyArray[$premiumDetail->insurerId]['new_count'] + 1;
                    $policyIds[] = $premiumDetail->policyId;
                    $totalArray['total_count'] = $totalArray['total_count'] + 1;
                    $totalArray['new_count'] = $totalArray['new_count'] + 1;
                    $companyArray[$premiumDetail->insurerId]['total_count'] = $companyArray[$premiumDetail->insurerId]['total_count'] + 1;
                }

                $companyArray[$premiumDetail->insurerId]['total_amount'] = $companyArray[$premiumDetail->insurerId]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $companyArray[$premiumDetail->insurerId]['total_commission'] = $companyArray[$premiumDetail->insurerId]['total_commission'] + $premiumDetail->salesCommissionamount;
                

                $totalArray['new_amount'] = $totalArray['new_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $totalArray['new_commission'] = $totalArray['new_commission'] + $premiumDetail->salesCommissionamount;
                $totalArray['total_amount'] = $totalArray['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
                $totalArray['total_commission'] = $totalArray['total_commission'] + $premiumDetail->salesCommissionamount;
            }


            // THIS AREA FOR PRODUCTWISE ARRAY SHEET 2



            switch ($premiumDetail->category) {

                case 1://General



                    if (in_array($premiumDetail->product_id, $generalLOB1)) {
                        $i = 2;
                    } elseif (in_array($premiumDetail->product_id, $generalLOB2)) {
                        $i = 5;
                    } else if (in_array($premiumDetail->product_id, $generalLOB3)) {
                        $i = 0;
                    } else if (in_array($premiumDetail->product_id, $generalLOB4)) {
                        $i = 1;
                    } else if (in_array($premiumDetail->product_id, $generalLOB5)) {
                        $i = 3;
                    } else if (in_array($premiumDetail->product_id, $generalLOB6)) {
                        $i = 4;
                    } else {
                        $i = 6;
                    }
                    $this->createRowData($generalArray, $allPolicyIds, $premiumDetail, $i, 7);

                    break;

                case 3://Motor
          
                    if (in_array($premiumDetail->product_id, $motorLOB2)) {
                        $i = 9;
                    } else {
                        $i = 8;
                    }
                    $this->createRowData($generalArray, $allPolicyIds, $premiumDetail, $i, 10);

                    break;
                case 2: //Medical
   
                    
                    if (in_array($premiumDetail->product_id, $medicalLOB)) {
                        $i = 12; 
                    } else {
                        $i = 11;
                    }
                    $this->createRowData($generalArray, $allPolicyIds, $premiumDetail, $i, 13);
                   
                    break;
                case 4://Life
                    if (in_array($premiumDetail->product_id, $lifeLOB1)) {
                        $i = 15;
                    } elseif (in_array($premiumDetail->product_id, $lifeLOB2)) {
                        $i = 14;
                    } else {
                        $i = 16;
                    }
                    $this->createRowData($generalArray, $allPolicyIds, $premiumDetail, $i, 17);

                    break;
            }
        }
        $styleArray = array(
            'font' => array(
                'color' => array('rgb' => 'FFD700'),
                'size' => 15,
        ));

      
                   $border_style= array(
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => '000000'),
        ),
    ),
);
            
        $filename = 'samareportdata_' . date('YmdHis')."_".Auth::user()->id;
        Excel::create($filename, function ($excel) use ($generalArray, $styleArray,$companyArray,$totalArray, $border_style) {

            $excel->sheet('Collection', function ($sheet) use ($generalArray, $styleArray,$border_style) {

                $sheet->loadView('Samareport/samareporttable', array("collectionDetails" => $generalArray));

                $sheet->getStyle('A3:L3')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '47b57d')
                    )
                ));
                $sheet->getStyle('A4:I4')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));
                $sheet->getStyle('J4:L4')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '47b57d')
                    )
                ));

                $sheet->getStyle('D12:L12')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));

                $sheet->getStyle('D15:L15')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));
                $sheet->getStyle('D18:L18')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));
                $sheet->getStyle('D22:L22')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));

                $sheet->getStyle('A5:C23')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f7f7c8')
                    )
                ));

                $sheet->getStyle('D23:L23')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f7f7c8')
                    )
                ));

                $sheet->getStyle('J12:L12')->applyFromArray($styleArray);
                $sheet->getStyle('J15:L15')->applyFromArray($styleArray);
                $sheet->getStyle('J18:L18')->applyFromArray($styleArray);
                $sheet->getStyle('J22:L22')->applyFromArray($styleArray);
                
                $sheet->getStyle('A12:L12')->applyFromArray($border_style);
                $sheet->getStyle('A15:L15')->applyFromArray($border_style);
                $sheet->getStyle('A18:L18')->applyFromArray($border_style);
                $sheet->getStyle('A22:L22')->applyFromArray($border_style);
                
                

                $sheet->mergeCells('J4:L4');
                $sheet->mergeCells('J3:L3');

                $sheet->getStyle('A5:I23')->getNumberFormat()->setFormatCode('#,##0.00');

            });
            
            
            $excel->sheet('Collection2', function ($sheet) use ($companyArray, $styleArray,$totalArray,$border_style) {

                $sheet->loadView('Samareport/samalobreporttable', array("collectionDetails" => $companyArray, "grandtotalDetails"=>$totalArray));
                $columnCount = count($companyArray)+5;
                $sheet->getStyle('A3:L3')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '47b57d')
                    )
                ));
                $sheet->getStyle('A4:I4')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'E8E8E8')
                    )
                ));
                $sheet->getStyle('J4:L4')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '47b57d')
                    )
                ));

                

               
               
               
                        $columnString = 'A5:C'.$columnCount;
                $sheet->getStyle($columnString)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f7f7c8')
                    )
                ));
                
                $columnString = 'D'.$columnCount.':L'.$columnCount;
                $sheet->getStyle($columnString)->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f7f7c8')
                    )
                ));


                 $columnString = 'A'.$columnCount.':L'.$columnCount;
                $sheet->getStyle($columnString)->applyFromArray($border_style);
                
                 $columnString = 'A5:I'.$columnCount;
                $sheet->getStyle($columnString)->getNumberFormat()->setFormatCode('#,##0.00');

                $sheet->mergeCells('J4:L4');
                $sheet->mergeCells('J3:L3');

            });
            
            $excel->getActiveSheet()->setShowGridlines(True);
        })->store('xlsx', $this->filepath);
        
       
        exportLogentry(11,$filename.".xlsx");
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return string
     */
    private function createInitialArray() {
        $generalArray = array();
        $generalArray[0] = array('name' => 'Property all risk', 'name_ar' => 'تأمين الممتلكات', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[1] = array('name' => 'Fire & allied perils', 'name_ar' => 'تأمين الحرائق', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[2] = array('name' => 'Marine hull - Marine cargo open policy - Marine cargo individual shipment', 'name_ar' => 'التأمين البحري', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[3] = array('name' => 'Aviation insurance', 'name_ar' => 'تأمين الطيران', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[4] = array('name' => 'Energy Insurance', 'name_ar' => 'تأمين الطاقة', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[5] = array('name' => 'Machinery breakdown - Erection all risk - Electronic equipment insurance - Deterioration of stocks - Contractors plant and machinery - Contractors all risk', 'name_ar' => 'التأمين الهندسي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[6] = array('name' => 'All other products under General LOB', 'name_ar' => 'منتجات تأمين الممتلكات والحوادث الأخرى', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[7] = array('name' => 'Sub Total general', 'name_ar' => 'إجمالي تأمين الممتلكات والحوادث', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);

       
        //Motor
        $generalArray[8] = array('name' => 'Motor TPL individual-Motor TPL fleet', 'name_ar' => 'تأمين المركبات الإلزامي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[9] = array('name' => 'Motor TPL fleet+Others-Motor fleet comprehensive-Motor comprehansive individual', 'name_ar' => 'تأمين المركبات الشامل', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[10] = array('name' => 'Sub Total motor', 'name_ar' => 'إجمالي تأمين المركبات', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);

         //Medical
        $generalArray[11] = array('name' => 'Medical', 'name_ar' => 'التأمين الصحي الإلزامي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[12] = array('name' => 'Medical individual-Sme medical insurance-Group medical insurance', 'name_ar' => 'التأمين الصحي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[13] = array('name' => 'Sub Total medical', 'name_ar' => 'إجمالي التأمين الصحي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);

        
        //Credit life
        $generalArray[14] = array('name' => 'Life individual Protection-Group life insurance', 'name_ar' => 'تأمين الحماية', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[15] = array('name' => 'Life individual Protection & saving', 'name_ar' => 'تأمين الحماية والإدخار', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[16] = array('name' => 'Credit Group life', 'name_ar' => 'منتجات تأمين الحماية والإدخار الأخرى', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[17] = array('name' => 'Sub Total life', 'name_ar' => 'إجمالي تأمين الحماية والإدخار', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);
        $generalArray[18] = array('name' => 'Grand Total', 'name_ar' => 'الإجمالي', 'new_amount' => 0, 'new_commission' => 0, 'new_count' => 0, 'renewal_amount' => 0, 'renewal_commission' => 0, 'renewal_count' => 0, 'total_amount' => 0, 'total_commission' => 0, 'total_count' => 0);

        return $generalArray;
    }

    private function createRowData(&$generalArray, &$allPolicyIds, $premiumDetail, $icount, $subtotalrowNumber) {
        $i = (int)$icount;
        if ($premiumDetail->previous_policy_id != '') { //previous policy
            $generalArray[$i]['total_amount'] = $generalArray[$i]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$i]['total_commission'] = $generalArray[$i]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[$i]['renewal_amount'] = $generalArray[$i]['renewal_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$i]['renewal_commission'] = $generalArray[$i]['renewal_commission'] + $premiumDetail->salesCommissionamount;

            $generalArray[$subtotalrowNumber]['total_amount'] = $generalArray[$subtotalrowNumber]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$subtotalrowNumber]['total_commission'] = $generalArray[$subtotalrowNumber]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[$subtotalrowNumber]['renewal_amount'] = $generalArray[$subtotalrowNumber]['renewal_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$subtotalrowNumber]['renewal_commission'] = $generalArray[$subtotalrowNumber]['renewal_commission'] + $premiumDetail->salesCommissionamount;

            $generalArray[18]['total_amount'] = $generalArray[18]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[18]['total_commission'] = $generalArray[18]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[18]['renewal_amount'] = $generalArray[18]['renewal_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[18]['renewal_commission'] = $generalArray[18]['renewal_commission'] + $premiumDetail->salesCommissionamount;

            if (!in_array($premiumDetail->policyId, $allPolicyIds)) {
                $generalArray[$i]['renewal_count'] = $generalArray[$i]['renewal_count'] + 1;
                $generalArray[$i]['total_count'] = $generalArray[$i]['total_count'] + 1;

                $generalArray[$subtotalrowNumber]['renewal_count'] = $generalArray[$subtotalrowNumber]['renewal_count'] + 1;
                $generalArray[$subtotalrowNumber]['total_count'] = $generalArray[$subtotalrowNumber]['total_count'] + 1;

                $generalArray[18]['renewal_count'] = $generalArray[18]['renewal_count'] + 1;
                $generalArray[18]['total_count'] = $generalArray[18]['total_count'] + 1;

                $allPolicyIds[] = $premiumDetail->policyId;
            }
        } else {// New policy
            $generalArray[$i]['total_amount'] = $generalArray[$i]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$i]['total_commission'] = $generalArray[$i]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[$i]['new_amount'] = $generalArray[$i]['new_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$i]['new_commission'] = $generalArray[$i]['new_commission'] + $premiumDetail->salesCommissionamount;

            $generalArray[$subtotalrowNumber]['total_amount'] = $generalArray[$subtotalrowNumber]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$subtotalrowNumber]['total_commission'] = $generalArray[$subtotalrowNumber]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[$subtotalrowNumber]['new_amount'] = $generalArray[$subtotalrowNumber]['new_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[$subtotalrowNumber]['new_commission'] = $generalArray[$subtotalrowNumber]['new_commission'] + $premiumDetail->salesCommissionamount;

            $generalArray[18]['total_amount'] = $generalArray[18]['total_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[18]['total_commission'] = $generalArray[18]['total_commission'] + $premiumDetail->salesCommissionamount;
            $generalArray[18]['new_amount'] = $generalArray[18]['new_amount'] + $premiumDetail->premiumAmount + $premiumDetail->additionalFee;
            $generalArray[18]['new_commission'] = $generalArray[18]['new_commission'] + $premiumDetail->salesCommissionamount;

            if (!in_array($premiumDetail->policyId, $allPolicyIds)) {
                $generalArray[$i]['new_count'] = $generalArray[$i]['new_count'] + 1;
                $generalArray[$i]['total_count'] = $generalArray[$i]['total_count'] + 1;

                $generalArray[$subtotalrowNumber]['new_count'] = $generalArray[$subtotalrowNumber]['new_count'] + 1;
                $generalArray[$subtotalrowNumber]['total_count'] = $generalArray[$subtotalrowNumber]['total_count'] + 1;

                $generalArray[18]['new_count'] = $generalArray[18]['new_count'] + 1;
                $generalArray[18]['total_count'] = $generalArray[18]['total_count'] + 1;
                $allPolicyIds[] = $premiumDetail->policyId;
            }
        }
    }
}
