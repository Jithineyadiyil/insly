<?php

namespace App\Http\Controllers\Complaint;

use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\DB;
use Auth;
use Mail;
use App;
use App\customer;
use App\policy;
use App\policyComplaint;
use App\Http\Controllers\Controller;
use Session;
use File;
use Hamcrest\Core\IsNullTest;

class ComplaintController extends Controller {

    /**
     * To list complaints
     * @return type
     */
    public function listComplaints() {
        $allComplaintsDetails = DB::table('policy_complaints as pc')
                        ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                        ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                        ->leftJoin('customers as c', 'c.id', '=', 'pc.client_id')
                        ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                        ->select('pc.*', 'u.name as handleUser', 'us.name as userName', DB::raw("(case pc.request_status when 1 then 'Open'  else 'Closed'   end) AS statusString"), DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', DB::raw("(case pc.compliant_type when 1 then 'Deletion delay' when 2 then 'Treatment rejection by provider' else 'Others'   end) AS complaintType"), "c.name as clientName")
                        ->orderBy('p.updated_at')->get();

        $data = array('complaintDetails' => $allComplaintsDetails, "title" => 'Complaints');
        return view('Complaint/complaintList', $data);
    }

    /**
     * To add complaint
     * @return type
     */
    public function addComplaints() {


        $data = $this->complaintAddDetails();

        $returnHTML = view('Complaint/createcomplaint', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save complaint details
     * @param Request $request
     * @return type
     */
    public function saveComplaintDetails(Request $request) {
        $dateobj = date('Y-m-d H:i:s');
        $policyComplaintObj = new policyComplaint();
        $policyComplaintObj->client_id = $request->get('complaint_client');
        $policyComplaintObj->policy_id = $request->get('complaint_policy');
        $policyComplaintObj->compliant_type = $request->get('complaint_type');
        $policyComplaintObj->requested_date = date('Y-m-d', strtotime($request->get('complaint_request_date')));
        $policyComplaintObj->bill_amount = $request->get('complaint_bill_amount');
        $policyComplaintObj->approve_amount = $request->get('complaint_approve_amount');
        $policyComplaintObj->request_validity = $request->get('complaint_validity', 1);
        $policyComplaintObj->request_status = 1;
        $policyComplaintObj->remarks = $request->get('complaint_remarks');
        $policyComplaintObj->closed_date = empty($request->get('complaint_closed_date')) ? null : date('Y-m-d', strtotime($request->get('complaint_closed_date')));
        $policyComplaintObj->handle_user = $request->get('complaint_handle_user');
        $policyComplaintObj->created_by = Auth::user()->id;
        $policyComplaintObj->created_at = $dateobj;
        $policyComplaintObj->updated_at = $dateobj;
        $policyComplaintObj->save();
        $complaintId = $policyComplaintObj->getKey();

        //add log entries
        //complaint_log
        DB::table('complaint_log')->insert(array('complaint_id' => $complaintId, 'kind' => "New complaint {$complaintId} has created by " . Auth::user()->name, 'entered_date' => $dateobj, 'edited_by' => Auth::user()->id));
        DB::table('complaints_sla')->insert(array('complaint_id' => $complaintId, 'new_status' => 1, 'entry_time' => $dateobj));
        //Complaint\ComplaintController@complaintOverview
        return redirect()->route('complaintoverview', $complaintId)->with('success', 'Successfully create complaints details!!!!');
        //return back()->with(['success' => 'Successfully create complaints details!!!!']);
    }

    /**
     * To get the complaint edit form
     * @param integer $complaintId
     * @return type
     */
    public function editComplaintForms($complaintId) {
        $allCustomer = DB::table('customers')->where('status', '1')->orderBy('created_at')->pluck('name', 'id')->toArray();
        $allUsers = DB::table('users')->distinct()->where('status', '1')->where('user_type', "=", "user")->where('department', "=", 'operation')->orderBy('name')->pluck('name', 'id')->toArray();

        $allPolicies = DB::table('policies')->where('policy_status', 1)->pluck('policy_number', 'id')->toArray();
        $requestValidity = array(1 => 'Valid', 2 => 'Invalid');

        $complaintType = \App\complaintType::where('is_active', 1)->pluck('title_en', 'id');

        $complaintDetails = DB::table('policy_complaints')->where('id', $complaintId)->first();
        $data = array('policies' => $allPolicies, 'customers' => $allCustomer, 'users' => $allUsers, 'complaintType' => $complaintType, 'requestValidity' => $requestValidity, 'complaintDetails' => $complaintDetails);

        $returnHTML = view('Complaint/createcomplaint', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update complaint details
     * @param Request $request
     * @param integer $complaintId
     * @return type
     */
    public function updateComplaintDetails(Request $request, $complaintId) {
        try {
            $dateobj = date('Y-m-d H:i:s');
            $policyComplaintObj = policyComplaint::find($complaintId);
            if ($request->has('complaint_client')) {
                $policyComplaintObj->client_id = $request->get('complaint_client');
            }

            $policyComplaintObj->policy_id = $request->get('complaint_policy');
            $policyComplaintObj->compliant_type = $request->get('complaint_type');

            $policyComplaintObj->bill_amount = $request->get('complaint_bill_amount');
            $policyComplaintObj->approve_amount = $request->get('complaint_approve_amount');
            if ($request->has('complaint_validity')) {
                $policyComplaintObj->request_validity = $request->get('complaint_validity');
            }


            $policyComplaintObj->remarks = $request->get('complaint_remarks');
            if ($request->has('complaint_handle_user')) {
                $policyComplaintObj->handle_user = $request->get('complaint_handle_user');
            }
            $policyComplaintObj->updated_at = $dateobj;
            if ($request->has('complaint_validity') && $request->get('complaint_validity') == 2) {
                $policyComplaintObj->request_status = 2;
                $policyComplaintObj->comment = $request->get('complaint_comment');
                $policyComplaintObj->closed_date = empty($request->get('complaint_closed_date')) ? null : date('Y-m-d', strtotime($request->get('complaint_closed_date')));
            } else {

                $policyComplaintObj->comment = null;
            }

            $policyComplaintObj->save();

            if (empty($request->get('complaint_closed_date')) && $request->get('complaint_validity') == 1) {
                DB::table('complaint_log')->insert(array('complaint_id' => $complaintId, 'kind' => "Complaint {$complaintId} has edited by " . Auth::user()->name, 'entered_date' => $dateobj, 'edited_by' => Auth::user()->id, 'information' => json_encode($request->all())));
            } else {
                DB::table('complaint_log')->insert(array('complaint_id' => $complaintId, 'kind' => "Complaint {$complaintId} has closed by " . Auth::user()->name, 'entered_date' => $dateobj, 'edited_by' => Auth::user()->id, 'information' => json_encode($request->all())));

                //send email area
            }


            return back()->with(['success' => 'Successfully update complaints details!!!!']);
        } catch (\Exception $ex) {
            \Illuminate\Support\Facades\Log::error("Error occured at file name " . $ex->getFile() . " on line " . $ex->getLine() . " error:" . $ex->getMessage());
            return back()->with(['error' => 'Some error occured!!!!']);
        }
    }

    /**
     * To delete complaints
     * @param integer $complaintId
     * @return type
     */
    public function deleteComplaint($complaintId) {
        DB::table('policy_complaints')->where('id', $complaintId)->delete();
        Session::flash('success', 'Successfully deleted complaint!!!!');

        return response()->json(array('status' => true));
    }

    /**
     * To display the complaints detail
     * @param integer $complaintId
     * @return type
     */
    public function complaintOverview($complaintId) {
        $allowedRoles = [
            'ROLE_OPERATION',
            'ROLE_SALES_MANAGER',
            'ROLE_TECHNICAL_MANAGER',
            'ROLE_QUALITY',
            'ROLE_MANAGEMENT',
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

        if (!array_intersect($allowedRoles, Auth::user()->roles)) {
            abort(403, 'Unauthorized access');
        }
        
        
        $allComplaintsDetails = DB::table('policy_complaints as pc')
                        ->join('policies as p', 'pc.policy_id', '=', 'p.id')
                        ->join('complaint_types as ct', 'pc.compliant_type', '=', 'ct.id')
                        ->join('complaint_status as s', 's.id', '=', 'pc.request_status')
                        ->leftJoin('users as u', 'u.id', '=', 'pc.handle_user')
                        ->leftJoin('customers as c', 'c.id', '=', 'pc.client_id')
                        ->leftJoin('users as us', 'us.id', '=', 'pc.created_by')
                        ->where('pc.id', '=', $complaintId)
                        ->select('pc.*', 'u.name as handleUser', 'us.name as userName', 'us.user_type as createdusertype', 's.status_en as statusString', DB::raw("(case pc.request_validity when 1 then 'Valid'  else 'Invalid'   end) AS complaintValidity"), 'p.policy_number', 'ct.title_en AS complaintType', "c.name as clientName", 'p.id as policyId')
                        ->orderBy('p.updated_at')->first();
        
        if(Auth::user()->user_type =='customer') {
           $customerId = Auth::user()->customer_id;
           $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
          if($allComplaintsDetails && !in_array($allComplaintsDetails->client_id,$subcompanyData)) {
             abort(403, 'Unauthorized access');  
          }
        }
        

        $complaintDetails = policyComplaint::with([
                    'complaintlogs.editeduser',
                    'comments'
                    
                ])->find($complaintId);

        $logDetails = $complaintDetails->complaintlogs;
        $comments = $complaintDetails->comments;

        $headTitle = 'Complaint overview';

        $documentDetails = DB::table('dp_customer_document as doc')
                        ->leftJoin('users as u', 'u.id', '=', 'doc.upload_by')
                        ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'doc.type')
                        ->select('doc.*', 'u.name as uploadedBy', 'dt.title as docType', 'doc.id as docId')
                        ->where('doc.complaint_id', $complaintId)->orderBy('doc.id', 'desc')->get();

        $documentType = DB::table('dp_document_type')->distinct()->orderBy('id')->pluck('title', 'id')->toArray();

        $statusArray = DB::table('complaint_status')->distinct()->where('id', "!=", $allComplaintsDetails->request_status)->orderBy('sort_order')->select('status_en', 'id')->get();
        //sla details


        $slaDetails = DB::table('complaints_sla as m')
                ->select(
                        'm.new_status',
                        'm.entry_time',
                        DB::raw("(CASE 
            WHEN m.new_status = 1 THEN 'Open' 
            WHEN m.new_status = 2 THEN 'Closed' 
            WHEN m.new_status = 3 THEN 'Under process'
            ELSE 'Pending with client' 
        END) AS newstatusString"),
                        DB::raw("
            (
                -- CASE 1: Same business day
                CASE
                    WHEN (
                        SELECT is_business_day 
                        FROM calendar 
                        WHERE d = DATE(m.entry_time)
                    ) = 1
                    AND DATE(m.entry_time) = DATE(
                        COALESCE(
                            (SELECT t1.entry_time 
                             FROM complaints_sla t1
                             WHERE t1.complaint_id = m.complaint_id
                               AND t1.id > m.id
                             ORDER BY t1.id ASC LIMIT 1),
                            NOW()
                        )
                    )
                    THEN TIMESTAMPDIFF(
                        HOUR,
                        m.entry_time,
                        COALESCE(
                            (SELECT t1.entry_time 
                             FROM complaints_sla t1
                             WHERE t1.complaint_id = m.complaint_id
                               AND t1.id > m.id
                             ORDER BY t1.id ASC LIMIT 1),
                            NOW()
                        )
                    )

                    -- CASE 2: Multiple business days
                    ELSE (

                        -- Full business days between start+1 and end-1
                        (
                            SELECT COUNT(*) * 24
                            FROM calendar c
                            WHERE c.d > DATE(m.entry_time)
                              AND c.d < DATE(
                                COALESCE(
                                    (SELECT t1.entry_time 
                                     FROM complaints_sla t1
                                     WHERE t1.complaint_id = m.complaint_id
                                       AND t1.id > m.id
                                     ORDER BY t1.id ASC LIMIT 1),
                                    NOW()
                                )
                              )
                              AND c.is_business_day = 1
                        )

                        +

                        -- Partial hours for start day
                        CASE
                            WHEN (
                                SELECT is_business_day 
                                FROM calendar 
                                WHERE d = DATE(m.entry_time)
                            ) = 1
                            THEN (24 - HOUR(m.entry_time))
                            ELSE 0
                        END

                        +

                        -- Partial hours for end day
                        CASE
                            WHEN (
                                SELECT is_business_day 
                                FROM calendar 
                                WHERE d = DATE(
                                    COALESCE(
                                        (SELECT t1.entry_time 
                                         FROM complaints_sla t1
                                         WHERE t1.complaint_id = m.complaint_id
                                           AND t1.id > m.id
                                         ORDER BY t1.id ASC LIMIT 1),
                                        NOW()
                                    )
                                )
                            ) = 1
                            THEN HOUR(
                                COALESCE(
                                    (SELECT t1.entry_time 
                                     FROM complaints_sla t1
                                     WHERE t1.complaint_id = m.complaint_id
                                       AND t1.id > m.id
                                     ORDER BY t1.id ASC LIMIT 1),
                                    NOW()
                                )
                            )
                            ELSE 0
                        END
                    )
                END
            ) AS diff_business_hours
        "),
                        // Exit time
                        DB::raw("(
            SELECT t1.entry_time 
            FROM complaints_sla t1
            WHERE t1.complaint_id = m.complaint_id
              AND t1.id > m.id
            ORDER BY t1.id ASC LIMIT 1
        ) AS exit_time")
                )
                ->where('m.complaint_id', $complaintId)
                ->orderBy('m.id', 'asc')
                ->get();

        $activeSla = DB::table('complaints_sla as m')
                ->select(
                        'm.new_status',
                        'm.entry_time',
                        DB::raw("
        (
            CASE
                -- CASE 1: Same business day
                WHEN (
                    SELECT is_business_day
                    FROM calendar
                    WHERE d = DATE(m.entry_time)
                ) = 1
                AND DATE(m.entry_time) = DATE(NOW())
                THEN TIMESTAMPDIFF(
                    HOUR,
                    m.entry_time,
                    NOW()
                )

                -- CASE 2: Multiple business days
                ELSE (

                    -- Full business days between start+1 and now-1
                    (
                        SELECT COUNT(*) * 24
                        FROM calendar c
                        WHERE c.d > DATE(m.entry_time)
                          AND c.d < DATE(NOW())
                          AND c.is_business_day = 1
                    )

                    +

                    -- Partial start-day hours
                    CASE
                        WHEN (
                            SELECT is_business_day
                            FROM calendar
                            WHERE d = DATE(m.entry_time)
                        ) = 1
                        THEN 24 - HOUR(m.entry_time)
                        ELSE 0
                    END

                    +

                    -- Partial end-day hours
                    CASE
                        WHEN (
                            SELECT is_business_day
                            FROM calendar
                            WHERE d = DATE(NOW())
                        ) = 1
                        THEN HOUR(NOW())
                        ELSE 0
                    END
                )
            END
        ) AS diff_business_hours
        ")
                )
                ->where('m.complaint_id', $complaintId)
                ->where('m.new_status', '!=', 2)   // not closed
                ->orderBy('m.id', 'DESC')
                ->first();

        $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardComplaintList'), 'title' => 'Complaints');
        $data = array('complaintDetails' => $allComplaintsDetails, "headTitle" => $headTitle, 'breadcrumb' => $breadcrumbDetails, 'documentDetails' => $documentDetails, 'documentType' => $documentType, 'statusArray' => $statusArray, 'logDetails' => $logDetails, 'sladetails' => $slaDetails, 'activesla' => $activeSla, 'commentdetails' => $comments,'complaintobj'=>$complaintDetails);
        return view('Complaint/overview', $data);
    }

    /**
     * To get the policies of a client
     * @param Request $request
     * @return type
     */
    public function getClientPolicies(Request $request) {

        $whereArray[] = ['customer_id', '=', $request->get('customer_id')];
        $allFlag = $request->get('allFlag', false);
        $activeFlag = $request->get('activeFlag', false);

        $selectedOption = $request->get('selectedoption');
        if ($activeFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2])->get();
        } else if ($allFlag) {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [2, 4, 5])->get();
        } else {
            $allPolicies = DB::table('policies')->where($whereArray)->whereIn('policy_status', [1, 2, 4, 5])->get();
        }


        $optionstring = '<option value="">-- Select policy--</option>';
        if (count($allPolicies) > 0) {
            foreach ($allPolicies as $policies) {
                if ($selectedOption == $policies->id) {
                    $optionstring .= "<option value='" . $policies->id . "' selected='selected' data-policytype=".$policies->policy_type.">" . $policies->policy_number . "</option>";
                } else {
                    $optionstring .= "<option value='" . $policies->id . "' data-policytype=".$policies->policy_type.">" . $policies->policy_number . "</option>";
                }
            }
        }

        return response()->json(array('status' => true, 'optionstring' => $optionstring));
    }

    /**
     * To add complaint
     * @return type
     */
    public function newComplaints() {


        $data = $this->complaintAddDetails();
        $returnHTML = view('Complaint/addcomplaint', $data)->render();
        return $returnHTML;
    }

    /**
     * 
     * @return type
     */
    private function complaintAddDetails() {

        $customerId = Auth::user()->customer_id;

        $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
        //$allCustomer
        $customerquery = DB::table('customers as c')
                        ->join('policies as p', 'p.customer_id', '=', 'c.id')->where('p.policy_status', '2')->orderBy('c.created_at')->orderBy('c.name')->groupBy('c.id');

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles)) {
            $allCustomer = $customerquery->whereIn('c.id', $subcompanyData)->pluck('c.name', 'c.id')->toArray();
        } else if (in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $allCustomer = $customerquery->where('c.id', $customerId)->pluck('c.name', 'c.id')->toArray();
        } else {
            $allCustomer = $customerquery->pluck('c.name', 'c.id')->toArray();
        }
        $allUsers = DB::table('users')->distinct()->where('status', '1')->where('user_type', "=", "user")->where('department', "=", 'operation')->orderBy('name')->pluck('name', 'id')->toArray();

        $allPolicies = DB::table('policies')->where('policy_status', 1)->get();

        $requestValidity = array(1 => 'Valid', 2 => 'Invalid');

        $complaintType = \App\complaintType::where('is_active', 1)->pluck('title_en', 'id');
        $data = array('policies' => $allPolicies, 'customers' => $allCustomer, 'users' => $allUsers, 'complaintType' => $complaintType, 'requestValidity' => $requestValidity);

        return $data;
    }

    /**
     * 
     * @param type $complaintId
     * @return type
     */
    public function complaintdocumentData($complaintId) {
        $logData = DB::table('dp_customer_document as lo')
                        ->join('policy_claims as pc', 'pc.id', '=', 'lo.claim_id')
                        ->join('users as u', 'u.id', '=', 'lo.edited_by')
                        ->select('lo.*', 'u.name as editedBy')
                        ->where('lo.claim_id', $complaintId)
                        ->orderBy('lo.id', 'desc')->get();

        $data = array('logData' => $logData, "title" => 'Log', 'complaintId' => $complaintId, 'policyId' => '');

        $returnHTML = view('Claims/documentData', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * Function to save document data 
     * @param Request $request
     * @param type $complaintId
     * @return type
     */
    public function complaintdocumentSave(Request $request, $complaintId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $customerId = $request->get('customer_id');
        $policyId = $request->get('policy_id');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        if (count($files) > 0) {
            foreach ($files as $uploadedfile) {
                $destinationPath = 'uploads/' . $customerId . "/document/";
                $path_parts = pathinfo($uploadedfile->getClientOriginalName());
                $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
                $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
                $filename[] = $newfilename;
                $uploadedfile->move($destinationPath, $newfilename);
                $insertArray[] = array("customer_id" => $customerId,
                    "file_name" => $newfilename,
                    "type" => $type,
                    "comment" => $comment,
                    "upload_by" => Auth::user()->id,
                    "upload_at" => $datetime,
                    "complaint_id" => $complaintId,
                    "policy_id" => $policyId
                );
            }
        }


        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logArray['complaint_id'] = $complaintId;
            $logArray['kind'] = "Following documents are uploaded: " . implode(',', $filename);
            $logArray['old_value'] = '';
            $logArray['entered_date'] = $datetime;
            $logArray['edited_by'] = Auth::user()->id;
            DB::table('complaint_log')->insert($logArray);

            //Session::put('requestoverviewtabselected', 'document');
        }
        return back()->with(['success' => 'Successfully upload documents!', 'overviewtabselected' => 'document']);
    }

    /**
     * Function to edit the uploaded document details
     * @param Request $request
     * @param type $complaintId
     * @return type
     */
    public function complaintdocumentEdit(Request $request, $complaintId) {
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $customerId = $request->get('customer_id');
        $policyId = $request->get('policy_id');
        $docId = $request->get('doc_id');
        $datetime = date('Y-m-d H:i');
        DB::table('dp_customer_document')->where('id', $docId)->update(['type' => $type, "comment" => $comment, "edited_at" => $datetime]);
        //log entry

        $logArray['complaint_id'] = $complaintId;
        $logArray['kind'] = "Document detail was changed";
        $logArray['old_value'] = '';
        $logArray['entered_date'] = $datetime;
        $logArray['edited_by'] = Auth::user()->id;
        DB::table('complaint_log')->insert($logArray);

        return back()->with(['success' => 'Successfully updated documents details!', 'overviewtabselected' => 'document']);
    }

    /**
     * Function to delete the complaint related document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    public function deleteComplaintDocument(Request $request, $complaintId) {

        $policyId = $request->get('policyId');
        $docId = $request->get('docId');
        $customerId = $request->get('customerId');
        $datetime = date('Y-m-d H:i');
        $whereArray[] = ['id', '=', $request->get('docId')];
        $whereArray[] = ['customer_id', '=', $customerId];
        $documentDetails = DB::table('dp_customer_document')->where($whereArray)->pluck('file_name')->toArray();

        DB::table('dp_customer_document')->where('id', $docId)->delete();
        $destinationPath = 'uploads/' . $customerId . "/document/" . $documentDetails[0];
        unlink($destinationPath);

        $logArray['complaint_id'] = $complaintId;
        $logArray['kind'] = "Document was removed:" . $documentDetails[0];
        $logArray['old_value'] = '';
        $logArray['entered_date'] = $datetime;
        $logArray['edited_by'] = Auth::user()->id;
        DB::table('complaint_log')->insert($logArray);

        Session::flash('success', 'Successfully removed document!!!!');
        return response()->json(array('status' => true));
    }

    /**
     * 
     * @param Request $request
     * @param type $complaintId
     * @return type
     */
    public function updateComplaintStatus(Request $request, $complaintId) {

        $dateobj = date('Y-m-d H:i:s');
        $complaintobj = policyComplaint::find($complaintId);
        $customerId = $complaintobj->client_id;
        $oldStatus = $complaintobj->complaintstatus->status_en;
        $oldstatusid = $complaintobj->request_status;
        $complaintobj->request_status = $request->get('complaint_status');
        $complaintobj->updated_at = $dateobj;
        $complaintobj->save();

        //log entry
        $complaint = policyComplaint::find($complaintId);
        $logArray['complaint_id'] = $complaintId;
        $logArray['kind'] = "Status of the complaint has changed to {$complaint->complaintstatus->status_en} by " . Auth::user()->name;
        $logArray['old_value'] = $oldStatus;
        $logArray['entered_date'] = $dateobj;
        $logArray['edited_by'] = Auth::user()->id;
        DB::table('complaint_log')->insert($logArray);

        DB::table('complaints_sla')->insert(array('complaint_id' => $complaintId, 'new_status' => $request->get('complaint_status'), 'old_status' => $oldstatusid, 'entry_time' => $dateobj));
        //email sending area


        if ($complaintId > 0 && $complaintobj->createduser->user_type == 'customer' && $request->get('complaint_status') == 3) {
            $customerobj = App\customer::find($customerId);
            $data = array();
            $data['customername'] = $customerobj->name;
            $data['url'] = route('complaintoverview', $complaintId);
            $data['complaintno'] = $complaintId;
            $data['createduser'] = $complaintobj->createduser->name;
            $maildetails['data'] = $data;

            $maildetails['to'] = $complaintobj->createduser->email;
            $maildetails['name'] = $complaintobj->createduser->name;
            $maildetails['subject'] = "Status Update – Complaint – {$complaintId}";
            $maildetails['cc_data'] = [
                    'diamondquality@dbroker.com.sa'
                ];
            if ($customerobj->customerrelationofficer) {
                $maildetails['cc_data'][] = $customerobj->customerrelationofficer->email;
            }

            \App\Http\Classes\Clientemail::clientnotifications('complaintstatuschange', $maildetails);
        }

        return back()->with(['success' => 'Successfully update complaint status!!!!']);
    }

    /**
     * 
     * @param Request $request
     * @param type $complaintId
     * @return type
     */
    public function complaintcloseStatus(Request $request, $complaintId) {


        $dateobj = date('Y-m-d H:i:s');
        $complaintobj = policyComplaint::find($complaintId);
        $oldStatus = $complaintobj->complaintstatus->status_en;
        $complaintobj->request_status = 2;
        $complaintobj->updated_at = $dateobj;
        $complaintobj->closed_date = date('Y-m-d', strtotime($request->get('complaint_closed_date')));
        $complaintobj->comment = $request->get('complaint_close_reason');
        $complaintobj->save();

        //log entry
        $complaint = policyComplaint::find($complaintId);
        $logArray['complaint_id'] = $complaintId;
        $logArray['kind'] = "Status of the complaint has changed to {$complaint->complaintstatus->status_en} by " . Auth::user()->name;
        $logArray['old_value'] = $oldStatus;
        $logArray['entered_date'] = $dateobj;
        $logArray['edited_by'] = Auth::user()->id;
        DB::table('complaint_log')->insert($logArray);

        //email sending area

        $this->closingEmail($complaintobj);

        return back()->with(['success' => 'Successfully closed the complaint !!!']);
    }

    /**
     * 
     * @param type $complaintobj
     * @param type $customerId
     */
    private function closingEmail($complaintobj) {
        $customerId = $complaintobj->client_id;

        $customerobj = App\customer::find($customerId);
        $data = array();
        $data['customername'] = $customerobj->name;
        $data['url'] = route('complaintoverview', $complaintobj->id);
        $data['complaintno'] = $complaintobj->id;
        $data['createduser'] = $complaintobj->createduser->name;

        $data['comment'] = $complaintobj->comment;
        $maildetails['data'] = $data;

        $maildetails['to'] = $complaintobj->createduser->email;
        $maildetails['name'] = $complaintobj->createduser->name;
        $maildetails['subject'] = "Complaint Closed – Complaint – {$complaintobj->id}";
        $maildetails['cc_data'] = [
                    'diamondquality@dbroker.com.sa'
                ];
        if ($customerobj->customerrelationofficer) {
            $maildetails['cc_data'][] = $customerobj->customerrelationofficer->email;
        }

        \App\Http\Classes\Clientemail::clientnotifications('complaintclose', $maildetails);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function addComplaintcomments(Request $request) {

        $complaint = $request->get('customer_complaint_id');
        $comments = $request->get('crm_comment');
        $commentArray['complaint_id'] = $complaint;
        $commentArray['comment_text'] = $comments;
        $commentArray['created_at'] = date('Y-m-d H:i');
        $commentArray['created_by'] = Auth::user()->id;
        $commentId = DB::table('complaint_comments')->insertGetId($commentArray);
        if ($commentId > 0) {
            //update request time
            $updatesArray = array(
                'updated_at' => date('Y-m-d H:i')
            );
            DB::table('policy_complaints')->where('id', $complaint)
                    ->update($updatesArray);

            //Email sending area

            $complaintDetails = policyComplaint::find($complaint);
            //operationsupervisior
            $opertionSupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->orderBy('id')->first();
            $opertionSupervisorarray = [];
            $operationManagerArray = [];

            $maildetails = [
                'subject' => "New Update on Complaint: {$complaint}",
            ];

            if ($opertionSupervisor && isset($opertionSupervisor->id)) {

                $opertionSupervisorarray = [
                    'name' => $opertionSupervisor->name,
                    'email' => $opertionSupervisor->email
                ];
            }
            //operationmanager
            $operationManager = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            if ($operationManager && isset($operationManager->id)) {

                $operationManagerArray = [
                    'name' => $operationManager->name,
                    'email' => $operationManager->email
                ];
            }




            if (Auth::user()->user_type == 'customer') {

                //send to user

                if ($complaintDetails->handler) {
                    $maildetails['to'] = $complaintDetails->handler->email;
                    $maildetails['name'] = $complaintDetails->handler->name;
                } elseif (!empty($opertionSupervisorarray)) {
                    $maildetails['to'] = $opertionSupervisorarray['email'];
                    $maildetails['name'] = $opertionSupervisorarray['name'];
                } else {
                    $maildetails['to'] = $operationManagerArray['email'];
                    $maildetails['name'] = $operationManagerArray['name'];
                }

                $cc = [];
                if (!empty($opertionSupervisorarray)) {
                    $cc[] = $opertionSupervisorarray['email'];
                }

                // Remove duplicates and ensure we don't CC the "to" address
                $cc = array_values(array_unique(array_diff($cc, [$maildetails['to']])));
                if (!empty($cc)) {
                    $maildetails['cc_data'] = $cc;
                }

                $data = ['complaintno' => $complaintDetails->id, 'name' => $maildetails['name'], 'comments' => $comments, 'url' => route('complaintoverview', $complaint)];
                $maildetails['data'] = $data;

                \App\Http\Classes\Clientemail::clientnotifications('complaintcomment', $maildetails);
            } elseif (Auth::user()->user_type == 'user' && $complaintDetails->createduser->user_type == 'customer') {

                //send to customer
                $maildetails['to'] = $complaintDetails->createduser->email;
                $maildetails['name'] = $complaintDetails->createduser->name;
                $cc = [];
                if (!empty($opertionSupervisorarray)) {
                    $cc[] = $opertionSupervisorarray['email'];
                }
                // Remove duplicates and ensure we don't CC the "to" address
                $cc = array_values(array_unique(array_diff($cc, [$maildetails['to']])));
                if (!empty($cc)) {
                    $maildetails['cc_data'] = $cc;
                }

                $data = ['complaintno' => $complaintDetails->id, 'name' => $maildetails['name'], 'comments' => $comments, 'url' => route('complaintoverview', $complaint)];
                $maildetails['data'] = $data;

                \App\Http\Classes\Clientemail::clientnotifications('complaintcomment', $maildetails);
            }
        }


        return redirect()->route('complaintoverview', $complaint)->with('success', 'Successfully added comment!');
    }
}
