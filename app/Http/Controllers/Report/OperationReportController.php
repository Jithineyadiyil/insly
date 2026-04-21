<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Classes\RequestFiltter;
use Session;
use Excel;

class OperationReportController extends Controller {

    private $filepath;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');
    }

    /**
     * 
     * @return type
     */
    public function operationRequest() {
        $typeArray = config("endorsement_crm_typedetails");
        $statusArray = config('endorsement_crm_statusdetails');

        Session::forget('operationrequestFilterCondition_' . Auth::user()->id);

        $subcompanyData = array();
        $customerId = Auth::user()->customer_id;
        if (Auth::user()->customer_id != '') {          // collect all subcompany
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.name', 'c.id')->toArray();
        }

        $data = array('typeArray' => $typeArray, 'statusArray' => $statusArray, 'subcompanies' => $subcompanyData);
        return view('Reports/operationrequest', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function operationRequestFilter(Request $request) {

        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getOperationRequest($request);
        $typeArray = config("endorsement_crm_typedetails");
        $statusArray = config('endorsement_crm_statusdetails');

        $subcompanyData = array();
        $customerId = Auth::user()->customer_id;
        if (Auth::user()->customer_id != '') {          // collect all subcompany
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.name', 'c.id')->toArray();
        }

        $data = array('typeArray' => $typeArray, "requestData" => $filteredResult, 'statusArray' => $statusArray, 'subcompanies' => $subcompanyData);

        return view('Reports/operationrequest', $data);
    }

    /**
     * 
     */
    public function requestExport() {

        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getOperationRequest($request, true);
        $isNotCustomer = Auth::user()->user_type != 'customer';

// Define headers based on user type
        $headers = $isNotCustomer ? [
            'No:', 'Created date', 'Created by', 'Assigned User', 'Processor',
            'Customer', 'Description', 'Insurer', 'Type', 'Policy', 'Request Status', 'Approved status',
            'Cancel reason', 'Expected premium', 'Service provider', 'Service provide',
            'Id/Iqama number', 'Contact number', 'Endorsement number', 'Issue date',
            'Amount', 'Endorsement status', 'Last updated date', 'Time taken', 'Last comment'
                ] : [
            'No:', 'Created date', 'Created by', 'Assigned User',
            'Customer', 'Insurer', 'Type', 'Policy', 'Request Status', 'Approved status',
            'Cancel reason', 'Service provider', 'Service provide',
            'Id/Iqama number', 'Contact number'
        ];

        $requestArray[] = $headers;

        $requestTypeArray = config("endorsement_crm_typedetails");

// Now only build data with keys from headers
        foreach ($filteredResult as $result) {
            $row = [];

            foreach ($headers as $column) {
                switch ($column) {
                    case 'No:':
                        $row[] = $result->request_id;
                        break;
                    case 'Created date':
                        $row[] = date('d-m-Y', strtotime($result->createdAt));
                        break;
                    case 'Created by':
                        $row[] = $result->userName;
                        break;
                    case 'Assigned User':
                        $row[] = $result->assignedUser;
                        break;
                    case 'Processor':
                        $row[] = $result->processBy;
                        break;
                    case 'Customer':
                        $row[] = $result->customerName;
                        break;
                    case 'Insurer':
                        $row[] = $result->insurer_name;
                        break;
                    case 'Type':
                        $row[] = $requestTypeArray[$result->etype] ?? '';
                        break;
                    case 'Policy':
                        $row[] = $result->policy_number;
                        break;
                    case 'Request Status':
                        $row[] = $result->statusString;
                        break;
                    case 'Cancel reason':
                        $row[] = ($result->status == 15) ? $result->cancel_reason : '';
                        break;
                    case 'Expected premium':
                        $row[] = $result->expected_premium;
                        break;
                    case 'Service provider':
                        $row[] = $result->service_provider_name;
                        break;
                    case 'Service provide':
                        $row[] = $result->provided_service;
                        break;
                    case 'Id/Iqama number':
                        $row[] = $result->national_id;
                        break;
                    case 'Contact number':
                        $row[] = $result->contact_number;
                        break;
                    case 'Endorsement number':
                        $row[] = $result->endorsement_number;
                        break;
                    case 'Issue date':
                        $row[] = !empty($result->endorseIssuedate) ? date('d-m-Y', strtotime($result->endorseIssuedate)) : '';
                        break;
                    case 'Amount':
                        $row[] = number_format(round(floatval($result->endorsementAmount), 2), 2);
                        break;
                    case 'Endorsement status':
                        $row[] = $result->endorsementStatus;
                        break;
                    case 'Last updated date':
                        $row[] = date('d-m-Y', strtotime($result->updatedAt));
                        break;
                    case 'Time taken':
                        $row[] = $result->daydiff;
                        break;
                    case 'Last comment':
                        $row[] = $result->latestComment;
                        break;
                    case 'Approved status':
                        $row[] = $result->approveString;
                        break;
                    case 'Description':
                        $row[] = $result->description;
                        break;

                    default:
                        $row[] = ''; // Just in case there's an unexpected header
                }
            }

            $requestArray[] = $row;
        }


        $filename = 'Operationrequestdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Operation request details');
            $excel->sheet('Requests', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);
        exportLogentry(13, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return type
     */
    public function policyComplaint() {
        $statuseArray = DB::table('complaint_status')->distinct()->orderBy('sort_order')->pluck('status_en', 'id')->toArray();
        $validityArray = [1 => 'Valid', 'Invalid'];
        Session::forget('policycompliantFilterCondition_' . Auth::user()->id);
        $data = array('statusArray' => $statuseArray, 'validityArray' => $validityArray);

        return view('Reports/complaintlist', $data);
    }

    /**
     * 
     * @param type $request
     * @return type
     */
    public function complaintFilter(Request $request) {
        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getComplaintReport($request);
        $statuseArray = DB::table('complaint_status')->distinct()->orderBy('sort_order')->pluck('status_en', 'id')->toArray();
        $validityArray = [1 => 'Valid', 'Invalid'];
        $data = array('statusArray' => $statuseArray, 'validityArray' => $validityArray, "complaintDetails" => $filteredResult);

        return view('Reports/complaintlist', $data);
    }

    /**
     * 
     */
    public function complaintExport() {
        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getComplaintReport($request, true);
        $requestArray[] = array('Complaint no:', 'Type', 'Client name', 'Policy', 'Requested date', 'Validity', 'Remarks', 'Complaint handler', 'Status', 'Created date', 'Last updated date', 'Time taken', 'Comment');
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Complaint no:' => $result->id,
                'Type' => $result->complaintType,
                'Client name' => $result->clientName,
                'Policy' => $result->policy_number,
                'Requested date' => date('d-m-Y', strtotime($result->requested_date)),
                'Validity' => $result->complaintValidity,
                'Remarks' => $result->remarks,
                'Complaint handler' => $result->handleUser,
                'Status' => $result->statusString,
                'Created date' => date('d-m-Y', strtotime($result->created_at)),
                'Last updated date' => date('d-m-Y', strtotime($result->updated_at)),
                'Time taken' => $result->daydiff,
                'Comment' => $result->comment,
            );
        }
        $filename = 'Complaintdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Complaint details');
            $excel->sheet('Complaints', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);

        exportLogentry(15, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return type
     */
    public function claimReport() {
        $statuseArray = [1 => '[Open] Awaiting info/documents', '[Open]Claim reopened', '[Open] Awaiting repair approval from insurer', '[Open] Awaiting repair check from from insurer'];

        Session::forget('claimFilterCondition_' . Auth::user()->id);
        $data = array('statusArray' => $statuseArray);

        return view('Reports/listClaims', $data);
    }

    /**
     * 
     * @param type $request
     * @return type
     */
    public function claimFilter(Request $request) {
        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getClaimReport($request);
        $statuseArray = [1 => '[Open] Awaiting info/documents', '[Open]Claim reopened', '[Open] Awaiting repair approval from insurer', '[Open] Awaiting repair check from from insurer'];

        $data = array('statusArray' => $statuseArray, "claimDetails" => $filteredResult);

        return view('Reports/listClaims', $data);
    }

    /**
     * 
     */
    public function claimExport() {
        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getClaimReport($request, true);

        $requestArray[] = array('Id', 'Claim type', 'Policy number', 'Product', 'Customer', 'Id code/Reg no', 'Status', 'Claimant', 'Claim handler', 'Loss date', 'Submitted date', 'Reserve sum', 'Last updated date', 'Created date', 'Time taken');
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Id' => $result->id,
                'Claim type'=> $result->claimtypeString,
                'Policy number' => $result->policy_number,
                'Product' => $result->productName,
                'Customer' => $result->customerName,
                'Id code/Reg no' => ($result->id_code != null) ? $result->id_code : '',
                'Status' => $result->statusString,
                'Claimant' => ($result->claimant != '') ? $this->generateClaimantString($result->claimant) : '',
                'Claim handler' => $result->claimHandler,
                'Loss date' => ($result->incident_date != null) ? date('d-m-Y H:i', strtotime($result->incident_date)) : '',
                'Submitted date' => date('d-m-Y', strtotime($result->submitted_broker_date)),
                'Reserve sum' => number_format(round(floatval($result->reserve_sum_balance), 2), 2),
                'Last updated date' => date('d-m-Y', strtotime($result->updatedDate)),
                'Created date' => date('d-m-Y H:i', strtotime($result->created_date)),
                'Time taken' => $result->daydiff
            );
        }
        $filename = 'Claimdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Claim details');
            $excel->sheet('Claims', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);

        exportLogentry(16, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @param type $claimantString
     * @return type
     */
    private function generateClaimantString($claimantString) {

        $objectJson = json_decode($claimantString, true);
        $objectString = (count($objectJson) > 0) ? '' : '-';
        if (count($objectJson) > 0) {
            foreach ($objectJson as $jsonvalue) {
                foreach ($jsonvalue as $objkey => $value) {
                    $objectString .= ($value !== null) ? $objkey . ':' . $value . "," : '';
                }
            }
        }
        return $objectString;
    }

    /**
     * 
     * @return type
     */
    public function endorsementReport() {

        $typeArray = config("endorsement_crm_typedetails");

        $statusArray[1] = "Waiting for approval";
        $statusArray[2] = "Approved";
        $statusArray[3] = "Reject";
        Session::forget('endorsementFilterCondition_' . Auth::user()->id);
        $data = array('typeArray' => $typeArray, 'statusArray' => $statusArray);

        return view('Reports/endorsementlist', $data);
    }

    /**
     * 
     * @return type
     */
    public function endorsementFilter(Request $request) {
        $typeArray = config("endorsement_crm_typedetails");
        $statusArray[1] = "Waiting for approval";
        $statusArray[2] = "Approved";
        $statusArray[3] = "Reject";

        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getEndorsementReport($request);
        $data = array('typeArray' => $typeArray, "endorsementDetails" => $filteredResult, 'statusArray' => $statusArray);

        return view('Reports/endorsementlist', $data);
    }

    /**
     * 
     */
    public function endorsementExport() {
        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getEndorsementReport($request, true);
        $requestArray[] = array('Policy', 'Endorsement no', 'Type', 'Issue date', 'Inception date', 'Expiry date', 'Due date', 'Amount', 'Processing fee', 'Endorsement req', 'Created by', 'Status');
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Policy' => $result->policy_number,
                'Endorsement no' => $result->endorsement_number,
                'Type' => $result->typeString,
                'Issue date' => $result->formatted_issueDate,
                'Inception date' => date('d-m-Y', strtotime($result->start_date)),
                'Expiry date' => date('d-m-Y', strtotime($result->expiry_date)),
                "Due date" => ($result->due_date != null) ? date('d-m-Y', strtotime($result->due_date)) : '-',
                'Amount' => number_format(round(floatval($result->amount), 2), 2),
                'Processing fee' => number_format(round(floatval($result->additional_amount), 2), 2),
                'Endorsement req' => $result->enorsementreq,
                'Created by' => $result->createdperson,
                "Status" => $result->statusString
            );
        }

        $filename = 'Endorsementdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Endorsement details');
            $excel->sheet('Endorsement', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);

        exportLogentry(17, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @param Request $request
     */
    public function renewalrequestReport() {


        return view('Reports/renewalrequest');
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function renewalrequestData(Request $request) {


        $resultArray = $this->getRenewalData($request, false);

        return view('Reports/renewalrequest', array('renewalrequestDetails' => $resultArray));
    }

    /**
     * 
     * @param type $conditionFilter
     * @param type $endorsementRequest
     * @return type
     */
    private function generateOperationRequestQuery($conditionFilter, $endorsementRequest) {


        if ($conditionFilter && count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $endorsementRequest->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $endorsementRequest->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'extrawhereArray':
                        if ($conditionval == 60) {

                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '<=', 60);
                        } else if ($conditionval == 90) {
                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '>', 60);
                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '<=', 90);
                        } else {

                            $endorsementRequest->where(DB::raw('DATEDIFF(p.end_date,now())'), '>', 90);
                        }

                        break;

                    default:
                        $endorsementRequest->where(json_decode($conditionval));
                }
            }
        }

        return $endorsementRequest;
    }

    /**
     * 
     */
    public function renewalrequestExport() {
        $request = array();
        $filteredResult = $this->getRenewalData($request, true);

        $requestArray[] = array('Client segmant', 'Channel', 'Policy', 'Policy end date', 'Assign to', 'Status', 'LOB', 'Client', 'Requirement', 'Date of submission', 'Date of approach', 'Date of last action', 'Expiry date', 'Inception date', 'Current insurer', 'Do we have the renewal', 'Lost comment', 'Latest comment');

        foreach ($filteredResult as $result) {

            $requestArray [] = array(
                'Client segmant' => ($result->premiumAmount > 0) ? $this->findClientSegment($result->premiumAmount) : 'Small',
                'Channel' => $result->channel,
                'Policy' => ($result->policy_number != '') ? $result->policy_number : '',
                'Policy end date' => ($result->policyEnd != '') ? date('d-m-Y', strtotime($result->policyEnd)) : '',
                'Assign to' => $result->agent,
                'Status' => $result->statusString,
                'LOB' => $result->lineofbusinesstitle,
                'Client' => $result->customerName,
                'Requirement' => '',
                'Date of submission' => ($result->technical_reporting_date != '') ? date('d-m-Y', strtotime($result->technical_reporting_date)) : '',
                'Date of approach' => ($result->broking_slip_send_date != '') ? date('d-m-Y', strtotime($result->broking_slip_send_date)) : '',
                'Date of last action' => ($result->lastUpdated != '') ? date('d-m-Y', strtotime($result->lastUpdated)) : '',
                'Expiry date' => ($result->expiryDate != '') ? date('d-m-Y', strtotime($result->expiryDate)) : '',
                'Inception date' => ($result->inceptiondate != '') ? date('d-m-Y', strtotime($result->inceptiondate)) : '',
                'Current insurer' => ($result->insurer_name != '') ? $result->insurer_name : '',
                'Do we have the renewal' => ($result->renewal_status > 0) ? 'Yes' : 'No',
                'Lost comment' => ($result->status == 10) ? $result->comments : 'NA',
                'Latest comment' => $result->latestComment
            );
        }


        $filename = 'Renewalrequestdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Renewalrequest');
            $excel->sheet('Renewal request', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);

        exportLogentry(18, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @param type $request
     * @param type $filterflag
     * @return type
     */
    private function getRenewalData($request, $filterflag = false) {

        $quoteRequest = DB::table('crm_main_table as r')
                ->join('crm_status as cs', 'cs.sort_order', '=', 'r.status')
                ->leftJoin('crm_task_table as t', function ($leftjoin) {
                    $leftjoin->on('r.id', '=', 't.crm_main_id');
                    $leftjoin->where('r.type', 3);
                })
                ->leftJoin('policies as p', function ($join) {
                    $join->on('p.id', '=', 'r.renewal_policy_id');
                })
                ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                ->leftJoin('line_of_business as lb', 'lb.id', '=', 'r.crm_line_of_business')
                ->leftJoin('users as u', 'u.id', '=', 'r.assigned_to')
                ->leftJoin('users as us', 'us.id', '=', 'c.technical_handler')
                ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                ->select('cs.title as statusString', 'r.*', 'ins.insurer_name', 'lb.title as lineofbusinesstitle', DB::raw('(select comments from crm_request_comments as rc where rc.request_id=r.id order by rc.id limit 1) as latestComment'), DB::raw('(p.total_premium+p.endorsement_amount) as premiumAmount'), 'p.end_date as policyEnd', 'p.renewal_status', 'p.policy_number', 'us.name as handler', 'u.name as agent', 'r.id as mainId', 'c.name as customerName', 't.*', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed' when '10' then 'Lost' when 11 then 'Pending with sales'   else 'Pending with client'  end) AS oldstatusString"), 'r.updated_date as lastUpdated', 'c.channel', 'p.end_date as expiryDate', 'p.start_date as inceptiondate');

        if ($filterflag) {
            $conditionFilter = json_decode(Session::get('renewalrequestfilter_' . Auth::user()->id), true);
            $requestObj = $this->generateOperationRequestQuery($conditionFilter, $quoteRequest);
            $resultArray = $requestObj->orderBy('r.updated_date', 'desc')->get();
        } else {
            $whereArray = [];
            $sessionWhereCondition = [];
            $whereArray[] = ['r.type', '=', 3];
            if ($request->get('startDate') != '' && $request->get('endDate') != '') {
                $quoteRequest->whereBetween('r.created_date', [$request->get('startDate'), $request->get('endDate')]);
                $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('startDate');
                $sessionWhereCondition['betweenCondition']['r.created_date'][] = $request->get('endDate');
            } elseif ($request->get('startDate') != '') {
                $whereArray[] = ['r.created_date', '<=', Carbon::parse($request->get('startDate'))->format('Y-m-d')];
            } elseif ($request->get('endDate') != '') {
                $whereArray[] = ['r.created_date', '<=', $request->get('endDate')];
            } else {
                
            }

            if ($request->get('customerId') > 0) {
                $whereArray[] = ['c.id', '=', $request->get('customerId')];
            }


            if (count($whereArray) > 0) {
                $quoteRequest->where($whereArray);
                $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
            }
            Session::put('renewalrequestfilter_' . Auth::user()->id, json_encode($sessionWhereCondition));

            $resultArray = $quoteRequest->orderBy('r.updated_date', 'desc')->get();
        }
        return $resultArray;
    }

    /**
     *
     * @param type $premiumValue
     * @return string
     */
    private function findClientSegment($premiumValue) {
        $segment = '';
        if ($premiumValue <= 500000) {
            $segment = "Small";
        } elseif ($premiumValue <= 3000000) {
            $segment = "Medium";
        } elseif ($premiumValue <= 10000000) {
            $segment = "Large";
        } elseif ($premiumValue > 10000000) {
            $segment = "Key Account";
        }
        return $segment;
    }

    /**
     * 
     * @return type
     */
    public function operationLifeRequest() {
        $typeArray = [18 => 'Submission'];
        $statusArray = [1 => 'Open', 'Under process', 'Resolve', 'Pending from insurer', 'Pending from client'];
        $statusArray[11] = 'Aproved';
        $statusArray[12] = 'Rejected';
        $statusArray[13] = 'Partially approved';

        Session::forget('operationrequestFilterCondition_' . Auth::user()->id);
        $data = array('typeArray' => $typeArray, 'statusArray' => $statusArray);

        return view('Reports/operationliferequest', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function operationLifeRequestFilter(Request $request) {

        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getOperationRequest($request);
        $statusArray = [1 => 'Open', 'Under process', 'Resolve', 'Pending from insurer', 'Pending from client'];
        $statusArray[11] = 'Aproved';
        $statusArray[12] = 'Rejected';
        $statusArray[13] = 'Partially approved';
//     echo "<pre>";
//     print_r($filteredResult);exit;
        $typeArray = [18 => 'Submission'];
        $data = array('typeArray' => $typeArray, "requestData" => $filteredResult, 'statusArray' => $statusArray);

        return view('Reports/operationliferequest', $data);
    }

    /**
     * 
     */
    public function requestLifeExport() {

        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getOperationRequest($request, true);
        $requestArray[] = array('No:', 'Customer name', 'National Id', 'Amount', 'Age', 'Loan tenure', 'Contact number', 'Last updated date', 'Created date', 'Created by', 'Status', 'Note');

        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'No:' => $result->request_id,
                'Customer name' => $result->endorsement_name,
                'National Id' => $result->national_id,
                'Amount' => number_format($result->loan_amount, 2),
                'Age' => $result->age,
                'Loan tenure' => $result->loan_tenure,
                'Contact number' => $result->contact_number,
                'Created date' => date('d-m-Y', strtotime($result->createdAt)),
                'Last updated date' => date('d-m-Y', strtotime($result->updatedAt)),
                'Created by' => $result->userName,
                'Status' => $result->statusString,
                'Note' => $result->latestComment
            );
        }
        $filename = 'Operationrequestdata_' . date('YmdHis') . "_" . Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Operation request details');
            $excel->sheet('Requests', function ($sheet) use ($requestArray) {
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
        })->store('xlsx', $this->filepath);

        exportLogentry(14, $filename . ".xlsx");

        return response()->download(storage_path('app/userexport/' . $filename . ".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function endorsementrequestSlaReport(Request $request) {

        return (new \App\Http\Classes\Slaoperationreport(
                        $request->startdate,
                        $request->enddate,
                        $request->customerId,
                        $request->endorsement_type
                ))->download();
    }

    /**
     * 
     * @return type
     */
    public function endorsementrequestSlafilter() {
        $typeArray = config("endorsement_crm_typedetails");
        $data = array('typeArray' => $typeArray);
        return view('Reports/operationrequestslafilterform', $data);
    }
}
