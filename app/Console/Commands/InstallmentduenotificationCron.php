<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Elibyy\TCPDF\Facades\TCPDF;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use File;

class InstallmentduenotificationCron extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Finance:installmentduenotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a notification email to the client to inform them about the next installment due detail.';
    public $installmentDetails = null;
    public $createdinvoice = null;
    public $financemanager = null;
    public $salesmanager = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
        $this->financemanager = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
        $this->salesmanager = DB::table('users')->select('email')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('office_flag', 1)->orderBy('id', 'desc')->first();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {

        $today = Carbon::now('Asia/Riyadh')->toDateString();

        $this->installmentDetails = \App\PolicyInstallment::query()
                ->select(
                        'policy_intallment.*'    // or the actual table name if different
                )
                ->selectRaw('DATEDIFF(due_date, ?) AS due_in_days', [$today])
                ->with([
                    'policy' => function ($q) {
                        $q->select('id', 'policy_number', 'policy_type', 'customer_id', 'insurer_id', 'product_id')
                        ->where('policy_status', 2);   // only active policies
                    },
                    'policy.customer' => function ($q) {
                        $q->select('id', 'name', 'email', 'customer_management_user');
                    },
                    'policy.customer.customerrelationofficer' => function ($q) {
                        $q->select('id', 'name', 'email');
                    },
                    'policy.insurer' => function ($q) {
                        $q->select('id', 'insurer_name', 'insurer_name_ar');
                    },
                    'policy.product' => function ($q) {
                        $q->select('id', 'product_name', 'product_name_ar');
                    },
                    'policy.customer.crmemails' => function ($q) {
                        $q->select('email','customer_id')
                        ->where('status', 1);
                    }
                ])
                ->where('paid_status', 0)
                ->where('installment_type', 1)
                ->whereDate('due_date', '>', $today)
                ->whereHas('policy', function ($q) {
                    $q->where('policy_status', 2);       // ensure only active policy installments
                })
                ->whereRaw("DATEDIFF(due_date, ?) <=?", [$today,15])
                ->orderBy('due_date', 'asc')           // earliest due date first
                ->get();

         
        foreach ($this->installmentDetails as $installment) {
            try {
                $email = data_get($installment, 'policy.customer.email');
                $customer = $installment->policy->customer ?? null;
                if (!$customer)
                    continue;
                $dueInDays = (int) $installment->due_in_days;

                if (!empty($email) && $dueInDays >= 1 && $dueInDays % 5 === 0) {

                    $filedata = array();
                    $maildetails = array();
                    if ($installment && $customer->crmemails && $customer->crmemails->isNotEmpty()) {
                        $emailArray = $customer->crmemails->pluck('email')->toArray();
                        $maildetails['to'] = array_unique($emailArray);
                    } else {
                        $maildetails['to'] = $installment->policy->customer->email;
                    }


                    $maildetails['name'] = $installment->policy->customer->name;
                    $installmentDetails = array();
                    $this->createdinvoice = null;
                    $installmentDetails['client_name'] = $installment->policy->customer->name;
                    $installmentDetails['duedate'] = date('d.m.Y', strtotime($installment->due_date));
                    $installmentDetails['policy_type'] = $installment->policy->product->product_name;
                    $installmentDetails['policy_type_ar'] = $installment->policy->product->product_name_ar;
                    $installmentDetails['insurance_company'] = $installment->policy->insurer->insurer_name;
                    $installmentDetails['insurance_company_ar'] = $installment->policy->insurer->insurer_name_ar;
                    $installmentDetails['installment_number'] = $installment->installment_number;
                    $installmentDetails['installment_date'] = date('d.m.Y', strtotime($installment->due_date));
                    $installmentDetails['amount_before_vat'] = number_format($installment->amount, 2);
                    $installmentDetails['vat_amount'] = number_format($installment->vat_amount, 2);
                    $installmentDetails['total_amount_due'] = number_format(($installment->amount + $installment->vat_amount), 2);
                    $installmentDetails['policyid'] = $installment->policy_id;
                    $installmentDetails['customer_id'] = $installment->policy->customer->id;
                    $installmentDetails['installment_id'] = $installment->id;
                    $installmentDetails['policy_number'] = $installment->policy->policy_number;
                    $filename = $this->generateInvoicetcpdf($installmentDetails);
                    $filedata[0]['filename'] = $filename;
                    $filedata[0]['mime'] = File::mimeType($filename);
                    $filedata[0]['as'] = "Invoice_{$installment->policy->policy_number}_{$installment->installment_number}.pdf";
                    $maildetails['attach'] = $filedata;
                    $maildetails['cc_data'] = array();

                    $maildetails['cc_data'] = ['finance@dbroker.com.sa'];
                    if (!empty($this->financemanager)) {
                        $maildetails['cc_data'][] = $this->financemanager->email;
                    }
                    if (!empty($this->salesmanager)) {
                        $maildetails['cc_data'][] = $this->salesmanager->email;
                    }
                     $email = optional(optional(optional($installment->policy)->customer)->customerrelationofficer)->email;

                    $times = $dueInDays / 5;

                    $term = '';
                    if ($times == 1) {
                        $term = "Last";
                    } elseif ($times == 2) {
                        $term = "Second";
                    } elseif ($times == 3) {
                        $term = "First";
                    }

                    $maildetails['subject'] = "{$term} Financial Claim Notice  – {$installment->policy->customer->name}-{$installment->policy->policy_number}";

                    $maildetails['data'] = $installmentDetails;

                    \App\Http\Classes\Clientemail::clientnotifications('invoicenotification', $maildetails);

                    \Log::info("The installment details were sent to the customer, {$installmentDetails['client_name']}, to notify them about the due amount for Policy {$installment->policy->policy_number}, installment {$installment->installment_number}, which is send on " . date('d-m-Y'));
                }
            } catch (\Exception $ex) {
                \Log::info($ex->getMessage() . " File:" . $ex->getFile() . " Line no:" . $ex->getLine());
                continue;
            }
        }
    }

    /**
     * To create the notification pdf file of each customer
     * @param type $policydetails
     * @return type
     */
    private function generateInvoicetcpdf($installmentdetails) {

        try {

            $filepath = base_path() . '/uploads/Invoices/' . $installmentdetails['customer_id'] . '/' . $installmentdetails['policyid'];
            \Log::info($filepath);
            File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
            $installmentnumber = preg_replace('/[^A-Za-z0-9. - #]/', '', $installmentdetails['installment_id']);
            $filename = 'installment' . '_' . $installmentnumber . "_" . date('Ymdhis') . '.pdf';
            $this->createdinvoice = $filename;

            PDF::loadView('Pdfslip/invoicepdf', $installmentdetails)
                    ->setPaper('a4', 'portrait')
                    ->save($filepath . '/' . $filename);

            return $filepath . '/' . $filename;
        } catch (\Exception $e) {
            \Log::info($e->getMessage() . " File:" . $e->getFile() . " Line no:" . $e->getLine());
//var_dump($e->getMessage());
        }
    }
}
