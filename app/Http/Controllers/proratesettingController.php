<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class proratesettingController extends Controller {

    public function __construct() {
        $this->middleware('auth');
        $this->filepath = storage_path('app/userexport/');
    }

    /**
     * 
     * @param Request $request
     * @param type $policyId
     * @return type
     */
    public function index(Request $request, $policyId) {


        $settingDetails = DB::table('prorata_setting as s')
                ->join('policies as p', 'p.id', '=', 's.policy_id')
                ->select('s.*', 'p.end_date', 'p.start_date', DB::raw('DATEDIFF(p.end_date,now()) as remainingdays'))
                ->where('s.policy_id', $policyId)
                ->get();
        $settingFlag = true;

        if ($settingDetails && count($settingDetails) > 0) {
            $settingFlag = false;
        }
        $data = array('settingDetails' => $settingDetails, 'policyId' => $policyId, 'settingFlag' => $settingFlag);
        $returnHTML = view('prorate/index', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveinitialdata(Request $request) {
        $classnames = $request->get('setting_class');
        $membertypes = $request->get('setting_member');
        $yearlyrate = $request->get('setting_yearlyrate');
        $policyId = $request->get('policyId');
        $insertArray = array();
        $createdAt = date('Y-m-d H:i');
        $createdBy = Auth::user()->id;

        foreach ($classnames as $key => $class) {
            if (!empty($yearlyrate[$key])) {
                $dailyrate = round($yearlyrate[$key] / 365, 3);

                array_push($insertArray, array('policy_id' => $policyId, 'class_name' => trim($class), 'member_type' => $membertypes[$key], 'yearly_rate' => $yearlyrate[$key], 'daily_rate' => $dailyrate, 'created_at' => $createdAt, 'created_by' => $createdBy));
            }
        }

        if (count($insertArray) > 0) {
            DB::table('prorata_setting')->insert($insertArray);
        }

        return redirect()->back()->with('success', 'Successfully submitted the prorata initial data!!!');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function editprodata(Request $request) {

        $classnames = $request->get('setting_class');
        $membertypes = $request->get('setting_member');
        $yearlyrate = $request->get('setting_yearlyrate');
        $prorataId = $request->get('prorata_id');

        $createdAt = date('Y-m-d H:i');
        $createdBy = Auth::user()->id;

        if (!empty($yearlyrate) && $prorataId > 0) {
            $dailyrate = round($yearlyrate / 365, 3);
            $policyDetails = DB::table('prorata_setting')->select('policy_id', 'yearly_rate')->where('id', $prorataId)->first();
            DB::table('prorata_setting')->where('id', $prorataId)->update(array('class_name' => trim($classnames), 'member_type' => $membertypes, 'yearly_rate' => $yearlyrate, 'daily_rate' => $dailyrate, 'updated_at' => $createdAt, 'updated_by' => $createdBy));

            //policy log entry
            $logArray = array("policy_id" => $policyDetails->policy_id,
                "kind" => 'Policy prorata has been edited',
                "edited_by" => Auth::user()->id,
                "oldvalue" => $policyDetails->yearly_rate,
                "edited_at" => $createdAt);

            DB::table('policy_log')->insert($logArray);
        }



        return redirect()->back()->with('success', 'Prorata data has been successfully edited!!!');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function removeprorata(Request $request) {
        $prorataId = $request->get('prorata_id');

        if ($prorataId > 0) {
            $policyDetails = DB::table('prorata_setting')->select('policy_id', 'yearly_rate', 'class_name')->where('id', $prorataId)->first();
            DB::table('prorata_setting')->where('id', '=', $prorataId)->delete();
            //policy log entry
            $logArray = array("policy_id" => $policyDetails->policy_id,
                "kind" => 'Policy prodata has been deleted',
                "edited_by" => Auth::user()->id,
                "oldvalue" => json_encode($policyDetails),
                "edited_at" => date('Y-m-d H:i'));

            DB::table('policy_log')->insert($logArray);
        }
        return redirect()->back()->with('success', 'Prorata data has been successfully removed!!!');
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function savenewclassdata(Request $request) {
        $classnames = $request->get('new_class');
        $membertypes = $request->get('new_member');
        $yearlyrate = $request->get('new_yearlyrate');
        $policyId = $request->get('policyId');
        $insertArray = array();
        $createdAt = date('Y-m-d H:i');
        $createdBy = Auth::user()->id;

        foreach ($classnames as $key => $class) {
            //During processing, any duplicate class entries in the database should be deleted before proceeding
            $checkclassExist = DB::table('prorata_setting')->where("class_name", "=", $class)->where('policy_id', "=", $policyId)->count();
            if ($checkclassExist > 0 && $key == 0) {
                DB::table('prorata_setting')->where("class_name", "=", $class)->where('policy_id', "=", $policyId)->delete();
            }

            if (!empty($yearlyrate[$key])) {
                $dailyrate = round($yearlyrate[$key] / 365, 3);

                array_push($insertArray, array('policy_id' => $policyId, 'class_name' => trim($class), 'member_type' => $membertypes[$key], 'yearly_rate' => $yearlyrate[$key], 'daily_rate' => $dailyrate, 'created_at' => $createdAt, 'created_by' => $createdBy));
            }
        }

        if (count($insertArray) > 0) {
            DB::table('prorata_setting')->insert($insertArray);
            //policy log entry
            
            $logArray = array("policy_id" => $policyId,
                "kind" => 'New prorata class has been created: '.$insertArray[0]['class_name'],
                "edited_by" => Auth::user()->id,
                "oldvalue" => null,
                "edited_at" => date('Y-m-d H:i'));

            DB::table('policy_log')->insert($logArray);
        }

        return redirect()->back()->with('success', 'Successfully submitted the new class data!!!');
    }
}
