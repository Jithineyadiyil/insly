<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class operationslanotification extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'operationrequest:slaescalationnotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sla notification mail of the operation request';
    public $endorsementCrm = null;
    public $CRSdetails = [];
    public $COOdetails = [];
    public $PASdetails = [];
    public $MDdetails = [];
    public $QTYdetails = [];
    public $DSMdetails = [];

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
        $opertionSupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->orderBy('id')->first();
        if ($opertionSupervisor && isset($opertionSupervisor->id)) {

            $this->CRSdetails = [
                'name' => $opertionSupervisor->name,
                'email' => $opertionSupervisor->email
            ];
        }
        //Operation manager
        $operationManager = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
        if ($operationManager && isset($operationManager->id)) {

            $this->COOdetails = [
                'name' => $operationManager->name,
                'email' => $operationManager->email
            ];
        }
        $opertionPASupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id')->first();
        if ($opertionPASupervisor && isset($opertionPASupervisor->id)) {

            $this->PASdetails = [
                'name' => $opertionPASupervisor->name,
                'email' => $opertionPASupervisor->email
            ];
        }

        $managingdirector = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_MANAGEMENT_LEAD%")->orderBy('id')->first();
        if ($managingdirector && isset($managingdirector->id)) {

            $this->MDdetails = [
                'name' => $opertionPASupervisor->name,
                'email' => $opertionPASupervisor->email
            ];
        }



        $this->QTYdetails = [
            'name' => null,
            'email' => 'diamondquality@dbroker.com.sa'
        ];

        $salesandquality = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%sales%")->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id', 'desc')->first();
        if ($salesandquality && isset($salesandquality->id)) {

            $this->DSMdetails = [
                'name' => $salesandquality->name,
                'email' => $salesandquality->email
            ];
        }
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {

        try {
            /*             * *********************************************** CRO Related SLA START***************************************** */

            // If your DB session is already +03:00 you can use 'NOW()' and 'CURDATE()' directly.
// Otherwise use CONVERT_TZ:

            $nowExpr = "CONVERT_TZ(NOW(), @@session.time_zone, '+03:00')";
            $todayExpr = "DATE($nowExpr)";

            $latestSla = "
(
    SELECT s.entry_time
    FROM er_request_sla s
    WHERE s.req_id = r.id
    ORDER BY s.id DESC
    LIMIT 1
)
";

            $expr = "
(
  CASE
    WHEN c_start.is_business_day = 1 THEN GREATEST(
      TIMESTAMPDIFF(
        MINUTE,
        GREATEST($latestSla, CONCAT(DATE($latestSla),' 08:00:00')),
        LEAST($nowExpr,       CONCAT(DATE($latestSla),' 16:00:00'))
      ), 0)
    ELSE 0
  END
  +
  CASE
    WHEN $todayExpr <> DATE($latestSla) AND c_end.is_business_day = 1 THEN GREATEST(
      TIMESTAMPDIFF(
        MINUTE,
        CONCAT($todayExpr, ' 08:00:00'),
        LEAST($nowExpr,     CONCAT($todayExpr, ' 16:00:00'))
      ), 0)
    ELSE 0
  END
  +
  COALESCE((
    SELECT COUNT(*)*480 FROM calendar c_mid
    WHERE c_mid.d > DATE($latestSla)
      AND c_mid.d < $todayExpr
      AND c_mid.is_business_day = 1
  ),0)
)
";

            $this->endorsementCrm = DB::table('crm_endorsement as r')
                    ->join('users as u', 'u.id', '=', 'r.processed_by')
                    ->join('policies as p', 'p.id', '=', 'r.policy_id')
                    ->join('customers as c', 'c.id', '=', 'p.customer_id')
                    ->leftJoin('calendar as c_start', DB::raw('c_start.d'), '=', DB::raw("DATE($latestSla)"))
                    ->leftJoin('calendar as c_end', DB::raw('c_end.d'), '=', DB::raw($todayExpr))
                    ->select(
                            'r.id', 'r.status', 'r.assign_to', 'r.created_at', 'r.updated_at',
                            'u.name', 'u.email',
                            'r.request_id', 'r.policy_id',
                            'c.name as customername', 'c.id as customerId',
                            DB::raw("$latestSla AS latest_sla_entry"),
                            DB::raw("$expr AS business_minutes_since_sla"),
                            DB::raw("
        (
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar c
            WHERE c.d > DATE($latestSla)
              AND c.d < $todayExpr
        ) AS biz_days_between")
                    )
                    ->where('r.delete_status', '=', 0)
                    ->whereNotNull('r.processed_by')
                    ->whereIn('r.status', [1])
                    ->whereRaw("
        (
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar c
            WHERE c.d > DATE($latestSla)
              AND c.d < $todayExpr
        ) <= 5
    ")
                    ->orderBy('r.id', 'asc')
                    ->get();
            $this->croSlaNotificationsUnified();

            /*             * ***************************************************** CRO Related SLA END***************************************** */

            /*             * ** *********************************************** POLICY ADMIN Related SLA START***************************************** */



            $this->endorsementCrm = DB::table('crm_endorsement as r')
                    ->join('users as u', 'u.id', '=', 'r.processed_by')
                    ->join('users as cu', 'cu.id', '=', 'r.assign_to')
                    ->join('policies as p', 'p.id', '=', 'r.policy_id')
                    ->join('customers as c', 'c.id', '=', 'p.customer_id')
                    ->leftJoin('calendar as c_start', DB::raw('c_start.d'), '=', DB::raw("DATE($latestSla)"))
                    ->leftJoin('calendar as c_end', DB::raw('c_end.d'), '=', DB::raw($todayExpr))
                    ->select(
                            'r.id', 'r.status', 'r.assign_to', 'r.created_at', 'r.updated_at',
                            'u.name', 'u.email','cu.name as croname','cu.email as croemail',
                            'r.request_id', 'r.policy_id',
                            'c.name as customername', 'c.id as customerId',
                            DB::raw("$latestSla AS latest_sla_entry"),
                            DB::raw("$expr AS business_minutes_since_sla"),
                            DB::raw("
        (
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar c
            WHERE c.d > DATE($latestSla)
              AND c.d < $todayExpr
        ) AS biz_days_between")
                    )
                    ->where('r.delete_status', '=', 0)
                    ->whereNotNull('r.processed_by')
                    ->whereIn('r.status', [1, 2, 4, 5])
                    ->whereRaw("
        (
            SELECT COALESCE(SUM(is_business_day), 0)
            FROM calendar c
            WHERE c.d > DATE($latestSla)
              AND c.d < $todayExpr
        ) <= 5
    ")
                    ->orderBy('r.id', 'asc')
                    ->get();

            $this->croPolicyadminSlaNotificationsUnified();

            /*             * *********************************************** POLICY ADMIN Related SLA STOP***************************************** */
        } catch (\Exception $ex) {
            \Log::info($ex->getMessage());
        }
    }

    /**
     * Send CRO SLA notifications (unified: 30m, 1h, 1 business day)
     * Uses business_minutes_since_update computed in the query.
     */
    public function croSlaNotificationsUnified(): void {
        // Define your SLA bands once
        $rules = [
            ['min' => 30, 'max' => 60, 'text' => 'for 30 minutes', 'include_dsm' => false, 'include_crs' => false, 'include_md' => false, 'include_quality' => false, 'checkstatus' => [1]],
            ['min' => 60, 'max' => 90, 'text' => 'for 1 hour', 'include_dsm' => false, 'include_crs' => false, 'include_md' => false, 'include_quality' => false, 'checkstatus' => [1]],
            ['min' => 480, 'max' => 510, 'text' => 'for 1 business day', 'include_dsm' => false, 'include_crs' => false, 'include_md' => false, 'include_quality' => false, 'checkstatus' => [1]],
            ['min' => 960, 'max' => 990, 'text' => 'last 2 business days', 'include_dsm' => true, 'include_crs' => true, 'include_md' => false, 'include_quality' => false, 'checkstatus' => [1]],
            ['min' => 1440, 'max' => 1470, 'text' => 'last 3 business days', 'include_dsm' => true, 'include_crs' => true, 'include_md' => false, 'include_quality' => false, 'checkstatus' => [1]],
            ['min' => 1920, 'max' => 1950, 'text' => 'last 4 business days', 'include_dsm' => true, 'include_crs' => true, 'include_md' => true, 'include_quality' => true, 'checkstatus' => [1]]
        ];

        foreach ($this->endorsementCrm as $result) {
            try {
                // Guard needed fields on $result
                if (empty($result->email) || empty($result->name) || empty($result->request_id)) {
                    continue;
                }

                $mins = (int) $result->business_minutes_since_sla;
                $currentstatus = (int) $result->status;

                // Find which rule (if any) applies
                $matched = null;
                foreach ($rules as $r) {
                    if ($mins >= $r['min'] && $mins < $r['max'] && in_array($currentstatus, $r['checkstatus'])) {
                        $matched = $r;
                        break;
                    }
                }
                if (!$matched) {
                    continue; // not in any SLA window
                }

                // Build mail payload
                $maildetails = [
                    'to' => $result->email,
                    'name' => $result->name,
                    'subject' => "Escalation - endorsement request no: {$result->request_id} ",
                ];

                // CC list depends on the band (CRO+CRS, and optionally COO)
                $cc = [];
                if (!empty($this->CRSdetails['email']) && $matched['include_crs']) {
                    $cc[] = $this->CRSdetails['email'];
                }
                if (!empty($this->DSMdetails['email']) && $matched['include_dsm']) {
                    $cc[] = $this->DSMdetails['email'];
                }
                if (!empty($this->MDdetails['email']) && $matched['include_md']) {
                    $cc[] = $this->MDdetails['email'];
                }
                if (!empty($this->QTYdetails['email']) && $matched['include_quality']) {
                    $cc[] = $this->QTYdetails['email'];
                }
                // Remove duplicates and ensure we don't CC the "to" address
                $cc = array_values(array_unique(array_diff($cc, [$maildetails['to']])));
                if (!empty($cc)) {
                    $maildetails['cc_data'] = $cc;
                }

                // Templating data
                $customerUrl = route('customeroverview', ['customerId' => $result->customerId ?? $result->customer_id ?? null]);
                $requestUrl = route('overviewendorsementcrmrequest', ['policyId' => $result->policy_id, 'requestId' => $result->id]);
                
                $data = [
                    'customerUrl' => $customerUrl,
                    'periodtext' => $matched['text'],
                    'requestUrl' => $requestUrl,
                    'requestNo' => $result->request_id,
                    'createduser' => $maildetails['name']
                ];

                $maildetails['data'] = $data;
                // Send now (or dispatch a job if you prefer)

                \App\Http\Classes\Clientemail::clientnotifications('endorsementsla', $maildetails);
                // If you want to avoid re-sending on the next run, mark as notified here
                // e.g., write a tiny log table or flag on the record keyed by (request_id, band).  
            } catch (\Exception $ex) {
                \Log::info($ex->getMessage());
                continue;
            }
        }
    }

    public function croPolicyadminSlaNotificationsUnified(): void {
        $rules = [
            ['min' => 30, 'max' => 60, 'text' => 'last 30 minutes', 'include_coo' => false, 'include_crs' => false, 'include_pas' => false, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [2]],
            ['min' => 480, 'max' => 510, 'text' => 'last 1 business day', 'include_coo' => false, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [2]],
            ['min' => 1440, 'max' => 1470, 'text' => 'last 3 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [2]],
            ['min' => 1920, 'max' => 1950, 'text' => 'last 4 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => true, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [2]],
            ['min' => 2400, 'max' => 2430, 'text' => 'last 5 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => true, 'include_quality' => true, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [2]],
            ['min' => 1440, 'max' => 1470, 'text' => 'last 3 business days', 'include_coo' => false, 'include_crs' => false, 'include_pas' => false, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [4]],
            ['min' => 1920, 'max' => 1950, 'text' => 'last 4 business day', 'include_coo' => false, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [4]],
            ['min' => 2400, 'max' => 2430, 'text' => 'last 5 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => false, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [4]],
            ['min' => 2880, 'max' => 2910, 'text' => 'last 6 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => false, 'include_quality' => true, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [4]],
            ['min' => 3360, 'max' => 3390, 'text' => 'last 7 business days', 'include_coo' => true, 'include_crs' => false, 'include_pas' => true, 'include_md' => true, 'include_quality' => true, 'include_cro' => false,'include_dsm' => false, 'checkstatus' => [4]],
            ['min' => 960, 'max' => 990, 'text' => 'last 2 business days', 'include_coo' => false, 'include_crs' => false, 'include_pas' => false, 'include_md' => false, 'include_quality' => false, 'include_cro' => true, 'include_dsm' => true,'checkstatus' => [5]],
            ['min' => 1920, 'max' => 1950, 'text' => 'last 4 business days', 'include_coo' => false, 'include_crs' => false, 'include_pas' => false, 'include_md' => false, 'include_quality' => false, 'include_cro' => true,'include_dsm' => true, 'checkstatus' => [5]],
            ['min' => 2400, 'max' => 2430, 'text' => 'last 5 business days', 'include_coo' => false, 'include_crs' => false, 'include_pas' => false, 'include_md' => true, 'include_quality' => true, 'include_cro' => true,'include_dsm' => true, 'checkstatus' => [5]],
        ];

        foreach ($this->endorsementCrm as $result) {
            try {
                // Guard needed fields on $result
                if (empty($result->email) || empty($result->name) || empty($result->request_id)) {
                    continue;
                }

                $mins = (int) $result->business_minutes_since_sla;
                $currentstatus = (int) $result->status;

                // Find which rule (if any) applies
                $matched = null;
                foreach ($rules as $r) {
                    if ($mins >= $r['min'] && $mins < $r['max'] && in_array($currentstatus, $r['checkstatus'])) {
                        $matched = $r;
                        break;
                    }
                }
                if (!$matched) {
                    continue; // not in any SLA window
                }

                // Build mail payload
                if ($matched['include_cro']) {
                    $maildetails = [
                        'to' => $result->croemail,
                        'name' => $result->croname,
                        'subject' => "Escalation - endorsement request no: {$result->request_id} ",
                    ];
                } else {
                    $maildetails = [
                    'to' => $result->email,
                    'name' => $result->name,
                    'subject' => "Escalation - endorsement request no: {$result->request_id} ",
                ];
                }


                // CC list depends on the band (CRO+CRS, and optionally COO)
                $cc = [];
                if (!empty($this->PASdetails['email']) && $matched['include_pas']) {
                    $cc[] = $this->PASdetails['email'];
                }
                if (!empty($this->COOdetails['email']) && $matched['include_coo']) {
                    $cc[] = $this->COOdetails['email'];
                }

                if (!empty($this->MDdetails['email']) && $matched['include_md']) {
                    $cc[] = $this->MDdetails['email'];
                }
                if (!empty($this->QTYdetails['email']) && $matched['include_quality']) {
                    $cc[] = $this->QTYdetails['email'];
                }
                if (!empty($this->DSMdetails['email']) && $matched['include_dsm']) {
                    $cc[] = $this->DSMdetails['email'];
                }
                // Remove duplicates and ensure we don't CC the "to" address
                $cc = array_values(array_unique(array_diff($cc, [$maildetails['to']])));
                if (!empty($cc)) {
                    $maildetails['cc_data'] = $cc;
                }

                // Templating data
                $customerUrl = route('customeroverview', ['customerId' => $result->customerId ?? $result->customer_id ?? null]);
                $requestUrl = route('overviewendorsementcrmrequest', ['policyId' => $result->policy_id, 'requestId' => $result->id]);
                $data = [
                    'customerUrl' => $customerUrl,
                    'periodtext' => $matched['text'],
                    'requestUrl' => $requestUrl,
                    'requestNo' => $result->request_id,
                    'createduser' => $maildetails['name']
                ];
                $maildetails['data'] = $data;
                // Send now (or dispatch a job if you prefer)

                \App\Http\Classes\Clientemail::clientnotifications('endorsementsla', $maildetails);

                // If you want to avoid re-sending on the next run, mark as notified here
                // e.g., write a tiny log table or flag on the record keyed by (request_id, band).  
            } catch (\Exception $ex) {
                \Log::info($ex->getMessage());
                continue;
            }
        }
    }
}
