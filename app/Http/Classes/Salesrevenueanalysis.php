<?php

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;

/**
 * Description of Salesrevenueanalysis
 *
 * @author j.mani
 */
class Salesrevenueanalysis {

    public $firstarray;
    public $secondarray;
    public $thirdarray;

    public function __construct() {

        $this->firstarray = [
            "low" => [
                'title' => "1-500,000",
                'data' => [
                    'lost' => ["count" => 0, "amount" => 0],
                    'won' => ["count" => 0, "amount" => 0]
                ]
            ],
            "medium" => [
                'title' => "500001 up to 5M",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ],
            "high" => [
                'title' => "Above 5M",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ],
            "total" => [
                'title' => "Total",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ]
        ];

        $this->secondarray = [
            "general" => [
                'title' => "General",
                'data' => [
                    'lost' => ["count" => 0, "amount" => 0],
                    'won' => ["count" => 0, "amount" => 0]
                ]
            ],
            "medical" => [
                'title' => "Medical",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ],
            "motor" => [
                'title' => "Motor",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ],
            "total" => [
                'title' => "Total",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ]
        ];

        $this->thirdarray = [
            "new" => [
                'title' => "New",
                'data' => [
                    'lost' => ["count" => 0, "amount" => 0],
                    'won' => ["count" => 0, "amount" => 0]
                ]
            ],
            "renewal" => [
                'title' => "Renewal",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ],
            "total" => [
                'title' => "Total",
                'data' => [
                    'won' => ["count" => 0, "amount" => 0],
                    'lost' => ["count" => 0, "amount" => 0]
                ]
            ]
        ];
    }

    /**
     * 
     * @param type $startdate
     * @param type $enddate
     * @return type
     */
    public function createnewsalesanalysisArray($startdate = '', $enddate = '') {


        $transactions = DB::table('crm_main_table')
                ->select(
                        DB::raw("
            CASE 
                WHEN expect_premium BETWEEN 0 AND 500000 THEN 'Low'
                WHEN expect_premium BETWEEN 500001 AND 5000000 THEN 'Medium'
                ELSE 'High'
            END AS amount_group
        "),
                        'status',
                        DB::raw('COUNT(*) AS total_request'),
                        DB::raw('SUM(expect_premium) AS total_amount') // Fixed column name
                )
                ->where('type', '=', 1)
                ->whereIn('status', [7, 9, 10, 13]);

// Handle Date Filtering
        if (!empty($startdate) && !empty($enddate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);
        } elseif (!empty($startdate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $transactions->where('created_date', '>=', $startdate . "  00:00");
        } elseif (!empty($enddate)) {
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->where('created_date', '<=', $enddate . " 23.59");
        } else {
            $startdate = date('Y-m-01'); // First day of the month in correct format
            $enddate = date('Y-m-t');   // Last day of the month in correct format
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);

            //$transactions->whereBetween('created_date', ["2024-06-01 00:00", "2025-02-28 23.59"]);
        }

// Finalizing Query
        $transactions = $transactions->groupBy('amount_group', 'status')
                ->orderBy('amount_group')
                ->orderBy('status')
                ->get();

        $this->makeMainarray($transactions);
    }

    /**
     * 
     * @param type $startdate
     * @param type $enddate
     * @return type
     */
    public function createProductwiseArray($startdate = '', $enddate = '') {
        $transactions = DB::table('crm_main_table')
                ->select(
                        DB::raw("
            CASE 
                WHEN crm_line_of_business = 2 THEN 'medical'
                WHEN crm_line_of_business = 3 THEN 'motor'
                ELSE 'general'
            END AS business_group
        "),
                        'status',
                        DB::raw('COUNT(*) AS total_request'),
                        DB::raw('SUM(expect_premium) AS total_amount') // Fixed column name
                )
                ->where('type', '=', 1)
                ->whereIn('status', [7, 9, 10, 13]);

// Handle Date Filtering
        if (!empty($startdate) && !empty($enddate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);
        } elseif (!empty($startdate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $transactions->where('created_date', '>=', $startdate . "  00:00");
        } elseif (!empty($enddate)) {
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->where('created_date', '<=', $enddate . " 23.59");
        } else {
            $startdate = date('Y-m-01'); // First day of the month in correct format
            $enddate = date('Y-m-t');   // Last day of the month in correct format
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);

            //$transactions->whereBetween('created_date', ["2024-06-01 00:00", "2025-02-28 23.59"]);
        }

// Finalizing Query
        $transactions = $transactions->groupBy('business_group', 'status')
                ->orderBy('business_group')
                ->orderBy('status')
                ->get();

        $this->makeMainarray($transactions, 2);
    }

    /**
     * 
     * @param type $startdate
     * @param type $enddate
     */
    public function createrenewalanalysisArray($startdate = '', $enddate = '') {

        $transactions = DB::table('crm_main_table')
                ->select(DB::raw("
            CASE 
                WHEN type = 1 THEN 'new'
                ELSE 'renewal'
            END AS business_group
        "),
                        'status',
                        'type',
                        DB::raw('COUNT(*) AS total_request'),
                        DB::raw('SUM(expect_premium) AS total_amount') // Fixed column name
                )
                ->whereIn('status', [7, 9, 10, 13]);

// Handle Date Filtering
        if (!empty($startdate) && !empty($enddate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);
        } elseif (!empty($startdate)) {
            $startdate = date("Y-m-d", strtotime($startdate));
            $transactions->where('created_date', '>=', $startdate . "  00:00");
        } elseif (!empty($enddate)) {
            $enddate = date("Y-m-d", strtotime($enddate));
            $transactions->where('created_date', '<=', $enddate . " 23.59");
        } else {
            $startdate = date('Y-m-01'); // First day of the month in correct format
            $enddate = date('Y-m-t');   // Last day of the month in correct format
            $transactions->whereBetween('created_date', [$startdate . "  00:00", $enddate . " 23.59"]);

            //$transactions->whereBetween('created_date', ["2024-06-01 00:00", "2025-02-28 23.59"]);
        }

// Finalizing Query
        $transactions = $transactions->groupBy('business_group', 'status')
                ->orderBy('business_group')
                ->orderBy('status')
                ->get();
        $this->makeMainarray($transactions, 3);
    }

    /**
     * 
     * @param type $resultarray
     * @param type $type
     */
    private function makeMainarray($resultarray, $type = 1) {
        foreach ($resultarray as $result) {
            $group = strtolower($type == 1 ? $result->amount_group : $result->business_group);
            $key = ($result->status == 10) ? 'lost' : 'won'; // Determine category
            // Select the appropriate array to update
            if ($type == 1) {
                if (!isset($this->firstarray[$group])) {
                    continue; // Skip if group doesn't exist
                }
                $this->updateData($this->firstarray[$group], $result->status, $result->total_request, $result->total_amount);
                $this->firstarray['total']['data'][$key]["count"] += $result->total_request;
                $this->firstarray['total']['data'][$key]["amount"] += $result->total_amount;
            } else if ($type == 2) {
                if (!isset($this->secondarray[$group])) {
                    continue; // Skip if group doesn't exist
                }

                $this->updateData($this->secondarray[$group], $result->status, $result->total_request, $result->total_amount);
                $this->secondarray['total']['data'][$key]["count"] += $result->total_request;
                $this->secondarray['total']['data'][$key]["amount"] += $result->total_amount;
            } else {

                if (!isset($this->thirdarray[$group])) {
                    continue; // Skip if group doesn't exist
                }

                $this->updateData($this->thirdarray[$group], $result->status, $result->total_request, $result->total_amount);
                $this->thirdarray['total']['data'][$key]["count"] += $result->total_request;
                $this->thirdarray['total']['data'][$key]["amount"] += $result->total_amount;
            }
        }
    }

    /**
     * 
     * @param type $array
     * @param type $status
     * @param type $totalRequest
     * @param type $totalAmount
     */
    private function updateData(&$array, $status, $totalRequest, $totalAmount) {
        $key = ($status == 10) ? 'lost' : 'won'; // Choose lost or won based on status
        $array['data'][$key]["count"] += $totalRequest;
        $array['data'][$key]["amount"] += $totalAmount;
    }
}
