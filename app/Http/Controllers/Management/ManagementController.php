<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Http\Controllers\Controller;
use Session;
use Mail;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;

class ManagementController extends Controller {

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function managementBoard($clearflag = 1) {
        $dashboardDetails = $this->currentMonthDetailsTechnical();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $formData = [];
        if ($clearflag == 1) {
            Session::forget('customerfilter_' . Auth::user()->id);
        }

        $whereArray = [];
        $sessionData = Session::get('customerfilter_' . Auth::user()->id);
        if ($sessionData != '') {
            $whereArray = json_decode($sessionData, true);
            $formData = json_decode(Session::get('customerfilterform_' . Auth::user()->id), true);
        }


        $query = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id');

        if (count($whereArray) > 0) {
            $query->where($whereArray);
        }
        $customerData = $query->orderBy('c.updated_at', 'desc')
                ->groupby('c.id')
                ->select('c.*', 'ca.*', 'p.id as policyId', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', DB::raw('(select count(dp.id) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyCount '), DB::raw('(select min(dp.end_date) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyEnddate '), DB::raw('(select dp.id from policies as dp  where dp.policy_status=2 AND dp.customer_id=c.id  HAVING min(dp.end_date)   ) as endpolicyId '))
                ->paginate(12);

        $data = array("title" => 'Customers',
            'dashboardDetails' => $dashboardDetails,
            'customerDatas' => $customerData,
            'usergroup' => $userGroup,
            'formData' => $formData
        );

        return view('Management/index', $data);
    }

    /**
     * Technical team dashboard data
     * @return type
     */
  private function currentMonthDetailsTechnical() {
        $customerCount = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->select('c.id')
                ->whereIn('p.policy_status', [2])
                ->groupBy('c.id')->get();



        $policyCount = DB::table('policies as p')
                ->where('p.policy_status', [2])
                ->count();
        $claimCount = DB::table('policy_claims as pc')
                ->whereYear('pc.created_date', '=', date('Y'))
                ->count();



        

       $policySum = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($innerjoin) {
                            $innerjoin->on('p.id', '=', 'im.policy_id');
                            $innerjoin->whereIn('p.policy_status', [2, 4, 5]);
                            $innerjoin->whereIn('im.installment_type', [1, 3]);
                        })
                        ->whereIn('im.installment_type', [1, 3])->whereIn('p.policy_status', [2, 4, 5])->whereRaw("(year(`p`.`issue_date`) =" . date('Y') . ")")->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'), DB::raw('SUM(im.vat_amount) as vat_amount'), DB::raw('count(im.amount) as count'))->first();
        
                        
                        
                
       $endorsementSum = DB::table('policy_intallment as im')
                        ->join('policies as p', function ($innerjoin) {
                            $innerjoin->on('p.id', '=', 'im.policy_id');
                            $innerjoin->whereIn('p.policy_status', [2, 4, 5]);
                            $innerjoin->whereIn('im.installment_type', [2]);
                        })
                        ->join('policy_endorsement as e', function ($ejoin) {
                            $ejoin->on('e.id', '=', 'im.endorsement_id');
                            $ejoin->whereRaw('(e.endorsement_status=2 or e.endorsement_status is null  )');
                        })->join('policy_commission as pc', function ($leftjoin) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('pc.distributor_type', '=', 'diamond');
                        })
                        ->whereIn('im.installment_type', [2])->whereRaw("(year(`e`.`issue_date`) =" . date('Y') . ")")->select(DB::raw('SUM(im.amount)+ SUM(im.additional_amount) as amount'), DB::raw('SUM(im.vat_amount) as vat_amount'), DB::raw('count(im.amount) as count'))->first();
        
                        
                     

        return array('policyCount' => $policyCount, 'policySum' => $policySum->amount, 'claimCount' => $claimCount, 'customerCount' => count($customerCount), 'policyVat' => $policySum->vat_amount, 'endorsementVat' => $endorsementSum->vat_amount, 'endorsementSum' => $endorsementSum->amount);
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function customerFilter(Request $request) {

        $filtername = $request->get('filter_customer_name', '');
        $filtertype = $request->get('filter_customer_type', '');
        $filtergroup = $request->get('filter_customergroup_oid', '');

        $query = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id');
        $whereArray = [];
        $formData = [];
        if ($filtername != '') {
            $whereArray[] = ['c.name', 'LIKE', '%' . $filtername . '%'];

            $formData['filtername'] = $filtername;
        }
        if ($filtertype != '') {
            $whereArray[] = ['c.type', '=', $filtertype];
            $formData['filtertype'] = $filtertype;
        }
        if ($filtergroup != '') {
            $whereArray[] = ['c.customer_group', '=', $filtergroup];
            $formData['filtergroup'] = $filtergroup;
        }

        if (count($whereArray) > 0) {
            $query->where($whereArray);
            Session::put('customerfilter_' . Auth::user()->id, json_encode($whereArray));
            Session::put('customerfilterform_' . Auth::user()->id, json_encode($formData));
        }
        $customerData = $query->orderBy('c.updated_at', 'desc')
                        ->groupby('c.id')
                        ->select('c.*', 'ca.*', 'p.id as policyId', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', DB::raw('(select count(dp.id) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyCount '), DB::raw('(select min(dp.end_date) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyEnddate '), DB::raw('(select dp.id from policies as dp  where dp.policy_status=2 AND dp.customer_id=c.id  HAVING min(dp.end_date)   ) as endpolicyId '))
                        ->paginate(12)->setPath(route('managementdashboard', [0]));

        $dashboardDetails = $this->currentMonthDetailsTechnical();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');

        $data = array("title" => 'Customers',
            'dashboardDetails' => $dashboardDetails,
            'customerDatas' => $customerData,
            'usergroup' => $userGroup,
            'formData' => $formData
        );
        return view('Management/index', $data);
    }

    /**
     *
     * @return type
     */
    public function managementPolicy() {

        $dashboardDetails = $this->currentMonthDetailsTechnical();

//        $policyYearlySum = DB::table('policies')
//                        ->whereIn('policy_status', [2, 4, 5])
//                        ->select(DB::raw('sum(gross_amount)+sum(additional_amount) as `tamount`'), DB::raw('YEAR(issue_date) year'))
//                        ->groupby('year')->get();

        $policyYearlySum = DB::table('policy_intallment as im')
                ->join('policies as p', function($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [ 2, 4, 5]);
                })
                 ->join('policy_commission as pc', function($leftjoin) {
                    $leftjoin->on('pc.installment_id', '=', 'im.id');
                    $leftjoin->where('pc.distributor_type', '=', 'diamond');
                })
                        ->whereIn('im.installment_type', [1, 3])->select(DB::raw('SUM(im.amount)+SUM(im.additional_amount) as `tamount`'),DB::raw('YEAR(`p`.`issue_date`) year') )->groupby('year')->get();

               //dd($policyYearlySum);
        //dd($policyYearlySum->toSql(),$policyYearlySum->getBindings());

//        $endorsementYearlySum = DB::table('policy_endorsement')
//                        ->whereIn('endorsement_status', [2])
//                        ->select(DB::raw('sum(amount) as `tamount`'), DB::raw('YEAR(issue_date) year'))
//                        ->groupby('year')->get();

         $endorsementYearlySum = DB::table('policy_intallment as im')

                ->join('policy_endorsement as pe', function($ejoin) {
                    $ejoin->on('pe.id', '=', 'im.endorsement_id');
                    $ejoin->where('pe.endorsement_status', 2);
                    $ejoin->where('im.installment_type', '=', 2);
                })

                ->join('policies as p', function($join) {
                    $join->on('im.policy_id', '=', 'p.id');
                    $join->whereIn('p.policy_status', [ 2, 4, 5]);
                })->join('policy_commission as pc', function($leftjoin) {
                    $leftjoin->on('pc.installment_id', '=', 'im.id');
                    $leftjoin->where('pc.distributor_type', '=', 'diamond');
                })
                ->whereIn('im.installment_type', [2])->select(DB::raw('SUM(im.amount)+SUM(im.additional_amount) as `tamount`'), DB::raw('SUM(im.vat_amount) as vat_amount'), DB::raw('YEAR(`pe`.`issue_date`) year'))->groupby('year')->get();

       $policyMonthlySum = DB::table('policies')
                        ->whereYear('issue_date', '=', date('Y'))
                        ->whereIn('policy_status', [2, 4, 5])
                        ->select(DB::raw('sum(gross_amount)+sum(additional_amount) as `tamount`'), DB::raw('YEAR(issue_date) year, MONTH(issue_date) month'))
                        ->groupby('year', 'month')->get();


        $endorsementMonthlySum = DB::table('policy_endorsement')
                        ->whereYear('issue_date', '=', date('Y'))
                        ->whereIn('endorsement_status', [2])
                        ->select(DB::raw('sum(amount)+SUM(additional_amount) as `tamount`'), DB::raw('YEAR(issue_date) year, MONTH(issue_date) month'))
                        ->groupby('year', 'month')->get();


        $complaintCountMonthly = DB::table('policy_complaints')
                        ->whereYear('requested_date', '=', date('Y'))
                        ->select(DB::raw('count(id) as `tamount`'), DB::raw('YEAR(requested_date) year, MONTH(requested_date) month'))
                        ->groupby('year', 'month')->get();

        $claimCountMonthly = DB::table('policy_claims')
                        ->whereYear('submitted_broker_date', '=', date('Y'))
                        ->select(DB::raw('count(id) as `tamount`'), DB::raw('YEAR(submitted_broker_date) year, MONTH(submitted_broker_date) month'))
                        ->groupby('year', 'month')->get();


        $monthwisePolicyData = $this->getMonthArray($policyMonthlySum);
        $monthwiseEndorsementData = $this->getMonthArray($endorsementMonthlySum);

        $yearlywisePolicydata = $this->getYearArray($policyYearlySum);
        $yearlywiseEndorsementdata = $this->getYearArray($endorsementYearlySum);

        $complaintMonthlyCount = $this->getMonthArray($complaintCountMonthly, false);
        $claimMonthlycount = $this->getMonthArray($claimCountMonthly, false);
        $monthlyDetails = getSalesCollection();

        $data = array('endorsementMonthlywise' => json_encode($monthwiseEndorsementData, true), 'policyMonthlywise' => json_encode($monthwisePolicyData, true), 'endorsementYearlywise' => json_encode($yearlywiseEndorsementdata, true), 'policyYearlywise' => json_encode($yearlywisePolicydata, true), 'dashboardDetails' => $dashboardDetails, 'complaintMonthly' => json_encode($complaintMonthlyCount, true), 'claimMonthly' => json_encode($claimMonthlycount, true), 'monthlyDetails' => $monthlyDetails['monthlyDetails'],'currentmonth'=>date('M'),'target'=>$monthlyDetails['target']);


        return view('Management/policygraph', $data);
    }

    /**
     *
     * @param type $dataArray
     * @return type
     */
    private function getMonthArray($dataArray, $formatFlag = true) {
        $monthArray = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
        $newArray = [];
        foreach ($monthArray as $key => $month) {
            $newArray[$month] = 0;
            foreach ($dataArray as $data) {
                if ($data->month == $key) {
                    $newArray[$data->month] = ($formatFlag) ? number_format((float) $data->tamount, 2, '.', '') : $data->tamount;
                    continue;
                }
            }
        }
        return $newArray;
    }

    /**
     *
     * @param type $dataArray
     * @return type
     */
    private function getYearArray($dataArray, $formatFlag = true) {
        $yearArray = [];
        $currentdate = date('Y-m-d');
        $startDate = date('Y', strtotime('-5 years'));
        for ($i = $startDate; $i <= date("Y-m-d", strtotime(date("Y-m-d", strtotime($currentdate)) . " + 1 year")); $i++) {
            $yearArray[] = $i;
        }
        $newArray = [];
        foreach ($yearArray as $key => $year) {
            $newArray[$year] = 0;
            foreach ($dataArray as $data) {
                if ($data->year == $year) {
                    $newArray[$data->year] = ($formatFlag) ? number_format((float) $data->tamount, 2, '.', '') : $data->tamount;
                    continue;
                }
            }
        }

        return $newArray;
    }

    public function activePolicy($clearflag = 1) {
        $dashboardDetails = $this->currentMonthDetailsTechnical();
        $userGroup = array('' => '--- not set ---', 'corporate' => 'Corporate', 'retail' => 'Retail', 'sme' => 'SME');
        $formData = [];
        if ($clearflag == 1) {
            Session::forget('customerfilter_' . Auth::user()->id);
        }

        $whereArray = [];
        $sessionData = Session::get('customerfilter_' . Auth::user()->id);
        if ($sessionData != '') {
            $whereArray = json_decode($sessionData, true);
            $formData = json_decode(Session::get('customerfilterform_' . Auth::user()->id), true);
        }


        $query = DB::table('customers as c')
                ->join('policies as p', function($join) {
                    $join->on('p.customer_id', '=', 'c.id');
                    $join->where('p.policy_status', '=', 2);
                })
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id');

        if (count($whereArray) > 0) {
            $query->where($whereArray);
        }
        $customerData = $query->orderBy('c.updated_at', 'desc')
                ->groupby('c.id')
                ->select('c.*', 'ca.*', 'p.id as policyId', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', DB::raw('(select count(dp.id) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyCount '), DB::raw('(select min(dp.end_date) from customers as dc join policies as dp on dp.customer_id=dc.id where dp.policy_status=2 AND dp.customer_id=c.id) as policyEnddate '), DB::raw('(select dp.id from policies as dp  where dp.policy_status=2 AND dp.customer_id=c.id  HAVING min(dp.end_date)   ) as endpolicyId '))
                ->paginate(12);

        $data = array("title" => 'Active Customers',
            'dashboardDetails' => $dashboardDetails,
            'customerDatas' => $customerData,
            'usergroup' => $userGroup,
            'formData' => $formData
        );

        return view('Management/activepolicy', $data);
    }

    /**
     *
     * @return type
     */
    public function listCommisionData() {

        $policycommissionDetails = DB::table('policies as p')->
                        join('customers as c', function($join) {
                            $join->on('c.id', '=', 'p.customer_id');
                            $join->whereIn('p.policy_status', [1, 2, 6]);
                        })
                        ->join('policy_salesperson as ps', 'ps.policy_id','=','p.id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                        ->leftJoin('users as u', 'ps.salesperson_id', '=', 'u.id')
                        ->leftJoin('users as au', 'au.id', '=', 'p.assigned_by')
                        ->select('p.*', 'c.name as customerName', 'u.name as salesperson','au.name as assignedbyperson', 'ip.product_name as product','ps.commission','ps.approved_status','ps.salesperson_id as salepersonId','ps.reject_reason as rejectReason','ps.id as salescomId')
                        ->whereIn('ps.approved_status', [0, 3])
                        ->orderBy('p.id')->get();
                        

        $userData = DB::table('users')->distinct()->where('status', '1')->orderBy('id')->pluck('name', 'id')->toArray();

        return view('Management/commissionList', array('commissionData' => $policycommissionDetails, 'userDetails' => $userData));
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function updateSalesperson(Request $request) {
        $commissionId = $request->get('selectedpolicy', '');
        $selectedperson = $request->get('person_sales_person', '');
        if ($commissionId != '' && $selectedperson != '') {
            $updatedDate = date('Y-m-d H:i:s');
            $policyDetails = DB::table('policy_salesperson as ps')->join('policies as p','p.id','=','ps.policy_id')->select('p.*','ps.salesperson_id')->where('ps.id',$commissionId)->first();
            $policyId = $policyDetails->id;
            $oldSalesperson = $policyDetails->salesperson_id;
            
             //check the same saleperson id assigned to the policy           
            
            $existDetails = DB::table('policy_salesperson')->select('salesperson_id')->where('salesperson_id','=',$selectedperson)->where('policy_id','=',$policyId)->where('id','!=',$commissionId)->exists();
            if($existDetails){
              //delete existing saleperson under the policy
                DB::table('policy_salesperson')->where('salesperson_id', '=', $selectedperson)->where('policy_id', '=', $policyId)->delete();
                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = 'The policy salesperson record has been removed due to a duplicate entry:'.$selectedperson;
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = $updatedDate;
                DB::table('policy_log')->insert($logArray);
            }
            
            
            DB::table('policy_salesperson')->where('id', $commissionId)->update(array('salesperson_id' => $selectedperson, 'updated_date' => $updatedDate));
            DB::table('policies')->where('id', $policyId)->update(array('updated_at' => $updatedDate));
            DB::table('policy_commission')->where('policy_id', $policyId)->where('sales_person_id', $oldSalesperson)->where('distributor_type', '=', 'sales person')->update(array('sales_person_id' => $selectedperson, 'added_date' => $updatedDate));
            $logArray['policy_id'] = $policyId;
            $logArray['kind'] = 'Policy sales person record has been added:'.$selectedperson;
            $logArray['edited_by'] = Auth::user()->id;
            $logArray['edited_at'] = $updatedDate;
            DB::table('policy_log')->insert($logArray);
        }

        return redirect()->back()->with('success', 'Successfully updated policy sales person');
    }

    /**
     *
     * @param Request $request
     * @param type $commissionId
     * @return type
     */
    public function approveSalesperson(Request $request, $commissionId) {
        $managerflag = $request->get('managerflag', 1);
        $message = "Policy sales person is approved by sales department";

        if ($commissionId != '') {
            $policyDetails = DB::table('policy_salesperson as ps')->join('policies as p','p.id','=','ps.policy_id')->select('p.*')->where('ps.id',$commissionId)->first();
            $updatedDate = date('Y-m-d H:i:s');
            $updatearray['updated_date'] = $updatedDate;
            $policyId = $policyDetails->id;
            if ($managerflag == 2) {
                $updatearray['approved_status'] = 2;
                $message = "Policy sales person is approved by management";
            } else {
                $updatearray['approved_status'] = 1;

                //send notification email to approve the sales person entry
            $managementuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_MANAGEMENT_LEAD%")->orderBy('id', 'desc')->first();
            $url = route('policyoverview', ['policyId' => $policyId]);
            $data = array('name' => $managementuser->name, 'link' => $url, 'policy_no' => $policyDetails->policy_number, 'username' => $managementuser->name);
            $templatename = 'emails.policysalepersoncheck';
            $maidetails['to'] = $managementuser->email;
            $maidetails['name'] = $managementuser->name;

            $data['link'] = str_replace(parse_url($url, PHP_URL_HOST), env('FIREWALL_URL'), $url);
            $maidetails['subject'] = "Saleperson entry of policy " . $policyDetails->policy_number . " has been submitted";
            $this->send_email($maidetails, $data, $templatename);
            }

            DB::table('policy_salesperson')->where('id', $commissionId)->update($updatearray);
            DB::table('policies')->where('id', $policyDetails->id)->update(array('updated_at'=>$updatedDate));
            $logArray['policy_id'] = $policyId;
            $logArray['kind'] = $message;
            $logArray['edited_by'] = Auth::user()->id;
            $logArray['edited_at'] = $updatedDate;
            DB::table('policy_log')->insert($logArray);
        }

        return redirect()->back()->with('success', 'Successfully approved policy sales person');
    }

    /**
     *
     * @param Request $request
     * @return type
     */
        public function rejectSalesperson(Request $request) {
        $commissionId = $request->get('reject_policy_id');
        $reason = $request->get('reject_reason');

        $policyDetails = DB::table('policy_salesperson as ps')->join('policies as p','p.id','=','ps.policy_id')->select('p.*')->where('ps.id', $commissionId)->first();
        $policyId = $policyDetails->id;
        $updatedDate = date('Y-m-d H:i:s');
        $updatearray['updated_date'] = $updatedDate;
        $updatearray['approved_status'] = 3;
        $updatearray['reject_reason'] = $reason;
        DB::table('policy_salesperson')->where('id', $commissionId)->update($updatearray);
        DB::table('policies')->where('id', $policyDetails->id)->update(array('updated_at'=>$updatedDate));
        
        $logArray['policy_id'] = $policyId;
        $logArray['kind'] = 'Sales person detail has been rejected by management with reason: ' . $reason;
        $logArray['edited_by'] = Auth::user()->id;
        $logArray['edited_at'] = $updatedDate;
        DB::table('policy_log')->insert($logArray);
        
        //send reject notification mail
       // $salesuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
          $technicalsuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id', 'desc')->first();
          $url = route('policyoverview', ['policyId' => $policyId]);
        $data = array('name' => $technicalsuser->name, 'link' => $url, 'policy_no' => $policyDetails->policy_number, 'username' => $technicalsuser->name, 'reason' => $reason);
        $data['link'] = str_replace(parse_url($url, PHP_URL_HOST), env('FIREWALL_URL'), $url);
       
            $templatename = 'emails.policysalepersonreject';
        $maidetails['to'] = $technicalsuser->email;
        $maidetails['name'] = $technicalsuser->name;
            $maidetails['subject'] = "Sales person entry of policy " . $policyDetails->policy_number . " has been rejected";
        //$maidetails['cc_data'] = [$technicalsuser->email];

            $this->send_email($maidetails, $data, $templatename);


        return redirect()->back()->with('success', 'Successfully rejected  policy sales person with reason');
    }

    /**
     *
     * @return type
     */
    public function listmanagementCommisionData() {
     $policycommissionDetails = DB::table('policies as p')->
                        join('customers as c', function($join) {
                            $join->on('c.id', '=', 'p.customer_id');
                            $join->whereIn('p.policy_status', [1, 2, 6]);
                        })
                        ->join('policy_salesperson as ps', 'ps.policy_id','=','p.id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'p.product_id')
                        ->leftJoin('users as u', 'ps.salesperson_id', '=', 'u.id')
                       ->leftJoin('users as au', 'au.id', '=', 'p.assigned_by')
                        ->select('p.*', 'c.name as customerName', 'u.name as salesperson','au.name as assignedbyperson', 'ip.product_name as product','ps.commission','ps.approved_status','ps.salesperson_id as salepersonId','ps.reject_reason as rejectReason','ps.id as salescomId')
                        ->where('ps.approved_status', 1)
                        ->orderBy('p.id')->get();

        $userData = DB::table('users')->distinct()->where('status', '1')->orderBy('id')->pluck('name', 'id')->toArray();

        return view('Management/commissionList', array('commissionData' => $policycommissionDetails, 'userDetails' => $userData));
    }

     /** Function to handle for send a message
     * To send email
     * @param string $to
     * @param string $data
     */
    private function send_email($maidetails, $data, $template = null) {
        //New quote request is raised

        if ($maidetails['to'] == 'operationperson@dbroker.com.sa') {
            $maidetails['to'] = env('OPERATION');
        } else if ($maidetails['to'] == 'technicalperson@dbroker.com.sa') {
            $maidetails['to'] = env('TECHNICAL');
        } else if ($maidetails['to'] == 'salesperson@dbroker.com.sa') {
            $maidetails['to'] = env('SALES');
            
            
        }

            $maidetails['data'] = $data;
            $maidetails['template'] = $template;
            
            $job = (new SendEmailJob($maidetails))
                ->delay(Carbon::now()->addMinutes(1));

            dispatch($job);
    }

   /**
     *
     * @param Request $request
     * @return type
     */
    public function approveMultiplesaleperson(Request $request) {

        $salescommissionArray = json_decode($request->get('selectedpolicies'));

        $managerflag = $request->get('approvedBy', 1);
        $message = "Policy sales person is approved by sales department";
        $updatedDate = date('Y-m-d H:i:s');
        if (count($salescommissionArray) > 0) {

            $updatearray['updated_date'] = $updatedDate;
            foreach ($salescommissionArray as $commissionId) {
                $policyDetails = DB::table('policy_salesperson as ps')->join('policies as p','p.id','=','ps.policy_id')->select('p.*')->where('ps.id',$commissionId)->first();
                $policyId = $policyDetails->id;
                if ($managerflag == 2) {
                    $updatearray['approved_status'] = 2;
                    $message = "Policy sales person is approved by management";
                } else {
                    $updatearray['approved_status'] = 1;
                     //send notification email to approve the sales person entry
                    $managementuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_MANAGEMENT_LEAD%")->orderBy('id', 'desc')->first();
                    $url = route('policyoverview', ['policyId' => $policyId]);
                    $data = array('name' => $managementuser->name, 'link' => $url, 'policy_no' => $policyDetails->policy_number, 'username' => $managementuser->name);
                    $data['link'] = str_replace(parse_url($url, PHP_URL_HOST), env('FIREWALL_URL'), $url);
                    $templatename = 'emails.policysalepersoncheck';
                    $maidetails['to'] = $managementuser->email;
                    $maidetails['name'] = $managementuser->name;


                    $maidetails['subject'] = "Saleperson entry of policy " . $policyDetails->policy_number . " has been submitted";
                    $this->send_email($maidetails, $data, $templatename);
                }

                DB::table('policy_salesperson')->where('id', $commissionId)->update($updatearray);
                DB::table('policies')->where('id', $policyDetails->id)->update(array('updated_at'=>$updatedDate));
                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = $message;
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = $updatedDate;
                DB::table('policy_log')->insert($logArray);
            }
        }
        return redirect()->back()->with('success', 'Successfully approved policy sales person details');
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function rejectMultiplesaleperson(Request $request) {

        $salescommissionArray = json_decode($request->get('selecteddisapprovepolicies'));

        $reason = $request->get('multiple_reject_reason');

        $updatedDate = date('Y-m-d H:i:s');
        if (count($salescommissionArray) > 0) {
            foreach ($salescommissionArray as $commissionId) {
                $policyDetails = DB::table('policy_salesperson as ps')->join('policies as p','p.id','=','ps.policy_id')->select('p.*')->where('ps.id',$commissionId)->first();
                $policyId = $policyDetails->id;
                $updatearray['updated_date'] = $updatedDate;
                $updatearray['approved_status'] = 3;
                $updatearray['reject_reason'] = $reason;
                
                DB::table('policy_salesperson')->where('id', $commissionId)->update($updatearray);
                DB::table('policies')->where('id', $policyId)->update(array('updated_at'=>$updatedDate));
               
                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = 'Sales person detail has been rejected by management with reason: ' . $reason;
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = $updatedDate;
                DB::table('policy_log')->insert($logArray);
                $policyDetails = DB::table('policies')->select('*')->where('id', $policyId)->first();
                //send reject notification mail
               // $salesuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
                $technicalsuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id', 'desc')->first();
                $url = route('policyoverview', ['policyId' => $policyId]);
                $data = array('name' => $technicalsuser->name, 'link' => $url, 'policy_no' => $policyDetails->policy_number, 'username' => $technicalsuser->name, 'reason' => $reason);
                $templatename = 'emails.policysalepersonreject';
                $maidetails['to'] = $technicalsuser->email;
                $maidetails['name'] = $technicalsuser->name;
                $maidetails['subject'] = "Sales person entry of policy " . $policyDetails->policy_number . " has been rejected";
               // $maidetails['cc_data'] = [$technicalsuser->email];

                $this->send_email($maidetails, $data, $templatename);
            }
        }
        return redirect()->back()->with('success', 'Successfully rejected policy sales person details');
    }

}
