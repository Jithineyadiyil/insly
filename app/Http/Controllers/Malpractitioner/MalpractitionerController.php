<?php

namespace App\Http\Controllers\Malpractitioner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App;
//use App\Mail\dpportalmail;
use Mail;
use App\customer;
use App\Http\Controllers\Controller;
use Session;

use File;


class MalpractitionerController extends Controller {

    /**
     * 
     * @param type $customerId
     * @return type
     */
    public function newRequest($customerId) {

        $selectedCustomer = DB::table('customers')->select('*')->where('id', $customerId)->first();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();

        $data = array('customerId' => $customerId, 'userDetails' => $users, 'lineofbusiness' => $lineofbusiness, 'selectedcustomer' => $selectedCustomer);
        return view('Malpractitioner/requestaddform', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $customerId
     * @return type
     */
    public function saveRequestData(Request $request, $customerId) {

        $name = $request->get('practitioner_name');
        $email = $request->get('practitioner_email');
        $idNumber = $request->get('practitioner_idnumber');
        $description = $request->get('request_description');
        $dateTime = date('Y-m-d H:i');
        $requestNo = substr("MPR-" . uniqid(date("Ymdhis")), 0, -13);
        //OPERATION MANAGER
        $users = DB::table('users')->select('id','name','email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('name')->first();
        $insertArray = array("customer_id" => $customerId,
            "request_number" => $requestNo,
            "created_by" => Auth::user()->id,
            "updated_by" => Auth::user()->id,
            "created_date" => $dateTime,
            "updated_date" => $dateTime,
            "description" => $description,
            "name" => $name,
            "email" => $email,
            "national_id" => $idNumber,
            "assign_to" => $users->id
        );
        $insertId = DB::table('crm_malpractitioner')->insertGetId($insertArray); // Query Builder approach
        if ($insertId > 0) {
            $fileArray = array();
            if ($request->hasFile('proposal_form')) {
                $file = $request->file('proposal_form');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'preposal_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "Preposal form"
                    );
                }
            }
            if ($request->hasFile('national_id')) {
                $file = $request->file('national_id');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'Id_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "National id"
                    );
                }
            }
            if ($request->hasFile('schs_certificate')) {
                $file = $request->file('schs_certificate');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'schs_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "SCHS certificate"
                    );
                }
            }
            if ($request->hasFile('individual_ratio')) {
                $file = $request->file('individual_ratio');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'lossratio_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "Individual ratio"
                    );
                }
            }

            if (count($fileArray) > 0) {
                DB::table('crm_malpract_document')->insert($fileArray);
            }

            //send mail to operation supervisor
            $requestDetails = DB::table('crm_malpractitioner as mpr')->join('customers as c', 'c.id', '=', 'mpr.customer_id')->where('mpr.id', $insertId)->select('mpr.*', 'c.name as customerName')->first();
            $url = route('requestoverview', ['requestId' => $insertId]);
            $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $users->name, 'customername' => $requestDetails->customerName);

            $templatename = 'emails.malpractiserequestcreatenotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "Mal practitioner Request no: " . $requestNo . " was created";
            $this->send_email($maidetails, $data, $templatename);
            
             return redirect()->route('requestoverview', $insertId)->with('success', 'Successfully added new request!!!');

          
        }
    }

    /**
     * 
     * @param type $file
     * @param type $customerId
     * @param type $insertId
     * @param type $filename
     * @return boolean
     */
    private function imageUpload($file, $customerId, $insertId, $filename) {

        $NewName = strtolower($filename);
        $destinationPath = 'uploads/' . $customerId . "/malpractisedoc/";
        $path_parts = pathinfo($file->getClientOriginalName());
        $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $NewName);
        $returnArray = [];
        $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
        if ($file->move($destinationPath, $newfilename)) {
            $returnArray['status'] = true;
            $returnArray['filename'] = $newfilename;
        } else {
            $returnArray['status'] = false;
        }

        return $returnArray;
    }

    /**
     * 
     * @param type $customerId
     * @return type
     */
    public function listPractitionerReq($customerId) {
        $allRequests = DB::table('crm_malpractitioner as mpr')
                        ->join('customers as c', function($join) use($customerId) {
                            $join->on('c.id', '=', 'mpr.customer_id');
                            $join->where('mpr.customer_id', $customerId);
                        })
                        ->join('users as u', 'u.id', '=', 'mpr.created_by')
                        ->select('mpr.*', DB::raw('DATE_FORMAT(mpr.created_date, "%d.%m.%Y") as createDate'), DB::raw('DATE_FORMAT(mpr.updated_date, "%d.%m.%Y") as updatedDate'), 'c.name as customerName', 'u.name as createdperson', DB::raw("(case mpr.status when 0 then 'Open' when 1 then 'Under process' when 2 then 'Quote uploaded' when 3 then 'Policy issued' when 4 then 'Rejected'  
                                 end) AS statusString"))
                        ->orderBy('mpr.updated_date', 'desc')->get();

        return view('Malpractitioner/requestlist', array('requestData' => $allRequests, 'customerId' => $customerId));
    }

    /**
     * 
     * @param type $requestId
     * @return type
     */
    public function overview($requestId) {
        //request details
        $requestData = DB::table('crm_malpractitioner as mpr')
                ->join('customers as c', function($join) use($requestId) {
                    $join->on('c.id', '=', 'mpr.customer_id');
                    $join->where('mpr.id', $requestId);
                })
                ->join('users as u', 'u.id', '=', 'mpr.created_by')
                ->join('users as du', 'du.id', '=', 'mpr.updated_by')
                ->leftJoin('users as au', 'au.id', '=', 'mpr.assign_to')
                ->select('mpr.*', DB::raw('DATE_FORMAT(mpr.created_date, "%d.%m.%Y") as createDate'), 'mpr.assign_to as assigned_to', DB::raw('DATE_FORMAT(mpr.updated_date, "%d.%m.%Y") as updatedDate'), 'c.name as customerName', 'u.name as createdperson', 'du.name as updatedPerson', 'au.name as assignPerson', DB::raw("(case mpr.status when 0 then 'Open' when 1 then 'Under process' when 2 then 'Quote uploaded'  when 3 then 'Policy issued' when 4 then 'Rejected'  
                                 end) AS statusString"))
                ->first();
        //document details
        $documentData = DB::table('crm_malpractitioner as mpr')
                        ->join('crm_malpract_document as mpd', 'mpd.crm_id', '=', 'mpr.id')
                        ->join('users as u', 'u.id', '=', 'mpd.uploaded_by')
                        ->select('mpd.*', DB::raw("(case mpd.file_type when 0 then 'Documents' when 1 then 'Quote'   
                                 end) AS fileType"), 'u.name as uploadedperson')->where('mpd.crm_id', $requestId)->get();

        //Quote details


        $quotes = DB::table('mpr_quotes as mpq')
                        ->join('insurer_details as ind', 'ind.id', '=', 'mpq.company_id')
                        ->leftJoin('policies as p', 'p.id', '=', 'mpq.policy_id')
                        ->select('mpq.*', 'ind.insurer_name', 'mpq.id as mainId', 'p.policy_number')
                        ->where('mpq.crm_id', '=', $requestId)->get();

        $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION%")->orderBy('name')->pluck('name', 'id')->toArray();
        //log details
        $logDetails = DB::table('crm_malpractitioner as mpr')
                        ->join('malpract_request_log as log', 'log.crm_id', '=', 'mpr.id')
                        ->join('users as u', 'u.id', '=', 'log.created_by')
                        ->select('log.*', 'u.name as updatedPerson')->where('log.crm_id', '=', $requestId)->get();

        $commentsDetails = DB::table('mpr_request_comments as c')
                        ->join('users as u', 'u.id', '=', 'c.created_by')
                        ->select('c.*', 'u.name as createdBy')
                        ->where('c.request_id', '=', $requestId)
                        ->orderBy('c.created_at', 'desc')->get();

        $users = DB::table('users')->distinct()->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION%")->orderBy('name')->pluck('name', 'id')->toArray();


        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $statusArray = array('0' => 'Open', '4' => 'Rejected');
        } else {
            $statusArray = array('0' => 'Open', '1' => 'Under process', '2' => 'Quote uploaded', '3' => 'Policy issued', '4' => 'Rejected');
        }



        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        $data = array('mprDetails' => $requestData, 'docCount' => count($documentData), 'quotes' => $quotes, 'commentDetails' => $commentsDetails, 'assignUsers' => $users, 'statusArray' => $statusArray, 'logData' => $logDetails, 'documentData' => $documentData, 'insuranceCompany' => $insuranceCompany);
        return view('Malpractitioner/requestoverview', $data);
    }

    /**
     * 
     * @param type $customerId
     * @param type $requestId
     * @return type
     */
    public function uploaddocumentform($customerId, $requestId) {
        $documentType[0] = 'Documents';
        $documentType[1] = 'Quote';
        $data = array('customerId' => $customerId, 'documentType' => $documentType, 'crmId' => $requestId);
        $returnHTML = view('Malpractitioner/addDocument', $data)->render();

        return response()->json(array('success' => true, 'html' => $returnHTML));
    }

    /**
     * 
     * @param Request $request
     * @param type $customerId
     * @param type $requestId
     * @return type
     */
    public function malpracttionerCrmDocumentSave(Request $request, $customerId, $requestId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid', 0);
        $comment = $request->get('document_comment');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        $destinationPath = 'uploads/' . $customerId . "/malpractisedoc/";
        if ($type == 1) {
            $destinationPath = 'uploads/' . $customerId . "/malpractisedoc/Quotes/";
        }

        foreach ($files as $uploadedfile) {

            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '_', $path_parts['filename']);
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray[] = array("crm_id" => $requestId,
                "filename" => $newfilename,
                "file_type" => $type,
                "uploaded_by" => Auth::user()->id,
                "uploaded_date" => $datetime,
                "comment" => $comment
            );
        }
   
        if (count($insertArray) > 0) {

            DB::table('crm_malpract_document')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("crm_id" => $requestId,
                "kind" => "Following documents are uploaded: " . implode(',', $filename),
                "created_by" => Auth::user()->id,
                "date" => $datetime);

            DB::table('malpract_request_log')->insert($logarray);

            if ($type == 1) {
                //update crm status
                DB::table('crm_malpractitioner')->where('id', $requestId)->update(array('updated_date' => $datetime, 'updated_by' => Auth::user()->id, 'status' => 2));


                //INSERT QUOTE DETAILS UNDER QUOTE TABLE
                // Log insertion
                $logarray = array("crm_id" => $requestId,
                    "kind" => "Status changed to Quote uploaded",
                    "created_by" => Auth::user()->id,
                    "date" => $datetime);

                DB::table('malpract_request_log')->insert($logarray);
            }
        }
        return back()->with(['success' => 'Successfully upload documents!', 'overviewtabselected' => 'document']);
    }

    /**
     * To delete document data 
     * @param Request $request
     * @param integer $customerId
     * @return json
     */
    public function malpractitionerCrmDocumentDelete(Request $request, $customerId, $crmId) {
        $whereArray[] = ['id', '=', $request->get('docId')];
        $whereArray[] = ['crm_id', '=', $crmId];
        $documentDetails = DB::table('crm_malpract_document')->where($whereArray)->pluck('filename')->toArray();
        DB::table('crm_malpract_document')->where($whereArray)->delete();
        $destinationPath = 'uploads/' . $customerId . "/malpractisedoc/" . $documentDetails[0];
        unlink($destinationPath);

        //insert log entry
        DB::table('crm_malpractitioner')->where('id', $crmId)->update(array('updated_date' => date('Y-m-d H:i'), 'updated_by' => Auth::user()->id));
        $logarray = array("crm_id" => $crmId,
            "kind" => "Document '" . $documentDetails[0] . "' was deleted",
            "created_by" => Auth::user()->id,
            "date" => date('Y-m-d H:i'));

        DB::table('malpract_request_log')->insert($logarray);
        Session::flash('success', 'Successfully deleted document');
        return response()->json(array('success' => true));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function saveComments(Request $request) {

        $crmId = $request->get('crm_request_id');
        $comments = $request->get('crm_comment');
        $commentArray['request_id'] = $crmId;
        $commentArray['comments'] = $comments;
        $commentArray['created_at'] = date('Y-m-d H:i');
        $commentArray['created_by'] = Auth::user()->id;
        $commentId = DB::table('mpr_request_comments')->insertGetId($commentArray);
        if ($commentId > 0) {


            //update request time

            DB::table('crm_malpractitioner')->where('id', $crmId)->update(array('updated_date' => date('Y-m-d H:i'), 'updated_by' => Auth::user()->id));
        }


        return redirect()->route('requestoverview', $crmId)->with('success', 'Successfully added comment!');
    }

    /**
     * To create quotes
     * @param Request $request
     * @param integer $customerId
     * @param integer $crmId
     * @return type
     */
    public function uploadmalpractitionerQuote(Request $request, $customerId, $crmId) {
        $files = $request->file('quote_file');

        $insertArray = [];
        $comment = $request->get('quote_comment');
        $companyId = $request->get('companyId');

        $datetime = date('Y-m-d H:i');
        File::isDirectory('uploads/' . $customerId . "/malpractisedoc/Quotes/") or File::makeDirectory('uploads/' . $customerId . "/malpractisedoc/Quotes/", 0777, true, true);
        $filename = [];

        foreach ($files as $uploadedfile) {
            $destinationPath = 'uploads/' . $customerId . "/malpractisedoc/Quotes/";
            $path_parts = pathinfo($uploadedfile->getClientOriginalName());
            $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
            // $newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $newfilename = $name_file . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
            $filename[] = $newfilename;
            $uploadedfile->move($destinationPath, $newfilename);
            $insertArray = array("customer_id" => $customerId,
                "file_name" => $newfilename,
                "crm_id" => $crmId,
                "additional_desc" => $comment,
                "upload_by" => Auth::user()->id,
                "updated_at" => $datetime,
                "created_at" => $datetime,
                "company_id" => $companyId
            );

            DB::table('mpr_quotes')->insertGetId($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("crm_id" => $crmId,
                "kind" => "Quote is uploaded : " . implode(',', $filename),
                "created_by" => Auth::user()->id,
                "date" => $datetime);
            DB::table('malpract_request_log')->insert($logarray);
        }
        DB::table('crm_malpractitioner')->where('id', $crmId)->update(array('updated_date' => $datetime, 'updated_by' => Auth::user()->id, 'status' => 2));

        //Quote upload mail send to customer
        $users = DB::table('users')->select('id')->where('status', '1')->where('roles', 'like', "%CUSTOMER_MANAGER%")->where('customer_id', $customerId)->orderBy('name')->first();
        if ($users) {
            $requestDetails = DB::table('crm_malpractitioner as mpr')->join('customers as c', 'c.id', '=', 'mpr.customer_id')->where('mpr.id', $crmId)->select('mpr.*', 'c.name as customerName')->first();
            $url = route('requestoverview', ['requestId' => $crmId]);
            $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestDetails->request_number, 'username' => $users->name, 'customername' => $requestDetails->customerName);

            $templatename = 'emails.malpractisequoteuploadnotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "Quote uploaded for Malpractitioner Request no: " . $requestDetails->request_number;
            $this->send_email($maidetails, $data, $templatename);
        }



        return back()->with(['success' => 'successfully uploaded quote', 'overviewtabselected' => 'brokingslip']);
    }

    /**
     * 
     * @param Request $request
     * @param type $customerId
     * @param type $crmId
     * @return type
     */
    public function updateStatus(Request $request, $customerId, $crmId) {

        $status = $request->get('crm_status');
        $editTime = date('Y-m-d H:i');
        $updateArray = array('status' => $request->get('crm_status'), 'updated_date' => $editTime);
        if ($status == 4) {
            $updateArray["reject_reason"] = $request->get('crm_comment');
        }

        DB::table('crm_malpractitioner')->where('id', $crmId)->update($updateArray);

        if($status == 4) {
            $requestDetails = DB::table('crm_malpractitioner as mpr')->join('customers as c', 'c.id', '=', 'mpr.customer_id')->where('mpr.id', $crmId)->select('mpr.*', 'c.name as customerName')->first();
            $users = DB::table('users')->select('id','name','email')->where('id', $requestDetails->assign_to)->first();
            $url = route('requestoverview', ['requestId' => $crmId]);
            $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestDetails->request_number, 'username' => $users->name, 'customername' => $requestDetails->customerName);

            $templatename = 'emails.malpractisequoterejectnotification';
            $maidetails['to'] = $users->email;
            $maidetails['name'] = $users->name;
            $maidetails['subject'] = "Quote has been rejected: " . $requestDetails->request_number;
            $this->send_email($maidetails, $data, $templatename);
        }

        $statusArray = array('0' => 'Open', '1' => 'Under process', '2' => 'Quote uploaded', '3' => 'Policy issued', '4' => 'Rejected');
        $logarray = array("crm_id" => $crmId,
            "kind" => "Status changed to " . $statusArray[$status],
            "created_by" => Auth::user()->id,
            "date" => $editTime);
        DB::table('malpract_request_log')->insert($logarray);





        return back()->with(['success' => 'Successfully updated request status!!', 'overviewtabselected' => 'document']);
    }

    /**
     * To assign selected endorsement request to particular user
     * @param Request $request
     * @param type $requestId
     */
    public function assignMalRequest(Request $request, $crmId) {

        $editTime = date('Y-m-d H:i');
        $requestDetails = DB::table('crm_malpractitioner as mpr')->join('customers as c', 'c.id', '=', 'mpr.customer_id')->where('mpr.id', $crmId)->select('mpr.*', 'c.name as customerName')->first();
        $updateArray = array('assign_to' => $request->get('technical_team'), 'updated_date' => $editTime);
        DB::table('crm_malpractitioner')->where('id', $crmId)->update($updateArray);

        $requestNo = $requestDetails->request_number;

        //log entry
        $logArray = array();
        $newAssignObj = App\User::find($request->get('technical_team'));
        $logArray[] = array('crm_id' => $crmId, 'Kind' => 'Request assigned to ' . $newAssignObj->name, 'created_by' => Auth::user()->id, 'date' => $editTime);
        if (count($logArray) > 0) {
            DB::table('malpract_request_log')->insert($logArray);
        }
        //MAIL send to assigned user
        $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('id', $request->get('technical_team'))->first();

        $url = route('requestoverview', ['requestId' => $crmId]);
        $data = array('name' => $users->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $users->name, 'customername' => $requestDetails->customerName);

        $templatename = 'emails.malpractiserequestassignnotification';
        $maidetails['to'] = $users->email;
        $maidetails['name'] = $users->name;
        $maidetails['subject'] = "Mal practitioner Request no: " . $requestNo . " was assigned";
        $this->send_email($maidetails, $data, $templatename);


        return back()->with(['success' => 'Successfully assigned malpractitioner request !!!!']);
    }

    /**
     * To send email
     * @param string $to
     * @param string $data
     */
    private function send_email($maidetails, $data, $template = null) {
        //New quote request is raised
        if ($maidetails['to'] == 'operationperson@dbroker.com.sa') {
            $maidetails['to'] = env('OPERATION');
        } else if ($maidetails['to'] == 'technicalperson@dbroker.com.sa') {
            $maidetails['to'] = env('TECHNICAL');
        } else if ($maidetails['to'] == 'salesperson@dbroker.com.sa') {
            $maidetails['to'] = env('SALES');
        }
        Mail::send($template, $data, function($message) use($maidetails) {
            $message->to($maidetails['to'], $maidetails['name'])->subject
                    ($maidetails['subject']);
            if (array_key_exists("cc_data", $maidetails) && $maidetails['cc_data'] != '') {
               foreach($maidetails['cc_data'] as $bccdata) {
                 $message->cc($bccdata);  
            }
            }
            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });
    }

    /**
     * 
     * @param type $mprId
     * @return type
     */
    public function editMprRequestform($mprId) {

        $requestDetails = DB::table('crm_malpractitioner as mpr')->join('customers as c', 'c.id', '=', 'mpr.customer_id')->where('mpr.id', $mprId)->select('mpr.*', 'c.name as customerName')->first();
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $users = DB::table('users')->distinct()->where('status', '1')->orderBy('name')->pluck('name', 'id')->toArray();
        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();

        $data = array('customerId' => $requestDetails->customer_id, 'userDetails' => $users, 'lineofbusiness' => $lineofbusiness, 'requestDetails' => $requestDetails, 'selectedcustomer' => $requestDetails->customer_id, 'customerDetails' => $customerDetails);

        return view('Malpractitioner/requesteditform', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $mprId
     * @return type
     */
    public function editMprRequest(Request $request, $mprId) {

        $name = $request->get('practitioner_name');
        $email = $request->get('practitioner_email');
        $idNumber = $request->get('practitioner_idnumber');
        $description = $request->get('request_description');
        $datetime = date('Y-m-d H:i');

        $updateArray = array(
            "updated_by" => Auth::user()->id,
            "updated_date" => $datetime,
            "description" => $description,
            "name" => $name,
            "email" => $email,
            "national_id" => $idNumber
        );
        if (Auth::user()->customer_id == '') {
            $updateArray['customer_id'] = $request->get('customer_select');
        }

        DB::table('crm_malpractitioner')->where('id', $mprId)->update($updateArray);

        //insert log entry
        $logarray = array("crm_id" => $mprId,
            "kind" => "Request details was editted",
            "created_by" => Auth::user()->id,
            "date" => $datetime);

        DB::table('malpract_request_log')->insert($logarray);


        return redirect()->route('requestoverview', $mprId)->with('success', 'Successfully edited request data!');
    }

    /**
     * 
     * @param type $customerId
     * @return type
     */
    public function listAssignedPractitionerReq() {
        $requests = DB::table('crm_malpractitioner as mpr')
                ->join('customers as c', 'c.id', '=', 'mpr.customer_id')
                ->join('users as u', 'u.id', '=', 'mpr.created_by')
                ->select('mpr.*', DB::raw('DATE_FORMAT(mpr.created_date, "%d.%m.%Y") as createDate'), DB::raw('DATE_FORMAT(mpr.updated_date, "%d.%m.%Y") as updatedDate'), 'c.name as customerName', 'u.name as createdperson', DB::raw("(case mpr.status when 0 then 'Open' when 1 then 'Under process' when 2 then 'Quote uploaded' when 3 then 'Policy issued' when 4 then 'Rejected'  
                                 end) AS statusString"))
                ->orderBy('mpr.updated_date', 'desc');
        if (in_array('ROLE_OPERATION', Auth::user()->roles) && !in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) && !in_array('ROLE_OPERATION_LEAD', Auth::user()->roles)) {
            $requests->where('mpr.assign_to', Auth::user()->id);
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles)) {
            
        } else {
            $requests->where('mpr.assign_to', Auth::user()->id);
        }
        $allRequests = $requests->get();

        return view('Malpractitioner/mprrequestlist', array('requestData' => $allRequests));
    }

    /**
     * 
     * @return type
     */
    public function createrequestform() {

        $lineofbusiness = DB::table('line_of_business')->distinct()->where('status', '1')->orderBy('title')->pluck('title', 'id')->toArray();
        $customerDetails = DB::table('customers')->distinct()->orderBy('id')->pluck('name', 'id')->toArray();
        $data = array('lineofbusiness' => $lineofbusiness, 'customerDetails' => $customerDetails);
        return view('Malpractitioner/malpraciserequestaddform', $data);
    }

    /**
     * 
     * @param Request $request
     * @param type $customerId
     * @return type
     */
    public function saveMprRequestData(Request $request) {

        $name = $request->get('practitioner_name');
        $email = $request->get('practitioner_email');
        $idNumber = $request->get('practitioner_idnumber');
        $description = $request->get('request_description');
        $customerId = $request->get('customer_select');
        $dateTime = date('Y-m-d H:i');
        $requestNo = substr("MPR-" . uniqid(date("Ymdhis")), 0, -13);
        //OPERATION MANAGER
        $users = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('name')->first();
        $insertArray = array("customer_id" => $customerId,
            "request_number" => $requestNo,
            "created_by" => Auth::user()->id,
            "updated_by" => Auth::user()->id,
            "created_date" => $dateTime,
            "updated_date" => $dateTime,
            "description" => $description,
            "name" => $name,
            "email" => $email,
            "national_id" => $idNumber,
            "assign_to" => Auth::user()->id
        );
        $insertId = DB::table('crm_malpractitioner')->insertGetId($insertArray); // Query Builder approach
        if ($insertId > 0) {
            $fileArray = array();
            if ($request->hasFile('proposal_form')) {
                $file = $request->file('proposal_form');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'preposal_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "Preposal form"
                    );
                }
            }
            if ($request->hasFile('national_id')) {
                $file = $request->file('national_id');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'Id_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "National id"
                    );
                }
            }
            if ($request->hasFile('schs_certificate')) {
                $file = $request->file('schs_certificate');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'schs_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "SCHS certificate"
                    );
                }
            }
            if ($request->hasFile('individual_ratio')) {
                $file = $request->file('individual_ratio');
                $responseStatus = $this->imageUpload($file, $customerId, $insertId, 'lossratio_' . $idNumber);
                if ($responseStatus['status']) {
                    $fileArray[] = array("crm_id" => $insertId,
                        "filename" => $responseStatus['filename'],
                        "file_type" => 0,
                        "uploaded_by" => Auth::user()->id,
                        "uploaded_date" => $dateTime,
                        "comment" => "Individual ratio"
                    );
                }
            }

            if (count($fileArray) > 0) {
                DB::table('crm_malpract_document')->insert($fileArray);
            }
             return redirect()->route('requestoverview', $insertId)->with('success', 'Successfully added new mal practitioner request!!!');
            
        }
    }

    /**
     * 
     * @param type $mprId
     * @param type $customerId
     * @return type
     */
    public function removeMprRequestData($mprId, $customerId) {
        $requestDetails = DB::table('crm_malpractitioner')->where('id', $mprId)->pluck('request_number')->toArray();

        DB::table('crm_malpractitioner')->where('id', $mprId)->delete();

        //insert log entry
        $logarray = array("customer_id" => $customerId,
            "title" => "Malpractitioner add request  no: '" . $requestDetails[0] . "' was deleted",
            "old_value" => '',
            "edited_by" => Auth::user()->id,
            "updated_at" => date('Y-m-d H:i'));
        DB::table('customer_log')->insert($logarray);

        Session::flash('success', 'Successfully deleted malpractitioner add request');
        return response()->json(array('status' => true));
    }

}
