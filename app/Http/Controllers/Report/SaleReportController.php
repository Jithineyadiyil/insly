<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Classes\RequestFiltter;
use Session;
use Excel;

class SaleReportController extends Controller {
    
    private $filepath;

    public function __construct() {
        $this->filepath = storage_path('app/userexport/');
    }

    
    /**
     * 
     * @return type
     */
    public function salesRequest() {

        $statusArray = ['New' => json_encode([0, 1]), 'Pending with technical department' => json_encode([2, 3]), 'quote uploaded' => '4', 'revise quotation' => '5', 'firm order recieved' => '6', 'policy uploaded' => '7', 'reject' => '8', 'completed' => '9', 'lost' => '10', 'Pending with sales' => '11', 'Pending with client' => '12', 'Under issuance' => '13'];
        Session::forget('salesrequestFilterCondition_' . Auth::user()->id);
        $filterObj = new RequestFiltter();
        $quoteRequest = $filterObj->getSalesRequest();
        $data = array('statusArray' => $statusArray, "requestData" => $quoteRequest);
        return view('Reports/salesrequest', $data);
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function salesRequestFilter(Request $request) {

        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getSalesRequest($request);
        //'open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'request policy', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client','under issuance'
        $statusArray = ['New' => json_encode([0, 1]), 'Pending with technical department' => json_encode([2, 3]), 'quote uploaded' => '4', 'revise quotation' => '5', 'firm order recieved' => '6', 'policy uploaded' => '7', 'reject' => '8', 'completed' => '9', 'lost' => '10', 'Pending with sales' => '11', 'Pending with client' => '12', 'Under issuance' => '13'];
        $data = array('statusArray' => $statusArray, "requestData" => $filteredResult);

        return view('Reports/salesrequest', $data);
    }

    /**
     * 
     */
    public function salesRequestExport() {

        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getSalesRequest($request, true);
        $requestArray[] = array('Request No', 'Customer name','Type', 'BOR Type','Timed BOR' ,'Policy number', 'Expiry date' ,'Product', 'Description', 'Sale person', 'Assigned person', 'Assigned By',  'Status', 'No.of object', 'Expected premium', 'Reject reason', 'Created date', 'Updated date', 'Created person', 'Time taken', 'Email', 'Phone', 'Mobile', 'City', 'SLA (Days)','Lost comment');
        $i = 1;
        foreach ($filteredResult as $result) {
            $requestArray [$i] = array('Request No' => $result->crm_request_id,
                'Customer name' => $result->customerName,
                'Type' => $result->typeString,
                'BOR Type' => $result->bor_status,
                'Timed BOR' => ($result->time_flag == 1) ? 'Yes' : 'No',
                'Policy number'=>($result->policy_number != '') ? $result->policy_number : '',
                'Expiry date' => ($result->expiryDate != '') ? date('d-m-Y', strtotime($result->expiryDate)) : '',
                'Product' => $result->lob,
                'Description' => ($result->type == 0) ? $result->subject : $result->description,
                'Sale person' => $result->salesperson,
                'Assigned person' => $result->assignperson,
                'Assigned By' => $result->assignedby,               
                'Status' => $result->statusString,
                'No.of object' => ($result->no_of_objects > 0) ? $result->no_of_objects : 0,
                'Expected premium' => $result->expect_premium,
                'Reject reason' => $result->reject_reason,
                'Created date' => date('d-m-Y', strtotime($result->created_date)),
                'Updated date' => date('d-m-Y', strtotime($result->updated_date)),
                'Created person' => $result->createdperson,
                'Time taken' => ($result->daydiff > 0) ? $result->daydiff : '0',
                'Email' => $result->customerEmail,
                'Phone' => $result->customerPhone,
                'Mobile' => $result->customerMobile,
                'City' => $result->city,
                'SLA (Days)' => $result->sla_time,
                'Lost comment' =>($result->status ==10) ? $result->comments:'--NA--'
            );

            if ($result->sla_time === null || $result->sla_time === '' || $result->sla_time == 'null') {
                $requestArray [$i]['SLA (Days)'] = 0;
            }
            if ($result->status == 0 || $result->status == 1) {
                $requestArray [$i]['SLA (Days)'] = $result->delay_time;
            }
            if ($result->status == 9 || $result->status == 10) {
                $requestArray [$i]['SLA (Days)'] = 0;
            }

            $i++;
        }
        
        $filename = 'Salesrequestdata_' . date('YmdHis')."_".Auth::user()->id;
     

        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Sales request data');
            $excel->sheet('Sales request', function ($sheet) use ($requestArray) {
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
       
        
         exportLogentry(1,$filename.".xlsx");
        
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
       
    }

    /**
     * 
     * @return type
     */
    public function salesLeads() {

        Session::forget('salesleadFilterCondition_' . Auth::user()->id);

        return view('Reports/saleslead');
    }

    /**
     * 
     * @param Request $request
     */
    public function leadFilter(Request $request) {
        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getLeadsData($request, 'lead');
        $data = array("customerDetails" => $filteredResult);

        return view('Reports/saleslead', $data);
    }

    /**
     * 
     */
    public function leadExport() {

        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getLeadsData($request, 'lead', true);
        $requestArray[] = array('Name', 'Type', 'Lead group', 'Sale person', 'Created by', 'Assigned by', 'Email', 'Mobile', 'Phone', 'Created at', 'Province', 'Region', 'City', 'Source', 'Inception date', 'Product', 'Current insurer', 'Premium', 'No of objects', 'Comments');
        $resultcount = count($filteredResult);
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Name' => $result->customerName,
                'Type' => ($result->type == 0) ? 'Individual' : 'Customer',
                'Lead group' => ($result->customer_group != '') ? $result->customer_group : "N/A",
                'Sale person' => ($result->userName != '') ? $result->userName : "N/A",
                'Created by' => ($result->createduser != '') ? $result->createduser : "N/A",
                'Assigned by' => ($result->assigneduser != '') ? $result->assigneduser : "N/A",
                'Email' => ($result->customerEmail != '') ? $result->customerEmail : "N/A",
                'Mobile' => ($result->mobile != '') ? $result->mobile : "N/A",
                'Phone' => ($result->customerPhone != '') ? $result->customerPhone : $result->contactPhone,
                'Created at' => $result->createdAt,
                'Province' => $result->province,
                'Region' => $result->region,
                'City' => $result->city,
                'Source' => $result->source,
                'Inception date' => ($result->policy_inception_date != '') ? date('d.m.Y', strtotime($result->policy_inception_date)) : "N/A",
                'Product' => ($result->currentLob != '') ? $result->currentLob : "N/A",
                'Current insurer' => ($result->currentIns != '') ? $result->currentIns : "N/A",
                'Premium' => ($result->current_premium != '') ? $result->current_premium : "N/A",
                'No of objects' => ($result->current_object_count != '') ? $result->current_object_count : "N/A",
                'Comments' => ($result->comments != '') ? $this->convertcommentarray($result->comments) : "N/A",
            );
        }
        
        $filename = 'Salesleadsdata_' . date('YmdHis')."_".Auth::user()->id;
        
        Excel::create($filename, function ($excel) use ($requestArray, $resultcount) {
            $excel->setTitle('Sales leads data');
            $excel->sheet('Leads', function ($sheet) use ($requestArray, $resultcount) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->getStyle('S2:S' . $resultcount)->getAlignment()->setWrapText(true);
                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);
        
        
       exportLogentry(2,$filename.".xlsx");
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    /**
     * 
     * @return type
     */
    public function salesCustomer() {

        Session::forget('salesleadFilterCondition_' . Auth::user()->id);

        return view('Reports/salescustomer');
    }

    /**
     * 
     * @param Request $request
     */
    public function customerfilter(Request $request) {
        $filterObj = new RequestFiltter();
        $filteredResult = $filterObj->getLeadsData($request, 'customer');
        $data = array("customerDetails" => $filteredResult);

        return view('Reports/salescustomer', $data);
    }

    /**
     * 
     */
    public function customerexport() {

        $filterObj = new RequestFiltter();
        $request = array();
        $filteredResult = $filterObj->getLeadsData($request, 'customer', true);
        $requestArray[] = array('Name', 'Type', 'Lead group', 'Sales person', 'Account handler','Policy admin', 'Email', 'Mobile', 'Policy', 'Issue date', 'End date', 'Created at', 'Policy status');
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Name' => $result->customerName,
                'Type' => ($result->type == 0) ? 'Individual' : 'Customer',
                'Lead group' => $result->customer_group,
                'Sales person' => $result->userName,
                'Account handler' => $result->accountManager,
                'Policy admin' => $result->policyadmin,
                'Email' => $result->customerEmail,
                'Mobile' => $result->customerMobile,
                'Policy' => $result->policy_number,
                'Issue date' => date('d-m-Y', strtotime($result->issue_date)),
                'End date' => date('d-m-Y', strtotime($result->end_date)),
                'Created at' => $result->createdAt,
                'Policy status' => $result->statusString,
            );
        }
        $filename = 'Customerdata_' . date('YmdHis')."_".Auth::user()->id;
        
        Excel::create($filename, function ($excel) use ($requestArray) {
            $excel->setTitle('Customers data');
            $excel->sheet('Customer', function ($sheet) use ($requestArray) {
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
        
        
         exportLogentry(3,$filename.".xlsx");
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }

    public function convertcommentarray($jsonstring) {
        $commentstring = "";

        $commentarray = json_decode($jsonstring);

        foreach ($commentarray as $comment) {

            $commentstring .= $comment->title . " -" . date("d.m.Y H:i", strtotime($comment->commentdate)) . "\n\n";
        }

        return $commentstring;
    }

    /**
     * To view the search page of contact filter
     * @return type
     */
    public function contactreportform() {
        Session::forget('contactdetailsFilterCondition_' . Auth::user()->id);
        return view('Reports/contactreportform');
    }

    /**
     * To filter contact details
     * @param Request $request
     * @return type
     */
    public function contactlistfilter(Request $request) {

        $form['startdate'] = $request->get('startDate');
        $form['enddate'] = $request->get('endDate');

        $contactdetails = DB::table('customers as c')
                ->leftJoin('line_of_business as lob', 'lob.id', '=', 'c.current_lob')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->leftJoin('users as u', 'c.sales_person', '=', 'u.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                ->leftJoin('users as au', 'c.customer_management_user', '=', 'au.id')
                ->whereRaw('(select count(id) from policies where customer_id =c.id and policy_status in(2,4,5)) =0  and (select count(id) from crm_main_table where customer_id=c.id) =0')
                ->select('c.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'u.name as userName', 'c.name as customerName', 'c.created_at as createdAt', 'u.id as userId', 'c.mobile as customerMobile', 'lob.title as currentLob', 'au.name as accountManager', 'dc.id as cityId', DB::raw("(select name from users as au where au.id=c.customer_assignedby) as assigneduser"), DB::raw("(select name from users as au where au.id=c.created_user) as createduser"));

        $whereArray = [];
        $sessionWhereCondition = [];

        if ($request->get('startDate') != '' && $request->get('endDate') != '') {
            $contactdetails->whereBetween('c.created_at', [$request->get('startDate') . ' 00:00', $request->get('endDate') . ' 23:59']);
            $sessionWhereCondition['betweenCondition']['c.created_at'][] = $request->get('startDate') . ' 00:00';
            $sessionWhereCondition['betweenCondition']['c.created_at'][] = $request->get('endDate') . ' 23:59';
        } elseif ($request->get('startDate') != '') {
            $whereArray[] = ['c.created_at', '<=', $request->get('startDate') . ' 00:00'];
        } elseif ($request->get('endDate') != '') {
            $whereArray[] = ['c.created_at', '<=', $request->get('endDate') . ' 23:59'];
        } else {
            
        }
        if (count($whereArray) > 0) {
            $contactdetails->where($whereArray);
            $sessionWhereCondition['whereCondition'] = json_encode($whereArray);
        }
        $contactdetails = $contactdetails->get();

        Session::put('contactdetailsFilterCondition_' . Auth::user()->id, json_encode($sessionWhereCondition));

        return view('Reports/contactreportform', array('formData' => $form, 'customerDetails' => $contactdetails));
    }

    /**
     * export contact details
     */
    public function contactsExport() {

        $conditionFilter = json_decode(Session::get('contactdetailsFilterCondition_' . Auth::user()->id), true);

        $contactdetails = DB::table('customers as c')
                ->leftJoin('line_of_business as lob', 'lob.id', '=', 'c.current_lob')
                ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                ->leftJoin('users as u', 'c.sales_person', '=', 'u.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                ->leftJoin('users as au', 'c.customer_management_user', '=', 'au.id')
                ->whereRaw('(select count(id) from policies where customer_id =c.id and policy_status in(2,4,5)) =0  and (select count(id) from crm_main_table where customer_id=c.id) =0')
                ->select('c.*', 'dc.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'u.name as userName', 'c.name as customerName', 'c.created_at as createdAt', 'u.id as userId', 'c.mobile as customerMobile', 'lob.title as currentLob', 'au.name as accountManager', 'dc.id as cityId', DB::raw("(select name from users as au where au.id=c.customer_assignedby) as assigneduser"), DB::raw("(select name from users as au where au.id=c.created_user) as createduser"));
        if ($conditionFilter && count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $contactdetails->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;

                    default:
                        $contactdetails->where(json_decode($conditionval));
                }
            }
        }

        $filteredResult = $contactdetails->get();
        $requestArray[] = array('Name', 'Type',  'Sale person', 'Created by', 'Assigned by', 'Email', 'Mobile', 'Phone', 'Created at', 'Province', 'Region', 'City', 'Source');
        $resultcount = count($filteredResult);
        foreach ($filteredResult as $result) {
            $requestArray [] = array(
                'Name' => $result->customerName,
                'Type' => ($result->type == 0) ? 'Individual' : 'Customer',                
                'Sale person' => ($result->userName != '') ? $result->userName : "N/A",
                'Created by' => ($result->createduser != '') ? $result->createduser : "N/A",
                'Assigned by' => ($result->assigneduser != '') ? $result->assigneduser : "N/A",
                'Email' => ($result->customerEmail != '') ? $result->customerEmail : "N/A",
                'Mobile' => ($result->mobile != '') ? $result->mobile : "N/A",
                'Phone' => ($result->customerPhone != '') ? $result->customerPhone : $result->contactPhone,
                'Created at' => $result->createdAt,
                'Province' => $result->province,
                'Region' => $result->region,
                'City' => $result->city,
                'Source' => $result->source
            );
        }
        $filename = 'Contactdetails_' . date('YmdHis')."_".Auth::user()->id;
        Excel::create($filename, function ($excel) use ($requestArray, $resultcount) {
            $excel->setTitle('Sales leads data');
            $excel->sheet('Leads', function ($sheet) use ($requestArray, $resultcount) {
                $sheet->fromArray($requestArray, null, 'A1', false, false);
                $sheet->setPageMargin(array(
                    0.25, 0.30, 0.25, 0.30
                ));
                $sheet->getStyle('S2:S' . $resultcount)->getAlignment()->setWrapText(true);
                $sheet->row(1, function ($row) {

                    // call cell manipulation methods
                    $row->setBackground('#4F5467');
                    $row->setFontColor('#ffffff');
                    $row->setFontSize(16);
                    $row->setFontWeight('bold');
                });
            });
        })->store('xlsx', $this->filepath);
        
       
        exportLogentry(4,$filename.".xlsx");
        
        return response()->download(storage_path('app/userexport/'. $filename.".xlsx"))->deleteFileAfterSend(false);
    }
}
