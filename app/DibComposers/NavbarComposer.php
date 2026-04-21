<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of NavbarComposer
 *
 * @author j.mani
 */

namespace App\DibComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Auth;

class NavbarComposer {

    public $movieList = [];

    /**
     * Create a movie composer.
     *
     * @return void
     */
    public function __construct() {
        $this->movieList = [
            'Shawshank redemption',
            'Forrest Gump',
            'The Matrix',
            'Pirates of the Carribean',
            'Back to the future',
        ];
    }

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view) {

        $generalValues = $this->generalValues();
        $notificationDetails = $this->notificationDetails();
        $requestCountDetails = $this->requestCountDetails();
        $operationCountDetails = $this->operationCountDetails();
        $claimCountDetails = $this->claimCountDetails();

        $policyCountDetails = $this->policyCountDetails();
        $endorsementCountDetails = $this->endorsementCountDetails();
        $eventDetails = $this->eventDetails();

        $details = array('sidemenustatus' => $generalValues['statusDetails'], 'countDetails' => $generalValues['statusCount'], 'notificationDetails' => $notificationDetails, 'requestcountDetails' => $requestCountDetails, 'operationCountDetails' => $operationCountDetails, 'policyCountDetails' => $policyCountDetails, 'endorsementCountDetails' => $endorsementCountDetails, 'eventDetails' => $eventDetails, 'claimCountDetails' => $claimCountDetails);

        $view->with('navbarValues', $details);
    }

    public function generalValues() {
        $generalValues = array();

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
            $statusArray = [2, 3, 4, 5, 6, 7, 11, 12, 13];
            $satatus = array("2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Request policy", "7" => 'Policy uploaded', "11" => 'Pending with sales', "12" => 'pending with client', "13" => 'under issuance');
        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles)) {
            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            $satatus = array("0" => "New", "2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Request policy", "7" => "Policy uploaded", "9" => "Completed", "10" => "Lost");
        } else {
            $statusArray = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            $satatus = array("0" => "New", "1" => "Under process", "2" => "Technical Review", "3" => "Document Approved", "4" => "Quote uploaded", "5" => "Revise quotation", "6" => "Request policy", "7" => "Policy uploaded", "8" => "Reject", "9" => "Completed");
        }

        $generalValues['quotecount'] = DB::table('quote')->count();
        $generalValues['policycount'] = DB::table('policies')->where('policy_number', "!=", null)->count();
        $generalValues['customercount'] = DB::table('customers')->count();
        $generalValues['premium'] = DB::table('policies')->select(DB::raw("sum(total_premium) as premium"))->where('policy_number', "!=", null)->get();
        $generalValues['statusDetails'] = $satatus;
        $generalValues['statusKey'] = $statusArray;
        $quoteRequest = DB::table('crm_main_table as r')
                ->leftJoin('crm_request_saleperson as rsp', 'rsp.crm_id', '=', 'r.id')
                ->select(DB::raw("count(r.id) as count"), 'r.status');
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
            
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {

            $quoteRequest->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or   rsp.salesperson_id =  " . Auth::user()->id . ")");
        } else {
            
        }
        $generalValues['statusCount'] = $quoteRequest->groupBy('status')->get();

        $monthlypolicyamount = DB::table('policies')->select(DB::raw("sum(gross_amount) as premium"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->where('policy_number', "!=", null)->groupby('year', 'month')->get();
        $customerreport = DB::table('customers')->select(DB::raw("count(id) as customercount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->groupby('year', 'month')->get();
        $policycountReport = DB::table('policies')->select(DB::raw("count(id) as policycount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->where('policy_number', "!=", null)->groupby('year', 'month')->get();
        $quotecountReport = DB::table('quote')->select(DB::raw("count(id) as quotecount"), DB::raw("MONTHNAME(created_at) as monthname"), DB::raw('YEAR(created_at) year, MONTH(created_at) month'))->groupby('year', 'month')->get();
        $generalValues['monthlypolicyamount'] = $monthlypolicyamount->pluck('premium', 'monthname')->toArray();
        $generalValues['customercountreport'] = $customerreport->pluck('monthname', 'customercount')->toArray();
        $generalValues['policycountreport'] = $policycountReport->pluck('monthname', 'policycount')->toArray();
        $generalValues['quotecountreport'] = $quotecountReport->pluck('monthname', 'quotecount')->toArray();

        return $generalValues;
    }

    public function notificationDetails() {
        $notificationArray = [];
        if (Auth::user()) {
            $userRoles = Auth::user()->roles;
            $mainRole = $userRoles[0];

            if (strpos($mainRole, 'TECHNICAL') !== false) {
                $notificationArray = DB::table('notification_details')->select('*')->where('department', 'LIKE', '%TECHNICAL%')->where('created_date', '>', DB::raw('(CURDATE() - INTERVAL 3 DAY)'))->get();
            } else if (strpos($mainRole, 'SALES') !== false) {
                $notificationArray = DB::table('notification_details')->select('*')->where('department', 'LIKE', '%SALES%')->where('created_date', '>', DB::raw('(CURDATE() - INTERVAL 3 DAY)'))->get();
            } else if (strpos($mainRole, 'OPERATION') !== false) {
                $notificationArray = DB::table('notification_details')->select('*')->where('department', 'LIKE', '%OPERATION%')->where('created_date', '>', DB::raw('(CURDATE() - INTERVAL 3 DAY)'))->get();
            } else if (strpos($mainRole, 'FINANCE') !== false) {
                $notificationArray = DB::table('notification_details')->select('*')->where('department', 'LIKE', '%FINANCE%')->where('created_date', '>', DB::raw('(CURDATE() - INTERVAL 3 DAY)'))->get();
            }
        }

        return $notificationArray;
    }

    /**
     * 
     * @return type
     */
    private function requestCountDetails() {

        $countDetails = $this->calculatestatuscount();

        return $countDetails;
    }

    /**
     * 
     * @return type
     */
    private function operationCountDetails() {
        $countDetails = array();
        $pendingcount = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->whereIn('ecr.status', [1, 2, 4, 5, 14])
                ->where('ecr.delete_status','=',0);
        $completedcount = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->whereIn('ecr.status', [3, 7, 8, 10, 11, 12, 13])
                ->where('ecr.delete_status','=',0);

        $waitingfinanceapproval = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->whereIn('ecr.status', [6])
                ->where('ecr.delete_status','=',0);

        $awaitinginvoice = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->whereIn('ecr.status', [9])
                ->where('ecr.delete_status','=',0);

        $canceledrequest = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->whereIn('ecr.status', [15])
                ->where('ecr.delete_status','=',0);

        $allcount = DB::table('crm_endorsement as ecr')
                ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                ->leftJoin('users as pu', 'pu.id', '=', 'ecr.processed_by')
                ->where('ecr.delete_status','=',0);
               

        if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) ) {
            
        } else if (in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles)) {
            
            $pendingcount->where(function ($query) {
               $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });

            $completedcount->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id);
            });
            $allcount->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id);
            });
            $awaitinginvoice->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $waitingfinanceapproval->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $canceledrequest->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
           
            
        } else if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)  ) {
            
            $pendingcount->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });

            $completedcount->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $allcount->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $awaitinginvoice->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $waitingfinanceapproval->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $canceledrequest->where(function ($query) {
                $query->whereNotNull('ecr.processed_by')
                      ->orwhere('ecr.assign_to', Auth::user()->id)
                      ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            
            
        } else if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
            // only the user role has finance 

            
            
             $pendingcount->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });

            $completedcount->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $allcount->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $awaitinginvoice->where(function ($query) {
               $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $waitingfinanceapproval->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $canceledrequest->where(function ($query) {
                $query->where('pu.roles', 'like', '%ROLE_FINANCE%')
                        ->orWhere('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            
            
            
        }   else if (in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles)  || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_APPROVAL_OFFICER', Auth::user()->roles)) {
            
            $pendingcount->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });

            $completedcount->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $allcount->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $awaitinginvoice->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $waitingfinanceapproval->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            $canceledrequest->where(function ($query) {
                $query->where('ecr.assign_to', Auth::user()->id)
                        ->orWhere('ecr.processed_by', Auth::user()->id);
            });
            
        } else {
            
        }
        
        $countDetails[0] = $pendingcount->count();
        $countDetails[1] = $completedcount->count();
        $countDetails[2] = $allcount->count();
        $countDetails[3] = $waitingfinanceapproval->count();
        $countDetails[4] = $awaitinginvoice->count();
        $countDetails[5] = $canceledrequest->count();
        return $countDetails;
    }

    /**
     * 
     * @return type
     */
    private function endorsementCountDetails() {

        $countDetails = array();
        $pendingcount = DB::table('policy_endorsement as pe')->leftJoin('crm_endorsement as ecr', 'pe.endorsement_crm_id', '=', 'ecr.id')->leftJoin('users as u', 'u.id', '=', 'pe.added_by')->where('ecr.delete_status', "=", 0)->where('pe.endorsement_status', 1);
        $rejectedcount = DB::table('policy_endorsement as pe')->leftJoin('crm_endorsement as ecr', 'pe.endorsement_crm_id', '=', 'ecr.id')->leftJoin('users as u', 'u.id', '=', 'pe.added_by') ->where('ecr.delete_status', "=", 0)->where('pe.endorsement_status', 3);
        $completedcount = DB::table('policy_endorsement as pe')->leftJoin('crm_endorsement as ecr', 'pe.endorsement_crm_id', '=', 'ecr.id')->leftJoin('users as u', 'u.id', '=', 'pe.added_by') ->where('ecr.delete_status', "=", 0)->where('pe.endorsement_status', 2);

        if (in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('FINANCE', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles)) {
            
        } else if(in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
                        
            
            $pendingcount->where('u.roles', 'like', "%ROLE_ENDORSEMENT_OFFICERS%");
            $rejectedcount->where('u.roles', 'like', "%ROLE_ENDORSEMENT_OFFICERS%");
            $completedcount->where('u.roles', 'like', "%ROLE_ENDORSEMENT_OFFICERS%");
        } else {

            $pendingcount->whereRaw("(ecr.created_by=" . Auth::user()->id . "   OR ecr.assign_to =" . Auth::user()->id . " OR pe.added_by =" . Auth::user()->id . ")");
            $rejectedcount->whereRaw("(ecr.created_by=" . Auth::user()->id . "   OR ecr.assign_to =" . Auth::user()->id . " OR pe.added_by =" . Auth::user()->id . ")");
            $completedcount->whereRaw("(ecr.created_by=" . Auth::user()->id . "   OR ecr.assign_to =" . Auth::user()->id . " OR pe.added_by =" . Auth::user()->id . ")");
        }
        $countDetails[0] = $pendingcount->count();
        $countDetails[1] = $rejectedcount->count();
        $countDetails[2] = $completedcount->count();

        return $countDetails;
    }

    /**
     * 
     * @return type
     */
    private function policyCountDetails() {

        $countDetails = array();

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles)) {
            //posted
            $countDetails[0] = DB::table('policies')->where('policy_status', 1)->count();
            //Issued
            $countDetails[1] = DB::table('policies')->where('policy_status', 2)->count();
            //rejected by finance
            $countDetails[2] = DB::table('policies')->where('policy_status', 6)->count();
            //rejected by technical head
            $countDetails[3] = DB::table('policies')->where('policy_status', 8)->count();
            //review for technical head
            $countDetails[4] = DB::table('policies')->where('policy_status', 7)->count();
        } else {
            //posted
            $countDetails[0] = DB::table('policies')->where('policy_status', 1)->where('created_by', Auth::user()->id)->count();
            //Issued
            $countDetails[1] = DB::table('policies')->where('policy_status', 2)->where('created_by', Auth::user()->id)->count();
            //rejected by finance
            $countDetails[2] = DB::table('policies')->where('policy_status', 6)->where('created_by', Auth::user()->id)->count();
            //rejected by technical head
            $countDetails[3] = DB::table('policies')->where('policy_status', 8)->where('created_by', Auth::user()->id)->count();
            //review for technical head
            $countDetails[4] = DB::table('policies')->where('policy_status', 7)->where('created_by', Auth::user()->id)->count();
        }


        return $countDetails;
    }

    /**
     * 
     * @return type
     */
    private function eventDetails() {
        $currentDate = date('Y-m-d');
        $viewdate = date('Y-m-d', strtotime('+1 week', strtotime($currentDate)));

        $query = DB::table('dib_activity as at')
                ->leftJoin('customers as c', 'c.id', '=', 'at.customer_id')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'at.insurer_id')
                ->leftJoin('crm_main_table as cm', 'cm.id', '=', 'at.crm_request_id')
                ->leftJoin('crm_endorsement as ce', 'ce.id', '=', 'at.crm_endorsement_id')
                ->select('at.*', 'c.id as customerId', 'c.name as customername', 'ce.request_id as endReq', 'cm.crm_request_id as crmReq', 'ins.insurer_name as insurername');

        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) {
            if (Auth::user()->department == 'sales') {
                $query->where('at.department', 1);
            } else if (Auth::user()->department == 'operation') {
                $query->where('at.department', 3);
            } else if (Auth::user()->department == 'technical') {
                $query->where('at.department', 2);
            } else {
                $query->where('at.department', 4);
            }
        } else {
            $query->where('at.created_by', Auth::user()->id);
        }
        $query->orWhereRaw('json_contains(at.assign_to, \'["' . Auth::user()->id . '"]\')');
        $allEventsInthemonth = $query->whereRaw('DATE(at.event_start_date)<="' . $viewdate . '"')->whereRaw('DATE(at.event_end_date)>="' . $currentDate . '"')->orderBy('at.event_start_date', 'asc')->get();

        return $allEventsInthemonth;
    }

    /**
     * 
     * @return type
     */
    private function claimCountDetails() {
        $countDetails = array();
        $newcount = DB::table('policy_claims as ecr')->join('policies as p', 'p.id', '=', 'ecr.policy_id')->whereIn('ecr.status', [0, 14])->orWhere('ecr.status', '=', null);
        $pendingcount = DB::table('policy_claims as ecr')->join('policies as p', 'p.id', '=', 'ecr.policy_id')->whereIn('ecr.status', [1, 2, 3, 4, 5, 6]);
        $completedcount = DB::table('policy_claims as ecr') ->join('policies as p', 'p.id', '=', 'ecr.policy_id')->whereIn('ecr.status', [7, 8, 9, 10, 11, 12, 13,15]);
        $allcount = DB::table('policy_claims as ecr')->join('policies as p', 'p.id', '=', 'ecr.policy_id');

//        if (in_array('ROLE_OPERATION', Auth::user()->roles) && !in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) && !in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) &&!in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) ) {
//            $pendingcount->where('ecr.assign_to', Auth::user()->id);
//            $completedcount->where('ecr.assign_to', Auth::user()->id);
//            $allcount->where('ecr.assign_to', Auth::user()->id);
//        }
        $countDetails[0] = $newcount->count();
        $countDetails[1] = $pendingcount->count();
        $countDetails[2] = $completedcount->count();
        $countDetails[3] = $allcount->count();
        return $countDetails;
    }

    /**
     * Calculate the request status count
     * @return type
     */
    private function calculatestatuscount() {

        $countDetails['new'][0] = 0;
        $countDetails['new'][1] = 0;
        $countDetails['new'][2] = 0;
        $countDetails['new'][3] = 0;

        $countDetails['renewal'][0] = 0;
        $countDetails['renewal'][1] = 0;
        $countDetails['renewal'][2] = 0;
        $countDetails['renewal'][3] = 0;
        $officeArray = Auth::user()->getOfficeFlag();
        $mainQuery = DB::table('crm_main_table as r')->select('r.id', 'r.type', 'r.status', DB::raw("count(r.id) as statuscount"));
        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeArray) == 1 && in_array(2, $officeArray)) {

            $mainQuery->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or ((select count(rs.salesperson_id) from crm_request_saleperson as rs join users as ru on ru.id=rs.salesperson_id  where rs.crm_id=r.id and (rs.salesperson_id =  " . Auth::user()->id . " or ru.office_flag like 2)) >0))");
        } else if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_DATA_ENTRY', Auth::user()->roles) || in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_MANAGER', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles)) {
            
        } else if (in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {

            $mainQuery->whereRaw('(r.user_id =' . Auth::user()->id . " or r.assigned_to=" . Auth::user()->id . " or (select count(salesperson_id) from crm_request_saleperson where  crm_id=r.id and salesperson_id =  " . Auth::user()->id . ") >0)");
        } else if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)) {
            
        } else {
            
        }

        $reqcountDetails = $mainQuery->groupBy('r.type', 'r.status')->get();

        foreach ($reqcountDetails as $reqcount) {

            switch ($reqcount->status) {


                case '0':case '1' : case '2': case '3' :case '4':case '5':case '6':case '11':case '12':case '13':
                    //Pending request

                    if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
                        $pendingarray = [2, 3, 4, 5, 6, 11, 12, 13];
                    } else if (in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                        $pendingarray = [2, 3, 4, 5, 6, 11, 12, 13];
                    } else {
                        $pendingarray = [0, 1, 2, 3, 4, 5, 6, 11, 12, 13];
                    }

                    //filtering
                    if ($reqcount->type == 1) {
                        if (in_array($reqcount->status, $pendingarray)) {
                            $countDetails['new'][0] = $countDetails['new'][0] + $reqcount->statuscount;
                        }
                    } else if ($reqcount->type == 3) {
                        if (in_array($reqcount->status, $pendingarray)) {
                            $countDetails['renewal'][0] = $countDetails['renewal'][0] + $reqcount->statuscount;
                        }
                    }


                    break;

                case '7':case '9' :
                    //Completed count

                    if ($reqcount->type == 1) {
                        $countDetails['new'][1] = $countDetails['new'][1] + $reqcount->statuscount;
                    } else if ($reqcount->type == 3) {
                        $countDetails['renewal'][1] = $countDetails['renewal'][1] + $reqcount->statuscount;
                    }
                    break;

                case '10':
                    //Lost count
                    if ($reqcount->type == 1) {
                        $countDetails['new'][2] = $countDetails['new'][2] + $reqcount->statuscount;
                    } else if ($reqcount->type == 3) {
                        $countDetails['renewal'][2] = $countDetails['renewal'][2] + $reqcount->statuscount;
                    }
                    break;

                case '8':
                    //Reject
                    if ($reqcount->type == 1) {
                        $countDetails['new'][3] = $countDetails['new'][3] + $reqcount->statuscount;
                    } else if ($reqcount->type == 3) {
                        $countDetails['renewal'][3] = $countDetails['renewal'][3] + $reqcount->statuscount;
                    }
                    break;
            }
        }

        return $countDetails;
    }
}
