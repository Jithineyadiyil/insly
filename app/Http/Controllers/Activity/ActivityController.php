<?php

namespace App\Http\Controllers\Activity;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Controllers\Controller;
use Session;
use Excel;

/**
 * To handle the policy related data
 * CRM Request Types are
 * Addition ,   CCHI Activation, Claim approval/Settlement ,Deletion ,Downgrade ,Updated member list ,Plate No Amendment ,Card Replacment ,CCHI Upload Status List ,MC Certificate ,Name Amendment ,
  Card Printer Request ,Invoices Request ,Upgrade, REQUEST ,INQUIRY ,announcement ,REQUEST SIGN ,Others

 * Policy status:: 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
 *
 */
class ActivityController extends Controller {

    public function activityForm() {

        //Customerwise active request details
        $customerRequests = $this->allactiveRequest();
        //Customerwise active endorsement list
        $customerEndorse = $this->allactiveEndorsementRequest();
        //customerwise active claim list
        $customerwiseClaims = $this->allactiveClaims();
        //departmentemployees
        $employeeList = $this->departmentEmployees();

        $insurerDetails = DB::table('insurer_details')->where('status', '1')->orderBy('insurer_name', 'asc')->pluck('insurer_name', 'id')->toArray();


        $data = array('requestDetails' => $customerRequests, "endorsementReqDetails" => $customerEndorse, 'claimDetails' => $customerwiseClaims, 'insurer' => $insurerDetails, 'employees' => $employeeList);
        return view('Activity/activityaddform', $data);
    }

    /**
     * 
     * @return type
     */
    private function allactiveRequest() {

        $requestDetails = DB::table('crm_main_table')->select('id', 'customer_id', 'crm_request_id')->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13])->orderBy('customer_id')->get();
        $requestArray = [];
        foreach ($requestDetails as $request) {
            $requestArray[$request->customer_id][] = array('id' => $request->id, 'title' => $request->crm_request_id);
        }

        return $requestArray;
    }

    /**
     * 
     * @return type
     */
    private function allactiveEndorsementRequest() {
        $requestDetails = DB::table('crm_endorsement as crm')->join('policies as p', 'p.id', '=', 'crm.policy_id')->select('crm.id', 'p.customer_id', 'crm.request_id')->where('crm.delete_status',"=",0)->whereIn('crm.status', [1, 2, 4, 5, 12])->orderBy('p.customer_id')->get();

        $requestArray = [];
        foreach ($requestDetails as $request) {
            $requestArray[$request->customer_id][] = array('id' => $request->id, 'title' => $request->request_id);
        }

        return $requestArray;
    }

    private function allactiveClaims() {

        $claimDetails = DB::table('policy_claims')->select('id', 'customer_id')->whereIn('status', [1, 2, 3, 4, 5, 6])->orderBy('customer_id')->get();

        $claimArray = [];
        foreach ($claimDetails as $request) {
            $claimArray[$request->customer_id][] = array('id' => $request->id, 'title' => $request->id);
        }

        return $claimArray;
    }

    /**
     * 
     * @param Request $request
     */
    public function saveActivity(Request $request) {

        $insertArray = array();
        if (strtolower(Auth::user()->department) == 'sales') {
            $insertArray["department"] = 1;
        } else if (strtolower(Auth::user()->department) == 'operation') {
            $insertArray["department"] = 3;
        } else if (strtolower(Auth::user()->department) == 'technical') {
            $insertArray["department"] = 2;
        } else {
            $insertArray["department"] = 4;
        }
        $insertArray["activity_with"] = $request->get('activity_with');
        $insertArray["event_title"] = $request->get('activity_title');

        if ($request->get('activity_with') == 1) {
            $insertArray["crm_request_id"] = $request->get('activity_request');
            $insertArray["customer_id"] = $request->get('customer_id');
            $insertArray["crm_endorsement_id"] = $request->get('activity_endorsement');
            $insertArray["claim_id"] = $request->get('activity_claim');
        } else {
            $insertArray["insurer_id"] = $request->get('activity_insurer');
        }
        $insertArray["activity_type"] = $request->get('activity_type');
        if ($request->get('assigne_employee') != null && count($request->get('assigne_employee')) > 0) {
         $insertArray["assign_to"] = json_encode($request->get('assigne_employee'));   
        } else {
         $insertArray["assign_to"] = null;   
        }

        $insertArray["description"] = $request->get('activity_description');
        $insertArray["event_start_date"] = date('Y-m-d H:i', strtotime($request->get('activity_start_date')));
        $insertArray["event_end_date"] = ($request->get('activity_end_date') != '') ? date('Y-m-d H:i', strtotime($request->get('activity_end_date'))) : null;
        $insertArray["status"] = 1;
        $insertArray["created_by"] = Auth::user()->id;
        $insertArray["created_date"] = date('Y-m-d H:i');
        $insertArray["updated_date"] = date('Y-m-d H:i');

        DB::table('dib_activity')->insert($insertArray);

        return back()->with(['success' => 'Successfully add event details!']);
    }

    /**
     * 
     * @return type
     */
    public function activityCalendarPage() {

        $customerRequests = $this->allactiveRequest();
        //Customerwise active endorsement list
        $customerEndorse = $this->allactiveEndorsementRequest();
        //customerwise active claim list
        $customerwiseClaims = $this->allactiveClaims();
        //departmentemployees
        $employeeList = $this->departmentEmployees();

        $insurerDetails = DB::table('insurer_details')->where('status', '1')->orderBy('insurer_name', 'asc')->pluck('insurer_name', 'id')->toArray();


        $data = array('requestDetails' => $customerRequests, "endorsementReqDetails" => $customerEndorse, 'claimDetails' => $customerwiseClaims, 'insurer' => $insurerDetails, 'employees' => $employeeList);
        return view('Activity/activitycalendar', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $method
     * @return type
     */
    public function activityCalendar(Request $request, $method) {


        switch ($method) {
            case "add":
                $ret = $this->addCalendar($request);
                break;
            case "list":
                $ret = $this->listCalendar($request->get("showdate"), $request->get("viewtype"));
                break;
            case "update":
                // $ret = $this->updateCalendar();
                break;
            case "remove":
                $ret = $this->removeCalendar($request);
                break;
            case "adddetails":

                if ($id) {
                    $ret = $this->updateDetailedCalendar();
                } else {
                    $ret = $this->addDetailedCalendar();
                }
                break;
        }

        return response()->json($ret);
    }

    /**
     * 
     * @param type $request
     * @return type
     */
    private function addCalendar($request) {

        $ret = array();
        $insertArray = array();
        $insertArray["department"] = Auth::user()->department;

        if (strtolower(Auth::user()->department) == 'sales') {
            $insertArray["department"] = 1;
        } else if (strtolower(Auth::user()->department) == 'operation') {
            $insertArray["department"] = 3;
        } else if (strtolower(Auth::user()->department) == 'technical') {
            $insertArray["department"] = 2;
        } else {
            $insertArray["department"] = 4;
        }
        $insertArray["event_title"] = $request->get('CalendarTitle');
        $insertArray["event_start_date"] = date('Y-m-d H:i', strtotime($request->get('CalendarStartTime')));
        $insertArray["event_end_date"] = ($request->get('CalendarEndTime') != '') ? date('Y-m-d H:i', strtotime($request->get('CalendarEndTime'))) : null;
        $insertArray["status"] = 1;
        $insertArray["created_by"] = Auth::user()->id;
        $insertArray["created_date"] = date('Y-m-d H:i');
        $insertArray["updated_date"] = date('Y-m-d H:i');

        $activityId = DB::table('dib_activity')->insertGetId($insertArray);
        if ($activityId > 0) {
            $ret['Msg'] = 'add success';
            $ret['IsSuccess'] = true;
        } else {
            $ret['Msg'] = 'Failed to add event';
            $ret['IsSuccess'] = false;
        }
        $ret['Data'] = $activityId;

        return $ret;
    }

    /**
     * 
     * @param type $day
     * @param type $type
     * @return type
     */
    public function listCalendar($day, $type) {

        $phpTime = js2PhpTime($day);
        //echo $phpTime . "+" . $type;
        switch ($type) {
            case "month":
                $st = mktime(0, 0, 0, date("m", $phpTime), 1, date("Y", $phpTime));
                $et = mktime(0, 0, -1, date("m", $phpTime) + 1, 1, date("Y", $phpTime));
                $cnt = 50;
                break;
            case "week":
                //suppose first day of a week is monday 
                $monday = date("d", $phpTime) - date('N', $phpTime) + 1;
                //echo date('N', $phpTime);
                $st = mktime(0, 0, 0, date("m", $phpTime), $monday, date("Y", $phpTime));
                $et = mktime(0, 0, -1, date("m", $phpTime), $monday + 7, date("Y", $phpTime));
                $cnt = 20;
                break;
            case "day":
                $st = mktime(0, 0, 0, date("m", $phpTime), date("d", $phpTime), date("Y", $phpTime));
                $et = mktime(0, 0, -1, date("m", $phpTime), date("d", $phpTime) + 1, date("Y", $phpTime));
                $cnt = 5;
                break;
        }

        return $this->listCalendarByRange($st, $et, $cnt);
    }

    /**
     * 
     * @param type $request
     * @return boolean
     */
    private function removeCalendar($request) {
        $eventId = $request->get('calendarId');
        DB::table('dib_activity')->where('id', $eventId)->delete();


        $ret['Msg'] = 'Successfully deleted the event';
        $ret['IsSuccess'] = true;


        return $ret;
    }

    private function addDetailedCalendar() {
        
    }

    /**
     * 
     * @param type $sd
     * @param type $ed
     * @param type $cnt
     * @return type
     */
    private function listCalendarByRange($sd, $ed, $cnt) {
        $ret = array();
        $ret['events'] = array();
        $ret["issort"] = true;
        $ret["start"] = php2JsTime($sd);
        $ret["end"] = php2JsTime($ed);
        $ret['error'] = null;
        $title = array('team meeting', 'remote meeting', 'project plan review', 'annual report', 'go to dinner');
        $location = array('Lodan', 'Newswer', 'Belion', 'Moore', 'Bytelin');
        $query = DB::table('dib_activity as at')
                        ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                        ->leftJoin('crm_main_table as cm', 'cm.id', '=', 'at.crm_request_id')
                        ->leftJoin('crm_endorsement as ce', 'ce.id', '=', 'at.crm_endorsement_id')
                        ->select('at.*', 'c.id as customerId', 'c.name as customername', 'ce.request_id as endReq', 'cm.crm_request_id as crmReq', 'ins.insurer_name as insurername')->where('at.event_start_date', '>=', date('Y-m-d', $sd))->where('at.event_end_date', '<=', date('Y-m-d', $ed));

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
           
          if (strtolower(Auth::user()->department) == 'sales') {
                $query->where('at.department', 1);
            } else if (strtolower(Auth::user()->department) == 'operation') {
                $query->where('at.department', 3);
            } else if (strtolower(Auth::user()->department) == 'technical') {
                $query->where('at.department', 2);
            } else {
                $query->where('at.department', 4);
            }  
           
        } else {

            $query->whereRaw('json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\') or at.created_by='.Auth::user()->id);
        }
        
         $allEventsInthemonth = $query ->get();
        

        $allEventsInthemonth = $query->get();

        if ($allEventsInthemonth) {
            foreach ($allEventsInthemonth as $key => $activity) {
                $rsd = rand($sd, $ed);
                $red = rand(3600, 10800);
                if (date('Y-m-d', strtotime($activity->event_start_date)) < date('Y-m-d', strtotime($activity->event_end_date))) {
                    $alld = 1;
                } else {
                    $alld = 0;
                }
                $ret['events'][] = array(
                    $activity->id,
                    $activity->event_title,
                    $activity->event_start_date,
                    $activity->event_end_date,
                    rand(0, 1),
                    $alld, //more than one day event
                    0, //Recurring event
                    rand(-1, 13),
                    1, //editable
                    '',
                    '', //$attends
                    $activity->activity_with,
                    $activity->activity_type,
                    $activity->crm_request_id,
                    $activity->customer_id,
                    $activity->insurer_id,
                    $activity->crm_endorsement_id,
                    $activity->claim_id,
                    $activity->description,
                    strftime('%Y-%m-%dT%H:%M:%S', strtotime($activity->event_start_date)),
                    strftime('%Y-%m-%dT%H:%M:%S', strtotime($activity->event_end_date)),
                    $activity->customername,
                    $activity->insurername,
                    $activity->crmReq,
                    $activity->endReq,
                    $activity->assign_to,
                    $activity->created_by
                );
            }
        }

        return $ret;
    }

    /**
     * 
     * @param Request $request
     */
    public function editActivity(Request $request) {

        $activityId = $request->get('activity_id');
        $insertArray = array();

        $insertArray["activity_with"] = $request->get('activity_with');

        if ($request->get('activity_with') == 1) {
            $insertArray["crm_request_id"] = $request->get('activity_request');
            $insertArray["customer_id"] = $request->get('customer_id');
            $insertArray["crm_endorsement_id"] = $request->get('activity_endorsement');
            $insertArray["claim_id"] = $request->get('activity_claim');
            $insertArray["insurer_id"] = null;
        } else {
            $insertArray["insurer_id"] = $request->get('activity_insurer');
            $insertArray["crm_request_id"] = null;
            $insertArray["customer_id"] = null;
            $insertArray["crm_endorsement_id"] = null;
            $insertArray["claim_id"] = null;
        }
        $insertArray["activity_type"] = $request->get('activity_type');


        if ($request->get('assigne_employee') != null && count($request->get('assigne_employee')) > 0) {
         $insertArray["assign_to"] = json_encode($request->get('assigne_employee'));   
        } else {
         $insertArray["assign_to"] = null;   
        }
        
        $insertArray["description"] = $request->get('activity_description');
        $insertArray["event_start_date"] = date('Y-m-d H:i', strtotime($request->get('activity_start_date')));
        $insertArray["event_end_date"] = ($request->get('activity_end_date') != '') ? date('Y-m-d H:i', strtotime($request->get('activity_end_date'))) : null;
        $insertArray["status"] = 1;
        $insertArray["updated_date"] = date('Y-m-d H:i');
        if ($activityId > 0) {
            DB::table('dib_activity')->where('id', $activityId)->update($insertArray);
        }
        //return response()->json(array('success' => true));
        return redirect()->route('activitycalendar')->with('success', 'Successfully updated the activity details!');
    }

    public function listEvent($userId = 0) {
        Session::forget('activityfilter_' . Auth::user()->id);
        $employeeList = $this->departmentEmployees();

        //Customerwise active request details
        $customerRequests = $this->allactiveRequest();
        //Customerwise active endorsement list
        $customerEndorse = $this->allactiveEndorsementRequest();
        //customerwise active claim list
        $customerwiseClaims = $this->allactiveClaims();
        $insurerDetails = DB::table('insurer_details')->where('status', '1')->orderBy('insurer_name', 'asc')->pluck('insurer_name', 'id')->toArray();

        return view('Activity/activitylist', array('userId' => $userId, 'employees' => $employeeList, 'requestDetails' => $customerRequests, "endorsementReqDetails" => $customerEndorse, 'claimDetails' => $customerwiseClaims, 'insurer' => $insurerDetails));
    }

    /**
     * To get custom filter data
     * @param Request $request
     * @return type
     */
    public function userEventFilter(Request $request) {
        $formDatas = $request->get('formData');


        $newFormArray = [];
        if (count($formDatas) > 0) {
            foreach ($formDatas as $formdata) {
                $newFormArray[$formdata['name']] = $formdata['value'];
            }
        }

        $allEventsInthemonth = $this->userEventData($newFormArray);


        $Response = array('iTotalRecords' => count($allEventsInthemonth), 'iTotalDisplayRecords' => count($allEventsInthemonth), 'aaData' => $allEventsInthemonth);

        return response()->json($Response);
    }

    /**
     * To get the customer listing data
     * @return type
     */
    public function getUserevents(Request $request) {
        $formdata = array();
        if ($request->has('userId') && $request->get('userId') > 0) {
            $formdata['filter_user_id'] = $request->get('userId');
        }
        $allEventsInthemonth = $this->userEventData($formdata);

        $Response = array('iTotalRecords' => count($allEventsInthemonth), 'iTotalDisplayRecords' => count($allEventsInthemonth), 'aaData' => $allEventsInthemonth);

        return response()->json($Response);
    }

    /**
     * 
     * @param type $formdata
     * @return type
     */
    private function userEventData($formdata = array()) {


        $query = DB::table('dib_activity as at')
                ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                ->leftJoin('crm_main_table as cm', 'cm.id', '=', 'at.crm_request_id')
                ->leftJoin('crm_endorsement as ce', 'ce.id', '=', 'at.crm_endorsement_id')
                 ->leftJoin('users as u', 'u.id', '=', 'at.created_by')
                ->select('at.*', 'c.id as customerId', 'c.name as customername', 'ce.request_id as endReq', 'cm.crm_request_id as crmReq', 'ins.insurer_name as insurername', 'u.name as username',DB::raw("(case at.status when 1 then 'Active' when 2 then 'Completed'  else  'Postponed'  end) AS activitystatus"),'at.status');

        $whereArray = array();
        $whererawArray = array();
        $sessionWhereCondition = [];
        if((isset($formdata['filter_attendeeperson']) && $formdata['filter_attendeeperson'] != '')) {
          $query = $query->where('at.created_by', '=', $formdata['filter_attendeeperson']);  
          $whereArray[] = ['at.created_by', '=', $formdata['filter_attendeeperson']];
        } elseif ((isset($formdata['filter_user_id']) && $formdata['filter_user_id'] > 0)) {
            
            $query->whereRaw('json_contains(at.assign_to, \'["' . $formdata['filter_user_id'] . '"]\') or at.created_by=' . $formdata['filter_user_id']);
            $whererawArray[] = 'json_contains(at.assign_to, \'["' . $formdata['filter_user_id'] . '"]\') or at.created_by=' . $formdata['filter_user_id'];
        }  else {
            $query->whereRaw('json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\') or at.created_by=' . Auth::user()->id);
            $whererawArray[] = 'json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\') or at.created_by=' . Auth::user()->id; 
        }
        
        
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles)) {
           

          if (strtolower(Auth::user()->department) == 'sales') {
                $query->where('at.department', 1);
                $whereArray[] = ['at.department', '=', 1];
            } else if (strtolower(Auth::user()->department) == 'operation') {
                $query->where('at.department', 3);
                $whereArray[] = ['at.department', '=', 3];
            } else if (strtolower(Auth::user()->department) == 'technical') {
                $query->where('at.department', 2);
                $whereArray[] = ['at.department', '=', 2];
            } else {
                $query->where('at.department', 4);
                $whereArray[] = ['at.department', '=', 4];
            }  
        } 

        if ((isset($formdata['filter_event_start_date']) && $formdata['filter_event_start_date'] != '') && (isset($formdata['filter_event_end_date']) && $formdata['filter_event_end_date'] != '')) {

            $startdate = mktime(0, 0, 0, date("n", strtotime($formdata['filter_event_start_date'])), date("j", strtotime($formdata['filter_event_start_date'])), date("Y", strtotime($formdata['filter_event_start_date'])));
            $enddate = mktime(0, 0, 0, date("n", strtotime($formdata['filter_event_end_date'])), date("j", strtotime($formdata['filter_event_end_date'])), date("Y", strtotime($formdata['filter_event_end_date'])));
            $query = $query->where('at.event_start_date', '>=', date('Y-m-d', $startdate))->where('at.event_end_date', '<=', date('Y-m-d', $enddate));
            $whereArray[] = ['at.event_start_date', '>=', date('Y-m-d', $startdate)];
            $whereArray[] = ['at.event_end_date', '<=', date('Y-m-d', $enddate)];
        } else if (isset($formdata['filter_event_end_date']) && $formdata['filter_event_end_date'] != '') {
            $enddate = mktime(0, 0, 0, date("n", strtotime($formdata['filter_event_end_date'])), date("j", strtotime($formdata['filter_event_end_date'])), date("Y", strtotime($formdata['filter_event_end_date'])));
            $query = $query->where('at.event_end_date', '<=', date('Y-m-d', $enddate));
            $whereArray[] = ['at.event_end_date', '<=', date('Y-m-d', $enddate)];
        } else if (isset($formdata['filter_event_start_date']) && $formdata['filter_event_start_date'] != '') {
            $startdate = mktime(0, 0, 0, date("n", strtotime($formdata['filter_event_start_date'])), date("j", strtotime($formdata['filter_event_start_date'])), date("Y", strtotime($formdata['filter_event_start_date'])));
            $query = $query->where('at.event_start_date', '>=', date('Y-m-d', $startdate));
            $whereArray[] = ['at.event_start_date', '>=', date('Y-m-d', $startdate)];
        } else {
            
        }
        
        
//dd($query->toSql(),$query->getBindings());
        if(count($whereArray)>0) {
          $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
        }
        if(count($whererawArray)>0) {
          $sessionWhereCondition['whereraw'] = json_encode($whereArray);
        }
        Session::put('activityfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));
        $allEventsInthemonth = $query->orderBy('at.event_start_date', 'asc')->get();


        return $allEventsInthemonth;
    }

    /**
     * 
     * @return type
     */
    private function departmentEmployees() {
       
        
        $users = DB::table('users')->where('department',strtolower(Auth::user()->department))->where('status','1')->where('id','!=',Auth::user()->id)->orderBy('name')->pluck('name', 'id')->toArray();
        return $users;
        
    }
    
    public function editStatus(Request $request){
       $activityId = $request->get('edit_activity_id');
        $insertArray = array();

        $insertArray["status"] = $request->get('new_status');
        $insertArray["result"] = $request->get('activity_comment');
        $insertArray["updated_date"] = date('Y-m-d H:i');
        if ($activityId > 0) {
            DB::table('dib_activity')->where('id', $activityId)->update($insertArray);
            if($request->get('new_status') == 3) {            
            $this->insertNewActivity($activityId, $request);
        } 
        
            
        }

        return redirect()->route('dashboard')->with('success', '');
    }
   
    /**
     * 
     */
    public function exportActivitylist() {
        $sessionDetails = json_decode(Session::get('activityfilter_' . Auth::user()->id), true);
        $query = DB::table('dib_activity as at')
                ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                ->leftJoin('crm_main_table as cm', 'cm.id', '=', 'at.crm_request_id')
                ->leftJoin('crm_endorsement as ce', 'ce.id', '=', 'at.crm_endorsement_id')
                ->leftJoin('users as u', 'u.id', '=', 'at.created_by')
                ->select('at.*', 'c.id as customerId', 'c.name as customername', 'ce.request_id as endReq', 'cm.crm_request_id as crmReq', 'ins.insurer_name as insurername', 'u.name as username',DB::raw("(case at.activity_type when 1 then 'Meeting' when 2 then 'visit' when 3 then 'call' else  'task'  end) AS activitytype"));

        if ($sessionDetails !='') {
            $query = $this->generateQuery($sessionDetails, $query);
}
        
        $filteredResult = $query->orderBy('at.event_start_date', 'asc')->get();
        
        $requestArray[] = array('Event name', 'Activity with', 'Activity type', 'Client', 'Insurer', 'Start time', 'End time', 'Description', 'Attendee', 'Result');

        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Event name' => $result->event_title,
                'Activity with' => ($result->	activity_with ==1) ? 'Client' :'Insurer',
                'Activity type' => $result->activitytype,
                'Client' => $result->customername,
                'Insurer' => $result->insurername,
                'Start time' => date('d-m-Y H:i', strtotime($result->event_start_date)),
                'End time' => date('d-m-Y H:i', strtotime($result->event_end_date)),
                'Description' => $result->description ,
                'Attendee' => $result->username,
                'Result' =>$result->result
            );
            //'Assignee' => $this->assigneeDetails($result->assign_to)
        }

        Excel::create('activitydetails_' . date('Ymdhis'), function($excel) use ($requestArray) {
            $excel->setTitle('Invoice request details');
            $excel->sheet('Invoice', function($sheet) use ($requestArray) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->row(1, function($row) {
                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->download('xlsx');
        
    }

    /**
     * 
     * @param type $conditionFilter
     * @param type $activityfilterRequest
     * @return type
     */
    private function generateQuery($conditionFilter, $activityfilterRequest) {

        if (count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $activityfilterRequest->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $activityfilterRequest->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'wheredate':
                        $activityfilterRequest->whereDate(json_decode($conditionval));
                        break;
                    case 'whereraw':

                        
                        foreach ($conditionval as $inKey => $inVal) {
                            $activityfilterRequest->whereRaw($inVal);
                        }
                        break;

                    default:
                        $activityfilterRequest->where(json_decode($conditionval));
                }
            }
        }
        return $activityfilterRequest;
    }
    
    /**
     * 
     * @param type $assignees
     * @return type
     */
    private function assigneeDetails($assignees) {
       $assignedUsers = "";
        if($assignees !='') {
           $assigneeArray = json_decode($assignees,true);
           $employeedetails = DB::table('users')->select('name')->whereIn('id',$assigneeArray)->get();
           foreach($employeedetails as $employee) {
            $assignedUsers .= ",".$employee->name;
           }
       }
       $assignedUsers = ltrim($assignedUsers, ',');
       
       return $assignedUsers;
        
    }
    /**
     * 
     * @param type $activityId
     */
    private function insertNewActivity($activityId , $request) {
      $existingActivityDetails = DB::table('dib_activity')->where('id',$activityId)->first();  
       $insertArray = array();

       $insertArray["department"] = $existingActivityDetails->department;
        
        $insertArray["activity_with"] = $existingActivityDetails->activity_with;
        $insertArray["event_title"] = $existingActivityDetails->event_title;

        if ($existingActivityDetails->activity_with  == 1) {
            $insertArray["crm_request_id"] = $existingActivityDetails->crm_request_id;
            $insertArray["customer_id"] = $existingActivityDetails->customer_id;
            $insertArray["crm_endorsement_id"] = $existingActivityDetails->crm_endorsement_id;
            $insertArray["claim_id"] = $existingActivityDetails->claim_id;
        } else {
            $insertArray["insurer_id"] = $existingActivityDetails->insurer_id;
}
        $insertArray["activity_type"] = $existingActivityDetails->activity_type;
        if ($existingActivityDetails->assign_to  != null ) {
            $insertArray["assign_to"] = $existingActivityDetails->assign_to;
        } else {
            $insertArray["assign_to"] = null;
        }

        $insertArray["description"] = $existingActivityDetails->description;
        $insertArray["event_start_date"] = date('Y-m-d H:i', strtotime($request->get('activity_start_date')));
        $insertArray["event_end_date"] = ($request->get('activity_end_date') != '') ? date('Y-m-d H:i', strtotime($request->get('activity_end_date'))) : null;
        $insertArray["status"] = 1;
        $insertArray["created_by"] = Auth::user()->id;
        $insertArray["created_date"] = date('Y-m-d H:i');
        $insertArray["updated_date"] = date('Y-m-d H:i');

        DB::table('dib_activity')->insert($insertArray);
      
    }

}
