<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Excel;
use Auth;
use App\Http\Classes\Smememberlist;
use Response;

class SmememberlistController extends Controller {

    private $memberlistobj;
    private $memberlistarray;

    /**
     * 
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * 
     * @return type
     */
    public function index() {
        $insurer = DB::table('insurer_details')->distinct()->where('status', '1')->whereIn('id', [1, 2, 3, 24, 27, 43, 48])->orderBy('insurer_name')->select('insurer_name', 'id')->get();
        return view('Smememberlist/index', array('insurer' => $insurer));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function generateExcelData(Request $request) {

        if ($request->hasFile('document_file')) {
            $uploadtime = date("Y-m-d H:i:s");
            $path = $request->file('document_file')->getRealPath();
            $originalFileName = $request->file('document_file')->getClientOriginalName();
            $sheets = Excel::load($path)->get();

//Read first sheet data
            $data = $sheets->first();

            $filtered = $data->filter(function ($row) {
                return collect($row->toArray())->filter()->isNotEmpty();
            });

            $selectedInsurer = [];
            if ($request->has('request_insurer') && $request->get('request_insurer') != '') {
                $selectedInsurer = $request->get('request_insurer');
            }

            $expectedHeaders = ['ID/Iqama no' => 'idiqama_no', 'Sponsor ID' => 'sponsor_id', 'Name' => 'name', 'Arabic Name' => 'arabic_name', 'DOB(DD/MM/YYYY)' => 'dobddmmyyyy', 'Gender' => 'gender', 'Relation' => 'relation', 'Nationality' => 'nationality', 'Class' => 'class', 'Status' => 'status', 'Mobile Number' => 'mobile_number', 'Main ID' => 'main_id'];

            $headers = array_keys($data->first()->toArray());
            $missingHeaders = array_diff($expectedHeaders, $headers);

            $requiredFields = ['idiqama_no', 'sponsor_id', 'name', 'dobddmmyyyy', 'gender', 'relation', 'nationality', 'status', 'mobile_number', 'main_id'];

            if (!empty($missingHeaders)) {

                $missingcolumn = array_keys($missingHeaders);

                return response()->json([
                            'status' => 'error',
                            'columndetails' => '',
                            'message' => 'Missing or incorrect column name: ' . implode(', ', $missingcolumn)
                ]);
            }



//insert data into the main table
            try {

                $tableName = "temp_memberdata_" . Auth::user()->id;
                DB::statement("DROP TABLE IF EXISTS `$tableName`");

                $sql = "CREATE TABLE IF NOT EXISTS `{$tableName}` (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            import_id INT(11) NOT NULL,
            iqama_number bigint NULL,
            dependent_id bigint NULL,
            expiry_date DATE NULL,
            sponserId bigint NULL,
            name_english VARCHAR(255) NULL,
            name_arabic VARCHAR(255) NULL,
            dob VARCHAR(255) NULL,
            gender VARCHAR(255) NULL,
            relation VARCHAR(255) NULL,
            country VARCHAR(255) NULL,
            class VARCHAR(255) NULL,
            marital_status VARCHAR(255) NULL,
            mobile_number VARCHAR(255) NULL,
            created_by INT(11) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";

                DB::statement($sql);

                $insertId = DB::table('dib_memberlist_import')->insertGetId(array('created_by' => Auth::user()->id, 'created_date' => $uploadtime, 'file_name' => $originalFileName, 'tablename' => $tableName));

                $insert_data = [];
                $errorRows = [];
                $iqamaArray = [];
                $i = 0;
                if ($data->count() > 0) {

                    foreach ($data->toArray() as $key => $row) {
                        $errorflag = false;
                        if ($key == 0) {
                            continue;
                        }

                        if (empty(array_filter($row))) {
                            continue;
                        }
                        if (in_array($row['idiqama_no'], $iqamaArray)) {
                            $errorRows[$i] = "Row " . ($key + 2) . ": Duplicate id/iqamanumber has found";
                            $i++;
                            continue;
                        }

                        foreach ($requiredFields as $field) {

                            if (!isset($row[$field]) || trim($row[$field]) === '') {
                                $errorflag = true;
                                $errorRows[$i] = "Row " . ($key + 2) . ": Missing value in the column '$field'";
                                $i++;
                            }
                        }


                        if ($errorflag) {
                            continue;
                        }

                        array_push($iqamaArray, $row['idiqama_no']);

                        if (!empty($row['gender']) && strtolower($row['gender'][0]) === 'f') {
                            $row['gender'] = 'Female';
                        } else {
                            $row['gender'] = 'Male';
                        }

                        if (empty($row['status'])) {
                            if ($row['gender'] == 'Female' && (strtolower($row['relation']) == 'spouse' || strtolower($row['relation']) == 'wife')) {
                                $row['status'] = 'Married';
                            } else if ($row['gender'] == 'Female' && strtolower($row['relation'][0]) === 'c') {
                                $row['status'] = 'Single';
                            } else {
                                $row['status'] = 'Single';
                            }
                        }




                        $insert_data[] = array(
                            'iqama_number' => $row['idiqama_no'],
                            'sponserId' => $row['sponsor_id'],
                            'name_english' => $row['name'],
                            'name_arabic' => $row['arabic_name'],
                            'dob' => $row['dobddmmyyyy'],
                            'gender' => $row['gender'],
                            'relation' => $row['relation'],
                            'country' => $row['nationality'],
                            'class' => $row['class'],
                            'marital_status' => $row['status'],
                            'mobile_number' => $row['mobile_number'],
                            'created_by' => Auth::user()->id,
                            'created_at' => $uploadtime,
                            'import_id' => $insertId,
                            'dependent_id' => $row['main_id']
                        );
                    }
                }

                if (!empty($insert_data)) {

                    // DB::table('dib_memberlist_table')->insert($insert_data);
                    DB::table($tableName)->insert($insert_data);

                    $totalRaw = $filtered->count() - 1;

                    return response()->json([
                                'status' => 'success',
                                'columndetails' => $errorRows,
                                'insertId' => $insertId,
                                'message' => count($insert_data) . " rows out of " . ($totalRaw) . " is ready to generate the Excel file. "
                    ]);
                } else {

                    return response()->json([
                                'status' => 'error',
                                'columndetails' => $errorRows,
                                'message' => " Excel data has some issues. Please verify the excel "
                    ]);
                }
            } catch (\Exception $e) {
                return response()->json([
                            'status' => 'error',
                            'columndetails' => '',
                            'message' => "Some error occur!!!" . $e->getMessage()
                ]);
            }
        }
    }

    /**
     * 
     * @param Request $request
     */
    public function createExcel(Request $request) {

        $memberlistId = $request->get('importId');
        $insurerId = $request->get('sendinsurerId');

        $smememberlistobj = new Smememberlist($insurerId, $memberlistId);
        $filename = '';
        try {
            switch ($insurerId) {

                case 1 :
//Bupa insurance
                    $filename = $smememberlistobj->memberlistbupa();
                    break;
                case 2 :
//Tawuniya insurance
                    $filename = $smememberlistobj->memberlisttawuniya();

                    break;
                case 3 :
//Medgulf insurance
                    $filename = $smememberlistobj->memberlistmedgulf();
                    break;
                case 24 :
//Malath insurance
                    $filename = $smememberlistobj->memberlistmalath();
                    break;
                case 27 :
//Alrajhi insurance
                    $filename = $smememberlistobj->memberlistalrajhi();
                    break;
                case 43 :
//Enaya insurance
                    $filename = $smememberlistobj->memberlistenaya();
                    break;
                case 48 :
//Walaa insurance
                    $filename = $smememberlistobj->memberlistwalaa();
                    break;
            }
        } catch (\Exception $e) {
            \Log::error('Error while generating memberlist : ' . $e->getMessage(), ['exception' => $e]); // Log the error
            return response()->json([
                        'status' => 'error',
                        'errordetails' => $e->getMessage()
            ]);
        }


        return response()->json([
                    'status' => 'success',
                    'filename' => $filename
        ]);
    }

    /**
     * 
     * @param type $listtype
     * @param string $filename
     * @return type
     */
    public function downloadSamplememberlisttemplate($listtype, $filename = null) {
        $headers = array(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );
        if ($listtype == 1) {
            $filename = "Samplememberlist.xlsx";
            $file = public_path() . "/Sampletemplate/" . $filename;
        } else {
            $file = storage_path('app/memberlist/') . $filename;
        }
        if (file_exists($file)) {
              return Response::download($file, $filename, [], 'attachment');
        } else {
            return redirect()->back()->with('error', 'Requested file not found.');
        }
        
       
    }
}
