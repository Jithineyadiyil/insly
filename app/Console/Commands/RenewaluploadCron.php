<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mail;
use File;
use Illuminate\Support\Facades\Date;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Jobs\SendEmailJob;
use App\customer;
use Carbon\Carbon;

class RenewaluploadCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'makeRenewallist:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make policy renewal count down list';
    public $notificationFile = null;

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

\Log::info('Renewal count down cron start!');
        //delete old one

        $this->removeOlderDetails();
        $policyDetails = DB::table('policies as p')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->leftJoin('crm_main_table as r', 'r.renewal_policy_id', '=', 'p.id')
                        ->leftJoin('insurance_product as pr', 'pr.id', '=', 'p.product_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'p.insurer_id')
                        ->select('p.id as policyId', 'p.customer_id', DB::raw("(case p.policy_type when 2 then 'Medical' when 3 then 'Motor' else 'General'  end) AS lobdata"), DB::raw(" DATEDIFF(p.end_date,now()) as daydifference"), 'c.channel', DB::raw('DATEDIFF(p.end_date,now()) as datediff'), 'p.end_date as expirydate', 'p.start_date as inceptiondate', 'c.name as customerName', 'pr.product_name as productName', 'ins.insurer_name', 'p.policy_number as policynumber', 'c.email as customerEmail', 'p.product_id', 'p.policy_type', 'p.gross_amount', 'p.no_of_members', 'r.id as renewalreqid', 'pr.product_name_ar', 'ins.insurer_name_ar', 'p.assigned_by as assignedId', DB::raw("(SELECT email FROM users as au  where au.id=p.assigned_by ) as assignedby"),'c.customer_management_user', 'c.policy_admin'  ,DB::raw("(SELECT sum(pe.amount) FROM policy_endorsement as pe join policy_intallment as ip on ip.endorsement_id=pe.id where pe.policy_id=p.id and pe.endorsement_status=2 and ip.installment_type=2 GROUP BY pe.policy_id) AS endorsementamount"))
                        ->where('p.policy_status', 2)
                        ->whereRaw('DATEDIFF(p.end_date,now()) = ?',70)
                        ->where('p.renewal_status', 1)->get();
     
        $activesalepersons = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('name')->pluck('id')->toArray();

        $datetime = date('Y-m-d H:i');
        $insert_data = array();
        $renewalRequstArray = array();
        $customerArray = array();
        if ($policyDetails && count($policyDetails) > 0) {
            $filepath = 'uploads/renewnotification';
            //array_map('unlink', glob("$filepath/*.*"));
            File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
            foreach ($policyDetails as $key => $policyDetail) {
                try {
//                    if ($policyDetail->product_id == 70) {
//                        continue;
//                    }

                    if ($policyDetail->product_id == 19) {
                        continue;
                    }

                    if ($policyDetail->renewalreqid != '') {
                        continue;
                    }
                    $this->notificationFile = null;
                    //send renewal pdf to customers
                    $documentName = $this->createRenewalNotificationpdf($policyDetail);
                    $salepersonDetails = $this->findSaleperson($policyDetail->policyId);
                    $salepersonArray = $salepersonDetails['salepersondetails'];
                    $salepersonIds = $salepersonDetails['salepersonId'];
                    $salepersonOfficecode = $salepersonDetails['officecode'];

                    $insert_data[] = array(
                        'customer_id' => $policyDetail->customer_id,
                        'policy_id' => $policyDetail->policyId,
                        'created_date' => $datetime,
                        'policy_type' => $policyDetail->lobdata,
                        'notificationfile_name' => $this->notificationFile
                    );
//ROLE_QUALITY_OFFICER
                    $assignUser = DB::table('users')->select('id')->where('status', '1')->where('roles', 'like', "%ROLE_QUALITY_OFFICER%")->orderBy('id', 'desc')->first();
                    // $requestNo = substr("CRM-" . uniqid(date("Ymdhis")), 0, -12);
//                    $requestNo = "CRM-" . time() . substr(uniqid(2), 0, 4);
                    $requestNo =  "CRM-" .round(microtime(true)*1000);

                    $lineofbusiness = DB::table('line_of_business')->select('id')->where('status', '1')->where('title', 'like', "%" . $policyDetail->productName . "%")->orderBy('id', 'desc')->first();
                    $assinedbyUser = (count($salepersonIds) > 0) ? $salepersonIds[0]:46;
                    
                    //RENEWAL OFFICER FIND 
                    
                    $renewalOfficer = DB::table('users')->select('id','email')->where('status', '1')->where('roles', 'like', "%ROLE_RENEWAL_OFFICER%")->where('department', 'like', "%operation%")->orderBy('id', 'desc')->first();
                    
                    //FIND CORRESPONDING CLIENT RELATION OFFICER AND POLICY ADMIN
                    
                    
                    $renewalRequstArray = array(
                        'customer_id' => $policyDetail->customer_id,
                        'crm_request_id' => $requestNo,
                        'assigned_to' => $policyDetail->customer_management_user,
                        'user_id' => $policyDetail->customer_management_user,
                        'status' => 0,
                        'type' => 3,
                        'notification_start_date' => date('Y-m-d', strtotime('+10 days')),
                        'policy_sales_person' => (count($salepersonIds) > 0) ? $salepersonIds[0] : null,
                        'updated_date' => $datetime,
                        'crm_line_of_business' => $policyDetail->policy_type,
                        'renewal_policy_id' => $policyDetail->policyId,
                        'crm_product' => $policyDetail->product_id,
                        'policy_expiry_date' => $policyDetail->expirydate,
                        'expect_premium' => ($policyDetail->endorsementamount != '') ? floatval($policyDetail->gross_amount+$policyDetail->endorsementamount):$policyDetail->gross_amount,
                        'no_of_objects' => ($policyDetail->no_of_members != '') ? $policyDetail->no_of_members : 0,
                        'assigned_by' => ($policyDetail->assignedId !='') ? $policyDetail->assignedId :$assinedbyUser
                       
                    );

                    $customerArray[] = $policyDetail->customerName;

                    //Insert request details
                    $requestId = DB::table('crm_main_table')->insertGetId($renewalRequstArray);
                    if ($requestId > 0) {
                        $salepersonArray = $this->insertSalesperson($salepersonIds, $requestId, $activesalepersons);
                    }

                    //SEND MAIL TO CUSTOMER 

                    $this->customerMail($documentName, $policyDetail, $salepersonArray, $salepersonOfficecode, $renewalOfficer);
                    //Customer update area
                    DB::table('customers')->where('id', $policyDetail->customer_id)->update(array("updated_at"=>$datetime));
                    
                } catch (\Exception $e) {
                    \Log::info($e->getMessage());
                    $this->info('exception is happend' . $e->getMessage());
                    continue;
                }

                $existpolicyDetails = DB::table('operation_renewal_notification')->where('policy_id', $policyDetail->policyId)->select('id')->first();
                if ($existpolicyDetails && count(get_object_vars($existpolicyDetails)) > 0) {
                    continue;
                }
            }
        }
        if (!empty($insert_data)) {

            DB::table('operation_renewal_notification')->insert($insert_data);
        }
        $this->info('Renewal count down cron run successfully!');
        \Log::info('Renewal count down cron run successfully!');
    }

    /**
     * To create the notification pdf file of each customer
     * @param type $policydetails
     * @return type
     */
    private function createRenewalNotificationpdf($policydetails) {
        try {
            $filepath = base_path() . '/uploads/renewnotification';

            $policynumber = preg_replace('/[^A-Za-z0-9. - #]/', '', $policydetails->policynumber);
            $filename = 'renewalnotice' . '_' . $policynumber . "_" . date('Ymdhis') . '.pdf';
            $this->notificationFile = $filename;
            $returnHTML = view('pdfcheckhtml', compact('policydetails'))->render();

            $pdfObj = new TCPDF();

            $lg = Array();
            $lg['a_meta_charset'] = 'UTF-8';
            $lg['a_meta_dir'] = 'ltr';
            $lg['a_meta_language'] = 'ar';
            $lg['w_page'] = 'page';

// set some language-dependent strings (optional)
            $pdfObj::setLanguageArray($lg);

// ---------------------------------------------------------
// set font

            $pdfObj::setHeaderCallback(function ($pdf) {

                $image_file = base_path() . '/public/Images/' . 'Diamondheader.jpg';
                $pdf->Image($image_file, 10, 0, 2481, 200, 'JPG', '', 'T', true, 300, '', false, false, 0, true, false, true);
            });

// Custom Footer

            $pdfObj::setFooterCallback(function ($pdffoot) {

                $image_file = base_path() . '/public/Images/' . 'Diamondfooter.jpg';
                $pdffoot->Image($image_file, 10, 280, 2481, 200, 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, true);
            });

            $pdfObj::SetTitle('Renewal notice');
            $pdfObj::AddPage('P');
            $pdfObj::SetFont('dejavusans', '', 12);
            $pdfObj::writeHTML($returnHTML, true, false, true, false, '');
            $pdfObj::lastPage();
            $pdfObj::Output($filepath . '/' . $filename, 'F');
            $pdfObj::reset();
            return $filepath . '/' . $filename;
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
            //var_dump($e->getMessage());
        }
    }

    /**
     * 
     * @param type $documentName
     * @param type $policyDetail
     */
    private function customerMail($documentName, $policyDetail, $salepersonArray, $salepersonOfficecode, $renewalOfficer) {
        $template = 'emails.renewalnotification_customer';
        $filedata = array();
        
        $customers = Customer::with(['crmemails' => function ($query) {
                        $query->where('status', 1);
                        $query->where('type', '=','renewal');
                    }])->where('id', $policyDetail->customer_id)->first();

        if (($policyDetail->customerEmail != '' ||   $customers->crmemails->isNotEmpty()) && file_exists($documentName)) {
            $filedata[0]['filename'] = $documentName;
            $filedata[0]['mime'] = File::mimeType($documentName);
            $filedata[0]['as'] = $policyDetail->customerName . "_RENEWAL.pdf";
            $borfile = public_path() . "/BOR/BOR.docx";
            $filedata[1]['filename'] = $borfile;
            $filedata[1]['mime'] = File::mimeType($borfile);
            $filedata[1]['as'] = "BOR.docx";
            $maildetails['subject'] = $policyDetail->customerName . "/ YOUR " . $policyDetail->productName . " WITH " . $policyDetail->insurer_name . " DUE FOR RENEWAL  AS ON " . date('d/m/Y', strtotime($policyDetail->expirydate));
            $data['policyDetail'] = $policyDetail;
//            $maildetails['to'] = 'j.mani@dbroker.com';
            if ($customers && $customers->crmemails && $customers->crmemails->isNotEmpty()) {
                $emailArray = $customers->crmemails->pluck('email')->toArray();                
                $maildetails['to'] = array_unique($emailArray); 
            } else {
                $maildetails['to'] = $policyDetail->customerEmail; 
            }
           
            $maildetails['name'] = $policyDetail->customerName;
            $maildetails['attach'] = $filedata;
            $maildetails['hosttype'] = 'renewal';//For identify the sender email

            $maildetails['cc'][] = 'diamondoperations@dbroker.com.sa';
            $salesManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
            if ($salesManager && count(get_object_vars($salesManager)) > 0) {
                $maildetails['cc'][] = $salesManager->email;
            }
            if (count($salepersonArray) > 0) {

                foreach ($salepersonArray as $sname => $semail) {
                    $maildetails['cc'][] = $semail;
                }
            }

            $maildetails['cc'][] = 'b.alshaya@dbroker.com.sa';
//            $maildetails['cc'][] = 'm.alabdullatif@dbroker.com.sa';

            $operationManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            if ($operationManager && count(get_object_vars($operationManager)) > 0) {
                $maildetails['cc'][] = $operationManager->email;
            }
//            QUALITY OFFICERS EMAIL AREA
//            $qualityOfficers = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_QUALITY_OFFICER%")->orderBy('id', 'desc')->get();
//            if ($qualityOfficers && count($qualityOfficers) > 0) {
//                foreach ($qualityOfficers as $qname => $qemail) {
//                    $maildetails['cc'][] = $qemail->email;
//                }
//            }
            
                $maildetails['cc'][] = ($renewalOfficer)? $renewalOfficer->email :env('RENEWAL_CREATED_EMAIL');
                $maildetails['cc'][] = 'a.alanazi@dbroker.com.sa';
                

            if (in_array(2, $salepersonOfficecode)) {
                $salesManager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 2)->orderBy('id', 'desc')->first();
                if ($salesManager && count(get_object_vars($salesManager)) > 0) {
                    $maildetails['cc'][] = $salesManager->email;
                }
            }

            // EMAIL TO ASSIGNED BY
            if ($policyDetail->assignedby != '' && !in_array($policyDetail->assignedby,$maildetails['cc'])) {

                $maildetails['cc'][] = $policyDetail->assignedby;
            }
            
            //To accound handler customer_management_user
            
            if($policyDetail->customer_management_user != '') {
                $accountHandler = DB::table('users')->select('email')->where('status', '1')->where('id',$policyDetail->customer_management_user )->first(); 
                if ($accountHandler && count(get_object_vars($accountHandler)) > 0) {
                    $maildetails['cc'][] = $accountHandler->email;
                }
            }
            if($policyDetail->policy_admin != null) {
                $policyadmin = DB::table('users')->select('email')->where('status', '1')->where('id',$policyDetail->policy_admin )->first(); 
                if ($policyadmin && count(get_object_vars($policyadmin)) > 0) {
                    $maildetails['cc'][] = $policyadmin->email;
                }
            }


            $maildetails['template'] = $template;
            $maildetails['data'] = $data;
            $maildetails['replyto'] = 'diamondoperations@dbroker.com.sa';
            $maildetails['cc_data'] = $maildetails['cc'];
            
            
            $job = (new SendEmailJob($maildetails))
                    ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
        }
    }

    /**
     * To remove the previous notification details
     */
    private function removeOlderDetails() {

        $filepath = 'uploads/renewnotification';
        $oldRequestDetails = DB::table('operation_renewal_notification as re')
                        ->join('policies as p', 'p.id', '=', 're.policy_id')
                        ->whereRaw('DATEDIFF(p.end_date,now())<-30')->get();

        if (count($oldRequestDetails) > 0) {
            foreach ($oldRequestDetails as $oldReq) {
                if ($oldReq->notificationfile_name != null && file_exists($filepath . "/" . $oldReq->notificationfile_name)) {
                    unlink($filepath . "/" . $oldReq->notificationfile_name);
                }
            }
        }

        DB::table('operation_renewal_notification as re')
                ->join('policies as p', 'p.id', '=', 're.policy_id')
                ->whereRaw('DATEDIFF(p.end_date,now())<-30')->delete();
    }

    /**
     * 
     * @param type $policyId
     * @return type
     */
    private function findSaleperson($policyId) {
        $salepersonIds = array();
        $salepersonArray = array();
        $salespersonOfficeArray = array();

        $salepersonDetails = DB::table('policy_salesperson as sp')
                        ->join('policies as p', function ($join) use ($policyId) {
                            $join->on('p.id', '=', 'sp.policy_id');
                            $join->where('sp.policy_id', '=', $policyId);
                        })
                        ->join('users as u', 'u.id', '=', 'sp.salesperson_id')
                        ->where('sp.policy_id', $policyId)->select('u.email', 'u.name', 'u.id', 'u.office_flag')->get();
        foreach ($salepersonDetails as $saleperson) {
            $salepersonIds[] = $saleperson->id;
            $salespersonofficedetails = explode(',', $saleperson->office_flag);
            foreach ($salespersonofficedetails as $officecode) {
                $salespersonOfficeArray[$officecode] = $officecode;
            }
            if ($saleperson->email != '') {
                $salepersonArray[$saleperson->name] = $saleperson->email;
            }
        }

        return array('salepersondetails' => $salepersonArray, 'salepersonId' => $salepersonIds, 'officecode' => $salespersonOfficeArray);
    }

    /**
     * 
     * @param type $salepersonIds
     * @param type $requestId
     */
    private function insertSalesperson($salepersonIds, $requestId, $activesalepersonArray) {
        $insertArray = array();
        $dateTime = date('Y-m-d H:i');
        $createdSalepersonArray = [];
        foreach ($salepersonIds as $key => $saleperson) {

            if (in_array($saleperson, $activesalepersonArray)) {
               
                if (!in_array($saleperson, $createdSalepersonArray)) {
                    $insertArray[$key] = array('crm_id' => $requestId, 'salesperson_id' => $saleperson, 'created_date' => $dateTime);
                }
            } else {
                /*                 * ********************************************Replace non sales person to direct***************************************************************** */
 
                if (!in_array(46, $createdSalepersonArray)) {
                    $insertArray[$key] = array('crm_id' => $requestId, 'salesperson_id' => 46, 'created_date' => $dateTime);
                }
            }
        }
        if (count($insertArray) > 0) {
            DB::table('crm_request_saleperson')->insert($insertArray);
            $createdSalepersonArray = DB::table("crm_request_saleperson as sp")->join('users as u', 'u.id', '=', 'sp.salesperson_id')->where('crm_id',$requestId)->where('u.email',"!=","")->pluck('u.email', 'u.name')->toArray();
            \Log::info("Actual saleperson ids actual :" . json_encode($salepersonIds));
            \Log::info("Created saleperson ids are :" . json_encode($createdSalepersonArray));
            $this->info("Created saleperson are :" . json_encode($createdSalepersonArray));
        }
        return $createdSalepersonArray;
    }
}
