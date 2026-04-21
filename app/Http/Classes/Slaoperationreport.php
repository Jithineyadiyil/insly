<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Excel;
use PHPExcel_Style_Fill;
use Illuminate\Support\Facades\Log;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * To generate the slareport of the operation report
 *
 * 
 * @author j.mani
 */
class Slaoperationreport {

    protected $fromDate;
    protected $toDate;
    protected $customerId;
    protected $endorsementtype;

    public function __construct($fromDate = null, $toDate = null, $customerId = null, $endorsementtype =null) {

        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->customerId = $customerId;
        $this->endorsementtype = $endorsementtype;

    }

    public function download() {
        $fileName = 'sla_report_' . date('Ymd_His');

        return Excel::create($fileName, function ($excel) {

                    //  CALL SLA QUERY ONCE ONLY
                    $allRows = $this->slaRows();

                   
                     /*
                      |--------------------------------------------------------------------------
                      | SHEET 1: TOTAL SLA SUMMARY
                      |--------------------------------------------------------------------------
                     */
                    $excel->sheet('Total SLA Summary', function ($sheet) use ($allRows) {

                        $sheet->row(1, ['Request ID', 'Type'  ,'Policy', 'Customer', 'Total SLA (Days)']);

                        $grouped = $allRows->groupBy('req_id');
                        $i = 2;

                        foreach ($grouped as $reqId => $records) {

                            $total = 0;
                            $policynumber = '';
                            $requestnumber = '';
                            $customer = '';
                            foreach ($records as $r) {
                                if ($r->sla_days !== '-' && is_numeric($r->sla_days)) {
                                    $total += $r->sla_days;
                                }
                                $policynumber = $r->policy_number;
                                $requestnumber = $r->request_id;
                                $customer = $r->name;
                                $requestType = $this->getRequesttype($r->reqtype);
                            }

                            $sheet->row($i, [
                                $requestnumber,
                                $requestType,
                                $policynumber,
                                $customer,
                                number_format($total, 2)
                            ]);
                            $i++;
                        }
                    });
                    
                    
                    
                    
                    /*
                      |--------------------------------------------------------------------------
                      | SHEET 2: SLA DETAILS
                      |--------------------------------------------------------------------------
                     */
                    $excel->sheet('SLA Details', function ($sheet) use ($allRows) {

                        $sheet->row(1, ['Request ID', 'Type', 'created date','Policy', 'Customer', 'Status', 'Entry Time', 'Exit Time', 'Stay Time (Days)', 'SLA Breached?']);

                        $i = 2;
                        foreach ($allRows as $r) {

                            // SLA DAYS
                            $slaValue = ($r->sla_days === '-' ? null : floatval($r->sla_days));

                            // SLA LIMIT BASED ON STATUS
                            $limit = $this->getSlaLimit($r->new_status);

                            // Determine SLA breach
                            if ($limit === null) {
                                $breach = '-';   // terminal statuses
                            } elseif ($slaValue !== null && $slaValue > $limit) {
                                $breach = 'EXCEEDED';
                            } else {
                                $breach = 'OK';
                            }

                            $requesttype = $this->getRequesttype($r->reqtype);
                            $sheet->row($i, [
                                $r->request_id,
                                $requesttype,
                                $r->createddate,
                                $r->policy_number,
                                $r->name,
                                $r->status_title,
                                $r->entry_time,
                                $r->exit_time ?: '-',
                                ($r->sla_days === '-' ? '-' : number_format($r->sla_days, 2)),
                                $breach
                            ]);
                            // COLOR ROW IF BREACHED
                            if ($breach === 'EXCEEDED') {
                                $sheet->cells("A{$i}:I{$i}", function ($cells) {
                                    $cells->setBackground('#FF9999'); // light red
                                    $cells->setFontColor('#000000');
                                });
                            }
                            $i++;
                        }
                    });

                   

             
                })->download('xlsx');
    }

    /*
      |--------------------------------------------------------------------------
      | CORE QUERY: FETCH SLA ROWS WITH BUSINESS DAY LOGIC
      |--------------------------------------------------------------------------
     */

    private function slaRows() {
        return DB::table('er_request_sla as s')
                        ->join('crm_endorsement as ce', 'ce.id', '=', 's.req_id')
                        ->join('policies as p', 'p.id', '=', 'ce.policy_id')
                        ->join('customers as c', 'c.id', '=', 'p.customer_id')
                        ->select(
                                's.req_id',
                                'ce.request_id',
                                'p.policy_number',
                                'c.name',
                                'c.id as customerid',
                                's.new_status',
                                's.entry_time',
                                'ce.type as reqtype',
                                DB::raw("date(ce.created_at) as createddate"),
                                // exit time (next status)
                                DB::raw("(SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1) AS exit_time"),
                                'st.title AS status_title',
                                // SLA days WITH terminal-status rule
                                DB::raw("
CASE
    WHEN s.new_status IN (3,8,10,12,13,15)
    AND (SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1) IS NULL
        THEN '-'

    ELSE ROUND((
        CASE
            WHEN (
                SELECT is_business_day FROM calendar WHERE d = DATE(s.entry_time)
            ) = 1
            AND DATE(s.entry_time) = DATE(
                COALESCE(
                    (SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1),
                    NOW()
                )
            )
            THEN TIMESTAMPDIFF(HOUR, s.entry_time, COALESCE((SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1), NOW()))

            ELSE (
                (
                    SELECT COUNT(*)*24
                    FROM calendar c
                    WHERE c.d > DATE(s.entry_time)
                      AND c.d < DATE(COALESCE((SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1), NOW()))
                      AND c.is_business_day = 1
                )
                +
                CASE WHEN (SELECT is_business_day FROM calendar WHERE d = DATE(s.entry_time))=1
                    THEN (24 - HOUR(s.entry_time)) ELSE 0 END
                +
                CASE WHEN (SELECT is_business_day FROM calendar WHERE d = DATE(COALESCE((SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1), NOW())))=1
                    THEN HOUR(COALESCE((SELECT t1.entry_time FROM er_request_sla t1 WHERE t1.req_id=s.req_id AND t1.id>s.id ORDER BY t1.id LIMIT 1), NOW())) ELSE 0 END
            )
        END
    ) / 24, 2)
END AS sla_days
                ")
                        )
                        ->leftJoin('endorsement_crm_status as st', 'st.id', '=', 's.new_status')
                        ->when($this->customerId, function ($q) {
                            return $q->where('p.customer_id', '<=', $this->customerId);
                        })
                        ->when($this->endorsementtype, function ($q) {
                            return $q->where('ce.type', '=', $this->endorsementtype);
                        })
                        // date filter
                        ->when($this->fromDate, function ($q) {
                            return $q->whereDate('ce.created_at', '>=', $this->fromDate);
                        })
                        ->when($this->toDate, function ($q) {
                            return $q->whereDate('ce.created_at', '<=', $this->toDate);
                        })
                        
                        ->orderBy('s.req_id')
                        ->orderBy('s.id')
                        ->get();
    }
    
    private function getSlaLimit($status) {
        // terminal statuses → no SLA rule
        if (in_array($status, [3, 10, 12, 15])) {
            return null;
        }

        if (in_array($status, [1, 2])) {
            return 1;  // 1 business day
        }
        
        if (in_array($status, [4, 5])) {
            return 5;  // 1 business day
        }

        if ($status == 9) {
            return 30; // 30 business days
        }
        
        if ($status == 6) {
            return 3; // 30 business days
        }

        return 3; // default SLA
    }

    private function getRequesttype($typeid) {
        $typeArray = config("endorsement_crm_typedetails");
        return isset($typeArray[$typeid]) ? $typeArray[$typeid] : 'Unknown';
    }
}
