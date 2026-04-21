<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class complaintpendingwithclient extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'complaint:pendingwithclientnotification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Send an email to the customer if the complaint status has been 'Pending with Client' for the last 3 business days";
    public $complaints = null;
    public $opertionSupervisorarray = [];
    public $operationManagerArray = [];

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
        $opertionSupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->orderBy('id')->first();
        if ($opertionSupervisor && isset($opertionSupervisor->id)) {

            $this->opertionSupervisorarray = [
                'name' => $opertionSupervisor->name,
                'email' => $opertionSupervisor->email
            ];
        }
        //operationmanager
        $operationManager = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
        if ($operationManager && isset($operationManager->id)) {

            $this->operationManagerArray = [
                'name' => $operationManager->name,
                'email' => $operationManager->email
            ];
        }
        //fetch all the complaint that has been pending with client for last 3 business days 
        $this->complaints = DB::table('complaints_sla as m')
                ->leftJoin('policy_complaints as pc', 'pc.id', '=', 'm.complaint_id')
                ->select(
                        'm.new_status',
                        'm.entry_time',
                        'm.complaint_id',
                        DB::raw("
        (
            (
                CASE
                    -- CASE 1: SAME BUSINESS DAY
                    WHEN (
                        SELECT is_business_day FROM calendar WHERE d = DATE(m.entry_time)
                    ) = 1
                    AND DATE(m.entry_time) = DATE(NOW())
                    THEN (
                        GREATEST(
                            0,
                            LEAST(TIME_TO_SEC(TIME(NOW())), TIME_TO_SEC('16:00:00')) 
                            -
                            GREATEST(TIME_TO_SEC(TIME(m.entry_time)), TIME_TO_SEC('08:00:00'))
                        ) / 3600
                    )

                    -- CASE 2: MULTIPLE BUSINESS DAYS
                    ELSE (

                        -- Full business days * 8 hours
                        (
                            SELECT COUNT(*) * 8
                            FROM calendar c
                            WHERE c.d > DATE(m.entry_time)
                              AND c.d < DATE(NOW())
                              AND c.is_business_day = 1
                        )

                        +

                        -- Start-day partial hours
                        CASE
                            WHEN (
                                SELECT is_business_day FROM calendar WHERE d = DATE(m.entry_time)
                            ) = 1
                            THEN (
                                GREATEST(
                                    0,
                                    TIME_TO_SEC('16:00:00')
                                    -
                                    GREATEST(TIME_TO_SEC(TIME(m.entry_time)), TIME_TO_SEC('08:00:00'))
                                ) / 3600
                            )
                            ELSE 0
                        END

                        +

                        -- End-day partial hours
                        CASE
                            WHEN (
                                SELECT is_business_day FROM calendar WHERE d = DATE(NOW())
                            ) = 1
                            THEN (
                                GREATEST(
                                    0,
                                    LEAST(TIME_TO_SEC(TIME(NOW())), TIME_TO_SEC('16:00:00'))
                                    -
                                    TIME_TO_SEC('08:00:00')
                                ) / 3600
                            )
                            ELSE 0
                        END
                    )
                END
            ) / 8   -- Convert business hours → business days
        ) AS diff_business_days
        ")
                )
                ->where('m.new_status', '=', 4)
                ->where('pc.request_status', 4)
                ->orderBy('m.id', 'DESC')
                ->get();

        foreach ($this->complaints as $complaints) {

            $roundvalue = ROUND($complaints->diff_business_days, 2);
            $complaintObj = \App\policyComplaint::find($complaints->complaint_id);

            if ($roundvalue > 2 && $roundvalue <= 3 && $complaintObj->createduser->user_type == 'customer') {
                $data = array();
                $maildetails = array();
                $data['createduser'] = $complaintObj->createduser->name;
                $data['url'] = route('complaintoverview', $complaints->complaint_id);
                $data['complaintno'] = $complaints->complaint_id;
                $data['lastupdate'] = date('d.m.Y H:i',strtotime($complaints->entry_time));
                $maildetails['to'] = $complaintObj->createduser->email;
                $maildetails['name'] = $complaintObj->createduser->name;
                $maildetails['subject'] = "Reminder – Complaint– {$complaints->complaint_id}";
                if (!empty($this->opertionSupervisorarray)) {
                    $maildetails['cc_data'][] = $this->opertionSupervisorarray['email'];
                }

                \App\Http\Classes\Clientemail::clientnotifications('complaintpendingwithclient', $maildetails);
            }
        }
    }
}
