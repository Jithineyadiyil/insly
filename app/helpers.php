<?php

use Illuminate\Support\Facades\Mail;

function sendDibEmail($maidetails, $data, $template = null) {

    if ($maidetails['to'] == 'operationperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.OPERATION');
    } elseif ($maidetails['to'] == 'technicalperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.TECHNICAL');
    } elseif ($maidetails['to'] == 'salesperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.SALES');
    }
    if (array_key_exists("cc_data", $maidetails) && $maidetails['cc_data'] != '') {
        $cc = array_unique($maidetails['cc_data']);
        $maidetails["cc_data"] = array_values(array_diff($cc, array($maidetails['to'])));
    }

    Mail::send($template, $data, function ($message) use ($maidetails) {
        $message->to($maidetails['to'], $maidetails['name'])->subject
                ($maidetails['subject']);
        if (array_key_exists("cc_data", $maidetails) && $maidetails['cc_data'] != '') {
            $message->cc($maidetails['cc_data']);
        }
        $message->from(config('mailaliases.FROM_ADDRESS'), config('mailaliases.FROM_NAME'));
    });
}

function getMonthlist() {
    $data = [
        '1' => 'Jan',
        '2' => 'Feb',
        '3' => 'Mar',
        '4' => 'Apr',
        '5' => 'May',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Aug',
        '9' => 'Sept',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Dec',
    ];

    return $data;
}

function findRoundInt($val) {
    $roundVal = 0;
    if ($val <= 0) {
        $roundVal = 0;
    } else {

        $roundVal = round($val / 10) * 10;
    }

    return $roundVal;
}

function getCreditlifepolicy($startDate, $endDate) {
    // \DB::table('exceptional_dates')->select('*')->get(); 

    $policyDetails = \DB::table('policy_intallment as im')
                    ->join('policies as p', function ($join) {
                        $join->on('im.policy_id', '=', 'p.id');
                        $join->whereIn('p.policy_status', [2, 4, 5]);
                        $join->where('im.installment_type', '=', 3);
                    })
                    ->leftJoin('policy_commission as pc', function ($leftjoin) {
                        $leftjoin->on('pc.installment_id', '=', 'im.id');
                        $leftjoin->where('pc.distributor_type', '=', 'diamond');
                    })
                    ->select(DB::raw('sum(im.amount) as premiumAmount'), DB::raw('sum(pc.amount) as commissionAmount'), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life' else 'General'  end) AS policyType"), 'p.policy_type')
                    ->where('im.due_date', '>=', $startDate)->where('im.due_date', '<=', $endDate)->where('p.policy_type', '=', '4')->groupBy('p.policy_type')->first();

    return $policyDetails;
}

/**
 * 
 * @param type $startDate
 * @param type $endDate
 * @return type
 */
function getSalesCollection() {
    $month = date("n");
    $year = date('Y');
    $startDate = date("Y-m-d", strtotime($year . "-" . $month . "-01"));
    $endDate = date("Y-m-t", strtotime($startDate));

    $targetArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
    $targetDetails = \DB::table('dpib_sales_target as t')->where('month', $month)->where('year', $year)->get();

    $monthlyDetails = array(1 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'General', 'target' => 0, 'commission_target' => 0), 2 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Medical', 'target' => 0, 'commission_target' => 0), 3 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Motor', 'target' => 0, 'commission_target' => 0), 4 => array('policyamount' => 0, 'endorsementamount' => 0, 'commissionAmount' => 0, 'Type' => 'Life', 'target' => 0, 'commission_target' => 0));
    $amountArray = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);

//        $policyDetails = DB::table('policies as p')
//                        ->join('policy_intallment as im', function($ejoin) {
//                            $ejoin->on('p.id', '=', 'im.policy_id');
//                            $ejoin->where('im.installment_type', '=', 1);
//                        })
//                        ->leftJoin('policy_commission as pc', function($leftjoin) {
//                            $leftjoin->on('pc.installment_id', '=', 'im.id');
//                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
//                        })
//                        ->select(DB::raw('sum(p.gross_amount) as premiumAmount'), DB::raw('sum(pc.amount) as commissionAmount'), DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' else 'General'  end) AS policyType"), 'p.policy_type',DB::raw('select sum(pc.amount) as '))
//                        ->whereIn('p.policy_status', [2, 4, 5])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->groupBy('p.policy_type')->get();

    $policyDetails = \DB::table('policies as p')
                    ->select(\DB::raw('sum(p.gross_amount) as premiumAmount'), \DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life'  else 'General'  end) AS policyType"), 'p.policy_type', \DB::raw('sum((select sum(pc.amount)  from policy_commission as pc where pc.policy_id=p.id and pc.distributor_type="diamond")) as commissionAmount'))
                    ->whereIn('p.policy_status', [2])->whereIn('p.policy_type', [1, 2, 3])->where('p.issue_date', '>=', $startDate)->where('p.issue_date', '<=', $endDate)->where('p.policy_type', '!=', '4')->groupBy('p.policy_type')->get();

    if ($policyDetails) {

        foreach ($policyDetails as $details) {
            $monthlyDetails[$details->policy_type]['policyamount'] = $details->premiumAmount;
            $monthlyDetails[$details->policy_type]['commissionAmount'] = $details->commissionAmount;
            $monthlyDetails[$details->policy_type]['Type'] = $details->policyType;
            $amountArray[$details->policy_type] = $details->premiumAmount;
        }
    }
    $lifecategoryPolicies = getCreditlifepolicy($startDate, $endDate);

    if ($lifecategoryPolicies) {
        $monthlyDetails[4]['policyamount'] = $lifecategoryPolicies->premiumAmount;
        $monthlyDetails[4]['commissionAmount'] = $lifecategoryPolicies->commissionAmount;
        $monthlyDetails[4]['Type'] = $lifecategoryPolicies->policyType;
        $amountArray[4] = $lifecategoryPolicies->premiumAmount;
    }


    $endorsementDetails = \DB::table('policy_intallment as im')
                    ->join('policy_endorsement as pe', function ($ejoin) {
                        $ejoin->on('pe.id', '=', 'im.endorsement_id');
                        $ejoin->where('pe.endorsement_status', 2);
                        $ejoin->where('im.installment_type', '=', 2);
                    })
                    ->join('policies as p', function ($join) {
                        $join->on('im.policy_id', '=', 'p.id');
                        $join->whereIn('p.policy_status', [2, 4, 5]);
                    })
                    ->leftJoin('policy_commission as pc', function ($leftjoin) {
                        $leftjoin->on('pc.installment_id', '=', 'im.id');
                        $leftjoin->where('pc.distributor_type', '=', 'diamond');
                    })
                    ->select(DB::raw('sum(pe.amount) as premiumAmount'), \DB::raw('sum(pc.amount) as commissionAmount'), \DB::raw("(case p.policy_type  when '3' then 'Motor' when '2' then 'Medical' when '4' then 'Life'  else 'General'  end) AS policyType"), 'p.policy_type')
                    ->where('pe.issue_date', '>=', $startDate)->where('pe.issue_date', '<=', $endDate)->groupBy('p.policy_type')->get();

    if ($endorsementDetails) {

        foreach ($endorsementDetails as $enddetails) {
            $monthlyDetails[$enddetails->policy_type]['endorsementamount'] = $enddetails->premiumAmount;
            $monthlyDetails[$enddetails->policy_type]['commissionAmount'] = $monthlyDetails[$enddetails->policy_type]['commissionAmount'] + $enddetails->commissionAmount;
            $amountArray[$enddetails->policy_type] = $amountArray[$enddetails->policy_type] + $enddetails->premiumAmount;
        }
    }

    foreach ($targetDetails as $targetDetail) {
        $targetArray[$targetDetail->sales_type] = floor($targetDetail->amount);
        $monthlyDetails[$targetDetail->sales_type]['target'] = $targetDetail->amount;
        $monthlyDetails[$targetDetail->sales_type]['commission_target'] = $targetDetail->commission;
    }

    return array('monthlyDetails' => $monthlyDetails, 'amountDetails' => $amountArray, 'target' => $targetArray);
}

/**
 * Crm request status button reply 
 * @param type $currentStatus
 * @param type $createdUser
 * @return array
 */
function displayStausButton($currentStatus, $createdUser, $noOfobject = 6) {
    //'open', 'under process', 'technical review', 'approved submissions', 'quote uploaded', 'revise quotation', 'request policy', 'policy uploaded', 'reject', 'completed', 'lost', 'pending with sales', 'pending with client','under issuance'   
    $statusArray = array();
    $statusDetails = config('crm_statusdetails');
    switch ($currentStatus) {

        case 0 : case 1 :
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_QUALITY_MANAGER', Auth::user()->roles)) {

                $statusArray[2] = 'Send to technical';
                $statusArray[10] = $statusDetails[10];
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
                $statusArray = array('4' => $statusDetails[4], '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12]);
            } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
                if ($noOfobject <= 5) {
                    $statusArray[10] = $statusArray[10];
                } else {
                    $statusArray[2] = 'Send to technical';
                    $statusArray[10] = $statusDetails[10];
                }
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array();
            } else {
                $statusArray = array();
            }


            break;

        case 2 :

            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray[10] = $statusDetails[10];
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '8' => $statusDetails[8], '11' => $statusDetails[11], '12' => $statusDetails[12]);
            } else {
                $statusArray = array();
            }
            break;
        case 3 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray[10] = $statusDetails[10];
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('4' => $statusDetails[4], '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;
        case 4 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('5' => $statusDetails[5], '6' => $statusDetails[6], '10' => $statusDetails[10], '12' => $statusDetails[12]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;

        case 5 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('10' => $statusDetails[10]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '4' => $statusDetails[4], '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;
        case 6 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('10' => $statusDetails[10]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;
        case 7 : case 9 :
            $statusArray = array();
            break;
        case 8 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('2' => 'Send to technical', '10' => $statusDetails[10], '12' => $statusDetails[12]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }

            break;
        case 10 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles))) {
                $statusArray = array('2' => 'Send to technical');
            } else {
                $statusArray = array();
            }
            break;

        case 11 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('2' => 'Send to technical', '5' => $statusDetails[5], '6' => $statusDetails[6], '10' => $statusDetails[10], '12' => $statusDetails[12]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '8' => $statusDetails[8], '10' => $statusDetails[10], '12' => $statusDetails[12], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;
        case 12 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('2' => 'Send to technical', '5' => $statusDetails[5], '6' => $statusDetails[6], '10' => $statusDetails[10]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('3' => 'Approve', '8' => $statusDetails[8], '10' => $statusDetails[10], '11' => $statusDetails[11], '13' => $statusDetails[13]);
            } else {
                $statusArray = array();
            }
            break;
        case 13 :
            if ((in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles))) {
                $statusArray = array('10' => $statusDetails[10]);
            } else if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) {
                $statusArray = array('7' => $statusDetails[7], '10' => $statusDetails[10], '11' => $statusDetails[11], '12' => $statusDetails[12]);
            } else {
                $statusArray = array();
            }
            break;
    }

    return $statusArray;
}

/**
 * To send email
 * @param string $to
 * @param string $data
 */
function send_notification_email($maidetails, $data, $template = null) {
    //New quote request is raised

    if ($maidetails['to'] == 'operationperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.OPERATION');
    } elseif ($maidetails['to'] == 'technicalperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.TECHNICAL');
    } elseif ($maidetails['to'] == 'salesperson@dbroker.com.sa') {
        $maidetails['to'] = config('mailaliases.SALES');
    }
    if (array_key_exists("cc_data", $maidetails) && $maidetails['cc_data'] != '') {
        $cc = array_unique($maidetails['cc_data']);
        $maidetails["cc_data"] = array_values(array_diff($cc, array($maidetails['to'])));
    }


    Mail::send($template, $data, function ($message) use ($maidetails) {
        $message->to($maidetails['to'], $maidetails['name'])->subject
                ($maidetails['subject']);
        if (array_key_exists("cc_data", $maidetails) && $maidetails['cc_data'] != '') {
            foreach ($maidetails["cc_data"] as $bccdata) {
                if ($bccdata == 'operationperson@dbroker.com.sa') {

                    $message->cc(config('mailaliases.OPERATION'));
                } else if ($bccdata == 'technicalperson@dbroker.com.sa') {

                    $message->cc(config('mailaliases.TECHNICAL'));
                } else if ($bccdata == 'salesperson@dbroker.com.sa') {
                    $message->cc(config('mailaliases.SALES'));
                } else {
                    $message->cc($bccdata);
                }
            }
        }


        $message->from(config('mailaliases.FROM_ADDRESS'), config('mailaliases.FROM_NAME'));
    });
}

/**
 * 
 * @param type $jsdate
 * @return type
 */
function js2PhpTime($jsdate) {
    $ret = '';
    if (preg_match('@(\d+)/(\d+)/(\d+)\s+(\d+):(\d+)@', $jsdate, $matches) == 1) {
        $ret = mktime($matches[4], $matches[5], 0, $matches[1], $matches[2], $matches[3]);
        //echo $matches[4] ."-". $matches[5] ."-". 0  ."-". $matches[1] ."-". $matches[2] ."-". $matches[3];
    } else if (preg_match('@(\d+)/(\d+)/(\d+)@', $jsdate, $matches) == 1) {
        $ret = mktime(0, 0, 0, $matches[1], $matches[2], $matches[3]);
        //echo 0 ."-". 0 ."-". 0 ."-". $matches[1] ."-". $matches[2] ."-". $matches[3];
    }
    return $ret;
}

/**
 * 
 * @param type $phpDate
 * @return type
 */
function php2JsTime($phpDate) {
    //echo $phpDate;
    //return "/Date(" . $phpDate*1000 . ")/";
    return date("m/d/Y H:i", $phpDate);
}

/**
 * 
 * @param type $phpDate
 * @return type
 */
function php2MySqlTime($phpDate) {
    return date("Y-m-d H:i:s", $phpDate);
}

/**
 * 
 * @param type $sqlDate
 * @return type
 */
function mySql2PhpTime($sqlDate) {
    $arr = date_parse($sqlDate);
    return mktime($arr["hour"], $arr["minute"], $arr["second"], $arr["month"], $arr["day"], $arr["year"]);
}

/**
 * 
 * @return type
 */
function activesalespersonList() {
    if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles)) {
        $adminFlag = true;
    } else {
        $adminFlag = false;
    }

    $query = DB::table('users as u')->join('dib_salesperson_targets as t', 't.user_id', '=', 'u.id')->where('u.status', '1')->where('u.department', '=', 'sales');

    if (!$adminFlag) {
        $query->where('u.id', Auth::user()->id);
    }
    $salesperson = $query->orderBy('u.name')->groupby('t.user_id')->pluck('name', 'id')->toArray();
    return $salesperson;
}

/**
 * 
 * @return type
 */
function cityDetails() {
    $allCities = DB::table('dib_cities')->select('*')->get();
    $cityArray = [];
    foreach ($allCities as $cities) {
        $cityArray[$cities->province][] = array('id' => $cities->id, 'city' => $cities->city);
    }
    return $cityArray;
}

function isValidDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

if (!function_exists('exportLogentry')) {

    function exportLogentry($type, $filename) {
        $exportlogentry['report_type'] = $type;
        $exportlogentry['downloadfile'] = $filename;
        $exportlogentry['download_time'] = date("Y-m-d H:i:s");
        $exportlogentry['user_id'] = Auth::user()->id;

        DB::table('dib_export_log')->insert($exportlogentry);
    }

}


if (!function_exists('generateWheredetails')) {

    function generateWheredetails($conditionFilter, $queryobj) {
        ksort($conditionFilter);
        if ($conditionFilter && count($conditionFilter) > 0) {
            foreach ($conditionFilter as $key => $conditionval) {
                switch ($key) {
                    case 'betweenCondition':
                        foreach ($conditionval as $betKey => $betVal) {
                            $queryobj->whereBetween($betKey, [$betVal[0], $betVal[1]]);
                        }

                        break;
                    case 'inCondition':
                        foreach ($conditionval as $inKey => $inVal) {
                            $queryobj->whereIn($inKey, json_decode($inVal));
                        }

                        break;
                    case 'wheredate':
                        $queryobj->whereDate(json_decode($conditionval));
                        break;
                    case 'whereraw':
                        $whererawArray = json_decode($conditionval);
                        foreach ($whererawArray as $betKey => $betVal) {
                            $queryobj->whereRaw($betVal);
                        }
                        break;
                    case 'orWhere':
                        $queryobj->orWhere(json_decode($conditionval));
                        break;
                    case 'xorwhere':
                        $queryobj->orWhere(json_decode($conditionval));
                        break;
                    default:
                        $queryobj->where(json_decode($conditionval));
                }
            }
        }
        return $queryobj;
    }

}
