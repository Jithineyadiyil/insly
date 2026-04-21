<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use Session;
use Excel;

class ExportlogController extends Controller {

    private $filepath;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');

    }

    /**
     * 
     * @return type
     */
    public function Index() {
        Session::forget('exportlogfilter_' . Auth::user()->id);

        return view('Exportslog/index');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function exportlogfilter(Request $request) {

        $filteredResult = DB::table('dib_export_log as l')
                ->join('users as u', 'l.user_id', '=', 'u.id')
                ->select('l.*', 'u.name');
        $whereArray = array();
        $sessionWhereCondition = [];
        if ($request->get('startDate') != '' && $request->get('endDate') != '') {
            $filteredResult->whereBetween('l.download_time', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
            $sessionWhereCondition['betweenCondition']['l.download_time'][] = $request->get('startDate') . ' 00:00';
            $sessionWhereCondition['betweenCondition']['l.download_time'][] = $request->get('endDate') . ' 23:59';
        } elseif ($request->get('startDate') != '') {
            $whereArray[] = ['l.download_time', '>=', $request->get('startDate') . ' 00:00'];
        } elseif ($request->get('endDate') != '') {
            $whereArray[] = ['l.download_time', '<=', $request->get('endDate') . ' 23:59'];
        } else {
            
        }

        if ($request->get('employeeId') > 0) {
            $whereArray[] = ['l.user_id', '=', $request->get('employeeId')];
        }
        if (count($whereArray) > 0) {
            $filteredResult->where($whereArray);
            $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
        }
        Session::put('exportlogfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

        if ($request->get('employeeId') == 0 && $request->get('startDate') == '' && $request->get('endDate') == '') {
            $resultArray = $filteredResult->orderBy('l.download_time', 'desc')->offset(0)->limit(1000)->get();
        } else {
            $resultArray = $filteredResult->orderBy('l.download_time', 'desc')->get();
        }

        $data = array("exportlogDetails" => $resultArray);

        return view('Exportslog/index', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $filename
     * @return type
     */
    public function exportfiledownload(Request $request, $filename) {

        return response()->download(storage_path('app/userexport/' . $filename))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return type
     */
    public function export() {

        $filteredResult = DB::table('dib_export_log as l')
                ->join('users as u', 'l.user_id', '=', 'u.id')
                ->select('l.*', 'u.name');

        $conditionFilter = json_decode(Session::get('exportlogfilter_' . Auth::user()->id), true) ?? [];

        if (!empty($conditionFilter)) { // Proper check for non-empty array
            $resultArray = generateWheredetails($conditionFilter, $filteredResult);
            $logdetails = $resultArray->orderBy('l.download_time', 'desc')->get();
        } else {
            $logdetails = $filteredResult->orderBy('l.download_time', 'desc')->offset(0)->limit(1000)->get();
        }




        $requestArray[] = array('Report name', 'Exported by', 'Export time', 'Filename');
        $i = 1;
        foreach ($logdetails as $result) {
            $requestArray [$i] = array('Report name' => $result->report_type,
                'Exported by' => $result->name,
                'Export time' => date("d-m-Y H:i", strtotime($result->download_time)),
                'Filename' => $result->downloadfile
            );

            $i++;
        }

        $filename = 'Exportlogdetails' . date('YmdHis') . "_" . Auth::user()->id;

        return Excel::create($filename, function ($excel) use ($requestArray) {
                    $excel->setTitle('Export log details');
                    $excel->sheet('Export log', function ($sheet) use ($requestArray) {
                        $sheet->fromArray($requestArray, null, 'A1', false, false);
                        $sheet->setPageMargin(array(
                            0.25, 0.30, 0.25, 0.30
                        ));
                        $sheet->row(1, function ($row) {

                            // call cell manipulation methods
                            $row->setBackground('#4F5467');
                            $row->setFontColor('#ffffff');
                            $row->setFontSize(16);
                            $row->setFontWeight('bold');
                        });
                    });
                })->download('xlsx');
    }
}
