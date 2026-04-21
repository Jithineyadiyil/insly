<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Excel;
use File;
use App\Http\Classes\RequestFiltter;

class RequeststatusCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Request:statistics';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Statistics detail of request in operation,technical and sales department';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {
        $salesStatistics = $this->getSalesrequest();
        $salesrequestArray[] = array('Name', 'Open', 'Under process', 'Completed', 'Lost');

        $totalCountArray = array('Name' => 'Total', 'Open' => 0, 'Under process' => 0, 'Completed' => 0, 'Lost' => 0);
        foreach ($salesStatistics as $key => $result) {
            $totalCountArray['open'] = $totalCountArray['Open'] + $result[0];
            $totalCountArray['Under process'] = $totalCountArray['Under process'] + $result[1];
            $totalCountArray['Completed'] = $totalCountArray['Completed'] + $result[7];
            $totalCountArray['Lost'] = $totalCountArray['Lost'] + $result[10];
            $salesrequestArray [] = array('Name' => $key,
                'Open' => $result[0],
                'Under process' => $result[1],
                'Completed' => $result[7],
                'Lost' => $result[10]
            );
        }
        if (count($salesStatistics) > 0) {
            array_push($salesrequestArray, $totalCountArray);
        }
        $technicalStatistics = $this->getTechnicalRequest();
        $technicalrequestArray[] = array('Name', 'Assigned', 'Under process', 'Completed', 'Rejected');
        $totaltechCountArray = array('Name' => 'Total', 'Assigned' => 0, 'Under process' => 0, 'Completed' => 0, 'Rejected' => 0);

        foreach ($technicalStatistics as $key => $result) {

            $totaltechCountArray['Assigned'] = $totaltechCountArray['Assigned'] + $result[0];
            $totaltechCountArray['Under process'] = $totaltechCountArray['Under process'] + $result[1];
            $totaltechCountArray['Completed'] = $totaltechCountArray['Completed'] + $result[2];
            $totaltechCountArray['Rejected'] = $totaltechCountArray['Rejected'] + $result[3];


            $technicalrequestArray [] = array('Name' => $key,
                'Assigned' => $result[0],
                'Under process' => $result[1],
                'Completed' => $result[2],
                'Rejected' => $result[3]
            );
        }
        if (count($technicalStatistics) > 0) {
            array_push($technicalrequestArray, $totaltechCountArray);
        }

        $operationStatistics = $this->getOperationRequest();
        $operationrequestArray[] = array('Name', 'Assigned', 'Under process', 'Completed', 'Closed');
        $totaloperationCountArray = array('Name' => 'Total', 'Assigned' => 0, 'Under process' => 0, 'Completed' => 0, 'Closed' => 0);
        foreach ($operationStatistics as $key => $result) {
            $totaloperationCountArray['Assigned'] = $totaloperationCountArray['Assigned'] + $result[1];
            $totaloperationCountArray['Under process'] = $totaloperationCountArray['Under process'] + $result[2];
            $totaloperationCountArray['Completed'] = $totaloperationCountArray['Completed'] + $result[3];
            $totaloperationCountArray['Closed'] = $totaloperationCountArray['Closed'] + $result[4];

            $operationrequestArray [] = array('Name' => $key,
                'Assigned' => $result[1],
                'Under process' => $result[2],
                'Completed' => $result[3],
                'Closed' => $result[4]
            );
        }
        if (count($operationStatistics) > 0) {
            array_push($operationrequestArray, $totaloperationCountArray);
        }

        $startDate = date('Y-m-d', strtotime(date('Y') . "-01" . "-01 00:01:00"));

        $salesrequestResult = DB::table('crm_main_table as r')
                        ->leftJoin('crm_task_table as t', 'r.id', '=', 't.crm_main_id')
                        ->leftJoin('crm_request_table as rt', 'r.id', '=', 'rt.crm_id')
                        ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
                        ->leftJoin('users as mu', 'r.user_id', '=', 'mu.id')
                        ->leftJoin('users as du', 'r.assigned_to', '=', 'du.id')
                        ->whereBetween('r.created_date', [date('Y-m-d H:i', strtotime($startDate)), date('Y-m-d H:i')])
                        ->orderBy('c.updated_at', 'desc')
                        ->select('r.*', DB::raw("(SELECT 
   GROUP_CONCAT(sp.name SEPARATOR ', ')
FROM crm_request_saleperson as crp join users as sp on sp.id=crp.salesperson_id where crp.crm_id=r.id
GROUP BY crp.crm_id) as salesperson"), 'du.name as assignperson', 'r.id as mainId', 'c.name as customerName', 't.*', 'rt.*', DB::raw("(case r.status when '0' then 'New' when '1' then 'New' when '2' then 'Technical review' when '3' then 'Document approved' when '4' then 'Quote upload'  when '5' then 'Revise quotation'  when '6' then 'Firm order recieved'  when '7' then 'Policy upload'  when '8' then 'Reject'  when '9' then 'Completed'  when '10' then 'Lost' when 11 then 'Pending with sales'   else 'Pending with client'  end) AS statusString"), DB::raw('DATEDIFF(r.updated_date,r.created_date) as daydiff'), DB::raw("(case r.type when '1' then 'New' when '3' then 'Renewal'   else 'Request'  end) AS typeString"))->get();

        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->join('policies as p', 'ecr.policy_id', '=', 'p.id')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->where('ecr.delete_status','=',0)
                        ->whereBetween('ecr.created_at', [date('Y-m-d H:i', strtotime($startDate)), date('Y-m-d H:i')])
                        ->select('ecr.*', 'u.name as userName', 'c.*', DB::raw("(case ecr.status when 3 then 'Resolved' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed with invoice' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'   when 9 then 'Awaiting invoice' when 10 then 'Closed' else 'Open'   end) AS statusString"), 'p.policy_number', 'c.name as customerName', 'ecr.created_at as createdAt', 'ecr.updated_at as updatedAt', 'ecr.type as etype', DB::raw('DATEDIFF(ecr.updated_at,ecr.created_at) as daydiff'))->orderBy('ecr.updated_at')->get();

        //for management
        $filedata = $this->sendManagementDetails($salesrequestArray, $technicalrequestArray, $operationrequestArray, $salesrequestResult, $endorsementRequest);
        //for sales manager
        //$this->sendSalesDetails($salesrequestArray, $technicalrequestArray, $filedata, 0);
        //for technical manager
        $this->sendSalesDetails($salesrequestArray, $technicalrequestArray, $filedata, 1);
        //for operation manager
        $this->sendOperationDetails($operationrequestArray, $filedata);
    }

    /**
     * 
     * @return type
     */
    private function getSalesrequest() {
        $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.user_id')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name')->where('r.type', 1)
                        ->where('u.roles', 'like', "%ROLE_SALES%")->where('u.status', '=', '1')->where('r.user_id', '!=', 4)->groupBy('r.status', 'r.user_id')->orderBy('r.user_id', 'asc')->get();

       
        $countArray = array();
        $underprocessArray = [1, 2, 3, 4, 5, 6, 8, 11, 12];
        $completeArray = [7, 9,13];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 1;
                }
                if (in_array($individual->status, $completeArray)) {
                    $individual->status = 7;
                }

                if (!array_key_exists($individual->name, $countArray)) {
                    $countArray[$individual->name] = array(0 => 0, 1 => 0, 7 => 0, 10 => 0);
                }
                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
            }
        }

        return $countArray;
    }

    /**
     * 
     * @return type
     */
    private function getTechnicalRequest() {


        $allrequestCount = DB::table('crm_main_table as r')->join('users as u', 'u.id', '=', 'r.assigned_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.user_id', 'u.name')->whereIn('r.type', [1, 3])->where('r.status', ">", 1)
                        ->where('roles', 'like', "%ROLE_TECHNICAL%")->where('u.status', '=', '1')->where('r.user_id', '!=', 9)->groupBy('r.status', 'r.assigned_to')->orderBy('r.id', 'asc')->get();

        $countArray = array();
        $underprocessArray = [2, 3, 4, 5, 6, 11, 12];
        $completeArray = [7, 9];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if ($individual->status == 2) {
                    $individual->status = 0;
                } else if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 1;
                } else if (in_array($individual->status, $completeArray)) {
                    $individual->status = 2;
                } else {
                    $individual->status = 3;
                }

                if (!array_key_exists($individual->name, $countArray)) {
                    $countArray[$individual->name] = array(0 => 0, 1 => 0, 2 => 0, 3 => 0);
                }
                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
            }
        }

        return $countArray;
    }

    /**
     * 
     * @return type
     */
    private function getOperationRequest() {
        $allrequestCount = DB::table('crm_endorsement as r')->join('users as u', 'u.id', '=', 'r.assign_to')->select(DB::raw('count(r.id) as count'), 'r.status', 'r.assign_to', 'u.name')
                        ->where('roles', 'like', "%ROLE_OPERATION%")->where('u.status', '=', '1')->where('r.created_by', '!=', 8)->groupBy('r.status', 'r.assign_to')->orderBy('r.id', 'asc')->get();
        $countArray = array();
        $underprocessArray = [2, 4, 5, 9];
        $completeArray = [3, 6, 7, 8];
        if (count($allrequestCount) > 0) {
            foreach ($allrequestCount as $individual) {

                if ($individual->status == 1) {
                    $individual->status = 1;
                } else if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 2;
                } else if (in_array($individual->status, $completeArray)) {
                    $individual->status = 3;
                } else {
                    $individual->status = 4;
                }

                if (!array_key_exists($individual->name, $countArray)) {
                    $countArray[$individual->name] = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
                }
                $countArray[$individual->name][$individual->status] = $countArray[$individual->name][$individual->status] + $individual->count;
            }
        }

        return $countArray;
    }

    /**
     * 
     * @param type $salesrequestArray
     * @param type $technicalrequestArray
     * @param type $operationrequestArray
     * @param type $filteredResult
     * @param type $operationrequestResults
     * @return type
     */
    private function sendManagementDetails($salesrequestArray, $technicalrequestArray, $operationrequestArray, $filteredResult, $operationrequestResults) {

        $requestArray[] = array('Request No', 'Customer name', 'Description', 'Sale person', 'Assigned person', 'Type', 'Status', 'Reject reason', 'Created date', 'Updated date', 'Time taken');
        foreach ($filteredResult as $result) {
            $requestArray [] = array('Request No' => $result->crm_request_id,
                'Customer name' => $result->customerName,
                'Description' => ($result->type == 0) ? $result->subject : $result->description,
                'Sale person' => $result->salesperson,
                'Assigned person' => $result->assignperson,
                'Type' => $result->typeString,
                'Status' => $result->statusString,
                'Reject reason' => $result->reject_reason,
                'Created date' => date('d-m-Y', strtotime($result->created_date)),
                'Updated date' => date('d-m-Y', strtotime($result->updated_date)),
                'Time taken' => ($result->daydiff > 0) ? $result->daydiff : '0'
            );
        }
        $datetime = date("Ymdhi");
        $filedata = array();
        
        $filepath= "uploads/requeststatics/";
        array_map('unlink', glob("$filepath/*.*"));
        File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
        Excel::create('Sales request data_' . $datetime, function($excel) use ($requestArray) {
            $excel->setTitle('Sales request data');
            $excel->sheet('Sales request', function($sheet) use ($requestArray) {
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
                $range = "A1:K" . count($requestArray);
                $sheet->cells($range, function($cells) {
                    $cells->setBorder('thin', 'thin', 'thin', 'thin');
                });
            });
        })->store('xlsx', "uploads/requeststatics/");

        $filedata['filename'][] = "uploads/requeststatics/" . 'Sales request data_' . $datetime . ".xlsx";
//OPERATION REQUEST DATA
        $operationrequests[] = array('No:', 'Customer', 'Type', 'Policy', 'Status', 'Created date', 'Last updated date', 'Created by', 'Time taken');
        $requestTypeArray = config("endorsement_crm_typedetails");
        
        foreach ($operationrequestResults as $result) {
            $operationrequests [] = array(
                'No:' => $result->request_id,
                'Customer' => $result->customerName,
                'Type' => $requestTypeArray[$result->etype],
                'Policy' => $result->policy_number,
                'Status' => $result->statusString,
                'Created date' => date('d-m-Y', strtotime($result->createdAt)),
                'Last updated date' => date('d-m-Y', strtotime($result->updatedAt)),
                'Created by' => $result->userName,
                'Time taken' => $result->daydiff,
            );
        }

        Excel::create('Operationrequestdata_' . $datetime, function($excel) use ($operationrequests) {
            $excel->setTitle('Operation request details');
            $excel->sheet('Requests', function($sheet) use ($operationrequests) {
                $sheet->fromArray($operationrequests, null, 'A1', false, false);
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
                $range = "A1:I" . count($operationrequests);
                $sheet->cells($range, function($cells) {
                    $cells->setBorder('thin', 'thin', 'thin', 'thin');
                });
            });
        })->store('xlsx', "uploads/requeststatics/");

        $filedata['filename'][] = "uploads/requeststatics/" . 'Operationrequestdata_' . $datetime . ".xlsx";


        if (file_exists($filedata['filename'][0]) && file_exists($filedata['filename'][1])) {


            $filedata['mimetype'][] = File::mimeType($filedata['filename'][0]);
            $filedata['mimetype'][] = File::mimeType($filedata['filename'][1]);
            $user_data['subject'] = 'Weekly request status updates';
            $user_data['to_data'] = 'b.alshaya@dbroker.com.sa';
            $user_data['to_name'] = 'Badr Alshaya';
//            $user_data['cc_data'] = ['m.alabdullatif@dbroker.com.sa'];

            array_shift($salesrequestArray);
            array_shift($operationrequestArray);
            array_shift($technicalrequestArray);

            Mail::send('emails.requeststatistics', ['sales' => $salesrequestArray, 'technical' => $technicalrequestArray, 'operation' => $operationrequestArray], function ($m) use ($filedata, $user_data) {
                $m->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                $m->to($user_data['to_data'], $user_data['to_name'])->subject($user_data['subject']);
                if ($user_data['cc_data'] != '') {
                    $m->cc($user_data['cc_data']);
                }

                $m->attach($filedata['filename'][0], [
                    'as' => 'Salesstatistics.xlsx',
                    'mime' => $filedata['mimetype'][0],
                ]);
                $m->attach($filedata['filename'][1], [
                    'as' => 'Operationstatistics.xlsx',
                    'mime' => $filedata['mimetype'][1],
                ]);
            });
            // check for failures
            if (Mail::failures()) {
                \Log::info("Request statistics sending was failed!");
            }
        }
        return $filedata;
    }

    /**
     * 
     * @param type $salesrequestArray
     * @param type $technicalrequestArray
     * @param type $filedata
     * @param type $flag
     */
    private function sendSalesDetails($salesrequestArray, $technicalrequestArray, $filedata, $flag = 0) {
        //flag 0 sales
        array_shift($salesrequestArray);
        array_shift($technicalrequestArray);
        if ($flag == 0) {

            if (file_exists($filedata['filename'][0])) {

                $salesuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
                $user_data['subject'] = 'Weekly sales request status updates';
                $user_data['to_data'] = $salesuser->email;
                $user_data['to_name'] = $salesuser->name;
                $user_data['cc_data'] = '';

                Mail::send('emails.salesrequeststatistics', ['sales' => $salesrequestArray], function ($m) use ($filedata, $user_data) {
                    $m->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                    $m->to($user_data['to_data'], $user_data['to_name'])->subject($user_data['subject']);
                    if ($user_data['cc_data'] != '') {
                        $m->cc($user_data['cc_data']);
                    }

                    $m->attach($filedata['filename'][0], [
                        'as' => 'Salesstatistics.xlsx',
                        'mime' => $filedata['mimetype'][0],
                    ]);
                });
                // check for failures
                if (Mail::failures()) {
                    \Log::info("Request statistics sending was failed!");
                }
            }
        } else {
            if (file_exists($filedata['filename'][0])) {
                $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id', 'desc')->first();
                $user_data['subject'] = 'Weekly technical request status updates';
                $user_data['to_data'] = $technicalManager->email;
                $user_data['to_name'] = $technicalManager->name;
                $user_data['cc_data'] = '';

                Mail::send('emails.technicalrequeststatistics', ['technical' => $technicalrequestArray], function ($m) use ($filedata, $user_data) {
                    $m->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                    $m->to($user_data['to_data'], $user_data['to_name'])->subject($user_data['subject']);
                    if ($user_data['cc_data'] != '') {
                        $m->cc($user_data['cc_data']);
                    }

                    $m->attach($filedata['filename'][0], [
                        'as' => 'Technicalstatistics.xlsx',
                        'mime' => $filedata['mimetype'][0],
                    ]);
                });
                // check for failures
                if (Mail::failures()) {
                    \Log::info("Request statistics sending was failed!");
                }
            }
        }
        //flag 1 technical   
    }

    /**
     * 
     * @param type $operationrequestArray
     * @param type $filedata
     */
    private function sendOperationDetails($operationrequestArray, $filedata) {
        array_shift($operationrequestArray);

        if (file_exists($filedata['filename'][1])) {
            $operationSupervisor = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            $user_data['subject'] = 'Weekly operation request status updates';
            $user_data['to_data'] = $operationSupervisor->email;
            $user_data['to_name'] = $operationSupervisor->name;
            $user_data['cc_data'] = '';

            Mail::send('emails.operationrequeststatistics', ['operation' => $operationrequestArray], function ($m) use ($filedata, $user_data) {
                $m->from(env('MAIL_FROM_ADDRESS'),env('MAIL_FROM_NAME'));
                $m->to($user_data['to_data'], $user_data['to_name'])->subject($user_data['subject']);
                if ($user_data['cc_data'] != '') {
                    $m->cc($user_data['cc_data']);
                }

                $m->attach($filedata['filename'][1], [
                    'as' => 'Operationstatistics.xlsx',
                    'mime' => $filedata['mimetype'][1],
                ]);
            });
            // check for failures
            if (Mail::failures()) {
                \Log::info("Request statistics sending was failed!");
            }
        }
    }

}
