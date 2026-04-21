<?php

namespace App\Http\Controllers\Comments;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\crmendorsementcomments;
use App\crmrequestcomments;
use App\customer;

class CommentController extends Controller {

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function saveComments(Request $request) {

        $crmId = $request->get('crm_request_id');
        $comments = $request->get('crm_comment');
        $commentArray['request_id'] = $crmId;
        $commentArray['comments'] = $comments;
        $commentArray['created_at'] = date('Y-m-d H:i');
        $commentArray['created_by'] = Auth::user()->id;
        $commentId = DB::table('crm_request_comments')->insertGetId($commentArray);
        if ($commentId > 0) {


            $requestDetails = DB::table('crm_main_table as r')
                    ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                    ->leftJoin('users as u', 'r.user_id', '=', 'u.id')
                    ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                    ->where('r.id', $crmId)
                    ->select('r.*', 'du.email as assignUseremail', 'u.email', 'du.name as assignedName', "u.name as userName", "r.id as mainId", "c.name as customer")
                    ->first();
            $templatename = 'emails.commentaddnotification';
            $maildetails['subject'] = "Request " . $requestDetails->crm_request_id . " of the customer " . $requestDetails->customer . " has been updated with a new comment";
            $data['requestId'] = $requestDetails->crm_request_id;
            $maildetails['cc_data'][] = env('SALES');
            $data['customer'] = $requestDetails->customer;
            //Assigned by entry
            if ($requestDetails->assigned_by != '' && $requestDetails->assigned_by != null) {
                $assigneduseremail = DB::table('users')->select('email')->where('id', $requestDetails->assigned_by)->first();
                if ($assigneduseremail->email != null) {
                    array_push($maildetails['cc_data'], $assigneduseremail->email);
                }
            }

            $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
            $operationUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('id', 'desc')->first();
            $salesLead = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
            $qualityOfficer = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_QUALITYOLD_OFFICER%")->orderBy('id', 'desc')->first();

            $userObj = App\User::where('id', $requestDetails->user_id)->first();
            if ($userObj && count(get_object_vars($userObj)) > 0) {
                if ($userObj->office_flag == 2) {
                    $jeddahManager = $this->jeddahManager();
                    if (count($jeddahManager) > 0) {
                        array_push($maildetails['cc_data'], $jeddahManager['email']);
                    }
                }
            }


            if (Auth::user()->id !== $requestDetails->user_id && Auth::user()->id !== $requestDetails->assigned_to) {

                $maildetails['to'] = $requestDetails->assignUseremail;
                $maildetails['name'] = $requestDetails->assignedName;
                $maildetails['cc_data'][] = $technicalManager->email;
                if ($salesLead && count(get_object_vars($salesLead)) > 0) {
                    $maildetails['cc_data'][] = $salesLead->email;
                }
                if ($qualityOfficer && count(get_object_vars($qualityOfficer)) > 0 && $requestDetails->type == 3) {
                    $maildetails['cc_data'][] = $qualityOfficer->email;
                }
                //$maildetails['cc_data'][] =  $operationUser->email;
                $data['name'] = $requestDetails->assignedName;
                $data['url'] = route('crmrequestOverview', ['requestId' => $requestDetails->id]);
                $this->send_email($maildetails, $data, $templatename);
            } else if (Auth::user()->id == $requestDetails->assigned_to) {
                //send mail to assigned user 
                $maildetails['to'] = $requestDetails->email;
                $maildetails['name'] = $requestDetails->userName;
                $maildetails['cc_data'][] = $technicalManager->email;
                if ($salesLead && count(get_object_vars($salesLead)) > 0) {
                    $maildetails['cc_data'][] = $salesLead->email;
                }
                if ($qualityOfficer && count(get_object_vars($qualityOfficer)) > 0 && $requestDetails->type == 3) {
                    $maildetails['cc_data'][] = $qualityOfficer->email;
                }
                $data['name'] = $requestDetails->userName;
                $data['url'] = route('crmrequestOverview', ['requestId' => $requestDetails->id]);

                $this->send_email($maildetails, $data, $templatename);
            } else if (Auth::user()->id == $requestDetails->user_id) {
                //send mail to created user 
                $maildetails['to'] = $requestDetails->assignUseremail;
                $maildetails['name'] = $requestDetails->assignedName;
                $maildetails['cc_data'][] = $technicalManager->email;
                if ($salesLead && count(get_object_vars($salesLead)) > 0) {
                    $maildetails['cc_data'][] = $salesLead->email;
                }
                if ($qualityOfficer && count(get_object_vars($qualityOfficer)) > 0 && $requestDetails->type == 3) {
                    $maildetails['cc_data'][] = $qualityOfficer->email;
                }
                $data['name'] = $requestDetails->assignedName;
                $data['url'] = route('crmrequestOverview', ['requestId' => $requestDetails->id]);

                $this->send_email($maildetails, $data, $templatename);
            }




            //update request time
            $updatesArray = array(
                'updated_date' => date('Y-m-d H:i')
            );
            DB::table('crm_main_table')->where('id', $crmId)
                    ->update($updatesArray);
        }


        return redirect()->route('crmrequestOverview', $crmId)->with('success', 'Successfully added comment!');
    }

    /**
     * 
     * @param Request $request
     * @param type $policyId
     * @return type
     */
    public function saveEndorsementComments(Request $request, $policyId) {

        $currenttime = date('Y-m-d H:i');
        $requestId = $request->get('endorsement_request_id');
        $comments = $request->get('crm_comment');
        $sendTo = $request->get('email_send_to');
        $commentArray['request_id'] = $requestId;
        $commentArray['comments'] = $comments;
        $commentArray['created_at'] = $currenttime;
        $commentArray['created_by'] = Auth::user()->id;
        if ($sendTo == 'processor' || $request->get('send_by') == 'processor') {
            $commentArray['send_to'] = 2;
        }

//        if($sendTo == 'processor') {
//           $commentArray['send_to'] = 2; 
//        } elseif($sendTo == 'customer') {
//           $commentArray['send_to'] = 1;  
//        } else {
//          $commentArray['send_to'] = 0;  
//        }

        DB::table('crm_endorsement_comments')->insert($commentArray);
        //update last updated time of endorsement request
        DB::table('crm_endorsement')->where('id', $requestId)->update(array('updated_at' => $currenttime));
        //log update
        //endorsement request details
        $requestData = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', function ($join) use ($requestId) {
                            $join->on('ecr.policy_id', '=', 'p.id');
                            $join->where('ecr.id', $requestId);
                        })
                        ->join('customers as c', 'p.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->leftJoin('users as su', 'su.id', '=', 'ecr.assign_to')
                        ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                        ->select('u.*', 'ecr.request_id', 'su.name as assignUsername', 'su.email as assignUseremail', 'ecr.created_by', "c.name as customer", 'ecr.processed_by', 'ecr.assign_to', 'pu.name as processorname', 'pu.email as processoremail','ecr.status as requeststaus')
                        ->where('ecr.id', '=', $requestId)->first();
        $templatename = 'emails.commentaddnotification';
        $maildetails['subject'] = "Request " . $requestData->request_id . " of the customer " . $requestData->customer . " has been updated with a new comment ";
        $data['requestId'] = $requestData->request_id;
        $data['customer'] = $requestData->customer;
        $operationUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_HEAD%")->orderBy('id', 'desc')->first();
        $operationSupervisor = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_SUPERVISER%")->where('department', 'like', "%operation%")->orderBy('id', 'desc')->first();

        /*         * ********************************************************* Send email to assignee *********************************************************************************** */
        if ($sendTo == 'assignee') {
            Log::info("Send to: assignee");
            $maildetails['to'] = !empty($requestData->assignUseremail) ? $requestData->assignUseremail : $operationUser->email;
            $maildetails['name'] = !empty($requestData->assignUsername) ? $requestData->assignUsername : $operationUser->name;

            $data['name'] = !empty($requestData->assignUsername) ? $requestData->assignUsername : $operationUser->name;
            $data['url'] = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);

            $maildetails['cc_data'] = [];
            if ($operationSupervisor && count(get_object_vars($operationSupervisor)) > 0) {
                $maildetails['cc_data'][] = $operationSupervisor->email;
            }
            if (!empty($requestData->processoremail)) {
                $maildetails['cc_data'][] = $requestData->processoremail;
            }
            $this->send_email($maildetails, $data, $templatename);
        } else if ($sendTo == 'customer' && $requestData->user_type == 'customer') { /*         * ********************************************************* Only send the email if the request was created by the customer *********************************************************************************** */
            Log::info("Send to: customer");
            $maildetails['to'] = !empty($requestData->email) ? $requestData->email : $requestData->assignUseremail;
            $maildetails['name'] = !empty($requestData->name) ? $requestData->name : $operationUser->name;

            $data['name'] = !empty($requestData->name) ? $requestData->name : $operationUser->name;
            $data['url'] = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);
            $data['comments'] = $comments;
            $maildetails['cc_data'] = [];
//            if ($operationSupervisor && count(get_object_vars($operationSupervisor)) > 0) {
//                $maildetails['cc_data'] = [$operationSupervisor->email];
//            }
            if (!empty($requestData->processoremail)) {
                $maildetails['cc_data'] = [$requestData->processoremail];
            }

            $maildetails['subject'] = "Update on Your Request " . $requestData->request_id;
            $maildetails['data'] = $data;
            App\Http\Classes\Clientemail::clientnotifications('commentadd', $maildetails);
            //$this->send_email($maildetails, $data, $templatename);
        } else if ($sendTo == 'processor') { /*         * ********************************************************* Send email to processor *********************************************************************************** */
            Log::info("Send to: Processor");
            $maildetails['to'] = !empty($requestData->processoremail) ? $requestData->processoremail : $operationUser->email;
            $maildetails['name'] = !empty($requestData->processorname) ? $requestData->processorname : $operationUser->name;

            $data['name'] = !empty($requestData->processorname) ? $requestData->processorname : $operationUser->name;
            $data['url'] = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);

            if ($operationSupervisor && count(get_object_vars($operationSupervisor)) > 0) {
                $maildetails['cc_data'] = [$operationSupervisor->email];
            }
            $this->send_email($maildetails, $data, $templatename);
        } else {
            Log::info("Send to: assinee or head");
            $maildetails['to'] = !empty($requestData->assignUseremail) ? $requestData->assignUseremail : $operationUser->email;
            $maildetails['name'] = !empty($requestData->assignUsername) ? $requestData->assignUsername : $operationUser->name;

            $data['name'] = !empty($requestData->assignUsername) ? $requestData->assignUsername : $operationUser->name;
            $data['url'] = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);

            if ($operationSupervisor && count(get_object_vars($operationSupervisor)) > 0) {
                $maildetails['cc_data'] = [$operationSupervisor->email];
            }
            $this->send_email($maildetails, $data, $templatename);
        }


        //insert log entry
        $logarray = array("crm_id" => $requestId,
            "kind" => "New comment was added: ",
            "old_value" => '',
            "updated_by" => Auth::user()->id,
            "updated_at" => $currenttime);

        DB::table('endorsement_crm_log')->insert($logarray);

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            
            if($requestData->requeststaus == 5) {
              //change the status of the request
                $this->changestatustounderprocess($requestId);
            }
            
            return redirect()->route('overviewcustomerendorsementrequest', ['policyId' => $policyId, 'requestId' => $requestId])->with('success', 'Successfully added comment!');
        } else {
            return redirect()->route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId])->with('success', 'Successfully added comment!');
        }
    }

    /**
     * Mail sending function
     * @param type $maildetails
     * @param type $data
     * @param type $template
     */
    private function send_email($maildetails, $data, $template = null) {
        //New quote request is raised

        $maildetails['template'] = $template;
        $maildetails['data'] = $data;

        $job = (new SendEmailJob($maildetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }

    /**
     * Endordement request comment delete functionality
     * @param type $id
     * @return type
     */
    public function delete($id) {
        $comment = crmendorsementcomments::with('creater')->find($id);

        if (!$comment || !in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || $comment->creater->user_type != 'user' ||  strtolower(optional($comment->creater)->department) != 'operation') {
            return redirect()->back()->with('error', "Don't allow to delete comment");
        }

        if ($comment) {
            $logarray = array("crm_id" => $comment->request_id,
                "kind" => "Comment was deleted: ",
                "old_value" => $comment->comments,
                "updated_by" => Auth::user()->id,
                "updated_at" => date('Y-m-d H:i:s'));
            $comment->delete();
            //insert log entry


            DB::table('endorsement_crm_log')->insert($logarray);
        }

        return redirect()->back()->with('success', 'Comment deleted successfully');
    }
/**
 * Crm request comment delete
 * @param type $id
 * @return type
 */
    public function crmcommentdelete($id) {
        $comment = crmrequestcomments::with('creator')->find($id);

        if (!$comment || !in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || $comment->creator->user_type != 'user' || strtolower(optional($comment->creator)->department) != 'technical') {
            return redirect()->back()->with('error', "Don't allow to delete comment");
        }

        if ($comment) {
            $logarray = array("crm_id" => $comment->request_id,
                "title" => 'Comment was deleted:',
                "edited_by" => Auth::user()->id,
                "edited_at" => date('Y-m-d H:i:s'),
                "old_value" => '`' . $comment->comments . "`");

            $comment->delete();
            //insert log entry
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }

        return redirect()->back()->with('success', 'Comment deleted successfully');
    }
    /**
     * 
     * @param type $requestId
     */
    private function changestatustounderprocess($requestId) {
        $crmrequestObj = App\EndorsementCrm::find($requestId);  
        $crmrequestObj->changestatus(2);
        
        //log entry
         $logArray = array('crm_id' => $requestId, 'kind' => 'Endorsement request status was changed to Under process' , 'old_value' => 'Pending with client', 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
         DB::table('endorsement_crm_log')->insert($logArray);
    }
}
