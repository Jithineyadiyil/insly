<?php

namespace App\Http\Controllers\Policy;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App;
use Mail;
use App\customer;
use App\policy;
use App\Policy_product_details;
use App\ProductObject;
use App\PolicyInstallment;
use App\Http\Controllers\Controller;
use App\Http\Classes\Balancesheet;
use Session;
use PDF;
use File;
use Elibyy\TCPDF\Facades\TCPDF;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;
use App\User;
use App\checklistRequirements;

/**
 * To handle the policy related data
 * CRM Request Types are
 * Addition ,   CCHI Activation, Claim approval/Settlement ,Deletion ,Downgrade ,Updated member list ,Plate No Amendment ,Card Replacment ,CCHI Upload Status List ,MC Certificate ,Name Amendment ,
  Card Printer Request ,Invoices Request ,Upgrade, REQUEST ,INQUIRY ,announcement ,REQUEST SIGN ,Others

 * Policy status:: 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected' when 7 then 'Review'
 *
 */
class PolicyController extends Controller {

    public $selectedTab = 'overview';
    public $policyId;
    public $policynumber;
    public $customerId;
    public $customername;

    /**
     * To get new policy add page
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $quoteId
     * @return type
     */
    public function addPolicy($customerId, $crmId, $quoteId) {
        $customerName = '';

        if ($customerId > 0) {
            $customerName = DB::table('customers')->where('id', '=', $customerId)->pluck('name')->toArray();
        }
        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardFinancePolicyList'), 'title' => 'Policy');
        } else {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@technicalPolicyDetails'), 'title' => 'Policy');
        }
        $data = array('customerData' => $customerName, 'customerId' => $customerId, 'crmId' => $crmId, 'quoteId' => $quoteId, 'breadcrumb' => $breadcrumbDetails);

        return view('Policy/addPolicyForm', $data);
    }

    /**
     * To save insurance policy details step wise
     * @param Request $request
     * @return type
     */
    public function savePolicyDetails(Request $request) {
        $step = $request->get('policy_step', 0);
        $type = $request->get('step_type', 'next');
        $dateObj = date('Y-m-d H:i:s');
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();
        $userData = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('id')->pluck('name', 'id')->toArray();
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();
        switch ($step) {

            case 1:
                //step 0 save and step1 show
                if ($type == 'next') {
                    if ($request->get('policy_id') > 0) {
                        $policyObj = policy::find($request->get('policy_id'));
                    } else {
                        $policyObj = new policy();
                    }

                    $policyObj->customer_id = $request->get('customer_id');
                    $policyObj->crm_id = $request->get('crmId');
                    $policyObj->created_at = $dateObj;
                    $policyObj->created_by = Auth::user()->id;
                    $policyObj->mpr_id = $request->get('mprId');
                    $policyObj->mpr_quote_id = $request->get('mprquoteId');
                    $policyObj->save();
                    $policyId = $policyObj->getKey();
                    $this->updatePolicyId($policyId, $request->get('crmId'), $request->get('quoteId'));

                    $whereArray[] = ['customer_id', "=", $request->get('customer_id')];
                    $whereArray[] = ['policy_number', "!=", null];
                    $customerOldPolicies = DB::table('policies')->where($whereArray)->orderBy('id')->pluck('policy_number', 'id')->toArray();
                    $data = array('policyId' => $policyId, 'crmId' => $request->get('crmId'), 'insurancecompany' => $insuranceCompany, 'oldPolicies' => $customerOldPolicies, 'assignedby' => $assignedby);
                    $returnHTML = view('Policy/step2Form', $data)->render();
                    return response()->json(array('status' => true, 'content' => $returnHTML, 'step' => 2, 'backButton' => true, 'policyId' => $policyId));
                }

                break;
            case 2:

                if ($type == 'next') {
                    $policyObj = policy::find($request->get('policy_id'));
                    $policyObj->issue_date = date('Y-m-d', strtotime($request->get('policy_date_issue')));
                    $policyObj->start_date = date('Y-m-d', strtotime($request->get('policy_date_start')));
                    $policyObj->end_date = date('Y-m-d', strtotime($request->get('policy_date_end')));
                    $policyObj->sales_type = $request->get('policy_salestype');
                    $policyObj->insurer_id = $request->get('policy_insurer');
                    $policyObj->policy_type = $request->get('policy_type');
                    $policyObj->renewal_status = $request->get('policy_renewalstatus');

                    if ($request->has('customer_sales_assignby')) {
                        $policyObj->assigned_by = ($request->get('customer_sales_assignby') !== '') ? $request->get('customer_sales_assignby') : null;
                    }
                    if ($request->get('policy_salestype') == 2) {
                        $policyObj->previous_policy_id = $request->get('old_policy_number');
                    } else {
                        $policyObj->previous_policy_id = null;
                    }

                    $policyObj->save();
                    //product details
                    $whereArray[] = ["status", "=", '1'];
                    $whereArray[] = ["category", "=", $request->get('policy_type')];
                    $insuranceProduct = DB::table('insurance_product')->distinct()->where($whereArray)->orderBy('id')->pluck('product_name', 'id')->toArray();
                    $data = array('policyId' => $request->get('policy_id'), 'productDetails' => $insuranceProduct);
                    $returnHTML = view('Policy/step3Form', $data)->render();

                    //update previous policy as renewed
                    if ($request->get('old_policy_number') != '' && $request->get('old_policy_number') != null) {
                        DB::table('policies')->where('id', $request->get('old_policy_number'))->update(array('policy_status' => 5));
                    }

                    return response()->json(array('status' => true, 'content' => $returnHTML, 'step' => 3, 'backButton' => true));
                }
                break;
            case 3:

                if ($type == 'next') {
                    //save product details
                    $this->saveProductDetails($request);
                    //save product object
                    $this->saveProductObjects($request);

                    $data = array('policyId' => $request->get('policy_id'), 'userDetails' => $userData, 'broker_commission' => $request->get('policy_commission'));
                    $returnHTML = view('Policy/step4Form', $data)->render();
                    return response()->json(array('status' => true, 'content' => $returnHTML, 'step' => 4, 'backButton' => true));
                }
                break;
            case 4:

                if ($type == 'next') {
                    $policyObj = policy::find($request->get('policy_id'));
                    $vat = $policyObj->tax;
                    $policyObj->gross_amount = $request->get('policy_premium_sum');
                    $policyObj->installment_number = $request->get('policy_installments');
//                    $policyObj->collection_type = $request->get('policy_collection');
                    $policyObj->additional_amount = $request->get('policy_additional_amount', 0);

                    $policyObj->total_premium = floatval($request->get('policy_premium_sum') + $request->get('policy_additional_amount', 0));
                    $policyObj->vat_amount = floatval(( $policyObj->total_premium * $vat) / 100);
                    //$policyObj->sales_person_id = $request->get('person_sales_person');
                    //$policyObj->sales_commission = ($request->get('type_sales_person') == 0) ? floatval($request->get('perc_sales_person')) : 0;
                    $policyObj->save();
                    $salespersonEntries = $request->get('person_sales_person');
                    if (count($salespersonEntries) > 0) {
                        $this->savePolicySaleperson($request);
                    }


                    //save installmentdata
                    $this->saveInstallmentData($request);

                    //save commission amount
                    $this->saveCommissionData($request);
                    Session::flash('success', 'Successfully added policy details!!!!');
                    $data = array('policyId' => $request->get('policy_id'), 'userDetails' => $userData, 'broker_commission' => $request->get('broker_commission'));

                    $returnHTML = view('Policy/step4Form', $data)->render();
                    return response()->json(array('status' => true, 'content' => $returnHTML, 'step' => 5, 'backButton' => true, 'returnUrl' => action('Policy\PolicyController@policyDetails', ['policyId' => $request->get('policy_id')])));
                }
                break;
        }
    }

    /**
     * To get the product details
     * @param Request $request
     * @return type
     */
    public function getProductfields(Request $request) {
        $product = $request->get('product');
        $productTitle = ucfirst($request->get('product-title'));
        $objectFlag = false;
        $objectHtml = '';
        switch ($product) {
            case 1:case 2:case 3:case 4:case 5:case 6:case 7:case 8:case 9:case 10:case 12:case 13:case 14:case 16:case 17:case 18:case 21:case 23:case 69:
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 28:case 29:case 31:case 32:case 33:case 34:case 37:case 39:
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 11:case 36:
                $returnHTML = view('Policy/medicalinsuranceproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 25:case 26:
                $returnHTML = view('Policy/motorfleetproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 19:case 20:
                $returnHTML = view('Policy/marineproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 35:
                $returnHTML = view('Policy/propertyproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 22:
                //$returnHTML = view('Policy/medicalindividualproductfieldstplform', array('formtitle' => $productTitle))->render();
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle))->render();
                break;
            case 15:
                $returnHTML = view('Policy/houseinsuranceproductfieldstplform', array('formtitle' => $productTitle))->render();
                $objectFlag = true;
                $objectHtml = view('Policy/propertyobjecttplform', array('formtitle' => 'Private property'))->render();
                break;
            case 24:
                $returnHTML = view('Policy/motorcomprehensiveindividualproductfieldstplform', array('formtitle' => $productTitle))->render();
                $objectFlag = true;
                $objectHtml = view('Policy/vehicleobjecttplform', array('formtitle' => 'Vehicle', 'singleFlag' => true))->render();
                break;
            case 27:
                $returnHTML = view('Policy/motortplindividualproductfieldstplform', array('formtitle' => $productTitle))->render();
                $objectFlag = true;
                $objectHtml = view('Policy/vehicleobjecttplform', array('formtitle' => 'Vehicle', 'singleFlag' => false))->render();
                break;
            case 30:
                $returnHTML = view('Policy/personalaccidentproductfieldstplform', array('formtitle' => $productTitle))->render();
                $objectFlag = true;
                $objectHtml = view('Policy/singlepersonobjecttplform', array('formtitle' => 'Person'))->render();
                break;
            case 38:
                $returnHTML = view('Policy/travelproductfieldstplform', array('formtitle' => $productTitle))->render();
                $objectFlag = true;
                $objectHtml = view('Policy/singlepersonobjecttplform', array('formtitle' => 'Person'))->render();
                break;
            default:
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle))->render();
        }



        return response()->json(array('status' => true, 'content' => $returnHTML, 'objectFlag' => $objectFlag, 'objectHtml' => $objectHtml));
    }

    /**
     * To save the commission details of the policy
     * @param type $request
     */
    private function saveCommissionData($request) {
        //calcualte company commission
        $grossAmount = $request->get('policy_premium_sum');
        $percentage = floatval($request->get('broker_commission', 0));
        $datetime = date('Y-m-d H:i:s');
        $commissionAmount = floatval(($grossAmount * $percentage) / 100);
        $insertArray = array();
//collect all installment
        $installmentDetails = DB::table('policy_intallment')->where('policy_id', $request->get('policy_id'))->where('installment_type', 1)->select('id', 'amount')->get();

        if (count($installmentDetails) > 0) {

            $icount = 0;
            foreach ($installmentDetails as $installment) {

                $diamondcommissionAmount = floatval(($installment->amount * $percentage) / 100);
                $insertArray[] = array("policy_id" => $request->get('policy_id'),
                    "distributor_type" => 'diamond',
                    "commission_type" => '0',
                    "percentage" => $percentage,
                    "amount" => $diamondcommissionAmount,
                    "added_date" => $datetime,
                    "sales_person_id" => env('DIAMOND_USER_ID'),
                    "installment_id" => $installment->id
                );
                //add sales person commission


                if (count($request->get('person_sales_person')) > 0) {

                    $policySalespersonArray = $request->get('person_sales_person');
                    $percentageArray = $request->get('perc_sales_person');
                    $salepersonTypeArray = $request->get('type_sales_person');
                    $commissionSalepersonArray = $request->get('commission_sales_person');
                    foreach ($policySalespersonArray as $key => $psaleperson) {
                        $salespersonCommissionamount = floatval(($diamondcommissionAmount * $percentageArray[$key]) / 100);
                        if ($salepersonTypeArray[$key] == 0) {
                            $insertArray[] = array("policy_id" => $request->get('policy_id'),
                                "distributor_type" => 'sales person',
                                "commission_type" => '0',
                                "percentage" => floatval($percentageArray[$key]),
                                "amount" => $salespersonCommissionamount,
                                "added_date" => $datetime,
                                "sales_person_id" => $psaleperson,
                                "installment_id" => $installment->id
                            );
                        } else if ($icount == 0 && $salepersonTypeArray[$key] == 1) {
                            $insertArray[] = array("policy_id" => $request->get('policy_id'),
                                "distributor_type" => 'sales person',
                                "commission_type" => '1',
                                "percentage" => 0,
                                "amount" => floatval($commissionSalepersonArray[$key]),
                                "added_date" => $datetime,
                                "sales_person_id" => $psaleperson,
                                "installment_id" => $installment->id
                            );
                        }
                    }
                    $icount + 1;
                }
            }
        }


        if (count($insertArray) > 0) {
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
        }
    }

    /**
     * To save the product details of the policy
     * @param type $request
     */
    private function saveProductDetails($request) {
        $policyObj = policy::find($request->get('policy_id'));
        $policyObj->product_id = $request->get('policy_product');
        $policyObj->coverage_info = $request->get('product_coverage');
        $policyObj->information = $request->get('product_coverage_info');
        //$policyObj->commision = is_numeric($request->get('policy_commission')) ? $request->get('policy_commission') : 0;
        if ($request->get('policy_commission') != '' && is_numeric($request->get('policy_commission'))) {
            $policyObj->commision = $request->get('policy_commission');
        }
        $policyObj->tax = $request->get('policy_tax');
        $policyObj->commercial_registration = $request->get('product_commercial_registration');
        $policyObj->no_of_members = $request->get('product_no_of_members');
        $policyObj->transportation_type = $request->get('product_transportation_type');
        $policyObj->fire_lightening = (!empty($request->get('product_fire_and_lightening'))) ? implode(",", $request->get('product_fire_and_lightening')) : null;
        $policyObj->fire_allied_perils = (!empty($request->get('product_fire_and_allied_perils'))) ? implode(",", $request->get('product_fire_and_allied_perils')) : null;
        $policyObj->id_number = $request->get('product_id_number');
        $policyObj->client_name = $request->get('product_name');
        $policyObj->risk_covered = $request->get('product_risk_covered');
        $policyObj->insured_sum = $request->get('product_insured_sum');
        $policyObj->deductable = $request->get('product_deductible');
        $policyObj->car_value = $request->get('product_car_value');
        $policyObj->property_coverage = $request->get('product_own_damage');
        $policyObj->third_party_liability = $request->get('product_third_party_liability');
        $policyObj->coverage = $request->get('product_individual_coverage');
        $policyObj->accident_sum_covered = $request->get('product_accident_sum');
        $policyObj->country_coverage = $request->get('product_country_coverage');
        $policyObj->type_of_coverage = $request->get('product_type_of_coverage');

        if ($policyObj->isDirty()) {
            $dirty = $policyObj->getDirty();
            $policyObj->save();
            $editedjsonValues = json_encode($dirty);
            $logArray[] = array("policy_id" => $request->get('policy_id'),
                "kind" => 'Policy product basic detail was changed',
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => date('Y-m-d H:i:s'),
                "edited_json_values" => $editedjsonValues
            );

            DB::table('policy_log')->insert($logArray);
        }



        $policyproductObj = '';
        if (in_array($request->get('policy_product'), array(19, 20, 35, 22, 15, 30, 24, 38))) {
            $editFlag = $request->get('editFlag', 0);

            if ($editFlag) {

                $policyproductObjDetails = Policy_product_details::where('policy_id', '=', $request->get('policy_id'))->first();

                $newproductArray = ($policyproductObjDetails !== null) ? json_decode(json_encode($policyproductObjDetails), true) : array();

                $policyproductObj = (count($newproductArray) > 0) ? $policyproductObjDetails : new Policy_product_details();
            } else {

                $policyproductObj = new Policy_product_details();
                $policyproductObj::where('policy_id', $request->get('policy_id'))->delete();
            }
            $policyproductObj->policy_id = $request->get('policy_id');
            switch ($request->get('policy_product')) {
                case 19:case 20:
                    $policyproductObj->date_of_shipment = (!empty($request->input('product_date_shipment'))) ? date('Y-m-d', strtotime($request->get('product_date_shipment'))) : null;
                    $policyproductObj->kind_of_goods = $request->get('product_kind_of_goods');
                    $policyproductObj->type_of_cover = $request->get('product_type_cover');
                    $policyproductObj->terms_of_sale = json_encode($request->get('product_term_of_sale'));
                    break;
                case 35:
                    $policyproductObj->property_all_risks = $request->get('product_property_all_risk');
                    break;
                case 22:
                    $policyproductObj->sponsor_number = $request->get('product_sponsor_number');
                    $policyproductObj->dob = (!empty($request->input('product_dob'))) ? date('Y-m-d', strtotime($request->get('product_dob'))) : null;
                    break;
                case 15:
                    $policyproductObj->personal_property_coverage = $request->get('product_personal_property_coverage');
                    $policyproductObj->temporary_rental_cost_coverage = $request->get('product_temporary_rental_costs_coverage');
                    break;
                case 24:
                    $policyproductObj->no_of_passengers = $request->get('product_number_of_passenger');
                    break;
                case 30:
                    $policyproductObj->death_sum_covered = $request->get('product_death_sum');

                    break;
                case 38:
                    $policyproductObj->duration_coverage = $request->get('product_duration_of_coverage');
                    break;
            }
            $policyproductObj->save();
        }
    }

    /**
     * TO generate the default installment details of the policy
     * @param Request $request
     * @return type
     */
    public function generateInstallment(Request $request) {

        $installmentNumber = $request->get('installment_number');
        $policyObj = policy::find($request->get('policyId'));
        $vat = $policyObj->tax;
        $policyStartDate = $policyObj->start_date;
        $policyEndDate = $policyObj->end_date;
        $totalPremium = floatval($request->get('premium_amount'));

        $startDate = $policyStartDate;

        $installmentAmount = floatval($totalPremium / $installmentNumber);
        $incrementMonth = 12 / $installmentNumber;
        $intallmentArray = [];

        $premiumwithVat = floatval($totalPremium + (($totalPremium * $vat) / 100 ));

        for ($i = 1; $i <= $installmentNumber; $i++) {
            $time = strtotime($startDate);
            //$intallmentArray[$i]['startDate'] = date("Y-m-d", $time);
            $intallmentArray[$i]['startDate'] = $policyStartDate;
            $tobeAdded = $i * $incrementMonth;
            $endDate = date("Y-m-d", strtotime("+$tobeAdded month", strtotime($policyObj->start_date)));
            if ($endDate > date('Y-m-d', strtotime($policyEndDate))) {
                $endDate = date('Y-m-d', strtotime($policyEndDate));
            }
            // $intallmentArray[$i]['endDate'] = $endDate;
            $intallmentArray[$i]['endDate'] = $policyEndDate;
            $startDate = $endDate;
            $intallmentArray[$i]['dueDate'] = $policyStartDate;
            $intallmentArray[$i]['amount'] = $installmentAmount;

            $intallmentArray[$i]['vat_percentage'] = floatval($vat);
            $intallmentArray[$i]['vat_amount'] = ( ($installmentAmount * $vat) / 100 );
            $intallmentArray[$i]['amount_with_vat'] = floatval($installmentAmount + ( ($installmentAmount * $vat) / 100 ));
        }

        $returnHTML = '';
        if (count($intallmentArray) > 0) {
            $returnHTML = view('Policy/installmenttplform', array('installments' => $intallmentArray, 'totalPremium' => $totalPremium, 'installmentnumber' => $installmentNumber, 'premiumwithVat' => $premiumwithVat))->render();
        }


        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * TO save the installment details of the policy
     * @param Request $request
     */
    private function saveInstallmentData(Request $request) {

        if ($request->get('installmentschedule_date') !== null && count($request->get('installmentschedule_date')) > 0) {
            $policyinstallObj = new PolicyInstallment();
            $whereArray[] = ['policy_id', '=', $request->get('policy_id')];
            $whereArray[] = ['installment_type', '=', 1];
            $whereArray[] = ['default_flag', '=', 0];

            $policyObj = policy::find($request->get('policy_id'));
            $policyVat = $policyObj->tax;
            $additionalAmount = $policyObj->additional_amount;

            $policyinstallObj::where($whereArray)->delete();
            $insertArray = [];
            $paidArray = [];
            $startDateArray = $request->get('installmentschedule_date');
            $endDateArray = $request->get('installmentschedule_date_end');
            $dueDateArray = $request->get('installmentschedule_date_due');
            $amountArray = $request->get('installmentschedule_sum');
            $paidStatus = $request->get('installmentschedule_paidstatus');
            $vatAmount = $request->get('installmentschedule_vatamount');
            $vatPercentage = $request->get('installmentschedule_vatpercentage');
            $paidAmount = $request->get('inst_paid_amount');

            for ($i = 1; $i <= count($request->get('installmentschedule_date')); $i++) {
                $insertArray[$i]['policy_id'] = $request->get('policy_id');
                $insertArray[$i]['installment_number'] = $i;
                $insertArray[$i]['start_date'] = date('Y-m-d', strtotime($startDateArray[$i]));
                $insertArray[$i]['end_date'] = date('Y-m-d', strtotime($endDateArray[$i]));
                $insertArray[$i]['due_date'] = date('Y-m-d', strtotime($dueDateArray[$i]));
                $insertArray[$i]['amount'] = floatval($amountArray[$i]);
                $insertArray[$i]['paid_status'] = isset($paidStatus[$i]) ? 1 : 0;
                if (isset($paidStatus[$i])) {
                    $paidArray[$i]['policy_id'] = $request->get('policy_id');
                    $paidArray[$i]['paid_amount'] = floatval($paidAmount[$i]);
                    $paidArray[$i]['paid_date'] = date('Y-m-d H:i');
                    $insertArray[$i]['paid_amount'] = floatval($paidAmount[$i]);
                } else {
                    $insertArray[$i]['paid_amount'] = 0;
                }

                $insertArray[$i]['additional_amount'] = 0;
                $insertArray[$i]['vat_amount'] = floatval($vatAmount[$i]);
                if ($i == 1) {
                    $insertArray[$i]['additional_amount'] = $additionalAmount;
                    $insertArray[$i]['vat_amount'] = floatval((($amountArray[$i] + $additionalAmount) * $policyVat) / 100);
                }

                $insertArray[$i]['installment_type'] = 1;

                $insertArray[$i]['vat_percentage'] = floatval($vatPercentage[$i]);
            }

            if (count($insertArray) > 0) {
                DB::table('policy_intallment')->insert($insertArray);
            }
            if (count($paidArray) > 0) {
                DB::table('policy_paid_details')->insert($paidArray);
            }
        }

        if ($request->get('policy_installments') == 0 || $request->get('installmentschedule_date') === null) {
            //insert one entry to the installment table
            $this->defaultInstallmentEntry($request);
        }
    }

    /**
     * To save the product object of the policy
     * @param type $request
     */
    private function saveProductObjects($request) {

        if (!empty($request->input('object_type'))) {
            $insertArray = [];
            $productObj = new ProductObject();
            $productObj::where('policy_id', $request->get('policy_id'))->delete();
            switch ($request->get('policy_product')) {
                case 15:

                    $insertArray[] = array('policy_id' => $request->get('policy_id'),
                        'object_type' => $request->get('object_type'),
                        'address' => $request->get('object_address'),
                        'property_type' => $request->get('object_property_type'),
                        'year_built' => $request->get('object_yearbuilt'),
                        'area' => $request->get('object_area'),
                        'construction_material' => $request->get('object_construction_material'));

                    break;
                case 24:case 27:

                    $makefieldValueArray = $request->get('object_make');
                    $modelfieldValueArray = $request->get('object_model');

                    $yearfieldValueArray = $request->get('object_year');
                    $licenseplatefieldValueArray = $request->get('object_license_plate');
                    $bodytypefieldValueArray = $request->get('object_body_type');
                    $grossweightfieldValueArray = $request->get('object_gross_weight');
                    $vincodefieldValueArray = $request->get('object_vincode');
                    $usagefieldValueArray = $request->get('object_usage');
                    $passengernumberfieldValueArray = $request->get('object_number_of_passengers');
                    $powerfieldValueArray = $request->get('object_power');
                    $coverageStartDate = $request->get('object_coverage_begin');
                    $coverageEndDate = $request->get('object_coverage_end');

                    if ($request->get('object_make') !== null) {
                        for ($i = 1; $i <= count($request->get('object_make')); $i++) {
                            $insertArray[$i]['policy_id'] = $request->get('policy_id');
                            $insertArray[$i]['object_type'] = $request->get('object_type');
                            $insertArray[$i]['make'] = $makefieldValueArray[$i];
                            $insertArray[$i]['model'] = $modelfieldValueArray[$i];
                            $insertArray[$i]['year'] = $yearfieldValueArray[$i];
                            $insertArray[$i]['license_plate'] = $licenseplatefieldValueArray[$i];
                            $insertArray[$i]['body_type'] = $bodytypefieldValueArray[$i];
                            $insertArray[$i]['gross_weight'] = $grossweightfieldValueArray[$i];

                            $insertArray[$i]['vin_code'] = $vincodefieldValueArray[$i];
                            $insertArray[$i]['vehicle_usage'] = $usagefieldValueArray[$i];
                            $insertArray[$i]['no_of_passengers'] = $passengernumberfieldValueArray[$i];
                            $insertArray[$i]['power'] = $powerfieldValueArray[$i];

                            $insertArray[$i]['coverage_start_date'] = (!empty($coverageStartDate[$i])) ? date('Y-m-d', strtotime($coverageStartDate[$i])) : null;
                            $insertArray[$i]['coverage_end_date'] = (!empty($coverageEndDate[$i])) ? date('Y-m-d', strtotime($coverageEndDate[$i])) : null;
                        }
                    }






                    break;
                case 30:case 38:
                    $firstNameArray = $request->get('object_last_name');
                    $lastNameArray = $request->get('object_middle_name');
                    $dobDateArray = $request->get('object_dob');
                    $genderArray = $request->get('object_gender');
                    $coverageStartDate = $request->get('object_coverage_begin');
                    $coverageEndDate = $request->get('object_coverage_end');

                    if ($request->get('object_last_name') !== null) {
                        for ($i = 1; $i <= count($request->get('object_last_name')); $i++) {

                            $insertArray[$i]['policy_id'] = $request->get('policy_id');
                            $insertArray[$i]['last_name'] = $firstNameArray[$i];
                            $insertArray[$i]['first_name'] = $lastNameArray[$i];
                            $insertArray[$i]['dob'] = date('Y-m-d', strtotime($dobDateArray[$i]));
                            $insertArray[$i]['object_type'] = $request->get('object_type');
                            $insertArray[$i]['gender'] = $genderArray[$i];
                            $insertArray[$i]['coverage_start_date'] = (!empty($coverageStartDate[$i])) ? date('Y-m-d', strtotime($coverageStartDate[$i])) : null;
                            $insertArray[$i]['coverage_end_date'] = (!empty($coverageEndDate[$i])) ? date('Y-m-d', strtotime($coverageEndDate[$i])) : null;
                        }
                    }


                    break;
            }

            if (count($insertArray) > 0) {
                DB::table('policy_product_object')->insert($insertArray);
            }
        }
    }

    /**
     * To get create policy form
     * @return type
     */
    public function createPolicy() {
        $allCustomers = DB::table('customers')->distinct()->where('status', '1')->orderBy('id')->pluck('name', 'id')->toArray();
        return view('Policy/addPolicyForm', array('allCustomers' => $allCustomers, 'customerId' => 0));
    }

    /**
     * To list policy details
     * @return type
     */
    public function listPolicy() {

        $allPolicies = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"))
                        ->orderBy('policies.updated_at', 'desc')->get();

        return view('Policy/policyList', array('allpolicies' => $allPolicies, 'customerId' => 0));
    }

    /**
     * To get policy details
     * @param integer $policyId
     * @return type
     */
    public function policyDetails($policyId) {

        $allowedRoles = [
            'CUSTOMER_MANAGER',
            'CUSTOMER_OFFICER'
        ];

        if (session()->has('policyoverviewtabselected')) {
            $this->selectedTab = session()->get('policyoverviewtabselected');
        }

        $policyDetails = DB::table('policies')
                        ->join('customers', 'customers.id', '=', 'policies.customer_id')
                        ->join('users as u', 'u.id', '=', 'policies.created_by')
                        ->leftJoin('crm_main_table as mt', 'policies.crm_id', '=', 'mt.id')
                        ->leftJoin('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                        ->leftJoin('policies as pp', 'policies.previous_policy_id', '=', 'pp.id')
                        ->leftJoin('users as au', 'policies.policy_approved_by', '=', 'au.id')
                        ->select('policies.*', 'pp.policy_number as previusPolicy', 'policy_product_details.*', 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', 'insurance_product.product_name_ar', 'insurer_details.insurer_name_ar', DB::raw("(case policies.renewal_status when 0 then 'No' when 1 then 'Yes'   end) AS policystatusString"), 'mt.policy_schedule_flag', 'u.name as createdUser', 'au.name as approveduser', DB::raw("(SELECT 
   name
FROM users as au  where au.id=policies.assigned_by
  ) as assignedby"))
                        ->where("policies.id", "=", $policyId)
                        ->orderBy('policies.updated_at', 'desc')->first();

        if (array_intersect($allowedRoles, Auth::user()->roles)) {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
            if ($policyDetails && !in_array($policyDetails->customer_id, $subcompanyData)) {

                abort(403, 'Unauthorized access');
            }
        }

        $periodDetails = DB::table('finance_period_settings')
                ->where('period_year', date('Y', strtotime($policyDetails->issue_date)))
                ->where('period_month', date('n', strtotime($policyDetails->issue_date)))
                ->where('period_status', '1')
                ->count();

        $lockPolicy = false;
        if (($policyDetails->policy_status == 0 || $policyDetails->policy_status == 6) && $periodDetails > 0) {
            $lockPolicy = true;
        }


        $commissionDetails = DB::table('policy_commission as pc')
                        ->join('policies as p', function ($join) use ($policyId) {
                            $join->on('pc.policy_id', '=', 'p.id');
                            $join->where('pc.policy_id', '=', $policyId);
                        })
                        ->join('policy_intallment as im', function ($leftjoin) use ($policyId) {
                            $leftjoin->on('pc.installment_id', '=', 'im.id');
                            $leftjoin->where('im.policy_id', '=', $policyId);
                        })
                        ->leftJoin('policy_endorsement as pe', function ($leftjoin) use ($policyId) {
                            $leftjoin->on('pe.id', '=', 'im.endorsement_id');
                            $leftjoin->whereIn('im.installment_type', [1, 2]);
                            $leftjoin->where('pe.policy_id', '=', $policyId);
                        })
                        ->leftJoin('policy_salesperson as sp', function ($leftjoin) use ($policyId) {
                            $leftjoin->on('sp.salesperson_id', '=', 'pc.sales_person_id');
                            $leftjoin->where('sp.policy_id', '=', $policyId);
                        })
                        ->leftJoin('users', 'users.id', '=', 'pc.sales_person_id')
                        ->select(DB::raw("if(`sp`.id>0,3,1) as sortOrder"), 'pc.*', 'users.name as salesperson', DB::raw("SUM(pc.amount) AS totalAmount"), 'sp.reject_reason as commissionrejectreason', 'sp.approved_status as commissionstatus', 'sp.salesperson_id')
                        ->whereRaw('(pe.endorsement_status=2 or pe.endorsement_status is null)')
                        ->where('pc.policy_id', '=', $policyId)
                        ->orderBy('sortOrder', 'desc')
                        ->groupBy('pc.sales_person_id')->get();

        $whereArray[] = ["policy_commission.policy_id", "=", $policyId];
        $whereArray[] = ["policy_commission.distributor_type", "=", 'diamond'];

        $companyRevanue = DB::table('policy_commission as pc')
                ->join('policies as p', function ($join) use ($policyId) {
                    $join->on('pc.policy_id', '=', 'p.id');
                    $join->where('pc.policy_id', '=', $policyId);
                    $join->where('pc.distributor_type', '=', 'diamond');
                })
                ->leftJoin('policy_intallment as im', function ($leftjoin) {
                    $leftjoin->on('pc.installment_id', '=', 'im.id');
                })
                ->leftJoin('policy_endorsement as pe', function ($leftjoin) {
                    $leftjoin->on('pe.id', '=', 'im.endorsement_id');

                    $leftjoin->whereIn('im.installment_type', [1, 2, 3]);
                })
                ->leftJoin('users', 'users.id', '=', 'pc.sales_person_id')
                ->select('pc.*', 'users.name as salesperson', DB::raw("SUM(pc.amount) AS totalAmount"))
                ->whereRaw('(pe.endorsement_status=2 or pe.endorsement_status is null)')
                ->orderBy('pc.id', 'desc')
                ->groupBy('pc.distributor_type')
                ->first();

//dd($commissionDetails->toSql(),$commissionDetails->getBindings());
        $newrevanueArray = ($companyRevanue !== NULL) ? json_decode(json_encode($companyRevanue), true) : array();

        $companyCommission = (count($newrevanueArray) > 0) ? $companyRevanue->totalAmount : 0.00;

        //DOCUMENTS DETAILS
        $documentCount = DB::table('dp_customer_document as cd')
                ->join('policies', 'policies.id', '=', 'cd.policy_id')
                ->select('cd.id')
                ->where("cd.policy_id", "=", $policyId)
                ->where("cd.endorsement_crm_id", "=", null)
                ->where("cd.claim_id", "=", null)
                ->where("cd.type", "!=", 11)
                ->count();

        $vatAmount = DB::table('policies as p')
                ->leftJoin('policy_intallment as im', 'p.id', '=', 'im.policy_id')
                ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                ->select(DB::raw("SUM(im.vat_amount) AS installmentVat"), "p.vat_amount as premiumVat")
                ->where("p.id", "=", $policyId)
                ->where(function ($query) {
                    $query->where('pe.endorsement_status', '=', 2)
                    ->orWhere('pe.endorsement_status', '=', null);
                })
                ->first();

        //INSTALLMENT DETAILS
        $installmentDetails = DB::table('policy_intallment as im')
                        ->join('policies', 'policies.id', '=', 'im.policy_id')
                        ->leftJoin('policy_endorsement as pe', 'pe.id', '=', 'im.endorsement_id')
                        ->select('im.*', DB::raw("(case collect_by when '1' then 'Broker' when '2' then 'Insurer' when '3' then 'Retailer' else 'Premium financier' end) AS collectionString"), 'pe.endorsement_number')
                        ->where("policies.id", "=", $policyId)
                        ->where(function ($query) {
                            $query->where('pe.endorsement_status', '=', 2)
                            ->orWhere('pe.endorsement_status', '=', null);
                        })
                        ->orderBy('im.due_date', 'asc')->get();

        $coverageFields = $this->createFieldArray($policyDetails->product_id);
        $labelDetails = $this->coverageLabelDetails($policyDetails->product_id);
        $productObjectDetails = DB::table('policies')
                        ->leftJoin('policy_product_object', 'policy_product_object.policy_id', '=', 'policies.id')
                        ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                        ->select('policies.*', 'policy_product_object.*', 'policy_product_object.id as objectId')
                        ->where("policies.id", "=", $policyId)
                        ->orderBy('policies.updated_at', 'desc')->get();

        $endorsementCount = DB::table('policy_endorsement')->select('id')->where('policy_id', $policyId)->count();

        $endorsementAmount = DB::table('policy_endorsement')->where('policy_id', $policyId)->where('endorsement_status', 2)->sum('amount');

        $claimCount = DB::table('policy_claims')->where('policy_id', $policyId)->count();

        $headTitle = 'Policy overview: ' . (empty($policyDetails->policy_number) ? '--- not issued ---' : $policyDetails->policy_number);
        $policyScheduleCount = DB::table('policy_schedule')->where('policy_id', $policyId)->count();
        $policyRequestCount = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('policy_id', $policyId)->count();

        //find lock details



        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardFinancePolicyList'), 'title' => 'Policy');
        } else {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@technicalPolicyDetails'), 'title' => 'Policy');
        }
        $userData = DB::table('users')->distinct()->where('status', '1')->where('department', "=", 'sales')->orderBy('id')->pluck('name', 'id')->toArray();
        $salespersonIds = DB::table('policy_salesperson as ps')->join('users as u', 'u.id', '=', 'ps.salesperson_id')->where('ps.policy_id', $policyId)->select('u.id')->get();
        $salepersonIdArray = [];
        if (count($salespersonIds) > 0) {
            foreach ($salespersonIds as $saleid) {
                $salepersonIdArray[] = $saleid->id;
            }
        }
        // Payment entry details

        $paymentDetails = DB::table('customer_payments as cp')->join('customer_balance_sheet as bs', 'cp.id', '=', 'bs.payment_id')->join('policies as p', 'p.id', '=', 'bs.policy_id')->join('customers as c', 'c.id', '=', 'bs.customer_id')->join('insurer_details as ins', 'ins.id', '=', 'bs.insurer_id')->select('c.name as customerName', 'ins.insurer_name', 'p.policy_number', 'bs.account_number', 'cp.bill_description as description', 'bs.transaction_date', 'bs.credit_amount', 'bs.debit_amount', 'p.policy_number', 'bs.customer_id', 'bs.id', 'cp.file_name', 'cp.created_date', 'bs.approved_status', 'bs.created_by')->where('bs.entry_type', '=', '3')->where('bs.policy_id', '=', $policyId)->get();

        $data = array('policyDetails' => $policyDetails, 'commissionDetails' => $commissionDetails, 'companyRevanue' => $companyCommission, 'documentCount' => $documentCount, 'customerId' => $policyDetails->customer_id, 'installmentDetails' => $installmentDetails, 'coverageDetails' => $coverageFields, 'coverageLabel' => $labelDetails, 'objectDetails' => $productObjectDetails, 'headTitle' => $headTitle, 'overviewTab' => $this->selectedTab, 'endorsementCount' => $endorsementCount, 'vatAmount' => $vatAmount, 'endorsementamount' => $endorsementAmount, 'breadcrumb' => $breadcrumbDetails, 'policyscheduleCount' => $policyScheduleCount, 'claimCount' => $claimCount, 'policyrequestCount' => $policyRequestCount, 'userDetails' => $userData, 'lockPolicy' => $lockPolicy, 'paymentdetails' => $paymentDetails, 'salepersonArray' => $salepersonIdArray);
        return view('Policy/policyoverview', $data);
    }

    /**
     * To get field array
     * @param integer $productId
     * @return array
     */
    private function createFieldArray($productId) {

        switch ($productId) {
            case 1:case 2:case 3:case 4:case 5:case 6:case 7:case 8:case 9:case 10:case 12:case 13:case 14:case 16:case 17:case 18:case 21:case 23:
                $ProductFieldDetails = ['coverage_info', 'information'];
                break;
            case 28:case 29:case 31:case 32:case 33:case 34:case 37:case 39:
                $ProductFieldDetails = ['information', 'coverage_info'];
                break;
            case 11:case 36:
                $ProductFieldDetails = ['commercial_registration', 'no_of_members'];
                break;
            case 25:case 26:
                $ProductFieldDetails = ['commercial_registration', 'no_of_members'];
                break;
            case 19:case 20:
                $ProductFieldDetails = ['commercial_registration', 'transportation_type', 'date_of_shipment', 'kind_of_goods', 'type_of_cover', 'terms_of_sale'];
                break;
            case 35:
                $ProductFieldDetails = ['fire_lightening', 'fire_allied_perils', 'property_all_risks'];
                break;
            case 22:
                $ProductFieldDetails = ['client_name', 'id_number', 'dob', 'sponsor_number'];
                break;
            case 15:
                $ProductFieldDetails = ['risk_covered', 'insured_sum', 'deductable', 'personal_property_coverage', 'temporary_rental_cost_coverage'];
                break;
            case 24:
                $ProductFieldDetails = ['car_value', 'deductable', 'no_of_passengers'];
                break;
            case 27:
                $ProductFieldDetails = ['third_party_liability', 'property_coverage'];
                break;
            case 30:
                $ProductFieldDetails = ['coverage', 'accident_sum_covered', 'death_sum_covered'];
                break;
            case 38:
                $ProductFieldDetails = ['country_coverage', 'type_of_coverage', 'duration_coverage', 'no_of_members'];
                break;
            default:
                $ProductFieldDetails = array();
        }

        return $ProductFieldDetails;
    }

    /**
     * To coverage label details
     * @param integer $productId
     * @return array
     */
    private function coverageLabelDetails($productId) {
        $labelDetails = array();
        switch ($productId) {
            case 1:case 2:case 3:case 4:case 5:case 6:case 7:case 8:case 9:case 10:case 12:case 13:case 14:case 16:case 17:case 18:case 21:case 23:
                $labelDetails = ['Coverage info', 'Info'];
                break;
            case 28:case 29:case 31:case 32:case 33:case 34:case 37:case 39:
                $labelDetails = ['Coverage info', 'Info'];
                break;
            case 11:case 36:
                $labelDetails = ['Commercial registration', 'Number of members'];
                break;
            case 25:case 26:
                $labelDetails = ['Commercial registration', 'Number of members'];
                break;
            case 19:case 20:
                $labelDetails = ['Commercial registration', 'Transportation type', 'Date of shipment', 'Kind of goods', 'Type of cover', 'Terms of sale'];
                break;
            case 35:
                $labelDetails = ['Fire and lightening', 'Fire and allied perils', 'Property all risks'];
                break;
            case 22:
                $labelDetails = ['Name', 'Id number', 'Date of birth', 'Sponsor Number'];
                break;
            case 15:
                $labelDetails = ['Risk covered', 'Insured sum', 'Deductible', 'Personal property coverage', 'Temporary rental costs coverage'];
                break;
            case 24:
                $labelDetails = ['Car value', 'Deductible', 'Number of passengers'];
                break;
            case 27:
                $labelDetails = ['Third party liability', 'Property coverage'];
                break;
            case 30:
                $labelDetails = ['Coverage', 'Accident sum covered', 'Death sum covered'];
                break;
            case 38:
                $labelDetails = ['Country coverage', 'Type of coverage', 'Duration coverage', 'Number of members'];
                break;
            default:
                $labelDetails = array();
        }

        return $labelDetails;
    }

    /**
     * To get document details
     * @param integer $customerId
     * @param integer $policyId
     * @return type
     */
    public function documentDetails($customerId, $policyId) {
        //DOCUMENTS DETAILS

        $documentDetails = DB::table('dp_customer_document as cd')
                ->join('policies', 'policies.id', '=', 'cd.policy_id')
                ->leftJoin('users', 'users.id', '=', 'cd.upload_by')
                ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'cd.type')
                ->select('cd.*', 'users.name as uploadedBy', 'dt.title as docType', 'cd.id as docId', DB::raw("(case dt.id when 2 then 'General' when 4 then 'UW'  when 7 then 'Quote' when 10 then 'Policy' when 11 then 'Endorsement' when 14 then 'Payments' when 15 then 'Invoices' else 'Issuance docs'   end) AS documentTypes"))
                ->where("policies.id", "=", $policyId)
                ->where("cd.endorsement_crm_id", "=", null)
                ->where("cd.claim_id", "=", null);

        if (Auth::user()->user_type == 'customer') {
            $documentDetails = $documentDetails->whereIn("dt.id", [10, 11, 13, 15])->orderBy('cd.type', 'asc')->get();
        } elseif (Auth::user()->department = 'operation' && in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles)) {
            $documentDetails = $documentDetails->whereNotIn("dt.id", [4, 7, 12])->orderBy('cd.type', 'asc')->get();
        } elseif (Auth::user()->department = 'operation' && in_array('ROLE_OPERATION', Auth::user()->roles)) {
            $documentDetails = $documentDetails->whereNotIn("dt.id", [4, 7, 9, 12])->orderBy('cd.type', 'asc')->get();
        } elseif (Auth::user()->department == 'technical') {
            $documentDetails = $documentDetails->where("dt.id", "!=", 11)->orderBy('cd.type', 'asc')->get();
        } elseif (in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $documentDetails = $documentDetails->whereNotIn("dt.id", [4, 7])->orderBy('cd.type', 'asc')->get();
        } else {
            $documentDetails = $documentDetails->where("dt.id", "!=", 11)->orderBy('cd.type', 'asc')->get();
        }

        $data = array('documentDetails' => $documentDetails, 'policyId' => $policyId, 'customerId' => $customerId);
        $returnHTML = view('Policy/documentData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To get object form details
     * @param type $policyId
     * @param type $productId
     * @param type $id
     * @return type
     */
    public function editObjectForm($policyId, $productId, $id = 0) {

        if ($id > 0) {
            $productObjectDetails = DB::table('policy_product_object as obj')
                    ->select('obj.*')
                    ->where("id", "=", $id)
                    ->first();
        } else {
            $productObjectDetails = array();
        }



        switch ($productId) {

            case 15:

                $objectHtml = view('Policy/propertyobjecttplform', array('formtitle' => 'Private property', 'objdata' => $productObjectDetails, 'policyId' => $policyId))->render();
                break;
            case 24:

                $objectHtml = view('Policy/vehicleobjecttplform', array('formtitle' => 'Vehicle', 'singleFlag' => true, 'objdata' => $productObjectDetails, 'policyId' => $policyId))->render();
                break;
            case 27:

                $objectHtml = view('Policy/vehicleobjecttplform', array('formtitle' => 'Vehicle', 'singleFlag' => false, 'objdata' => $productObjectDetails, 'policyId' => $policyId))->render();
                break;
            case 30:

                $objectHtml = view('Policy/singlepersonobjecttplform', array('formtitle' => 'Person', 'objdata' => $productObjectDetails, 'policyId' => $policyId))->render();
                break;
            case 38:

                $objectHtml = view('Policy/singlepersonobjecttplform', array('formtitle' => 'Person', 'objdata' => $productObjectDetails, 'policyId' => $policyId))->render();
                break;
            default:
                $objectHtml = '';
        }
        return response()->json(array('status' => true, 'content' => $objectHtml));
    }

    /**
     * To update object details
     * @param Request $request
     * @param integer $policyId
     * @param integer $objectId
     * @return type
     */
    public function updateObjectDetails(Request $request, $policyId, $objectId) {

        $insertArray = $this->createObjectValueArray($request, $policyId);
        if (count($insertArray) > 0) {
            DB::table('policy_product_object')->where('id', '=', $objectId)->update($insertArray);
        }
        $logArray[] = array("policy_id" => $policyId,
            "kind" => 'Policy object detail was changed',
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);

        Session::flash('success', 'Successfully updated object data!!!!');
        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * To update coverage info
     * @param integer $policyId
     * @param integer $productId
     * @return type
     */
    public function updateCoverageInfo($policyId, $productId) {

        $policyProductDetails = DB::table('policies')
                ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                ->select('policies.*', 'policy_product_details.*', 'insurance_product.product_name as productTitle', 'policies.id as mainId')
                ->where("policies.id", "=", $policyId)
                ->first();

        $headTitle = 'Policy: ' . (empty($policyProductDetails->policy_number) ? '--- not issued ---' : $policyProductDetails->policy_number) . ": Edit product info";

        $productTitle = ucfirst($policyProductDetails->productTitle);

        switch ($productId) {
            case 1:case 2:case 3:case 4:case 5:case 6:case 7:case 8:case 9:case 10:case 12:case 13:case 14:case 16:case 17:case 18:case 21:case 23:
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 28:case 29:case 31:case 32:case 33:case 34:case 37:case 39:
                $returnHTML = view('Policy/generalproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 11:case 36:
                $returnHTML = view('Policy/medicalinsuranceproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 25:case 26:
                $returnHTML = view('Policy/motorfleetproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 19:case 20:
                $returnHTML = view('Policy/marineproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 35:
                $returnHTML = view('Policy/propertyproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 22:
                $returnHTML = view('Policy/medicalindividualproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 15:
                $returnHTML = view('Policy/houseinsuranceproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 24:
                $returnHTML = view('Policy/motorcomprehensiveindividualproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 27:
                $returnHTML = view('Policy/motortplindividualproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 30:
                $returnHTML = view('Policy/personalaccidentproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            case 38:
                $returnHTML = view('Policy/travelproductfieldstplform', array('formtitle' => $productTitle, 'productData' => $policyProductDetails, 'headTitle' => $headTitle))->render();
                break;
            default:
                $returnHTML = '';
        }


        $data = array('innerHtml' => $returnHTML, 'headTitle' => $headTitle, 'productData' => $policyProductDetails);

        return view('Policy/editCoverageForm', $data);
    }

    /**
     * To edit product info
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function editProductInfo(Request $request, $policyId) {

        $policyObj = policy::find($policyId);
        if ($policyObj->commision != $request->get('policy_commission')) {

            $this->recalculateCommission($request);
        }
        $this->saveProductDetails($request);
        $editedjsonValues = json_encode($request->request->all());
        $logArray[] = array("policy_id" => $policyId,
            "kind" => 'Policy product detail was changed',
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'),
            "edited_json_values" => $editedjsonValues
        );

        DB::table('policy_log')->insert($logArray);
        Session::flash('success', 'Successfully updated product data!!!!');
        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * To edit policy info
     * @param type $policyId
     * @return type
     */
    public function editPolicyInfo($policyId) {
        $allCustomers = DB::table('customers')->distinct()->where('status', '1')->orderBy('id')->pluck('name', 'id')->toArray();
        $insuranceCompany = DB::table('insurer_details')->distinct()->where('status', '1')->orderBy('id')->pluck('insurer_name', 'id')->toArray();

        $policyDetails = DB::table('policies')
                ->join('customers', 'customers.id', '=', 'policies.customer_id')
                ->select('policies.*', 'policies.id as mainId', 'customers.name as customerName')
                ->where("policies.id", "=", $policyId)
                ->first();

        $headTitle = 'Edit: policy info: ' . (empty($policyDetails->policy_number) ? '--- not issued ---' : $policyDetails->policy_number);
        $assignedby = DB::table('users')->distinct()->where('status', '1')->where('user_type', "!=", 'customer')->orderBy('name')->pluck('name', 'id')->toArray();

        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardFinancePolicyList'), 'title' => 'Policy');
        } else {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@technicalPolicyDetails'), 'title' => 'Policy');
        }
        $editflag = false;
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)) {
            $editflag = true;
        }


        $data = array('policyData' => $policyDetails, 'insurancecompany' => $insuranceCompany, 'allCustomers' => $allCustomers, 'headTitle' => $headTitle, 'breadcrumb' => $breadcrumbDetails, 'assignedby' => $assignedby, 'editbyflag' => $editflag);
        return view('Policy/editPolicyForm', $data);
    }

    /**
     * To update policy status
     * @param Request $request
     * @return type
     */
    public function updatePolicyDetails(Request $request) {
        if ($request->get('policy_id') > 0) {
            $policyObj = policy::find($request->get('policy_id'));
        }
        $editedjsonValues = json_encode($request->request->all());
        $dateObj = date('Y-m-d H:i:s');
        $policyId = $request->get('policy_id');
        if ($request->has('customer_id')) {
            $policyObj->customer_id = $request->get('customer_id');
        }
        if ($request->has('policy_date_issue')) {
            $policyObj->issue_date = date('Y-m-d H:i:s', strtotime($request->get('policy_date_issue')));
        }
        if ($request->has('policy_date_start')) {
            $policyObj->start_date = date('Y-m-d H:i:s', strtotime($request->get('policy_date_start')));
        }
        if ($request->has('policy_date_end')) {
            $policyObj->end_date = date('Y-m-d H:i:s', strtotime($request->get('policy_date_end')));
        }
        if ($request->has('policy_salestype')) {
            $policyObj->sales_type = $request->get('policy_salestype');
        }
        if ($request->has('policy_insurer')) {
            $policyObj->insurer_id = $request->get('policy_insurer');
        }
        if ($request->has('policy_type')) {
            $policyObj->policy_type = $request->get('policy_type', 1);
        }
        if ($request->has('policy_renewalstatus')) {
            $policyObj->renewal_status = $request->get('policy_renewalstatus');
        }
        if ($request->has('policy_number')) {
            $policyObj->policy_number = $request->get('policy_number');
        }
        if ($request->has('customer_sales_assignby')) {
            $policyObj->assigned_by = ($request->get('customer_sales_assignby') !== '') ? $request->get('customer_sales_assignby') : null;
        }

        if ($policyObj->isDirty()) {
            $dirty = $policyObj->getDirty();
            // Save only if something changed
            $policyObj->updated_at = $dateObj;
            $policyObj->save();

            $logArray[] = array("policy_id" => $request->get('policy_id'),
                "kind" => 'Policy details was changed',
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => date('Y-m-d H:i:s'),
                "edited_json_values" => json_encode($dirty)
            );

            DB::table('policy_log')->insert($logArray);

            Session::flash('success', 'Successfully updated policy data!!!!');
            return redirect()->route('policyoverview', ['policyId' => $policyId]);
        } else {
            Session::flash('info', 'No changes were made.');

            return redirect()->route('policyoverview', ['policyId' => $policyId]);
        }
    }

    /**
     * To recalculate commission amount
     * @param type $request
     */
    private function recalculateCommission($request) {
        $policyObj = policy::find($request->get('policy_id'));
        $datetime = date('Y-m-d H:i:s');
        $percentage = floatval($request->get('policy_commission', 0));
        $InstallmentDetails = DB::table('policy_intallment as pi')
                        ->select('pi.*')->where('pi.policy_id', $request->get('policy_id'))->get();

        $insertArray = array();
        $salespersonData = DB::table('policy_salesperson as pc')
                        ->select('pc.*')->where('pc.policy_id', $request->get('policy_id'))->where('pc.commission_type', '=', 0)->get();

        if (count($InstallmentDetails) > 0 && $percentage != floatval($policyObj->commision)) {


            foreach ($InstallmentDetails as $installment) {

                $diamondcommissionAmount = floatval(($installment->amount * $percentage) / 100);

                $insertArray[] = array("policy_id" => $request->get('policy_id'),
                    "distributor_type" => 'diamond',
                    "commission_type" => '0',
                    "percentage" => $percentage,
                    "amount" => $diamondcommissionAmount,
                    "added_date" => $datetime,
                    "sales_person_id" => 3,
                    "installment_id" => $installment->id
                );

                //add sales person commission
                if (count($salespersonData) > 0) {

                    foreach ($salespersonData as $salepersondetails) {

                        $salespersonCommissionamount = floatval(($diamondcommissionAmount * $salepersondetails->commission) / 100);
                        $insertArray[] = array("policy_id" => $request->get('policy_id'),
                            "distributor_type" => 'sales person',
                            "commission_type" => '0',
                            "percentage" => floatval($salepersondetails->commission),
                            "amount" => $salespersonCommissionamount,
                            "added_date" => $datetime,
                            "sales_person_id" => $salepersondetails->salesperson_id,
                            "installment_id" => $installment->id
                        );
                    }
                }
            }
        }


        if (count($insertArray) > 0) {
            //remove all commission details
            DB::table('policy_commission')->where('policy_id', '=', $request->get('policy_id'))->delete();
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
            $logArray[] = array("policy_id" => $request->get('policy_id'),
                "kind" => 'Policy commission was changed to ' . $percentage,
                "edited_by" => Auth::user()->id,
                "oldvalue" => $policyObj->commision,
                "edited_at" => date('Y-m-d H:i:s'));

            DB::table('policy_log')->insert($logArray);
        }
    }

    /**
     * To remove object
     * @param Request $request
     * @return type
     */
    public function removeObject(Request $request) {
        $whereArray[] = ['id', '=', $request->get('objId')];
        $policyId = $request->get('policyId');
        DB::table('policy_product_object')->where($whereArray)->delete();
        $logArray[] = array("policy_id" => $policyId,
            "kind" => 'Product object was removed',
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);
        Session::flash('success', 'Successfully deleted object data!!!!');
        return response()->json(array('success' => true));
    }

    /**
     * To create new object
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function creatNewobject(Request $request, $policyId) {
        $insertArray = $this->createObjectValueArray($request, $policyId);
        if (count($insertArray) > 0) {
            DB::table('policy_product_object')->insert($insertArray);
        }
        Session::flash('success', 'Successfully inserted object data!!!!');
        $logArray[] = array("policy_id" => $policyId,
            "kind" => 'New product object was added',
            "edited_by" => Auth::user()->id,
            "oldvalue" => '',
            "edited_at" => date('Y-m-d H:i:s'));

        DB::table('policy_log')->insert($logArray);
        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * To creat product object value array
     * @param type $request
     * @param type $policyId
     * @return type
     */
    private function createObjectValueArray($request, $policyId) {
        $insertArray = [];
        $policyObj = DB::table('policies')->find($policyId);
        $currentTime = date('Y-m-d H:i');
        switch ($policyObj->product_id) {
            case 15:

                $insertArray[] = array(
                    'policy_id' => $policyId,
                    'address' => $request->get('object_address'),
                    'property_type' => $request->get('object_property_type'),
                    'year_built' => $request->get('object_yearbuilt'),
                    'area' => $request->get('object_area'),
                    'object_type' => $request->get('object_type'),
                    'construction_material' => $request->get('object_construction_material'),
                    'updated_date' => $currentTime
                );

                break;
            case 24:case 27:

                $makefieldValueArray = $request->get('object_make');
                $modelfieldValueArray = $request->get('object_model');

                $yearfieldValueArray = $request->get('object_year');
                $licenseplatefieldValueArray = $request->get('object_license_plate');
                $bodytypefieldValueArray = $request->get('object_body_type');
                $grossweightfieldValueArray = $request->get('object_gross_weight');
                $vincodefieldValueArray = $request->get('object_vincode');
                $usagefieldValueArray = $request->get('object_usage');
                $passengernumberfieldValueArray = $request->get('object_number_of_passengers');
                $powerfieldValueArray = $request->get('object_power');
                $coverageStartDate = $request->get('object_coverage_begin');
                $coverageEndDate = $request->get('object_coverage_end');

                for ($i = 1; $i <= count($request->get('object_make')); $i++) {
                    $insertArray['make'] = $makefieldValueArray[$i];
                    $insertArray['policy_id'] = $policyId;
                    $insertArray['model'] = $modelfieldValueArray[$i];
                    $insertArray['year'] = $yearfieldValueArray[$i];
                    $insertArray['license_plate'] = $licenseplatefieldValueArray[$i];
                    $insertArray['body_type'] = $bodytypefieldValueArray[$i];
                    $insertArray['gross_weight'] = $grossweightfieldValueArray[$i];
                    $insertArray['object_type'] = $request->get('object_type');
                    $insertArray['vin_code'] = $vincodefieldValueArray[$i];
                    $insertArray['vehicle_usage'] = $usagefieldValueArray[$i];
                    $insertArray['no_of_passengers'] = $passengernumberfieldValueArray[$i];
                    $insertArray['power'] = $powerfieldValueArray[$i];
                    $insertArray['updated_date'] = $currentTime;

                    $insertArray['coverage_start_date'] = (!empty($coverageStartDate[$i])) ? date('Y-m-d', strtotime($coverageStartDate[$i])) : null;
                    $insertArray['coverage_end_date'] = (!empty($coverageEndDate[$i])) ? date('Y-m-d', strtotime($coverageEndDate[$i])) : null;
                }





                break;
            case 30:case 38:
                $firstNameArray = $request->get('object_last_name');
                $lastNameArray = $request->get('object_middle_name');
                $dobDateArray = $request->get('object_dob');
                $genderArray = $request->get('object_gender');
                $coverageStartDate = $request->get('object_coverage_begin');
                $coverageEndDate = $request->get('object_coverage_end');
                for ($i = 1; $i <= count($request->get('object_last_name')); $i++) {
                    $insertArray['last_name'] = $firstNameArray[$i];
                    $insertArray['policy_id'] = $policyId;
                    $insertArray['first_name'] = $lastNameArray[$i];
                    $insertArray['dob'] = date('Y-m-d', strtotime($dobDateArray[$i]));
                    $insertArray['object_type'] = $request->get('object_type');
                    $insertArray['gender'] = $genderArray[$i];
                    $insertArray['coverage_start_date'] = (!empty($coverageStartDate[$i])) ? date('Y-m-d', strtotime($coverageStartDate[$i])) : null;
                    $insertArray['coverage_end_date'] = (!empty($coverageEndDate[$i])) ? date('Y-m-d', strtotime($coverageEndDate[$i])) : null;
                    $insertArray['updated_date'] = $currentTime;
                }

                break;
        }

        return $insertArray;
    }

    /**
     * To regenerate installment details
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function regenerateInstallment(Request $request, $policyId) {
        $policyObj = DB::table('policies')->find($policyId);
        $installmentNumber = $policyObj->installment_number;
        $policyStartDate = $policyObj->start_date;
        $policyEndDate = $policyObj->end_date;
        $totalPremium = $policyObj->gross_amount;
        $additionalAmount = $policyObj->additional_amount;
        $policyVat = $policyObj->tax;
        $startDate = $policyStartDate;

        if ($installmentNumber > 0) {
            $whereArray[] = ['policy_id', '=', $policyId];
            $whereArray[] = ['installment_type', '=', 1];
            $policyCommissionDetails = DB::table('policy_commission')->select('*')->where('policy_id', '=', $policyId)->groupBy('sales_person_id')->orderBy('distributor_type', 'ASC')->get();
            DB::table('policy_intallment')->where($whereArray)->delete();

            $installmentAmount = floatval($totalPremium / $installmentNumber);
            $incrementMonth = 12 / $installmentNumber;
            $intallmentArray = [];

            for ($i = 1; $i <= $installmentNumber; $i++) {
                $time = strtotime($startDate);
                $intallmentArray[$i]['policy_id'] = $policyId;
                //$intallmentArray[$i]['start_date'] = date("Y-m-d", $time);
                $intallmentArray[$i]['start_date'] = $policyStartDate;
                $intallmentArray[$i]['installment_number'] = $i;
                $tobeAdded = $i * $incrementMonth;
                $endDate = date("Y-m-d", strtotime("+$tobeAdded month", strtotime($policyObj->start_date)));
                if ($endDate > date('Y-m-d', strtotime($policyEndDate))) {
                    $endDate = date('Y-m-d', strtotime($policyEndDate));
                }
                $intallmentArray[$i]['end_date'] = $policyEndDate;
                $startDate = $endDate;
                $intallmentArray[$i]['due_date'] = date("Y-m-d", strtotime($policyStartDate));
                $intallmentArray[$i]['amount'] = $installmentAmount;
                $intallmentArray[$i]['additional_amount'] = 0;
                $intallmentArray[$i]['vat_amount'] = floatval(($installmentAmount * $policyVat) / 100);
                if ($i == 1) {
                    $intallmentArray[$i]['additional_amount'] = $additionalAmount;
                    $intallmentArray[$i]['vat_amount'] = floatval((($installmentAmount + $additionalAmount) * $policyVat) / 100);
                }


                $intallmentArray[$i]['vat_percentage'] = $policyVat;

                $installmentId = DB::table('policy_intallment')->insertGetId($intallmentArray[$i]);
                $this->calculateInstallmentCommission($policyId, $installmentId, $installmentAmount, $policyCommissionDetails);
            }
            //delete old installment commission
            //delete commission details
            DB::table('policy_commission')->where('policy_id', $policyId)->where('commission_type', '=', "0")->whereNull('installment_id')->delete();

            $logArray[0] = array("policy_id" => $policyId,
                "kind" => 'Installment has been regenerated',
                "edited_by" => Auth::user()->id,
                "oldvalue" => $totalPremium,
                "edited_at" => date('Y-m-d H:i:s'),
            );
            DB::table('policy_log')->insert($logArray);

            /*             * ***************************  Change the status of the policy  ****************************************************** */
            $policyObj = policy::find($policyId);
            if ($policyObj->policy_status == 2) {
                $policyObj->policy_status = 1;
                $policyObj->save();

                $logArray[0] = array("policy_id" => $policyId,
                    "kind" => 'Policy status changed to post',
                    "edited_by" => Auth::user()->id,
                    "oldvalue" => 'Issued',
                    "edited_at" => date('Y-m-d H:i:s')
                );

                DB::table('policy_log')->insert($logArray);
            }
            /*             * ***************************  Change the status of the policy  ****************************************************** */
        }

        Session::flash('success', 'Successfully re-generated installment details!!!!');
        return response()->json(array('success' => true, 'returnUrl' => action('Policy\PolicyController@policyDetails', ['policyId' => $policyId])));
    }

    /**
     * To get premium info
     * @param integer $policyId
     * @return type
     */
    public function getPremiumInfo($policyId) {
        $policyObj = DB::table('policies')->find($policyId);
        $objectHtml = view('Policy/editPolicyPremiumForm', array('premiumdata' => $policyObj, 'policyId' => $policyId))->render();
        return response()->json(array('status' => true, 'content' => $objectHtml));
    }

    /**
     * To save premium info
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function savePremiumInfo(Request $request, $policyId) {
        $policyObj = policy::find($policyId);
        $vat = $policyObj->tax;
        $totalPremium = floatval($request->get('policy_premium_sum') + $request->get('policy_premium_addition', 0));
        $totalPremium = number_format($totalPremium, 4, '.', '');

        $oldVatamount = $policyObj->vat_amount;
        $newVatAmount = $policyObj->vat_amount - (($policyObj->total_premium * $vat ) / 100 ) + (($totalPremium * $vat) / 100);
        $newVatAmount = number_format($newVatAmount, 4, '.', '');
        //DB::table('policies')->where('id', '=', $policyId)->update(array('collection_type' => $request->get('policy_collection'), 'gross_amount' => $request->get('policy_premium_sum'), 'additional_amount' => $request->get('policy_premium_addition'), 'installment_number' => $request->get('policy_installments'), 'updated_at' => date('Y-m-d H:i:s'), 'total_premium' => $totalPremium, 'vat_amount' => $newVatAmount));
//        $policyObj->collection_type = $request->get('policy_collection');
        $policyObj->gross_amount = $request->get('policy_premium_sum');
        $policyObj->additional_amount = $request->get('policy_premium_addition');
        $policyObj->installment_number = $request->get('policy_installments');

        $policyObj->total_premium = $totalPremium;
        $policyObj->vat_amount = $newVatAmount;

        if ($policyObj->isDirty()) {
            $dirty = $policyObj->getDirty();
            $editedjsonValues = json_encode($dirty);
            $logArray[] = array("policy_id" => $policyId,
                "kind" => 'Premium info was changed',
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => date('Y-m-d H:i:s'),
                "edited_json_values" => $editedjsonValues
            );
            $policyObj->updated_at = date('Y-m-d H:i:s');
            $policyObj->save();
            DB::table('policy_log')->insert($logArray);
        }

        Session::flash('success', 'Successfully updated premium data. So please update the installment details!!!!');
        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /**
     * To get policy log info
     * @param integer $policyId
     * @return type
     */
    public function getPolicyLogInfo($policyId) {
        $logData = DB::table('policy_log as log')
                        ->join('policies', 'policies.id', '=', 'log.policy_id')
                        ->leftJoin('users', 'users.id', '=', 'log.edited_by')
                        ->select('log.*', 'users.name as editedBy')
                        ->where("log.policy_id", "=", $policyId)
                        ->orderBy('log.id', 'desc')->get();
        $data = array('logdata' => $logData);
        $returnHTML = view('Policy/logData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To set up installment information editing form
     * @param integer $installmentId
     * @return type
     */
    public function editInsatllmentInfo($installmentId) {

        $installmentDetails = DB::table('policy_intallment as im')->where('id', $installmentId)->first();
        $policyDetails = DB::table('policies')->where('id', $installmentDetails->policy_id)->first();
        $data = array('installmentData' => $installmentDetails, 'installmentId' => $installmentId, 'policyDetails' => $policyDetails);
        $returnHTML = view('Policy/editInstallementForm', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update installment details
     * @param Request $request
     * @param integer $installmentId
     * @return type
     */
    public function updateInstallment(Request $request, $installmentId) {
        $installmentObj = PolicyInstallment::find($installmentId);
        $policyId = $installmentObj->policy_id;
        $installmentObj->end_date = date('Y-m-d H:i:s', strtotime($request->get('policy_installment_date_end')));
        $installmentObj->due_date = date('Y-m-d H:i:s', strtotime($request->get('policy_installment_date_due')));
        $installmentObj->start_date = date('Y-m-d H:i:s', strtotime($request->get('policy_installment_date')));
        $installmentObj->amount = number_format($request->get('policy_installment_sum'), 4, '.', '');
        $installmentObj->paid_status = $request->get('policy_installment_paid_status');
        $installmentObj->collect_by = $request->get('policy_installment_collection');
        $installmentObj->vat_percentage = $request->get('policy_installment_tax');

        if ($installmentObj->additional_amount > 0) {
            $vatAmount = floatval((($request->get('policy_installment_sum') + $installmentObj->additional_amount) * $request->get('policy_installment_tax')) / 100);
        } else {
            $vatAmount = floatval(($request->get('policy_installment_sum') * $request->get('policy_installment_tax')) / 100);
        }
        $installmentObj->vat_amount = number_format($vatAmount, 4, '.', '');
        $dirtyflag = false;

        if ($installmentObj->isDirty()) {
            $dirty = $installmentObj->getDirty();
            $dirtyflag = true;
        }

        $installmentObj->save();

        if ($dirtyflag) {
            //update commission amount
            $this->updateCommission($policyId, $installmentId, $request->get('policy_installment_sum'));
            /*             * ******************************   Update balancesheet                        ************************************************************ */
            $balancesheet = new Balancesheet();
            $balancesheet->updateInstallmentData($installmentId);
            /*             * ******************************   Update balancesheet                        ************************************************************ */

            $editedjsonValues = json_encode($dirty);
            $logArray[0] = array("policy_id" => $policyId,
                "kind" => 'Installment info was changed',
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => date('Y-m-d H:i:s'),
                "edited_json_values" => $editedjsonValues
            );

            DB::table('policy_log')->insert($logArray);
            /*             * ***************************  Change the status of the policy  ****************************************************** */
            $policyObj = policy::find($policyId);
            if ($policyObj->policy_status == 2) {
                $policyObj->policy_status = 1;
                $policyObj->save();

                $logArray[0] = array("policy_id" => $policyId,
                    "kind" => 'Policy status changed to post',
                    "edited_by" => Auth::user()->id,
                    "oldvalue" => 'Issued',
                    "edited_at" => date('Y-m-d H:i:s'));

                DB::table('policy_log')->insert($logArray);
            }
        }


        /*         * ***************************  Change the status of the policy  ****************************************************** */
        Session::flash('success', 'Successfully updated installment data!!!!');

        return redirect()->route('policyoverview', ['policyId' => $policyId]);
    }

    /*     * ************************************************************       OPERATION ENDORSEMENT REQUEST RELATED FUNCTION START AREA   ******************************************************************************************************** */

    /**
     * To set up endorsement creation form
     * @param integer $policyId
     * @return type
     */
    public function endorsementRequest($policyId) {
        $endorsementRequest = DB::table('crm_endorsement as ecr')
                        ->join('endorsement_crm_status as s', 's.id', '=', 'ecr.status')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'u.name as userName', 's.title as statusString')
                        ->where('ecr.delete_status', "=", 0)
                        ->where('ecr.policy_id', '=', $policyId)->orderBy('ecr.updated_at')->get();

        $data = array('endorsementDetails' => $endorsementRequest, "title" => 'Endorsement request', 'policyId' => $policyId);

        $returnHTML = view('policy/endorsementrequestList', $data)->render();

        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To create endorsement request
     * @param integer $policyId
     * @return type
     */
    public function createendorsementRequest($policyId) {

        $typeArray = config("endorsement_crm_typedetails");
        unset($typeArray[20]);
        $data = array('typeArray' => $typeArray, 'policyId' => $policyId);
        $returnHTML = view('policy/createendorsementrequest', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To save the endorsement crm request
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function saveCrmRequest(Request $request, $policyId) {
        //$requestId = substr("ER-" . uniqid(date("Ymdhi")), 0, -12);
        $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));
        DB::table('crm_endorsement')->insert(array('policy_id' => $policyId, 'description' => $request->get('request_comment'), 'type' => $request->get('request_type'), 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id, 'request_id' => $requestId, 'assign_to' => Auth::user()->id));
        return back()->with(['success' => 'Successfully created endorsement request!!!!', 'overviewtabselected' => 'crm']);
    }

    /**
     * To display the endorsement crm request details
     * @param integer $policyId
     * @param integer $requestId
     * @return type
     */
    public function endorsementCrmRequestOverview($policyId, $requestId) {

        $overviewData = App\EndorsementCrm::with([
                    'policy',
                    'comments.creater',
                    'policy.customer'
                ])->find($requestId);

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
            $customerId = Auth::user()->customer_id;
            $subcompanyData = DB::table('customers as c')->where('c.id', $customerId)->orWhereRaw('c.id in (select customer_id from customers_connection where related_customer_id=?)', [$customerId])->orderBy('c.sort_order', 'asc')->pluck('c.id')->toArray();
            $customer_id = optional(optional($overviewData->policy)->customer)->id;

            if ($overviewData && !in_array($customer_id, $subcompanyData)) {
                abort(403, 'Unauthorized access');
            }
        }


        $typeArray = config("endorsement_crm_typedetails");
        $statusArray = config('endorsement_crm_statusdetails');
        $insurerId = (int) $overviewData->policy->insurer_id;
        $policyType = (int) $overviewData->policy->policy_type;

        if ($overviewData->type == 17) {
            unset($statusArray[4]);
            unset($statusArray[5]);
            unset($statusArray[6]);
            unset($statusArray[9]);
        } else if (in_array($overviewData->type, [1, 3, 4, 9])) {
            unset($statusArray[10]);
            if (($insurerId == 1 && $policyType == 2) || ($insurerId == 2 && $policyType == 2) || ($insurerId == 42 && $policyType == 2) || ($insurerId == 48 && $policyType == 2)) {
                
            } else {

                unset($statusArray[9]);
            }
        } else if ($overviewData->type == 18) {
            unset($statusArray[9]);
            unset($statusArray[6]);
        } else {
            unset($statusArray[9]);
            unset($statusArray[6]);
        }
        //remove pending from client sttaus to policy admin
        if (in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {

            //unset($statusArray[5]);  
        }

        if ($overviewData->status == 6) {
            //unset($statusArray[10]);  
            $statusArray = array();
        }


        $logDetails = DB::table('endorsement_crm_log as log')
                        ->leftJoin('users as u', 'u.id', '=', 'log.updated_by')
                        ->select('log.*', 'u.name as userName')
                        ->where('log.crm_id', '=', $requestId)->orderBy('log.id', 'desc')->get();

        $whereArray[] = ['doc.endorsement_crm_id', '=', $requestId];
        $whereArray[] = ['doc.policy_id', '=', $policyId];

        $documentDetails = DB::table('dp_customer_document as doc')
                        ->leftJoin('users as u', 'u.id', '=', 'doc.upload_by')
                        ->leftJoin('dp_document_type as dt', 'dt.id', '=', 'doc.type')
                        ->select('doc.*', 'u.name as uploadedBy', 'dt.title as docType', 'doc.id as docId')
                        ->whereRaw(" doc.policy_id=? and (doc.endorsement_crm_id =? or doc.endorsement_id = (select id from policy_endorsement where endorsement_crm_id=? limit 1))", [$policyId, $requestId, $requestId])->orderBy('doc.id', 'desc')->get();

        $documentType = DB::table('dp_document_type')->distinct()->orderBy('id')->pluck('title', 'id')->toArray();

        $commentsDetails = $overviewData->comments;

        $relatedWhere[] = ['policy_id', '=', $policyId];
        $relatedWhere[] = ['status', '!=', 3];
        $relatedWhere[] = ['id', '!=', $requestId];

        $relatedRequests = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where($relatedWhere)->pluck('request_id', 'id')->toArray();

        //Endorsement details
        $endorsementDetails = DB::table('policy_endorsement')->select('*', DB::raw("(case endorsement_type when 1 then 'Addition' when 3 then 'Deletion'  when 4 then 'Downgrade' when 9 then 'Upgrade'   end) AS typeString"), DB::raw("(case endorsement_status when 3 then 'Rejected' when 2 then 'Approved' when 1 then 'Waiting for approval' end) AS statusString"))->where('endorsement_crm_id', $requestId)->get();

        if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {

            $breadcrumbDetails = array('url' => action('Client\ClientController@listCustomerRequest', ['status' => 0]), 'title' => 'Endorsement request');
        } else {

            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardEndorsementList'), 'title' => 'Operation request');
        }
        //SLA Details
//        $slaDetails = DB::table('er_request_sla as m')
//                        ->select("m.new_status",
//                                "m.entry_time",
//                                DB::raw("(case m.new_status when '1' then 'Open' when '2' then 'Under process' when '3' then 'Completed' when '4' then 'Pending from insurer' when '5' then 'Pending from client'  when '6' then 'Completed with invoice'  when '7' then 'Completed by client request'  when '8' then 'Completed without invoice'  when '9' then 'Awaiting invoice'  when '10' then 'Closed' when '11' then 'Approved' when '12' then 'Rejected' when '13' then 'Partially approved' when 14 then 'Waiting payment by client' else 'New' end)  AS newstatusString"),
//                                DB::raw("IFNULL((select t1.entry_time from `er_request_sla` as `t1` left join `er_request_sla` as `t2` on t2.old_status=t1.new_status and t2.req_id=t1.req_id  where t2.req_id=$requestId and  t1.id > m.id order by t1.id asc limit 1),now()) as exit_time"),
//                                DB::raw("datediff(COALESCE((select t1.entry_time from `er_request_sla` as `t1` left join `er_request_sla` as `t2` on t2.old_status=t1.new_status and t2.req_id=t1.req_id  where t2.req_id=$requestId and  t1.id > m.id order by t1.id asc limit 1),now()),m.entry_time) as diff")
//                        )
//                        ->where('m.req_id', '=', $requestId)->orderBy('m.id', 'asc')->get();




        $slaDetails = DB::table('er_request_sla as m')
                ->select(
                        'm.new_status',
                        'm.entry_time',
                        DB::raw("(case m.new_status when '1' then 'Open' when '2' then 'Under process' when '3' then 'Completed' when '4' then 'Pending from insurer' when '5' then 'Pending from client'  when '6' then 'Completed with invoice'  when '7' then 'Completed by client request'  when '8' then 'Completed without invoice'  when '9' then 'Awaiting invoice'  when '10' then 'Closed' when '11' then 'Approved' when '12' then 'Rejected' when '13' then 'Partially approved' when 14 then 'Waiting payment by client' when 15 then 'Closed' else 'New' end)  AS newstatusString"),
                        DB::raw("ROUND(
CASE 
    -- If no exit_time and terminal status → return 0 days
    WHEN 
        (
            SELECT t1.entry_time 
            FROM er_request_sla t1
            WHERE t1.req_id = m.req_id
              AND t1.id > m.id
            ORDER BY t1.id ASC LIMIT 1
        ) IS NULL
        AND m.new_status IN (3,10,15)
    THEN 0

    ELSE
    (

        (
            -- SAME BUSINESS DAY
            CASE
                WHEN (
                    SELECT is_business_day 
                    FROM calendar 
                    WHERE d = DATE(m.entry_time)
                ) = 1
                AND DATE(m.entry_time) = DATE(
                    COALESCE(
                        (SELECT t1.entry_time 
                         FROM er_request_sla t1
                         WHERE t1.req_id = m.req_id
                           AND t1.id > m.id
                         ORDER BY t1.id ASC LIMIT 1),
                        NOW()
                    )
                )
                THEN TIMESTAMPDIFF(
                        HOUR,
                        m.entry_time,
                        COALESCE(
                            (SELECT t1.entry_time 
                             FROM er_request_sla t1
                             WHERE t1.req_id = m.req_id
                               AND t1.id > m.id
                             ORDER BY t1.id ASC LIMIT 1),
                            NOW()
                        )
                    )

                -- MULTIPLE BUSINESS DAYS
                ELSE (

                    -- Full business days × 24
                    (
                        SELECT COUNT(*) * 24
                        FROM calendar c
                        WHERE c.d > DATE(m.entry_time)
                          AND c.d < DATE(
                            COALESCE(
                                (SELECT t1.entry_time 
                                 FROM er_request_sla t1
                                 WHERE t1.req_id = m.req_id
                                   AND t1.id > m.id
                                 ORDER BY t1.id ASC LIMIT 1),
                                NOW()
                            )
                          )
                          AND c.is_business_day = 1
                    )

                    +

                    -- Partial hours for start day
                    CASE
                        WHEN (
                            SELECT is_business_day 
                            FROM calendar 
                            WHERE d = DATE(m.entry_time)
                        ) = 1
                        THEN (24 - HOUR(m.entry_time))
                        ELSE 0
                    END

                    +

                    -- Partial hours for end day
                    CASE
                        WHEN (
                            SELECT is_business_day 
                            FROM calendar 
                            WHERE d = DATE(
                                COALESCE(
                                    (SELECT t1.entry_time 
                                     FROM er_request_sla t1
                                     WHERE t1.req_id = m.req_id
                                       AND t1.id > m.id
                                     ORDER BY t1.id ASC LIMIT 1),
                                    NOW()
                                )
                            )
                        ) = 1
                        THEN HOUR(
                            COALESCE(
                                (SELECT t1.entry_time 
                                 FROM er_request_sla t1
                                 WHERE t1.req_id = m.req_id
                                   AND t1.id > m.id
                                 ORDER BY t1.id ASC LIMIT 1),
                                NOW()
                            )
                        )
                        ELSE 0
                    END
                )
            END
        ) / 24  -- convert HOURS → BUSINESS DAYS

    )
END ,2 )AS diff_business_days
"),
// Exit time
                        DB::raw("(
            SELECT t1.entry_time 
            FROM er_request_sla t1
            WHERE t1.req_id = m.req_id
              AND t1.id > m.id
            ORDER BY t1.id ASC LIMIT 1
        ) AS exit_time")
                )
                ->where('m.req_id', $requestId)
                ->orderBy('m.id', 'asc')
                ->get();

        // Only under operation area
//        $operationSla = DB::table('er_request_sla as m')
//                        ->select(
//                                DB::raw("sum(datediff(COALESCE((select t1.entry_time from `er_request_sla` as `t1` left join `er_request_sla` as `t2` on t2.old_status=t1.new_status and t2.req_id=t1.req_id  where t2.req_id=$requestId and  t1.id > m.id order by t1.id asc limit 1),now()),m.entry_time)) as totaldays")
//                        )
//                        ->where('m.req_id', '=', $requestId)->whereIn('m.new_status', [1, 2, 3, 7, 8, 10, 11, 12, 13])->orderBy('m.id', 'asc')->first();


        $operationSla = DB::table('er_request_sla as m')
                ->select(
                        DB::raw("
            ROUND(
                SUM(
                    CASE 
                        -- Use SLA only for status 1,2,6
                        WHEN m.new_status IN (1,2,6) THEN (

                            (
                                -- SAME BUSINESS DAY
                                CASE
                                    WHEN (
                                        SELECT is_business_day 
                                        FROM calendar 
                                        WHERE d = DATE(m.entry_time)
                                    ) = 1
                                    AND DATE(m.entry_time) = DATE(
                                        COALESCE(
                                            (SELECT t1.entry_time 
                                             FROM er_request_sla t1
                                             WHERE t1.req_id = m.req_id
                                               AND t1.id > m.id
                                             ORDER BY t1.id ASC LIMIT 1),
                                            NOW()
                                        )
                                    )
                                    THEN TIMESTAMPDIFF(
                                        HOUR,
                                        m.entry_time,
                                        COALESCE(
                                            (SELECT t1.entry_time 
                                             FROM er_request_sla t1
                                             WHERE t1.req_id = m.req_id
                                               AND t1.id > m.id
                                             ORDER BY t1.id ASC LIMIT 1),
                                            NOW()
                                        )
                                    )

                                    ELSE (
                                        (
                                            -- Full business days × 24
                                            SELECT COUNT(*) * 24
                                            FROM calendar c
                                            WHERE c.d > DATE(m.entry_time)
                                              AND c.d < DATE(
                                                COALESCE(
                                                    (SELECT t1.entry_time 
                                                     FROM er_request_sla t1
                                                     WHERE t1.req_id = m.req_id
                                                       AND t1.id > m.id
                                                     ORDER BY t1.id ASC LIMIT 1),
                                                    NOW()
                                                )
                                              )
                                              AND c.is_business_day = 1
                                        )

                                        + CASE
                                            WHEN (
                                                SELECT is_business_day 
                                                FROM calendar 
                                                WHERE d = DATE(m.entry_time)
                                            ) = 1
                                            THEN (24 - HOUR(m.entry_time))
                                            ELSE 0
                                          END

                                        + CASE
                                            WHEN (
                                                SELECT is_business_day 
                                                FROM calendar 
                                                WHERE d = DATE(
                                                    COALESCE(
                                                        (SELECT t1.entry_time 
                                                         FROM er_request_sla t1
                                                         WHERE t1.req_id = m.req_id
                                                           AND t1.id > m.id
                                                         ORDER BY t1.id ASC LIMIT 1),
                                                        NOW()
                                                    )
                                                )
                                            ) = 1
                                            THEN HOUR(
                                                COALESCE(
                                                    (SELECT t1.entry_time 
                                                     FROM er_request_sla t1
                                                     WHERE t1.req_id = m.req_id
                                                       AND t1.id > m.id
                                                     ORDER BY t1.id ASC LIMIT 1),
                                                    NOW()
                                                )
                                            )
                                            ELSE 0
                                          END
                                    )
                                END

                            ) / 24  -- Convert hours → days
                        ) 
                        ELSE 0 
                    END
                ),
            2
        ) AS totaldays
        ")
                )
                ->where('m.req_id', $requestId)
                ->first();

        //Waiting for client or Insurer response


        $clientSla = DB::table('er_request_sla as m')
                ->select(
                        DB::raw("
            ROUND(
                SUM(
                    CASE 
                        -- Use SLA only for status 4,5,9
                        WHEN m.new_status IN (4,5,9) THEN (

                            (
                                -- SAME BUSINESS DAY
                                CASE
                                    WHEN (
                                        SELECT is_business_day 
                                        FROM calendar 
                                        WHERE d = DATE(m.entry_time)
                                    ) = 1
                                    AND DATE(m.entry_time) = DATE(
                                        COALESCE(
                                            (SELECT t1.entry_time 
                                             FROM er_request_sla t1
                                             WHERE t1.req_id = m.req_id
                                               AND t1.id > m.id
                                             ORDER BY t1.id ASC LIMIT 1),
                                            NOW()
                                        )
                                    )
                                    THEN TIMESTAMPDIFF(
                                        HOUR,
                                        m.entry_time,
                                        COALESCE(
                                            (SELECT t1.entry_time 
                                             FROM er_request_sla t1
                                             WHERE t1.req_id = m.req_id
                                               AND t1.id > m.id
                                             ORDER BY t1.id ASC LIMIT 1),
                                            NOW()
                                        )
                                    )

                                    ELSE (
                                        (
                                            -- Full business days × 24
                                            SELECT COUNT(*) * 24
                                            FROM calendar c
                                            WHERE c.d > DATE(m.entry_time)
                                              AND c.d < DATE(
                                                COALESCE(
                                                    (SELECT t1.entry_time 
                                                     FROM er_request_sla t1
                                                     WHERE t1.req_id = m.req_id
                                                       AND t1.id > m.id
                                                     ORDER BY t1.id ASC LIMIT 1),
                                                    NOW()
                                                )
                                              )
                                              AND c.is_business_day = 1
                                        )

                                        + CASE
                                            WHEN (
                                                SELECT is_business_day 
                                                FROM calendar 
                                                WHERE d = DATE(m.entry_time)
                                            ) = 1
                                            THEN (24 - HOUR(m.entry_time))
                                            ELSE 0
                                          END

                                        + CASE
                                            WHEN (
                                                SELECT is_business_day 
                                                FROM calendar 
                                                WHERE d = DATE(
                                                    COALESCE(
                                                        (SELECT t1.entry_time 
                                                         FROM er_request_sla t1
                                                         WHERE t1.req_id = m.req_id
                                                           AND t1.id > m.id
                                                         ORDER BY t1.id ASC LIMIT 1),
                                                        NOW()
                                                    )
                                                )
                                            ) = 1
                                            THEN HOUR(
                                                COALESCE(
                                                    (SELECT t1.entry_time 
                                                     FROM er_request_sla t1
                                                     WHERE t1.req_id = m.req_id
                                                       AND t1.id > m.id
                                                     ORDER BY t1.id ASC LIMIT 1),
                                                    NOW()
                                                )
                                            )
                                            ELSE 0
                                          END
                                    )
                                END

                            ) / 24  -- Convert hours → days
                        ) 
                        ELSE 0 
                    END
                ),
            2
        ) AS totaldays
        ")
                )
                ->where('m.req_id', $requestId)
                ->first();

        //Departmentdetails
        $user = new User();

        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)) {
            $departmentwiseEmployee = $user->getDepartmentwiseprocessor("finance");
        } else if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || Auth::user()->id == $overviewData->assign_to) {
            $departmentwiseEmployee = $user->getDepartmentwiseprocessor("operation");
        } else {
            $departmentwiseEmployee = array();
        }


        $groupedEmployees = $departmentwiseEmployee;

        $employeeGroup = array("operation" => "Operation", "finance" => "Finance");

        //CHECKLIST COLLECTION

        $checklistDetails = $this->checklistDetails($overviewData);
        $checkedrequirements = $this->checkedRequirements($requestId);

        //SLA Detail end
        $data = array('overviewData' => $overviewData, 'policyId' => $policyId, 'requestId' => $requestId, 'typeArray' => $typeArray, 'overviewTab' => 'overview', 'statusArray' => $statusArray, 'logData' => $logDetails, 'documentDetails' => $documentDetails, 'documentType' => $documentType, 'breadcrumb' => $breadcrumbDetails, 'commentDetails' => $commentsDetails, 'relatedrequests' => $relatedRequests, 'assignUsers' => $groupedEmployees, 'endorsementDetails' => $endorsementDetails, 'slaDetails' => $slaDetails, 'operationsla' => $operationSla, 'clientsla' => $clientSla, 'groupedEmployee' => $groupedEmployees, 'employeegroup' => $employeeGroup, 'checklistdetails' => $checklistDetails, 'checkedrequirements' => $checkedrequirements);
        if ((empty($overviewData->assign_to) || empty($overviewData->processed_by)) && Auth::user()->user_type != 'customer') {
            if (empty($overviewData->assign_to)) {
                session()->flash('warning', 'The request has not been assigned to anyone yet.');
            } else if (empty($overviewData->processed_by)) {
                session()->flash('warning', 'Processing has not been assigned to anyone yet. Please select a processing person');
            }
        }


        return view('Policy/overviewendorsementrequest', $data);
    }

    /**
     * To edit the crm request data
     * @param integer $policyId
     * @param integer $requestId
     * @return type
     */
    public function editCrmRequestData(Request $request, $policyId, $requestId) {
        $typeArray = config("endorsement_crm_typedetails");
        $user = new User();

        $supervisoreditflag = false;
        $overviewData = DB::table('crm_endorsement as ecr')
                        ->join('policies as po', 'po.id', '=', 'ecr.policy_id')
                        ->leftJoin('users as u', 'u.id', '=', 'ecr.created_by')
                        ->select('ecr.*', 'u.name as userName', DB::raw("(case ecr.status when 3 then 'Closed' when 2 then 'Under process'  when 4 then 'Pending from insurer' when 5 then 'pending from client' when 6 then 'Completed with invoice' when 7 then 'Completed by client request' when 8 then 'Completed without invoice'   when 9 then 'Awaiting invoice' when 14 then 'Waiting payment by client' else 'Open'   end) AS statusString"), 'po.policy_number')
                        ->where('ecr.id', '=', $requestId)->first();

        if ($overviewData && $overviewData->type == 18) {
            $typeArray = array(18 => 'Submission');
        }
        $expectedpremiumflag = true;
        if ($request->has('from')) {
            $expectedpremiumflag = false;
        }
        if (in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) && $overviewData->type == 17) {
            $supervisoreditflag = true;
        }

        //fetch Account handler details
        $accountHandlers = array();
        if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || $supervisoreditflag == true) {
            $accountHandlers = $user->getAccountHandler();
        }



        $data = array('typeArray' => $typeArray, 'policyId' => $policyId, 'requestDetails' => $overviewData, 'requestId' => $requestId, 'expectedpremiumflag' => $expectedpremiumflag, 'accounthandlers' => $accountHandlers, 'supervisoreditflag' => $supervisoreditflag);

        $returnHTML = view('policy/editendorsementrequest', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     * To update crm request data
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function updateCrmRequestData(Request $request, $policyId) {
        $requestId = $request->get('crm_request_id');

        $crmrequestObj = App\EndorsementCrm::find($requestId);

        $oldType = $crmrequestObj->type;
        $oldDescription = $crmrequestObj->description;
        $crmrequestObj->type = $request->get('request_type');
        $crmrequestObj->description = $request->get('request_comment');
        $crmrequestObj->updated_at = date('Y-m-d H:i:s');

        if ($oldType == 18) {
            $crmrequestObj->endorsement_name = $request->get('request_name');
            $crmrequestObj->national_id = $request->get('request_nationalId');
            $crmrequestObj->loan_amount = $request->get('request_loan_amount');
            $crmrequestObj->age = $request->get('request_age');
            $crmrequestObj->contact_number = $request->get('request_contact_number');
            $crmrequestObj->loan_tenure = $request->get('request_tenure');
        }

        if ($oldType == 12 && $request->get('request_type') != 12) {
            $crmrequestObj->service_provider_name = null;
            $crmrequestObj->provided_service = null;
            $crmrequestObj->approved_status = null;
        }
        if ($request->get('request_type') == 12) {
            $crmrequestObj->service_provider_name = trim($request->get('service_provider'));
            $crmrequestObj->provided_service = trim($request->get('service_provided'));

            $crmrequestObj->national_id = trim($request->get('id_number'));
            $crmrequestObj->contact_number = trim($request->get('mobile_number'));

            $value = $request->input('approved_status'); // null if missing
            $crmrequestObj->approved_status = ($value === null || $value === '') ? null : trim($value);
        }

        if ($request->has('expected_premium') && in_array($request->get('request_type'), [1, 3, 4, 9])) {
            $crmrequestObj->expected_premium = trim($request->get('expected_premium'));
        } else {
            $crmrequestObj->expected_premium = 0;
        }
        $oldAssignee = $crmrequestObj->assign_to;
        $newassignee = '';
        if ($request->has('request_assign')) {

            $newassignee = $request->get('request_assign');
            $crmrequestObj->assign_to = $request->get('request_assign');
        }


        $crmrequestObj->save();

        $typeArray = config("endorsement_crm_typedetails");

        $logArray = [];
        $datetime = date('Y-m-d H:i:s');
        if ($oldType != $request->get('request_type')) {
            $logArray[] = array('crm_id' => $requestId, 'kind' => 'Endorsement request type was changed to ' . $typeArray[$request->get('request_type')], 'old_value' => $typeArray[$oldType], 'updated_by' => Auth::user()->id, 'updated_at' => $datetime);
        }
        if ($oldDescription != $request->get('request_comment')) {
            $logArray[] = array('crm_id' => $requestId, 'kind' => 'Endorsement request description was changed ', 'old_value' => $oldDescription, 'updated_by' => Auth::user()->id, 'updated_at' => $datetime);
        }

        if ($newassignee != '' && $oldAssignee != $newassignee) {

            $user = new User();
            $newAssignObj = $user::find($newassignee);
            $logmsg = 'The endorsement CRM request has been  assigned to ' . $newAssignObj->name . " for processing";
            $logArray[] = array('crm_id' => $requestId, 'kind' => $logmsg, 'old_value' => $oldAssignee, 'updated_by' => Auth::user()->id, 'updated_at' => $datetime);
            //send email to new assignee
            $this->sendAssignnotification($newAssignObj, $crmrequestObj);
        }
        if (count($logArray) > 0) {
            DB::table('endorsement_crm_log')->insert($logArray);
        }

        return back()->with(['success' => 'Successfully update endorsement request!!!!', 'overviewtabselected' => 'crm']);
    }

    /**
     * To update crm request status
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function updateCrmRequestStatus(Request $request, $policyId) {


        $requestId = $request->get('crm_request_id');

        $crmrequestObj = App\EndorsementCrm::find($requestId);
        $createdBy = ($crmrequestObj->assign_to != null) ? $crmrequestObj->assign_to : $crmrequestObj->created_by;
        $clientuserId = $crmrequestObj->created_by;

        $requestNo = $crmrequestObj->request_id;
        $requestType = $crmrequestObj->type;
        $oldStatus = $crmrequestObj->status;

        $crmrequestObj->status = $request->get('request_status');
        if (in_array($request->get('request_status'), [6]) && in_array($requestType, [1, 3, 4, 9])) {
            $crmrequestObj->status = $oldStatus;
            $oldStatus = $request->get('status');
        }
        $crmrequestObj->updated_at = date('Y-m-d H:i:s');

        if ($request->has('close_crm_comment') && $request->get('request_status') == 15) {
            $crmrequestObj->cancel_reason = $request->get('close_crm_comment');
        }



        if ($request->get('request_status') == 10 && !in_array($requestType, [1, 3, 4, 9])) {
            $crmrequestObj->closed_date = date('Y-m-d');
        }

        $crmrequestObj->save();

        $statusArray = config('endorsement_crm_statusdetails');
        if ($oldStatus != $request->get('status')) {
            $logArray = array('crm_id' => $requestId, 'kind' => 'Endorsement request status was changed to ' . $statusArray[$request->get('request_status')], 'old_value' => $statusArray[$oldStatus], 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
            DB::table('endorsement_crm_log')->insert($logArray);
        }

        if ($request->get('request_status') == 5) {
            $this->pendingwithclientcomment($request->get('close_crm_comment'), $requestId);
        }


        //Comment creation

        if ($request->get('request_status') == 10 && $requestType == 17) {
            $comments = $request->get('crm_comment');
            $commentArray['request_id'] = $requestId;
            $commentArray['comments'] = 'Policy related documents was send to customer';
            $commentArray['created_at'] = date('Y-m-d H:i');
            $commentArray['created_by'] = Auth::user()->id;
            DB::table('crm_endorsement_comments')->insert($commentArray);
        }



        //send mail to request created person
        $userObj = DB::table('users')->find($createdBy);
        $clientuserObj = DB::table('users')->find($clientuserId);
        $url = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);
        $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[$request->get('request_status')]);
        $templatename = 'emails.operationrequeststatuschangenotification';
        $maidetails['to'] = $userObj->email;
        $maidetails['name'] = $userObj->name;
        $maidetails['subject'] = $requestNo . " :Endorsement request status was changed ";
        $maidetails['cc_data'] = [$clientuserObj->email];

        if (isset($clientuserObj) && !empty($clientuserObj->email)) {
            $cc[] = $clientuserObj->email;
        }

// assignee email (relationship eager-loaded)
        if (isset($crmrequestObj->assignee) && !empty($crmrequestObj->assignee->email)) {
            $cc[] = $crmrequestObj->assignee->email;
        }
        if (isset($crmrequestObj->processor) && !empty($crmrequestObj->processor->email) && $crmrequestObj->processor->id = Auth::user()->id) {
            $policyadminsupervisor = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id', 'desc')->first();

            if (isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) {
                $cc[] = $policyadminsupervisor->email;
            }
        }


        $maidetails['cc_data'] = $cc;

        $this->send_email($maidetails, $data, $templatename);
        //IF the created user is customer, send status change to created user email
        if ($crmrequestObj->creater->user_type == 'customer') {
            $data['name'] = $crmrequestObj->creater->name;
            $data['creatorname'] = $crmrequestObj->creater->name;
            $maidetails['to'] = $crmrequestObj->creater->email;
            $maidetails['name'] = $crmrequestObj->creater->name;
            $maidetails['cc_data'] = array();
            if ($request->get('request_status') == 2) {
                // returns the date string or null
                $nextupdate = DB::table('calendar')
                        ->where('d', '>', date('Y-m-d'))
                        ->where('is_business_day', 1)
                        ->orderBy('d')
                        ->skip(2)   // OFFSET 2
                        ->take(1)
                        ->value('d');
                $data['nextupdate'] = date('d.m.Y', strtotime($nextupdate));
                $maidetails['subject'] = "Request Status Update – Ref: " . $requestNo;
                $maidetails['data'] = $data;
                App\Http\Classes\Clientemail::clientnotifications('statusupdate', $maidetails);
            } else if (in_array($request->get('request_status'), [6, 10]) && !in_array($requestType, [1, 3, 4, 9])) {
                //crm request close notification, except addition, deleteion ,upgrade and downgrade type
                $maidetails['subject'] = "Request {$requestNo } Completed successfully ";
                $maidetails['data'] = $data;
                App\Http\Classes\Clientemail::clientnotifications('completed', $maidetails);
            } else if (in_array($request->get('request_status'), [9])) {
                $maidetails['subject'] = "Request {$requestNo } Completed successfully ";
                $maidetails['data'] = $data;
                App\Http\Classes\Clientemail::clientnotifications('completed', $maidetails);
            }
        }




        if (in_array($request->get('request_status'), [6]) && in_array($requestType, [1, 3, 4, 9])) {
            return redirect()->route('addendorsement', ['crmId' => $requestId]);
        } else {


            //////////////////////////////////////////////////////////////////////////////////////
            if (in_array($request->get('request_status'), [11, 13]) && $requestType == 18) {
                //create pdf file
                $policyObj = policy::find($policyId);

                $filepath = public_path() . '/uploads/' . $policyObj->customer_id . "/document";

                File::isDirectory($filepath) or File::makeDirectory($filepath, 0777, true, true);
                $filename = 'Approvedoc' . "_" . $policyId . '_' . date('Ymdhis') . '.pdf';

                $data = array('tenure' => $crmrequestObj->loan_tenure, 'name' => $crmrequestObj->endorsement_name, 'amount' => $crmrequestObj->loan_amount);

                $returnHTML = view('Policy/approvedetailspdf', $data)->render();

                $pdf = new TCPDF();

                $lg = Array();
                $lg['a_meta_charset'] = 'UTF-8';
//            $lg['a_meta_dir'] = 'ltr';
//            $lg['a_meta_language'] = 'ar';
                $lg['w_page'] = 'page';

// set some language-dependent strings (optional)
                $pdf::setLanguageArray($lg);

// ---------------------------------------------------------
// set font

                $pdf::SetTitle('Approve details');
                $pdf::AddPage();
                $pdf::SetFont('dejavusans', '', 12);
                $pdf::Image('background.jpg', 0, 0, 210, 297, 'jpg', '', '', true, 200, '', false, false, 0, false, false, true);
                $pdf::writeHTML($returnHTML, true, false, true, false, '');
                $pdf::Output($filepath . '/' . $filename, 'F');
                //PDF::setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])->loadView('Policy/approvedetailspdf', $data)->setPaper('a4', 'portrait')->save($filepath . '/' . $filename);


                $insertArray = array("customer_id" => $policyObj->customer_id,
                    "file_name" => $filename,
                    "type" => 11,
                    "comment" => 'approved pdf file',
                    "upload_by" => Auth::user()->id,
                    "upload_at" => date('Y-m-d H:i'),
                    "endorsement_crm_id" => $requestId,
                    "policy_id" => $policyId
                );

                DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            }

            return back()->with(['success' => 'Successfully update endorsement request status!!!!', 'overviewtabselected' => 'crm']);
        }
    }

    /**
     * To upload crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    public function uploadCrmDocument(Request $request, $requestId) {

        $this->uploadCrmfile($request, $requestId);

        return back()->with(['success' => 'Successfully upload documents!', 'overviewtabselected' => 'document']);
    }

    /*     * To update crm document
     *
     * @param Request $request
     * @param integer $requestId
     * @return type
     */

    public function updateCrmDocument(Request $request, $requestId) {
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        //$customerId = $request->get('customer_id');
        //$policyId = $request->get('policy_id');
        $docId = $request->get('doc_id');
        $datetime = date('Y-m-d H:i');
        DB::table('dp_customer_document')->where('id', $docId)->update(['type' => $type, "comment" => $comment, "edited_at" => $datetime]);
        $logarray = array("crm_id" => $requestId,
            "kind" => "Document detail was changed ",
            "old_value" => '',
            "updated_by" => Auth::user()->id,
            "updated_at" => $datetime);

        DB::table('endorsement_crm_log')->insert($logarray);
        return back()->with(['success' => 'Successfully updated documents details!', 'overviewtabselected' => 'document']);
    }

    /**
     * To delete crm document
     * @param Request $request
     * @param integer $requestId
     * @return type
     */
    public function deleteCrmDocument(Request $request, $requestId) {

        $docId = $request->get('docId');
        $customerId = $request->get('customerId');
        $datetime = date('Y-m-d H:i:s');

        /* Get document details safely */
        $document = DB::table('dp_customer_document')
                ->where('id', $docId)
                ->where('customer_id', $customerId)
                ->first();

        if (!$document) {
            return response()->json([
                        'status' => false,
                        'message' => 'Document not found'
            ]);
        }

        DB::beginTransaction();

        try {

            /* Delete DB record */
            DB::table('dp_customer_document')
                    ->where('id', $docId)
                    ->delete();

            /* Delete file only if exists */
            $filePath = public_path('uploads/' . $customerId . '/document/' . $document->file_name);

            if (file_exists($filePath)) {
                unlink($filePath);
            }

            /* Log */
            $logarray = [
                'crm_id' => $requestId, // fix undefined variable
                'kind' => 'Document was removed: ' . $document->file_name,
                'old_value' => '',
                'updated_by' => Auth::user()->id,
                'updated_at' => $datetime
            ];

            DB::table('endorsement_crm_log')->insert($logarray);

            DB::commit();
            Session::flash('success', 'Document deleted successfully');
            return response()->json([
                        'status' => true,
                        'message' => 'Document deleted successfully'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();
            Session::flash('error', 'Failed to delete document');
            return response()->json([
                        'status' => false,
                        'message' => 'Failed to delete document',
                        'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * To change status of the policy
     * @param Request $request
     * @param integer $policyId
     * @return type
     */
    public function changePolicyStatus(Request $request, $policyId) {
        $changedto = $request->get('flag');
        $logArray = [];
        $flashMessage = '';
        $redirect = '';
        $editTime = date('Y-m-d H:i:s');
        $policyObj = policy::find($policyId);
        $customerId = $policyObj->customer_id;
        $oldStatus = $policyObj->policy_status;

        if ($changedto == 4) {
            //delete

            $policyObj->delete();
            //remove related file from the folders
            $path = public_path("/uploads/" . $customerId . "/document/" . $policyId . "/");
            if (File::exists($path)) {
                File::deleteDirectory($path);
            } else {
                
            }

            $flashMessage = "Successfully deleted policy details";
            $redirect = action('Dashboard\DashboardController@technicalPolicyDetails');
        } else if ($changedto == 3) {
            //lock policy

            $policyObj->policy_status = 3;
            $policyObj->save();
            $logArray['policy_id'] = $policyId;
            $logArray['kind'] = 'Policy status changed to lock';
            $logArray['edited_by'] = Auth::user()->id;
            $logArray['edited_at'] = date('Y-m-d H:i:s');
            $flashMessage = "Successfully locked policy!!!!!";
            return back()->with(['success' => 'Successfully locked policy!!!!!']);
        } else if ($changedto == 1) {
            //post policy
            //check policy entered or not
            $policyObj->policy_status = 1;
            $policyObj->updated_at = date('Y-m-d H:i:s');
            $policyObj->posted_date = date('Y-m-d H:i:s');
            $policyObj->sales_person_flag = 1;
            $policyNo = $policyObj->policy_number;
            $policyObj->save();

            $logArray['policy_id'] = $policyId;
            $logArray['kind'] = 'Policy status changed to post';
            $logArray['edited_by'] = Auth::user()->id;
            $logArray['edited_at'] = date('Y-m-d H:i:s');

            $customerdetails = DB::table('customers')->select('name', 'customer_management_user')->where('id', $customerId)->first();
            $notificationArray['message'] = 'A new policy was posted for customer ' . $customerdetails->name;

            $notificationArray['created_date'] = date('Y-m-d');
            $notificationArray['department'] = 'FINANCE';
            $notificationArray['message_type'] = 'policy';
            DB::table('notification_details')->insert($notificationArray);

            // Create a mail notification to sales team
            //$this->sendPolicyScheduleNotification($policyId, $documentsDetails);
            $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
            $url = route('policyoverview', ['policyId' => $policyId]);
            $data = array('name' => 'Finance', 'link' => $url, 'policy_no' => $policyNo, 'username' => $financeuser->name, 'status' => 'Posted');
            $templatename = 'emails.policypostnotification';
            $maidetails['to'] = 'finance@dbroker.com.sa';
            $maidetails['name'] = 'Finance';
            $maidetails['cc_data'] = [$financeuser->email];

            $maidetails['subject'] = "A new policy " . $policyNo . " is submitted";
            $this->send_email($maidetails, $data, $templatename);

            $data['link'] = str_replace(parse_url($url, PHP_URL_HOST), env('FIREWALL_URL'), $url);

            //Send sale person checking email to sales head for approval
            $this->sendSalesCheckingemail($data);
            //send notification email to approve the sales person entry
//            $managementuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_MANAGEMENT_LEAD%")->orderBy('id', 'desc')->first();
//            $url = route('policyoverview', ['policyId' => $policyId]);
//            $data = array('name' => $managementuser->name, 'link' => $url, 'policy_no' => $policyNo, 'username' => $managementuser->name);
//            $templatename = 'emails.policysalepersoncheck';
//            $maidetails['to'] = $managementuser->email;
//            $maidetails['name'] = $managementuser->name;
//
//            $maidetails['subject'] = "Saleperson entry of policy " . $policyNo . " has been submitted";
//            $this->send_email($maidetails, $data, $templatename);
            return back()->with(['success' => 'Successfully changed status of policy to post!!!!!']);
        } else if ($changedto == 2) {
            //activate policy



            $policyNo = $policyObj->policy_number;
            $policyObj->policy_status = 2;
            $policyObj->policy_approved_date = date('Y-m-d');
            $policyObj->policy_approved_by = Auth::user()->id;
            $previouspolicy = $policyObj->previous_policy_id;
            $crmId = $policyObj->crm_id;
            //find and update policy count
            if ($policyObj->policy_account_number == '' || $policyObj->policy_account_number == null) {
                $maxNum = DB::table('policies')->where('customer_id', $policyObj->customer_id)->where('policy_type', $policyObj->policy_type)->where('product_id', $policyObj->product_id)->where('policy_number', $policyObj->policy_number)->whereIn('policy_status', [2, 4, 5])->select('policy_count')->first();

                if ($maxNum && count(get_object_vars($maxNum)) > 0) {
                    $policyObj->policy_count = $maxNum->policy_count;
                } else {
                    $newCount = DB::table('policies')->where('customer_id', $policyObj->customer_id)->where('policy_type', $policyObj->policy_type)->where('product_id', $policyObj->product_id)->select(DB::raw('max(policy_count) as endNum'))->whereIn('policy_status', [2, 4, 5])->first();
                    if ($newCount && count(get_object_vars($newCount)) > 0) {
                        $policyObj->policy_count = $newCount->endNum + 1;
                    } else {
                        $policyObj->policy_count = 1;
                    }
                }
            }


            $policyObj->save();
            //Generate invoice
            //$this->generateInvoices($policyId);
            //Update request status


            $logArray['policy_id'] = $policyId;
            $logArray['kind'] = 'Policy status changed to active';
            $logArray['edited_by'] = Auth::user()->id;
            $logArray['edited_at'] = date('Y-m-d H:i:s');
            $flashMessage = "Successfully activate policy!!!!!";
            DB::table('policy_log')->insert($logArray);
            $customerObj = customer::find($customerId);
            $customerName = $customerObj->name;
            $customerObj->policy_flag = 1;
            $customerObj->save();
            $url = route('policyoverview', ['policyId' => $policyId]);
            $customerdetails = DB::table('customers as c')
                    ->leftjoin('users as cr', 'cr.id', '=', 'c.customer_management_user')
                    ->leftjoin('users as pd', 'pd.id', '=', 'c.policy_admin')
                    ->select('c.name', 'c.customer_management_user', 'c.policy_admin', 'cr.name as accoundhandlername', 'cr.email as accounthandleremail', 'pd.name as policyadminname', 'pd.email as policyadminemail')
                    ->where('c.id', $customerId)
                    ->first();

            //Policy issued notification
            if ($crmId != '' && $crmId != null) {
                $crmdetails = DB::table('crm_main_table')->select('crm_request_id', 'status', 'user_id')->where('id', $crmId)->first();
                $userObj = App\User::where('id', $crmdetails->user_id)->first();
                $notificationArray['message'] = htmlentities('A new policy <a href="' . $url . '">' . $policyNo . ' was issued against Request No:' . $crmdetails->crm_request_id);
                //Update request status

                if ($crmdetails->status != 9) {
                    DB::table('crm_main_table')->where('id', $crmId)->update(array('status' => 9, 'updated_date' => date('Y-m-d H:i:s'), 'closed_date' => date('Y-m-d')));
                }
            } else {
                $notificationArray['message'] = htmlentities('A new policy was issued for customer ' . $customerdetails->name);
            }

            //Check the policy is already acitvated or not
            $existCount = DB::table('crm_endorsement')->where('delete_status', "=", 0)->where('policy_id', $policyId)->where('type', 17)->count();

            if ($existCount == 0) {
                $notificationArray['created_date'] = date('Y-m-d');
                $notificationArray['department'] = 'SALES,OPERATION';
                $notificationArray['message_type'] = 'policy';
                DB::table('notification_details')->insert($notificationArray);

                /*                 * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  ********************************************************************************** */
                try {
                    DB::beginTransaction();
                    DB::table('customer_balance_sheet')->where('policy_id', $policyId)->where('entry_type', '=', '1')->delete();
                    $balancesheet = new Balancesheet();
                    $balancesheet->balancesheetUpdate($policyId);
                    DB::commit();
                } catch (\Throwable $ex) {
                    DB::rollBack();
                    \Log::error('Balancesheet update error after policy activate: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
                }






                /*                 * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  *********************************************************************************** */
                //Mail send to operation department

                $data = array('name' => 'Operation team', 'link' => $url, 'policy_no' => $policyNo, 'username' => 'operation team', 'customername' => $customerName, 'customerId' => $customerId);
                $templatename = 'emails.policyissuenotification';
                $maidetails['to'] = 'diamondoperations@dbroker.com.sa';
                $maidetails['name'] = 'Operation';

                // $technicalManager =  DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id', 'desc')->first();

                $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();
                $operationUser = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
                $operationHead = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_LEAD%")->where('department', 'like', "%operation%")->orderBy('id', 'desc')->first();

                $salesLead = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id', 'desc')->first();
                $qualityOfficer = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_QUALITY_OFFICER%")->orderBy('id', 'desc')->first();
                $policyadminsupervisor = DB::table('users')->select('email', 'name', 'id')->where('status', '1')->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id', 'desc')->first();

                $maidetails['cc_data'] = [$technicalManager->email, $operationUser->email, $operationHead->email];
                $maidetails['cc_data'][0] = $technicalManager->email;
                $maidetails['cc_data'][1] = $operationUser->email;
                $maidetails['cc_data'][2] = $operationHead->email;
                if ($salesLead != null && count(get_object_vars($salesLead)) > 0 && $previouspolicy != null) {
                    $maidetails['cc_data'][3] = $salesLead->email;
                }
                if ($qualityOfficer && count(get_object_vars($qualityOfficer)) > 0 && $previouspolicy != null) {
                    $maidetails['cc_data'][4] = $qualityOfficer->email;
                }

                if ($userObj && count(get_object_vars($userObj)) > 0) {
                    if ($userObj->office_flag == 2) {
                        $jeddahManager = $this->jeddahManager();
                        if (count($jeddahManager) > 0) {
                            array_push($maidetails['cc_data'], $jeddahManager['email']);
                        }
                    }
                }
                $maidetails['subject'] = "Policy " . $policyNo . "  was issued by finance department";

                $this->send_email($maidetails, $data, $templatename);

                //Create a sales request
                //check already exist or not
                //Find any account handler is exist or not


                $assignedEmployee = isset($customerdetails->customer_management_user) ? $customerdetails->customer_management_user : (isset($operationHead->id) ? $operationHead->id : (isset($operationUser->id) ? $operationUser->id : null));

                $processedBy = (isset($customerdetails) && $customerdetails->policy_admin !== null) ? $customerdetails->policy_admin : ((isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) ? $policyadminsupervisor->id : null);

                //$requestId = substr("ER-" . uniqid(date("Ymdhi")), 0, -12);
                $requestId = 'ER-' . strtoupper(bin2hex(random_bytes(8)));

                $endorsementcrmId = DB::table('crm_endorsement')->insertGetId(array('policy_id' => $policyId, 'description' => 'Please send announcement to customer and update account handlers in customer section ', 'type' => 17, 'status' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id, 'request_id' => $requestId, 'assign_to' => $assignedEmployee, 'processed_by' => $processedBy));

                //Send email to processing person and account handler

                $url = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $endorsementcrmId]);

                $customerUrl = route('customeroverview', ['customerId' => $customerId]);
                $senderName = (isset($customerdetails) && $customerdetails->policy_admin !== null) ? $customerdetails->policyadminname : ((isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) ? $policyadminsupervisor->name : null);
                $senderAddress = (isset($customerdetails) && $customerdetails->policy_admin !== null) ? $customerdetails->policyadminemail : ((isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) ? $policyadminsupervisor->email : null);
                $ccAddress = (isset($customerdetails) && $customerdetails->customer_management_user !== null) ? $customerdetails->accounthandleremail : (isset($operationHead->id) ? $operationHead->email : (isset($operationUser->email) ? $operationUser->email : null));

                $data = array('name' => $senderName, 'link' => $url, 'Request_no' => $requestId, 'username' => $senderName, 'customerurl' => $customerUrl, 'customername' => $customerdetails->name);
                if ($senderAddress != null) {
                    $templatename = 'emails.assignprocessorendorsementrequestnotification';
                    $maildetails['to'] = $senderAddress;
                    $maildetails['name'] = $senderName;
                    $maildetails['subject'] = "Endorsement Request no: " . $requestId . " has  assigned to you";
                    $maildetails['cc_data'] = [$ccAddress, 'diamondoperations@dbroker.com.sa'];
                    if (isset($policyadminsupervisor) && isset($policyadminsupervisor->id)) {
                        $maildetails['cc_data'][] = $policyadminsupervisor->email;
                    }
                    $this->send_email($maildetails, $data, $templatename);
                }


                return back()->with(['success' => 'Successfully activated policy!']);
            } else {

                /*                 * ********************************************************************* UPDATE GROSS AMOUNT OF POLICY ************************************************************************** */

                if ($policyObj->policy_type == 4) {
                    try {
                        DB::beginTransaction();

                        $this->updateGrossAmount($policyId);

                        /*                         * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  ********************************************************************************** */
                        DB::table('customer_balance_sheet')->where('policy_id', $policyId)->where('entry_type', '=', '1')->delete();
                        $balancesheet = new Balancesheet();
                        $balancesheet->balancesheetUpdate($policyId);
                        /*                         * ******************************************************************** CUSTOMER BALANCE SHEET UPDATE  *********************************************************************************** */

                        DB::commit();
                    } catch (\Throwable $ex) {
                        DB::rollBack();
                        \Log::error('Balancesheet update error after grossamount update: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
                    }
                }
                /*                 * ********************************************************************* UPDATE GROSS AMOUNT OF POLICY ************************************************************************** */

                $templatename = 'emails.policyissuenotification';
                $maidetails['to'] = 'technicalperson@dbroker.com.sa';
                $maidetails['name'] = 'Technical';
                $data = array('name' => 'Technical', 'link' => $url, 'policy_no' => $policyNo, 'username' => 'Technical team', 'customername' => $customerName, 'customerId' => $customerId);
                $technicalManager = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();

                $maidetails['cc_data'] = [$technicalManager->email];

                $maidetails['subject'] = "Invoice of  " . $policyNo . "  was approved by finance department";
                $this->send_email($maidetails, $data, $templatename);

                return back()->with(['success' => 'Successfully approved invoice !']);
            }
        } else if ($changedto == 7) {
            //Review


            if (!$this->checkAvailability($policyObj, $request->get('policy_number'))) {
                return back()->with(['error' => 'This policy details is already exist for the same customer!!!!']);
            }
            $policyObj->policy_status = 7;
            $policyObj->updated_at = date('Y-m-d H:i:s');

            $uploadflag = false;
            if ($policyObj->policy_number == '') {
                $uploadflag = true;
            }


            $policyObj->policy_number = $request->get('policy_number');

            $policyNo = $policyObj->policy_number;

            $customerId = $policyObj->customer_id;
            $policyObj->save();
            try {
                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = 'Policy status changed to review';
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = date('Y-m-d H:i:s');
                $flashMessage = "Successfully changed status of policy to review!!!!!";

                //Upload policy related document
                if ($uploadflag) {
                    $this->uploadPolicyDocument($policyId, $policyObj->customer_id, $request);
                }


                //update crm status
                $crmId = $policyObj->crm_id;
                $mprId = $policyObj->mpr_id;
                if ($crmId != '' && $crmId != null) {
                    $crmdetails = DB::table('crm_main_table')->where('id', $crmId)->update(array('status' => 7, 'updated_date' => $editTime));

                    $logarray = array("crm_id" => $crmId,
                        "title" => 'Request status was changed to Policy uploaded',
                        "edited_by" => Auth::user()->id,
                        "old_value" => 'Quote uploaded',
                        "edited_at" => $editTime);
                    $customerObj = new customer();

                    $customerObj->logInsert('crm_log', $logarray);
                    $this->sendMailtosales($crmId);
                }
//            Mal practitioner request update
                if ($mprId != '' && $mprId != null) {
                    DB::table('crm_malpractitioner')->where('id', $mprId)->update(array('status' => 3, 'updated_date' => $editTime));
                    if ($policyObj->mpr_quote_id != '') {
                        DB::table('mpr_quotes')->where('id', $policyObj->mpr_quote_id)->update(array('policy_id' => $policyObj->id, 'updated_at' => $editTime));
                    }


                    $logarray = array("crm_id" => $mprId,
                        "kind" => "'Request status was changed to Policy issued",
                        "created_by" => Auth::user()->id,
                        "date" => $editTime);
                    DB::table('malpract_request_log')->insert($logarray);
                }
                //Send mail to technical manager for review

                $technicalhead = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id', 'desc')->first();
                $url = route('policyoverview', ['policyId' => $policyId]);
                $data = array('name' => $technicalhead->name, 'link' => $url, 'policy_no' => $policyNo, 'username' => $technicalhead->name);
                $templatename = 'emails.policydatacheck';
                $maidetails['to'] = $technicalhead->email;
                $maidetails['name'] = $technicalhead->name;

                $maidetails['subject'] = "New  policy " . $policyNo . " has been submitted for data review";
                $this->send_email($maidetails, $data, $templatename);
            } catch (Exception $e) {

                DB::table('policies')->where('id', $policyId)->update(array('policy_status' => $oldStatus));
            }

            return back()->with(['success' => 'Successfully saved all policy details for review!']);
            exit;
        } else if ($changedto == 8) {
            //rejected by technical admin
        }

        if (count($logArray) > 0) {
            DB::table('policy_log')->insert($logArray);
        }

        Session::flash('success', $flashMessage);
        return response()->json(array('status' => true, 'redirect' => $redirect));
    }

    /**
     * To insert default entry for a policy
     * @param type $request
     */
    private function defaultInstallmentEntry($request) {

        $policyObj = policy::find($request->get('policy_id'));
        $vat = $policyObj->tax;
        $totalAmount = $policyObj->gross_amount;
        $additionalAmount = $policyObj->additional_amount;

        //$startDate = date('Y-m-d', strtotime($policyObj->start_date));
        $insertArray['policy_id'] = $request->get('policy_id');
        $insertArray['start_date'] = date('Y-m-d', strtotime($policyObj->start_date));
        $insertArray['end_date'] = date('Y-m-d', strtotime($policyObj->end_date));
        $insertArray['due_date'] = date("Y-m-d", strtotime($policyObj->start_date));
        $insertArray['amount'] = floatval($totalAmount);
        $insertArray['paid_status'] = 0;
        $insertArray['installment_type'] = 1;
        $insertArray['vat_percentage'] = floatval($vat);
        $insertArray['vat_amount'] = floatval(( ($totalAmount + $additionalAmount) * $vat) / 100);
        $insertArray['default_flag'] = 1;
        $insertArray['additional_amount'] = $additionalAmount;

        $installmentId = DB::table('policy_intallment')->insertGetId($insertArray);

        return $installmentId;
    }

    /**
     * To display claim detail of the specified policy
     * @param integer $policyId
     * @return type
     */
    public function getClaimDetails($policyId) {

        $policyObj = policy::find($policyId);

        $claimDetails = DB::table('policy_claims as pc')
                        ->join('policies as p', 'p.id', '=', 'pc.policy_id')
                        ->join('customers as c', 'pc.customer_id', '=', 'c.id')
                        ->leftJoin('users as u', 'u.id', '=', 'pc.claim_handler')
                        ->select('pc.*', 'c.name as customerName', 'p.policy_number', 'c.id_code', 'c.customer_code', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('name',pci.name,'type',(case pci.claimant_type when 1 then 'Policy holder' when 2 then 'Death claim' when 3 then 'Medical claim' when 4 then 'Motor claim' else 'Travel claim' end))),
  ']'
) AS list FROM policy_claimant_info pci
                                WHERE pci.claim_id = pc.id
                                GROUP BY pci.claim_id) as claimant"), 'u.name as claimHandler', DB::raw("(case pc.status when 1 then '[Open] Awaiting info/documents' when 2 then '[Open]Claim reopened' when 3 then '[Open] Awaiting repair approval from insurer' when 4 then '[Open] Awaiting repair check from from insurer' when 5 then 'Issue policy' when 6 then 'Issue policy' when 7 then 'Issue policy' when 8 then 'Issue policy' when 9 then 'Issue policy' when 10 then 'Issue policy' when 11 then 'Issue policy' when 12 then 'Issue policy' when 13 then 'Issue policy' end) AS statusString"))
                        ->where('pc.policy_id', $policyId)
                        ->orderBy('pc.updated_date', 'desc')->get();

        $data = array("title" => 'Claims', 'claimDetails' => $claimDetails, 'policyId' => $policyId, 'customerId' => $policyObj->customer_id);
        $returnHTML = view('Policy/claimData', $data)->render();
        return response()->json(array('status' => true, 'content' => $returnHTML));
    }

    /**
     *
     * @param integer $policyId
     */
    private function generateInvoices($policyId) {
        $allInstallmentDetails = DB::table('policy_intallment as im')
                        ->join('policies', 'policies.id', '=', 'im.policy_id')
                        ->leftJoin('customers as c', 'c.id', '=', 'policies.customer_id')
                        ->leftJoin('insurance_product as ip', 'ip.id', '=', 'policies.product_id')
                        ->select('im.*', 'policies.policy_number', 'c.*', 'ip.product_name as productName', DB::raw("(case collect_by when '1' then 'Broker' when '2' then 'Insurer' when '3' then 'Retailer' else 'Premium financier' end) AS collectionString"), 'policies.customer_id as customerId')
                        ->where("im.policy_id", "=", $policyId)
                        ->where("im.paid_status", 0)
                        ->whereNull('im.endorsement_id')
                        ->orderBy('im.start_date', 'asc')->get();
        $invoiceDetails = array();
        $i = 0;

        $policyData = array();

        foreach ($allInstallmentDetails as $key => $installments) {
            File::isDirectory('uploads/Invoice/' . $installments->customerId . '/' . $policyId) or File::makeDirectory('uploads/Invoice/' . $installments->customerId . '/' . $policyId, 0777, true, true);
            $filename = 'Invoice' . "_" . $policyId . '_' . $key . '_' . date('Ymdhis') . '.pdf';
            $data = array('installmentDetails' => $installments);
            PDF::loadView('Invoice/invoicepdf', $data)->setPaper('a4', 'portrait')->save('uploads/Invoice/' . $installments->customerId . '/' . $policyId . '/' . $filename);
            $policyData = ['name' => $installments->name, 'phone' => $installments->phone, 'email' => $installments->email, 'invoice_date' => $installments->start_date, 'due_date' => $installments->due_date, 'policy_number' => $installments->policy_number, 'productName' => $installments->productName];
            $invoiceDetails[$i]['policy_id'] = $installments->policy_id;
            $invoiceDetails[$i]['installment_id'] = $installments->id;
            $invoiceDetails[$i]['generated_date'] = date('Y-m-d H:i');
            $invoiceDetails[$i]['paid_status'] = 0;
            $invoiceDetails[$i]['file_name'] = $filename;
            $i++;
        }

        if (count($invoiceDetails) > 0) {
            DB::table('policy_invoice')->insert($invoiceDetails);
        }

        //Consolidate invoice
        File::isDirectory('uploads/Invoice/' . $installments->customerId . '/' . $policyId) or File::makeDirectory('uploads/Invoice/' . $installments->customerId . '/' . $policyId, 0777, true, true);
        $filename = 'ConsolidateInvoice' . "_" . $policyId . '_' . $key . '_' . date('Ymdhis') . '.pdf';
        $data = array('installmentDetails' => $allInstallmentDetails, 'policyDetails' => $policyData);
        PDF::loadView('Invoice/consolidateinvoicepdf', $data)->setPaper('a4', 'portrait')->save('uploads/Invoice/' . $installments->customerId . '/' . $policyId . '/' . $filename);
    }

    /**
     *
     * @param type $customerId
     * @param type $policyId
     */
    public function createSchedule($customerId, $policyId) {
        $policyObj = policy::find($policyId);
        $policyobjCount = DB::table('policy_schedule')->select('id')->where('policy_id', $policyId)->count();
        $dateArray = array();
        if ($policyobjCount > 0) {
            $policyscheduleArray = DB::table('policy_schedule')->select('*')->where('policy_id', $policyId)->get();
            for ($i = 0; $i < count($policyscheduleArray); $i++) {
                $dateArray[$i]['date'] = date("d-m-Y", strtotime($policyscheduleArray[$i]->start_date));
                if ($policyscheduleArray[$i]->end_date != null && $policyscheduleArray[$i]->end_date != '') {
                    $dateArray[$i]['enddate'] = date("d-m-Y", strtotime($policyscheduleArray[$i]->end_date));
                }

                $dateArray[$i]['note'] = $policyscheduleArray[$i]->description;
            }
        } else {
            $startDate = strtotime($policyObj->start_date);

            for ($i = 1; $i <= 11; $i++) {
                $dateArray[$i]['date'] = date("d-m-Y", strtotime("+$i month", $startDate));
                if ($i == 9) {
                    $dateArray[$i]['note'] = 'Only 90 days remains for renew policy: ' . $policyObj->policy_number;
                } else if ($i == 10) {
                    $dateArray[$i]['note'] = 'Only 60 days remains for renew policy: ' . $policyObj->policy_number;
                } else if ($i == 11) {
                    $dateArray[$i]['note'] = 'Only 30 days remains for renew policy ' . $policyObj->policy_number;
                } else {
                    $dateArray[$i]['note'] = '';
                }
            }
        }
        $data = array('policyObj' => $policyObj, 'plannedschedules' => $dateArray);
        return view('Policy/policyschedule', $data);
    }

    /**
     *
     * @param Request $request
     * @param type $customerId
     * @param type $policyId
     * @return type
     */
    public function saveSchedule(Request $request, $customerId, $policyId) {

        $startDateArray = $request->get('schedule_start');
        $endDateArray = $request->get('schedule_end');
        $noteArray = $request->get('schedule_note');
        $scheduleArray = [];
        foreach ($startDateArray as $key => $startDate) {
            $scheduleArray[$key]['policy_id'] = $policyId;
            $scheduleArray[$key]['start_date'] = date('Y-m-d', strtotime($startDate));
            if ($endDateArray[$key] != '' && $endDateArray[$key] != null) {
                $scheduleArray[$key]['end_date'] = date('Y-m-d', strtotime($endDateArray[$key]));
            } else {
                $scheduleArray[$key]['end_date'] = null;
            }

            $scheduleArray[$key]['description'] = $noteArray[$key];
            $appointmentArray[] = $this->eventSetting($scheduleArray[$key]);
        }

        if (count($scheduleArray) > 0) {
            DB::table('policy_schedule')->where('policy_id', $policyId)->delete();
            DB::table('policy_schedule')->insert($scheduleArray);
            DB::table('dpib_events')->where('policy_id', $policyId)->delete();
            $policyObj = policy::find($policyId);
            $insertArray['created_date'] = date('Y-m-d H:i');
            $insertArray['title'] = 'Policy schedule of :' . $policyObj->policy_number;
            $insertArray['color_selection'] = 0;
            $insertArray['created_by'] = Auth::user()->id;
            $insertArray['policy_id'] = $policyId;
            $insertId = DB::table('dpib_events')->insertGetId($insertArray);
            foreach ($appointmentArray as $key => $appointment) {
                $appointment['event_id'] = $insertId;
                $appointmentArray[$key] = $appointment;
            }
            DB::table('dpib_appointments')->insert($appointmentArray);
        }

        return redirect()->action('Policy\PolicyController@policyDetails', ['policyId' => $policyId])->with('success', 'Successfully added policy schedules!!!!!');
    }

    /**
     *
     * @param type $eventData
     * @return type
     */
    private function eventSetting($eventData) {
        $appointmentArray['event_id'] = '';
        $appointmentArray['appointment_end_date'] = $eventData['end_date'];
        $appointmentArray['description'] = $eventData['description'];
        $appointmentArray['appointment_date'] = $eventData['start_date'];
        $appointmentArray['created_by'] = Auth::user()->id;

        return $appointmentArray;
    }

    /**
     *
     * @param type $policyId
     */
    private function sendPolicyScheduleNotification($policyId, $documentsDetails) {

        $policyObj = policy::find($policyId);
        $customerobj = customer::find($policyObj->customer_id);
        $user_data['policyNumber'] = $policyObj->policy_number;
        $user_data['customerName'] = $customerobj->name;
        $user_data['documents'] = $documentsDetails;

        $operationUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
        $user_data['to_data'] = $operationUser->email;
        $user_data['cc_data'] = '';

        $user_data['attach'] = array();
        $user_data['subject'] = 'Action to be required';
        //Mail sending area

        Mail::send('emails.newpolicyschedulenotification', ['content' => $user_data], function ($m) use ($user_data) {
            $m->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            $m->to($user_data['to_data'], $user_data['to_data'])->subject($user_data['subject']);
            if ($user_data['cc_data'] != '') {
                $m->cc($user_data['cc_data']);
            }
            if (count($user_data['attach']) > 0) {
                foreach ($user_data['attach'] as $attachfile) {
                    $m->attach($attachfile['filename'], [
                        'as' => $attachfile['as'],
                        'mime' => $attachfile['mime'],
                    ]);
                }
            }
        });
    }

    /**
     *
     * @param Request $request
     * @param type $policyId
     * @param type $requestId
     * @return type
     */
    public function updateInvoiceFlag(Request $request, $policyId, $requestId) {

        $crmrequestObj = App\EndorsementCrm::find($requestId);
        $crmrequestObj->inv_flag = $request->get('recievedFlag');
        $crmrequestObj->updated_at = date('Y-m-d H:i:s');

        $changeString = ' No';
        if ($request->get('recievedFlag') == 1) {
            $changeString = ' Yes';
            $crmrequestObj->inv_recieved_date = date('Y-m-d');
        }
        $crmrequestObj->save();

        $logArray = array('crm_id' => $requestId, 'kind' => 'Crm request invoice recieved flag detail  was changed to ' . $changeString, 'old_value' => '', 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
        DB::table('endorsement_crm_log')->insert($logArray);
        Session::flash('success', 'Successfully changed invoice recieve detail flag!!');

        return response()->json(array('status' => true));

        // return back()->with(['success' => 'Successfully changed invoice recieve detail flag!!', 'overviewtabselected' => 'crm']);
    }

    /**
     *
     * @param Request $request
     * @param type $requestId
     * @return type
     */
    public function connectCrmRequestData(Request $request, $requestId) {
        $dateTime = date('Y-m-d H:i:s');
        $crmrequestObj = App\EndorsementCrm::find($requestId);
        $crmrequestObj->inv_flag = $request->get('recievedFlag');
        $crmrequestObj->updated_at = $dateTime;

        $crmrequestObj->inv_recieved_date = date('Y-m-d');
        $crmrequestObj->is_invoice_related = 1;

        $requestNum = $crmrequestObj->request_id;

        $crmrequestObj->save();

        $logArray = array('crm_id' => $requestId, 'kind' => 'Crm request invoice connection flag   was changed to TRUE', 'old_value' => '', 'updated_by' => Auth::user()->id, 'updated_at' => $dateTime);
        DB::table('endorsement_crm_log')->insert($logArray);

        if (!empty($request->get('connected_request'))) {


            DB::table('crm_endorsement')->where('delete_status', "=", 0)->whereIn('id', $request->get('connected_request'))
                    ->update(array('is_invoice_related' => 1, 'updated_at' => $dateTime, 'related_request' => $requestId . '###' . $requestNum, 'inv_flag' => 1, 'inv_recieved_date' => date('Y-m-d'), 'status' => 9
                            )
            );

            $relatedRequests = $request->get('connected_request');

            //update log of each request
            $logArray = array();
            foreach ($relatedRequests as $relatedRequest) {
                $logArray[] = array('crm_id' => $relatedRequest, 'kind' => 'Crm request status was changed to Close', 'old_value' => '', 'updated_by' => Auth::user()->id, 'updated_at' => $dateTime);
            }

            DB::table('endorsement_crm_log')->insert($logArray);
        }

        return back()->with(['success' => 'Successfully changed invoice connection flag!!', 'overviewtabselected' => 'crm']);
        // Session::flash('success', 'Successfully changed invoice recieve detail flag!!');
        // return response()->json(array('status' => true));
    }

    /**
     *
     * @param Request $request
     * @return type
     */
    public function rejectPolicy(Request $request) {

        $policyId = $request->get("reject_policy_id");
        $policyData = DB::table('policies')->where('id', $policyId)->select('policy_status', 'policy_number', 'created_by', 'crm_id')->first();
        $policyNo = $policyData->policy_number;
        $dateTime = date('Y-m-d H:i:s');
        $updateArray = array(
            "updated_at" => $dateTime,
            "reject_reason" => $request->get("reject_reason")
        );
        $logArray = array("policy_id" => $policyId,
            "kind" => 'Policy status was changed to : Reject with the reason' . $request->get("reject_reason"),
            "edited_by" => Auth::user()->id,
            "edited_at" => $dateTime);
        if (in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles)) {
            $updateArray['policy_status'] = 8;
            $logArray["oldvalue"] = 'Review';
        } else {
            $updateArray['policy_status'] = 6;
            $logArray["oldvalue"] = 'Policy posted';
        }

        DB::table('policies')->where('id', $policyId)->update($updateArray);
        //Policy log Log


        DB::table('policy_log')->insert($logArray);
        $url = route('policyoverview', ['policyId' => $policyId]);
        $data = array('name' => 'Technical', 'link' => $url, 'policy_no' => $policyNo, 'username' => 'Technical', 'status' => 'Reject');
        // $saleUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_LEAD%")->orderBy('id', 'desc')->first();

        $saleUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id')->first();

        $createdUser = DB::table('users')->select('email', 'name')->where('status', '1')->where('id', $policyData->created_by)->orderBy('id', 'desc')->first();
        //$technicalManager =  DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_TECHNICAL_HEAD%")->orderBy('id', 'desc')->first();
        $templatename = 'emails.policystatusnotification';

        if (in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles)) {
            $maidetails['to'] = $createdUser->email;
            $maidetails['name'] = $createdUser->name;
        } else {
            $maidetails['to'] = $saleUser->email;
            $maidetails['name'] = $saleUser->name;
        }


        $maidetails['subject'] = "Policy " . $policyNo . " status was changed to 'Reject'";
        $this->send_email($maidetails, $data, $templatename);

        if ($policyData->crm_id != '') {
            DB::table('crm_main_table')->where('id', $policyData->crm_id)
                    ->update(array('status' => 7, 'updated_date' => date('Y-m-d H:i:s')));
            $logarray = array("crm_id" => $policyData->crm_id,
                "title" => 'Uploaded policy was rejected by finance department',
                "edited_by" => Auth::user()->id,
                "edited_at" => date('Y-m-d H:i:s'));
            $customerObj = new customer();
            $customerObj->logInsert('crm_log', $logarray);
        }

        return back()->with(['success' => 'Successfully rejected policy !!!!']);
    }

    /** Function to handle for send a message
     * To send email
     * @param string $to
     * @param string $data
     */
    private function send_email($maildetails, $data, $template = null) {
        //New quote request is raised


        $maildetails['template'] = $template;
        $maildetails['data'] = $data;

        $job = (new SendEmailJob($maildetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }

    /**
     *
     * @param Request $request
     * @param type $policyId
     * @param type $requestId
     * @return type
     */
    public function updateInslyFlag(Request $request, $policyId, $requestId) {

        $crmrequestObj = App\EndorsementCrm::find($requestId);
        $crmrequestObj->is_insly_entered = $request->get('recievedFlag');
        $crmrequestObj->updated_at = date('Y-m-d H:i:s');

        $changeString = ' No';
        if ($request->get('recievedFlag') == 1) {
            $changeString = ' Yes';
            $crmrequestObj->insly_entered_date = date('Y-m-d');
        }
        $crmrequestObj->save();

        $logArray = array('crm_id' => $requestId, 'kind' => 'Crm request insly entered flag detail  was changed to ' . $changeString, 'old_value' => '', 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
        DB::table('endorsement_crm_log')->insert($logArray);
        Session::flash('success', 'Successfully changed insly entered detail flag!!');

        return response()->json(array('status' => true));
    }

    /**
     *
     * @param Request $request
     * @param type $policyId
     * @return type
     */
    public function addSalesPerson(Request $request, $policyId) {

        $salespersonCheck = DB::table('policy_salesperson')->select('*')->where('salesperson_id', $request->get('person_sales_person'))->where('policy_id', $policyId)->get();
        $insertArray = array();
        $datetime = date('Y-m-d H:i');
        if (count($salespersonCheck) <= 0 && $request->get('person_sales_person') != '') {
            $companyCommission = DB::table('policy_commission')->select('*')->where('policy_id', $policyId)->where('distributor_type', 'diamond')->get();
            $percentage = floatval($request->get('perc_sales_person'));
            $salepersonArray = array('policy_id' => $policyId, 'salesperson_id' => $request->get('person_sales_person'), 'commission_type' => 0, 'commission' => $percentage, 'approved_status' => 0, 'created_date' => $datetime);
            DB::table('policy_salesperson')->insert($salepersonArray);
            if (count($companyCommission) > 0) {

                if ($request->get('type_sales_person') == 0) {                        //calculate total revanue of diamond insurer
                    //collect all diamond insurance commission
                    $insertArray = $this->calcualteSalepersonCommission($policyId, $request);
                } else {
                    $insertArray[] = array("policy_id" => $policyId,
                        "distributor_type" => 'sales person',
                        "commission_type" => '1',
                        "percentage" => 0,
                        "amount" => floatval($request->get('sum_sales_person')),
                        "added_date" => $datetime,
                        "sales_person_id" => $request->get('person_sales_person'),
                    );
                }

                //update sales person data in policy table



                $newsalesperson = DB::table('users as u')->where('u.id', $request->get('person_sales_person'))->select('u.name', 'u.id')->first();
                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = 'Policy sales person is added with commission `' . $newsalesperson->name . "` - " . $percentage;
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = date('Y-m-d H:i:s');
                $logArray['oldvalue'] = 'None';
                $logArray['edited_json_values'] = json_encode($request->request->all());

                DB::table('policy_log')->insert($logArray);
            }
        }

        if (count($insertArray) > 0) {
            DB::table('policy_commission')->insert($insertArray); // Query Builder approach
        }

        return back();
    }

    /**
     * To calculate endorsement commission
     * @param type $policyId
     * @param type $endorsementId
     */
    private function calculateInstallmentCommission($policyId, $installmentId, $amount, $policyCommissionDetails) {

        //$policyCommissionDetails = DB::table('policy_commission')->select('*')->where('policy_id', '=', $policyId)->groupBy('distributor_type')->orderBy('distributor_type', 'ASC')->get();
        DB::table('policy_commission')->where('policy_id', '=', $policyId)->whereNull('installment_id')->delete();
        $insertArray = [];
        $datetime = date('Y-m-d H:i:s');
        $companyCommisison = 0;
        if (count($policyCommissionDetails) > 0) {
            foreach ($policyCommissionDetails as $commissionDetails) {
                if ($commissionDetails->commission_type == 0) {
                    $percentage = floatval($commissionDetails->percentage);
                    $commissionAmount = ($commissionDetails->distributor_type == 'diamond') ? floatval(($amount * $percentage) / 100) : floatval(($companyCommisison * $percentage) / 100);
                    if ($commissionDetails->distributor_type == 'diamond') {
                        $companyCommisison = $commissionAmount;
                    }

                    $insertArray[] = array("policy_id" => $policyId,
                        "distributor_type" => $commissionDetails->distributor_type,
                        "commission_type" => $commissionDetails->commission_type,
                        "percentage" => $percentage,
                        "amount" => $commissionAmount,
                        "added_date" => $datetime,
                        "sales_person_id" => $commissionDetails->sales_person_id,
                        "installment_id" => $installmentId
                    );
                }
            }

            if (count($insertArray) > 0) {
                DB::table('policy_commission')->insert($insertArray);
                $logArray[] = array("policy_id" => $policyId,
                    "kind" => 'Policy commission details was changed',
                    "edited_by" => Auth::user()->id,
                    "oldvalue" => '',
                    "edited_at" => $datetime);

                DB::table('policy_log')->insert($logArray);
            }
        }
    }

    /**
     *
     * @param type $policyId
     * @param type $crmId
     * @param type $quoteId
     */
    private function updatePolicyId($policyId, $crmId, $quoteId) {
        //crm_main_table
        if ($crmId > 0) {
            DB::table('crm_main_table')->where('id', $crmId)->update(array('policy_id' => $policyId));
        }

        //quote
        if ($quoteId > 0) {
            DB::table('quote')->where('id', $quoteId)->update(array('policy_id' => $policyId));
        }
    }

    /**
     *
     * @param type $policyId
     * @param type $installmentId
     * @param type $amount
     */
    private function updateCommission($policyId, $installmentId, $amount) {

        //change diamond insurance commission
        $companyCommissionDetails = DB::table('policies')->select('commision')->where('id', $policyId)->first();

        if ($companyCommissionDetails != null && count(get_object_vars($companyCommissionDetails)) > 0) {
            $percentage = $companyCommissionDetails->commision;
            $newCommission = floatval(($amount * $percentage) / 100);

            DB::table('policy_commission')->where('installment_id', $installmentId)->where('distributor_type', '=', 'diamond')->update(array('amount' => $newCommission, 'percentage' => $percentage));
            //change salesperson commission
            $oldSalesCommissiondetails = DB::table('policy_commission')->select('percentage', 'sales_person_id')->where('installment_id', $installmentId)->where('distributor_type', '=', 'sales person')->get();
            if (count($oldSalesCommissiondetails) > 0) {

                foreach ($oldSalesCommissiondetails as $oldSalesCommission) {
                    $newsalesCommission = ($newCommission * $oldSalesCommission->percentage) / 100;
                    DB::table('policy_commission')->where('installment_id', $installmentId)->where('sales_person_id', $oldSalesCommission->sales_person_id)->where('distributor_type', '=', 'sales person')->update(array('amount' => $newsalesCommission, 'percentage' => $oldSalesCommission->percentage));
                }
            }
        }
    }

    /**
     * To list policy details
     * @return type
     */
    public function listPolicyfilter($status = 1) {
        $officeflag = Auth::user()->getOfficeFlag();
        $policyQuery = DB::table('policies')
                ->join('customers', 'customers.id', '=', 'policies.customer_id')
                ->join('policy_salesperson as sp', 'sp.policy_id', '=', 'policies.id')
                ->join('users as u', 'u.id', '=', 'sp.salesperson_id')
                ->join('insurer_details', 'insurer_details.id', '=', 'policies.insurer_id')
                ->leftJoin('policy_product_details', 'policy_product_details.policy_id', '=', 'policies.id')
                ->leftJoin('insurance_product', 'insurance_product.id', '=', 'policies.product_id')
                ->select('policies.*', DB::raw('DATE_FORMAT(policies.start_date, "%d.%m.%Y") as startDate'), DB::raw('DATE_FORMAT(policies.end_date, "%d.%m.%Y") as endDate'), 'insurer_details.insurer_name', 'policies.id as mainId', 'customers.name as customerName', 'insurance_product.product_name', DB::raw("(SELECT CONCAT(
  '[',GROUP_CONCAT(JSON_OBJECT('object_type',object_type,'make',make,'model',model,'year',year,'license_plate',license_plate,'last_name',last_name,'gender',gender,'address',address,'dob',dob,'property_type',property_type,'year_built',year_built,'area',area,'construction_material',construction_material)),
  ']'
) AS list FROM policy_product_object pobj
                                WHERE pobj.policy_id = policies.id
                                GROUP BY pobj.policy_id) as objectdetails"), DB::raw("(case policies.policy_status when 0 then 'Saved' when 1 then 'Policy posted' when 2 then 'Policy issued' when 4 then 'Expired' when 5 then 'Renewed' when 6 then 'Rejected'
                                 end) AS statusString"));

        if ($status == 1) {
            $policyQuery->where('policy_status', 1);
        } else if ($status == 2) {
            $policyQuery->where('policy_status', 2);
        } else if ($status == 6) {
            $policyQuery->where('policy_status', 6);
        } else if ($status == 7) {
            $policyQuery->where('policy_status', 7);
        } else if ($status == 8) {
            $policyQuery->where('policy_status', 8);
        } else {
            $policyQuery->where('policy_status', 0);
        }
        if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_HEAD', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_MANAGEMENT_ADMIN', Auth::user()->roles)) {
            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($officeflag) == 1 && in_array(2, $officeflag)) {

                $policyQuery->whereRaw('u.office_flag like 2');
            }
        } else {
            $policyQuery->where('created_by', Auth::user()->id);
        }

        $allPolicies = $policyQuery->groupBy('policies.id')->orderBy('policies.updated_at', 'desc')->get();

        $data = array("title" => 'Dashboard',
            'quotecount' => 0,
            'policycount' => 0,
            'customercount' => 0,
            'premium' => 0,
            'monthlyPremium' => 0,
            'customercountreport' => 0,
            'policycountreport' => 0,
            'quotecountreport' => 0,
            'notificationCount' => 0,
            "title" => 'Policy', 'allpolicies' => $allPolicies, 'customerId' => 0
        );
        return view('Dashboard/technicalPolicyTable', $data);
    }

    /**
     * ajax request handling
     * @param Request $request
     * @param type $customerId
     * @return type
     */
    public function getCustomerPolicy(Request $request, $customerId) {

        $lob = $request->get('lob');
        $policyQuery = DB::table('policies as p')
                        ->join('customers as c', function ($join) {
                            $join->on('c.id', '=', 'p.customer_id');
                        })
                        ->leftjoin('insurance_product as inp', 'inp.id', '=', 'p.product_id')
                        ->where('p.customer_id', '=', $customerId)
                        ->where('p.product_id', '=', $lob)
                        ->where('p.policy_status', 2)->select('p.policy_number', 'p.id', 'p.insurer_id', 'p.end_date', 'p.sales_person_id', 'no_of_members', 'p.gross_amount', DB::raw("(SELECT GROUP_CONCAT(ps.salesperson_id SEPARATOR ', ') as salepersonname FROM policy_salesperson as ps join users as sp on sp.id=ps.salesperson_id where ps.policy_id=p.id GROUP BY ps.policy_id) AS salesperson"), DB::raw("(SELECT sum(pe.amount) FROM policy_endorsement as pe join policy_intallment as ip on ip.endorsement_id=pe.id where pe.policy_id=p.id and pe.endorsement_status=2 and ip.installment_type=2 GROUP BY pe.policy_id) AS endorsementamount"))->get();

        $policyArray = [];
        $insurerArray = [];
        $enddateArray = [];
        $salepersonArray = [];
        $noOfObject = [];
        $grossPremium = [];
        foreach ($policyQuery as $policies) {
            $policyArray[$policies->id] = $policies->policy_number;
            $insurerArray[$policies->id] = $policies->insurer_id;
            $enddateArray[$policies->id] = date('Y-m-d', strtotime($policies->end_date));
            $salepersonArray[$policies->id] = array_map('intval', explode(',', $policies->salesperson));
            $noOfObject[$policies->id] = ($policies->no_of_members != '') ? $policies->no_of_members : 0;
            $grossPremium[$policies->id] = ($policies->endorsementamount != '') ? floatval($policies->gross_amount + $policies->endorsementamount) : floatval($policies->gross_amount);
        }


        return response()->json(array('status' => true, 'options' => $policyArray, 'policyinsurer' => $insurerArray, 'policyexpiry' => $enddateArray, 'saleperson' => $salepersonArray, 'noOfObject' => $noOfObject, 'grossPremium' => $grossPremium));
    }

    /**
     * Update announcement status to complete and upload email file to this request and also send mail to operation head
     * @param Request $request
     * @param type $erId
     */
    public function updateannouncementStatus(Request $request, $erId) {

        if ($this->uploadCrmfile($request, $erId)) {
            $requestId = $erId;
            $policyId = $request->get('policy_id');
            $crmrequestObj = App\EndorsementCrm::find($requestId);
            $requestNo = $crmrequestObj->request_id;
            $requestType = $crmrequestObj->type;
            $oldStatus = $crmrequestObj->status;

            $crmrequestObj->status = 10;
            $crmrequestObj->updated_at = date('Y-m-d H:i:s');
            $crmrequestObj->closed_date = date('Y-m-d');
            $crmrequestObj->save();

            $statusArray = config("endorsement_crm_statusdetails");

            if ($oldStatus != $request->get('status')) {
                $logArray = array('crm_id' => $requestId, 'kind' => 'Crm request status was changed to completed', 'old_value' => $statusArray[$oldStatus], 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
                DB::table('endorsement_crm_log')->insert($logArray);
            }
            //Comment creation

            $commentArray['request_id'] = $requestId;
            $commentArray['comments'] = 'Policy issued  documents was send to customer';
            $commentArray['created_at'] = date('Y-m-d H:i');
            $commentArray['created_by'] = Auth::user()->id;
            DB::table('crm_endorsement_comments')->insert($commentArray);

            //send mail to request created person
            $userObj = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_OPERATION_MANAGER%")->orderBy('id', 'desc')->first();
            $url = route('overviewendorsementcrmrequest', ['policyId' => $policyId, 'requestId' => $requestId]);
            $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $requestNo, 'username' => $userObj->name, 'status' => $statusArray[10]);
            $templatename = 'emails.operationrequeststatuschangenotification';
            $maidetails['to'] = $userObj->email;
            $maidetails['name'] = $userObj->name;
            $maidetails['subject'] = $requestNo . " :Endorsement request was completed ";
            $this->send_email($maidetails, $data, $templatename);

            return back()->with(['success' => 'Successfully update announcement request status!!!!', 'overviewtabselected' => 'crm']);
        } else {
            return back()->with(['success' => 'Please check the uploaded file', 'overviewtabselected' => 'crm']);
        }
    }

    /**
     *
     * @param type $request
     * @param type $requestId
     * @return boolean
     */
    private function uploadCrmfile($request, $requestId) {
        $files = $request->file('document_file');
        $insertArray = [];
        $type = $request->get('documenttype_oid');
        $comment = $request->get('document_comment');
        $customerId = $request->get('customer_id');
        $policyId = $request->get('policy_id');
        $filename = [];
        $datetime = date('Y-m-d H:i');
        $errors = [];
        foreach ($files as $uploadedfile) {
            try {
                $destinationPath = 'uploads/' . $customerId . "/document/";
                $path_parts = pathinfo($uploadedfile->getClientOriginalName());
                //$newfilename = $path_parts['filename'] . "_" . date('Ymdhis') . '.' . $path_parts['extension'];
                $name_file = str_replace(array('\'', '"', ',', ';', '<', '>', '#', '%', '&', '@', '+', '$', '!', '^', '*'), '', $path_parts['filename']);
                $newfilename = $name_file . "_" . date('YmdHis') . '.' . $path_parts['extension'];
                $filename[] = $newfilename;
                $uploadedfile->move($destinationPath, $newfilename);
                $insertArray[] = array("customer_id" => $customerId,
                    "file_name" => $newfilename,
                    "type" => $type,
                    "comment" => $comment,
                    "upload_by" => Auth::user()->id,
                    "upload_at" => $datetime,
                    "endorsement_crm_id" => $requestId,
                    "policy_id" => $policyId
                );
            } catch (\Exception $e) {
                // log this one file's failure and keep going
                \Log::error(
                        'File upload failed for ' .
                        $uploadedfile->getClientOriginalName() .
                        ': ' . $e->getMessage() .
                        ' line ' . $e->getLine()
                );

                $errors[] = $uploadedfile->getClientOriginalName();
                // you can choose to NOT rethrow here
            }
        }

        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            //update last updated time of endorsement request
            DB::table('crm_endorsement')->where('id', $requestId)->update(array('updated_at' => $datetime));
            //insert log entry
            $logarray = array("crm_id" => $requestId,
                "kind" => "Following documents are uploaded: " . implode(',', $filename),
                "old_value" => '',
                "updated_by" => Auth::user()->id,
                "updated_at" => $datetime);

            DB::table('endorsement_crm_log')->insert($logarray);
            if (in_array('CUSTOMER_MANAGER', Auth::user()->roles) || in_array('CUSTOMER_OFFICER', Auth::user()->roles)) {
                $crmrequestObj = App\EndorsementCrm::find($requestId);
                if ($crmrequestObj && $crmrequestObj->status == 5) {
                    $crmrequestObj->changestatus(2);
                    $logArray = array('crm_id' => $requestId, 'kind' => 'Endorsement request status was changed to Under process' , 'old_value' => 'Pending with client', 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));
                    DB::table('endorsement_crm_log')->insert($logArray);
                }
            }


            return true;
            //Session::put('requestoverviewtabselected', 'document');
        } else {
            return false;
        }
    }

    /**
     *
     * @param type $policyId
     * @param type $request
     * @return type
     */
    private function calcualteSalepersonCommission($policyId, $request) {
        //collect commission of each diamond insurance broker
        $companyCommission = DB::table('policy_commission')->select('*')->where('policy_id', $policyId)->where('distributor_type', 'diamond')->get();
        $datetime = date('Y-m-d H:i');
        //iterate the loop and create insert array
        $insertArray = array();
        $percentage = floatval($request->get('perc_sales_person'));
        $repeatflag = ($request->get('type_sales_person') == 1) ? false : true;
        foreach ($companyCommission as $commission) {

            $commissionAmount = floatval(($commission->amount * $percentage) / 100);

            $insertArray[] = array("policy_id" => $policyId,
                "distributor_type" => 'sales person',
                "commission_type" => $request->get('type_sales_person'),
                "percentage" => $percentage,
                "amount" => ($repeatflag) ? $commissionAmount : floatval($request->get('sum_sales_person')),
                "added_date" => $datetime,
                "sales_person_id" => $request->get('person_sales_person'),
                "installment_id" => $commission->installment_id
            );
            if ($repeatflag === false && $request->get('type_sales_person') == 1) {
                break;
            }
        }
        return $insertArray;
    }

    /**
     * Function to send email to verify the sales person
     * @param array $data
     */
    private function sendSalesCheckingemail($data) {

        $salesuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->orderBy('id', 'desc')->first();
        $usersCC = array();
        //$usersCC = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_LEAD%")->orderBy('id')->get();
        $ccArray = array();
        if (count($usersCC) > 0) {
            foreach ($usersCC as $ccdata) {
                $ccArray[] = $ccdata->email;
            }
            $maidetails['cc_data'] = $ccArray;
        }

        $data['name'] = $salesuser->name;
        $data['username'] = $salesuser->name;
        $templatename = 'emails.policysalepersoncheck';
        $maidetails['to'] = $salesuser->email;
        $maidetails['name'] = $salesuser->name;
        $maidetails['subject'] = "Sales person entry of policy " . $data['policy_no'] . " is submitted";

        $this->send_email($maidetails, $data, $templatename);
    }

    /**
     * To get new policy add page
     * @param integer $customerId
     * @param integer $crmId
     * @param integer $quoteId
     * @return type
     */
    public function addMalpractitionerPolicy($customerId, $mprId, $quoteId) {
        $customerName = '';

        if ($customerId > 0) {
            $customerName = DB::table('customers')->where('id', '=', $customerId)->pluck('name')->toArray();
        }
        if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@dashboardFinancePolicyList'), 'title' => 'Policy');
        } else {
            $breadcrumbDetails = array('url' => action('Dashboard\DashboardController@technicalPolicyDetails'), 'title' => 'Policy');
        }
        $data = array('customerData' => $customerName, 'customerId' => $customerId, 'mprId' => $mprId, 'mprquoteId' => $quoteId, 'breadcrumb' => $breadcrumbDetails);

        return view('Policy/addPolicyForm', $data);
    }

    /**
     * Send mail to corresponding user and also to the sales lead
     * @param type $crmId
     */
    private function sendMailtosales($crmId) {
        $ccArray = array();
        $url = route('crmrequestOverview', ['requestId' => $crmId]);
        $userObj = DB::table('crm_main_table as cr')->join('users as u', 'cr.user_id', '=', 'u.id')->join('customers as c', 'cr.customer_id', '=', 'c.id')->where('cr.id', $crmId)->select('u.*', 'cr.crm_request_id', 'c.name as customer')->first();
        $data = array('name' => $userObj->name, 'link' => $url, 'Request_no' => $userObj->crm_request_id, 'username' => $userObj->name, 'status' => 'Policy uploaded', 'customername' => $userObj->customer);
        $templatename = 'emails.statuschangenotification';
        $maidetails['to'] = $userObj->email;
        $maidetails['name'] = $userObj->name;
        $maidetails['subject'] = "CRM Request no: " . $userObj->crm_request_id . " of the customer " . $userObj->customer . " status changed";

        $usersCC = DB::table('users')->select('email', 'name')->where('status', '1')->where(function ($q) {
                    $q->where('roles', 'like', '%ROLE_QUALITY_OFFICER%')
                            ->orWhere('roles', 'like', '%ROLE_SALES_LEAD%');
                })->orderBy('id')->get();
        if (count($usersCC) > 0) {
            foreach ($usersCC as $ccdata) {
                $ccArray[] = $ccdata->email;
            }
        }
        $maidetails['cc_data'] = $ccArray;
        $this->send_email($maidetails, $data, $templatename);
    }

    /**
     * Check the same policy details are already exist for the same customer
     * @param type $policyObj
     * @param type $policynumber
     * @return boolean
     */
    private function checkAvailability($policyObj, $policynumber) {
        $policyQuery = policy::where('customer_id', $policyObj->customer_id)->where('policy_number', $policynumber)->where('start_date', $policyObj->start_date)->where('end_date', $policyObj->end_date)->whereIn('policy_status', [1, 2])->get();
        if (count($policyQuery) > 0) {
            return false;
        } else {
            return true;
        }
    }

    /**
     *
     * @param integer $policyId
     * @param integer $customerId
     * @param object  $request
     */
    private function uploadPolicyDocument($policyId, $customerId, $request) {
        $policyFile = $request->file('policy_file');
        $creditNote = $request->file('policy_credit_note');
        $debitNote = $request->file('policy_debit_note');
        $paymentSlip = $request->file('policy_payment_slip');
        $insertArray = array();
        $filenameArray = array();
        File::isDirectory('uploads/' . $customerId . "/document/" . $policyId . "/") or File::makeDirectory('uploads/' . $customerId . "/document/" . $policyId . "/", 0777, true, true);

        $moveDetails_1 = $this->movePolicyDoc($policyFile, $policyId, $customerId, 'policy', 10);
        $insertArray[] = $moveDetails_1['insertData'];
        $filenameArray[] = $moveDetails_1['filename'];
        $moveDetails_2 = $this->movePolicyDoc($creditNote, $policyId, $customerId, 'creditnote', 12);
        $insertArray[] = $moveDetails_2['insertData'];
        $filenameArray[] = $moveDetails_2['filename'];
        $moveDetails_3 = $this->movePolicyDoc($debitNote, $policyId, $customerId, 'debitnote', 13);
        $insertArray[] = $moveDetails_3['insertData'];
        $filenameArray[] = $moveDetails_3['filename'];
        $moveDetails_4 = $this->movePolicyDoc($paymentSlip, $policyId, $customerId, 'payment', 14);
        $insertArray[] = $moveDetails_4['insertData'];
        $filenameArray[] = $moveDetails_4['filename'];
        if (count($insertArray) > 0) {
            DB::table('dp_customer_document')->insert($insertArray); // Query Builder approach
            //insert log entry
            $logarray = array("policy_id" => $policyId,
                "kind" => "Following documents are uploaded: " . implode(',', $filenameArray),
                "oldvalue" => '',
                "edited_by" => Auth::user()->id,
                "edited_at" => date('Y-m-d H:i'));
            DB::table('policy_log')->insert($logarray);
        }
    }

    /**
     *
     * @param Object $file
     * @param int $policyId
     * @param int $customerId
     * @param string $type
     * @param int $typeId
     * @return array
     */
    private function movePolicyDoc($file, $policyId, $customerId, $type, $typeId) {
        $destinationPath = 'uploads/' . $customerId . "/document/" . $policyId . "/";
        $path_parts = pathinfo($file->getClientOriginalName());
        $newfilename = $policyId . "_" . $type . date('Ymdhis') . '.' . $path_parts['extension'];

        $file->move($destinationPath, $newfilename);
        $insertArray = array("customer_id" => $customerId,
            "file_name" => $newfilename,
            "type" => $typeId,
            "comment" => $type,
            "upload_by" => Auth::user()->id,
            "upload_at" => date('Y-m-d H:i'),
            "policy_id" => $policyId
        );
        $data = array('insertData' => $insertArray, 'filename' => $newfilename);
        return $data;
    }

    /**
     *
     * @param Request $request
     * @param type $policyId
     * @return type
     */
    public function savePolicyinvoice(Request $request, $policyId) {
        if ($request->get('invoice_date') !== null) {
            $policyinstallObj = new PolicyInstallment();
            $whereArray[] = ['policy_id', '=', $request->get('policy_id')];
            $whereArray[] = ['installment_type', '=', 3];
            $whereArray[] = ['default_flag', '=', 0];
            //$policyinstallObj::where($whereArray)->delete();
            $insertArray = [];
            $inDate = $request->get('invoice_date');
            $amount = $request->get('invoice_amount');
            $icount = DB::table('policy_intallment')->where('policy_id', $request->get('policy_id'))->count();
            $policyDetails = DB::table('policies')->where('id', $request->get('policy_id'))->first();

            $insertArray['policy_id'] = $request->get('policy_id');
            $insertArray['installment_number'] = $icount + 1;
            $insertArray['start_date'] = date('Y-m-d', strtotime($policyDetails->start_date));
            $insertArray['end_date'] = date('Y-m-d', strtotime($policyDetails->end_date));
            $insertArray['due_date'] = date('Y-m-d', strtotime($inDate));
            $insertArray['amount'] = floatval($amount);
            $insertArray['paid_status'] = 0;

            $insertArray['installment_type'] = 3;
            $insertArray['vat_amount'] = 0;
            $insertArray['vat_percentage'] = 0;

            if (count($insertArray) > 0) {
                $policyCommissionDetails = DB::table('policy_commission')->select('*')->where('policy_id', '=', $request->get('policy_id'))->groupBy('sales_person_id')->orderBy('distributor_type', 'ASC')->get();
                $installmentId = DB::table('policy_intallment')->insertGetId($insertArray);
                //Calculate commission area
                $this->calculateInstallmentCommission($request->get('policy_id'), $installmentId, $amount, $policyCommissionDetails);
                //calculate commision
                $insertArray = [];
                $datetime = date('Y-m-d H:i:s');

                $logArray['policy_id'] = $policyId;
                $logArray['kind'] = 'New invoice added';
                $logArray['edited_by'] = Auth::user()->id;
                $logArray['edited_at'] = date('Y-m-d H:i:s');

                DB::table('policy_log')->insert($logArray);
                $policyObj = policy::find($request->get('policy_id'));
                $policyObj->policy_status = 1;
                $policyNo = $policyObj->policy_number;
                $policyObj->posted_date = $datetime;
                $policyObj->updated_at = $datetime;
                $policyObj->save();
                $financeuser = DB::table('users')->select('email', 'name')->where('status', '1')->where('roles', 'like', "%ROLE_FINANCE_ADMIN%")->orderBy('id', 'desc')->first();
                $url = route('policyoverview', ['policyId' => $policyId]);
                $data = array('name' => 'Finance', 'link' => $url, 'policy_no' => $policyNo, 'username' => $financeuser->name, 'status' => 'Invoice added');
                $templatename = 'emails.policypostnotification';
                $maidetails['to'] = 'finance@dbroker.com.sa';
                $maidetails['name'] = 'Finance';
                $maidetails['cc_data'][] = $financeuser->email;

                $maidetails['subject'] = "A new invoice added for policy " . $policyNo;
                $this->send_email($maidetails, $data, $templatename);
            }
            if ($request->hasFile('policy_invoice_file')) {
                File::isDirectory('uploads/' . $policyDetails->customer_id . "/document/" . $request->get('policy_id') . "/") or File::makeDirectory('uploads/' . $policyDetails->customer_id . "/document/" . $request->get('policy_id') . "/", 0777, true, true);

                $moveDetails_1 = $this->movePolicyDoc($request->file('policy_invoice_file'), $request->get('policy_id'), $policyDetails->customer_id, 'invoice', 15);
                $uploadArray = $moveDetails_1['insertData'];
                DB::table('dp_customer_document')->insert($uploadArray);
            }
        }

        return back()->with(['success' => 'Successfully added invoice details!', 'overviewtabselected' => 'document']);
    }

    /**
     *
     * @param type $policyId
     */
    private function updateGrossAmount($policyId) {

        $totalAmount = DB::table('policy_intallment')->where('installment_type', 3)->where('policy_id', $policyId)->sum('amount');

        DB::table('policies')->where('id', $policyId)->update(array('gross_amount' => $totalAmount, 'total_premium' => $totalAmount));
    }

    /**
     *
     * @param Request $request
     * @param type $policyId
     * @return type
     */
    public function editPolicyinvoice(Request $request, $policyId) {
        if ($request->get('invoice_date_edit') !== null) {

            $installmentId = $request->get('invoice_installment_id');
            $installmentObj = PolicyInstallment::find($installmentId);
            $policyId = $installmentObj->policy_id;

            $installmentObj->due_date = date('Y-m-d', strtotime($request->get('invoice_date_edit')));

            $installmentObj->amount = $request->get('invoice_amount_edit');

            $installmentObj->save();

            //update commission amount
            $this->updateCommission($policyId, $installmentId, $request->get('invoice_amount_edit'));
            /*             * ******************************   Update balancesheet                        ************************************************************ */
            $balancesheet = new Balancesheet();
            $balancesheet->updateInstallmentData($installmentId);
            /*             * ******************************   Update balancesheet                        ************************************************************ */

            $logArray[0] = array("policy_id" => $policyId,
                "kind" => 'Invoice info was changed',
                "edited_by" => Auth::user()->id,
                "oldvalue" => '',
                "edited_at" => date('Y-m-d H:i:s'));

            DB::table('policy_log')->insert($logArray);
            /*             * ***************************  Change the status of the policy  ****************************************************** */
            $policyObj = policy::find($policyId);
            if ($policyObj->policy_status == 2) {
                $policyObj->policy_status = 1;
                $policyObj->save();

                $logArray[0] = array("policy_id" => $policyId,
                    "kind" => 'Policy status changed to post',
                    "edited_by" => Auth::user()->id,
                    "oldvalue" => 'Issued',
                    "edited_at" => date('Y-m-d H:i:s'));

                DB::table('policy_log')->insert($logArray);
            }
            /*             * ***************************  Change the status of the policy  ****************************************************** */
            Session::flash('success', 'Successfully updated invoice data!!!!');

            return redirect()->route('policyoverview', ['policyId' => $policyId]);
        }
    }

    /**
     *
     * @param type $request
     */
    private function savePolicySaleperson($request) {
        $policySalespersonArray = $request->get('person_sales_person');
        $percentageArray = $request->get('perc_sales_person');
        $salepersonTypeArray = $request->get('type_sales_person');
        $insertArray = [];
        $datetime = date('Y-m-d H:i');
        $salepersonentry = array();
        foreach ($policySalespersonArray as $key => $saleperson) {
            if (in_array($saleperson, $salepersonentry)) {
                continue;
            }
            $salepersonentry[] = $saleperson;
            $insertArray[$key] = array("policy_id" => $request->get('policy_id'),
                "commission_type" => isset($salepersonTypeArray[$key]) ? $salepersonTypeArray[$key] : 0,
                "commission" => isset($percentageArray[$key]) ? $percentageArray[$key] : 0,
                "approved_status" => 0,
                "created_date" => $datetime,
                "salesperson_id" => $saleperson
            );
        }
        if (count($insertArray) > 0) {
            DB::table('policy_salesperson')->insert($insertArray);
        }
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function removepolicySalesPerson(Request $request) {
        $salepersonId = $request->get('remove_saleperson_id');
        $policyId = $request->get('policy_id');
        DB::table('policy_salesperson')->where('policy_id', $policyId)->where('salesperson_id', $salepersonId)->delete();
        $oldsalepersonname = DB::table('users')->select('name')->where('id', $salepersonId)->first();
        DB::table('policy_commission')->where('policy_id', $policyId)->where('sales_person_id', $salepersonId)->delete();
        $logArray['policy_id'] = $policyId;
        $logArray['kind'] = 'Policy sales person was removed :' . $oldsalepersonname->name;
        $logArray['edited_by'] = Auth::user()->id;
        $logArray['edited_at'] = date('Y-m-d H:i:s');
        $logArray['oldvalue'] = $oldsalepersonname->name;

        DB::table('policy_log')->insert($logArray);
        return back();
    }

    public function updatemonthlyinvoiceRequest(Request $request, $erId) {

        //send mail to request created person
        $requestId = $erId;
        $crmrequestObj = App\EndorsementCrm::find($requestId);
        $crmrequestObj->monthly_invoice_type = $request->category_type;
        $crmrequestObj->updated_at = date('Y-m-d H:i:s');
        $crmrequestObj->save();

        return redirect()->route('addendorsement', ['crmId' => $requestId]);
    }

    /**
     * 
     * @param type $endcrmId
     * @return type
     */
    public function assignendorsementSupervisor(Request $request, $endcrmId) {
        $requestId = $endcrmId;
        $crmrequestObj = App\EndorsementCrm::find($requestId);

        if (in_array($crmrequestObj->policy->product_id, [11, 22]) && in_array($crmrequestObj->type, [1, 2, 3, 4, 5, 9])) {
            $this->enterchecklistentries($request);
        }


        $policyObj = policy::find($crmrequestObj->policy_id);
        //find endorsement request supervisor or auto assign to processor
        $endorsementSupervisor = $this->findrequestCategorysupervisor($crmrequestObj->type, $policyObj->customer_id);
        $message = '';
        $oldValue = $crmrequestObj->processed_by;
        $url = route('overviewendorsementcrmrequest', ['policyId' => $policyObj->id, 'requestId' => $requestId]);
        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $policyObj->customer_id)->first();
        $customerUrl = route('customeroverview', ['customerId' => $policyObj->customer_id]);
        if ($endorsementSupervisor['policyAdmin'] && count(get_object_vars($endorsementSupervisor['policyAdmin'])) > 0) {


            $crmrequestObj->processed_by = $endorsementSupervisor['policyAdmin']->id;
            $crmrequestObj->updated_at = date('Y-m-d H:i:s');
            $crmrequestObj->status = 2;
            $crmrequestObj->save();

            $logArray = array('crm_id' => $requestId, 'kind' => "Endorsement CRM request has assigned to " . $endorsementSupervisor['policyAdmin']->name . " as processor by " . Auth::user()->name, 'old_value' => $oldValue, 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));

            DB::table('endorsement_crm_log')->insert($logArray);
            $message = "The request has been sent to the processor for further processing";
            //MAIL send to assigned user

            $data = array('name' => $endorsementSupervisor['policyAdmin']->name, 'link' => $url, 'Request_no' => $crmrequestObj->request_id, 'username' => $endorsementSupervisor['policyAdmin']->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

            $templatename = 'emails.assignprocessorendorsementrequestnotification';
            $maidetails['to'] = $endorsementSupervisor['policyAdmin']->email;
            $maidetails['name'] = $endorsementSupervisor['policyAdmin']->name;
            $maidetails['subject'] = "Endorsement CRM Request no: " . $crmrequestObj->request_id . " has been assigned to you as the processor";
            if ($endorsementSupervisor['endorsementSupervisor'] && count(get_object_vars($endorsementSupervisor['endorsementSupervisor'])) > 0) {
                $maidetails['cc_data'][] = $endorsementSupervisor['endorsementSupervisor']->email;
            }

            $this->send_email($maidetails, $data, $templatename);

            //IF the created user is customer, send status change to created user email
            if ($crmrequestObj->creater->user_type == 'customer') {
                $data['name'] = $crmrequestObj->creater->name;
                $data['creatorname'] = $crmrequestObj->creater->name;
                // returns the date string or null

                $nextupdate = DB::table('calendar')
                        ->where('d', '>', date('Y-m-d'))
                        ->where('is_business_day', 1)
                        ->orderBy('d')
                        ->skip(2)   // OFFSET 2
                        ->take(1)
                        ->value('d');
                $data['nextupdate'] = date('d.m.Y', strtotime($nextupdate));

                $maidetails['to'] = $crmrequestObj->creater->email;
                $maidetails['name'] = $crmrequestObj->creater->name;
                $maidetails['subject'] = "Request Status Update – Ref: " . $crmrequestObj->request_id;
                $maidetails['cc_data'] = array();
                $maidetails['data'] = $data;

                App\Http\Classes\Clientemail::clientnotifications('statusupdate', $maidetails);
            }
        } else {

            if ($endorsementSupervisor['endorsementSupervisor'] && count(get_object_vars($endorsementSupervisor['endorsementSupervisor'])) > 0) {


                $crmrequestObj->processed_by = $endorsementSupervisor['endorsementSupervisor']->id;
                $crmrequestObj->updated_at = date('Y-m-d H:i:s');
                $crmrequestObj->status = 2;
                $crmrequestObj->save();

                $logArray = array('crm_id' => $requestId, 'kind' => "Endorsement CRM request has assigned to " . $endorsementSupervisor['endorsementSupervisor']->name . " as processor by " . Auth::user()->name, 'old_value' => $oldValue, 'updated_by' => Auth::user()->id, 'updated_at' => date('Y-m-d H:i:s'));

                DB::table('endorsement_crm_log')->insert($logArray);
                $message = "The request has been sent to the processor for further processing";
                //MAIL send to assigned user

                $data = array('name' => $endorsementSupervisor['endorsementSupervisor']->name, 'link' => $url, 'Request_no' => $crmrequestObj->request_id, 'username' => $endorsementSupervisor['endorsementSupervisor']->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

                $templatename = 'emails.assignprocessorendorsementrequestnotification';
                $maidetails['to'] = $endorsementSupervisor['endorsementSupervisor']->email;
                $maidetails['name'] = $endorsementSupervisor['endorsementSupervisor']->name;
                $maidetails['subject'] = "Endorsement CRM request no: " . $crmrequestObj->request_id . " has been assigned to you as the processor";
                $this->send_email($maidetails, $data, $templatename);
            } else {
                $message = 'The default endorsement supervisor has not been set';
            }
        }

        $redirectUrl = route('overviewendorsementcrmrequest', ['policyId' => $crmrequestObj->policy_id, 'requestId' => $requestId], true);
        Session::flash('success', $message);
        return response()->json(array('status' => true, 'redirect' => $redirectUrl, 'success' => $message));

        // return redirect()->action('Policy\PolicyController@endorsementCrmRequestOverview', ['policyId' => $crmrequestObj->policy_id, 'requestId' => $requestId])->with('success', $message);
    }

    /**
     * 
     * @param type $type
     * @return string
     */
    private function findrequestCategorysupervisor($type, $customerId) {

        $financeCategoryArray = [8, 19, 20, 21];

        $returnArray = array('endorsementSupervisor' => null, 'policyAdmin' => null);

        if (in_array($type, $financeCategoryArray)) {
            //find the finance endorsement supervisor
            $returnArray['endorsementSupervisor'] = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%finance%")->where('roles', 'like', "%ROLE_FINANCE_ENDORSEMENT_SUPERVISOR%")->orderBy('id')->first();
            $returnArray['policyAdmin'] = $returnArray['endorsementSupervisor'];
            return $returnArray;  // Finance';
        } else {
            //Find the main endorsement supervisor
            $returnArray['endorsementSupervisor'] = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id')->first();

            //fetch policy admin from the customer
            $policyAdmin = DB::table('customers as c')->join('users as u', 'u.id', "=", "c.policy_admin")->where('c.id', $customerId)->select('u.id', 'u.name', 'u.email')->first();

//            $accountHandlerdetails = DB::table('customers as c')->where('c.id', $customerId)->select('c.customer_management_user')->first();
//
//            $returnArray['policyAdmin'] = (isset($accountHandlerdetails->customer_management_user) && $accountHandlerdetails->customer_management_user >0) ? $this->endorsemetCrmapping($accountHandlerdetails->customer_management_user) : $returnArray['endorsementSupervisor'];

            $returnArray['policyAdmin'] = (isset($policyAdmin->id) && $policyAdmin->id > 0) ? $policyAdmin : $returnArray['endorsementSupervisor'];

            return $returnArray;
        }
    }

    /**
     * Function to send notification to the assignee of the endorsement CRM request
     * @param type $assignId
     * @param type $endorsementcrmobj
     */
    private function sendAssignnotification($assignObj, $endorsementcrmobj) {
        $policyObj = policy::find($endorsementcrmobj->policy_id);
        $url = route('overviewendorsementcrmrequest', ['policyId' => $policyObj->id, 'requestId' => $endorsementcrmobj->id]);
        $selectedCustomerDetails = DB::table('customers')->select('*')->where('id', $policyObj->customer_id)->first();
        $customerUrl = route('customeroverview', ['customerId' => $policyObj->customer_id]);

        $data = array('name' => $assignObj->name, 'link' => $url, 'Request_no' => $endorsementcrmobj->request_id, 'username' => $assignObj->name, 'customerurl' => $customerUrl, 'customername' => $selectedCustomerDetails->name);

        $templatename = 'emails.assignendorsementrequestnotification';
        $maidetails['to'] = $assignObj->email;
        $maidetails['name'] = $assignObj->name;
        $maidetails['subject'] = "Endorsement crm request no: " . $endorsementcrmobj->request_id . " has been assigned to you ";

        $this->send_email($maidetails, $data, $templatename);
    }

    /**
     * Temporary mapping of account handler
     * @param type $assignId
     * @return type
     */
    private function endorsemetCrmapping($assignId) {
//        $mappingArray = array(
//            30 => 608,
//            416 => 596,
//            418 => 607,
//        );
        //Fetch all the accounthandler and officer mapping

        $policyAdminmappingdata = DB::table('accoundhandler_mapping')->pluck('account_handler', 'policy_admin')->toArray();
        $key = array_search($assignId, $policyAdminmappingdata);

        if ($key !== false) {
            $endorsementOfficer = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('id', $key)->first();
            return $endorsementOfficer;
        } else {
            $endorsementSupervisor = DB::table('users')->select('id', 'name', 'email')->where('status', '1')->where('department', 'like', "%operation%")->where('roles', 'like', "%ROLE_ENDORSEMENT_SUPERVISOR%")->orderBy('id')->first();
            return $endorsementSupervisor;
        }
    }

    /**
     * To generate the checklist array
     * @param type $overviewdata
     * @return type
     */
    private function checklistDetails($overviewdata) {

        $checklistrequirements = new \App\ChecklistRequirements; // adjust class name/namespace
        $checklistdetails = $checklistrequirements->getchecklistDetails($overviewdata->policy->product_id, $overviewdata->type);

        $checklistInformation = [];

        if ($checklistdetails && count($checklistdetails) > 0) { // or $checklistdetails->isNotEmpty() if it's a Collection
            foreach ($checklistdetails as $item) {
                $group = $item->subcategory_type ?: '';

                if (!isset($checklistInformation[$group])) {
                    $checklistInformation[$group] = [];
                }

                $checklistInformation[$group][] = [
                    'title' => $item->title_en,
                    'id' => $item->id,
                ];
            }
        }
        return $checklistInformation;
    }

    /**
     * Save checklist selection data
     * @param type $requests
     */
    private function enterchecklistentries($requests) {

        $requestId = $requests->get("endorsement_request_id");
        $createddate = isset($createddate) ? $createddate : Carbon::now()->toDateTimeString();
        $insertArray = [];
        $groups = [
            'saudi-employee',
            'non-saudi-employee',
            'gcc-employee',
            'spouse',
            'childrennewborn',
            'dependents',
            'over-age-members',
            'stateless-member',
            'saudi-citizens-spouse-child',
            'change-of-medical-coverage',
            'update-marital-status',
            '',
            'retroactive',
        ];

        foreach ($groups as $key) {
            if ($requests->has($key)) {                       // true/false
                $ids = (array) $requests->input($key, []);    // <-- array of IDs
                foreach ($ids as $qid) {
                    $insertArray[] = [
                        'en_request_id' => (int) $requestId,
                        'question_id' => (int) $qid,
                        'selection' => '1',
                        'created_date' => $createddate,
                        'created_by' => Auth::id(),
                    ];
                }
            }
        }

        if (count($insertArray) > 0) {
            DB::table("endorsement_checklist_selections")->insert($insertArray);
            $logArray = array('crm_id' => $requestId, 'kind' => "Endorsement CRM checklist data has been checked by " . Auth::user()->name, 'old_value' => null, 'updated_by' => Auth::id(), 'updated_at' => $createddate);
            DB::table('endorsement_crm_log')->insert($logArray);
        }
    }

    /**
     * 
     * @param type $requestId
     * @return type
     */
    private function checkedRequirements($requestId) {
        $endoverview = App\EndorsementCrm::find($requestId);
        $checkedArray = [];
        if (count($endoverview->checklists) > 0) {
            foreach ($endoverview->checklists as $checkedlist) {
                $checkedArray[] = $checkedlist->question_id;
            }
        }
        return $checkedArray;
    }

    private function pendingwithclientcomment($comments, $requestId) {
        $commentArray['request_id'] = $requestId;
        $commentArray['comments'] = $comments;
        $commentArray['created_at'] = date('Y-m-d H:i');
        $commentArray['created_by'] = Auth::user()->id;
        $commentArray['pending_with_client_flag'] = 1;
        DB::table('crm_endorsement_comments')->insert($commentArray);

        //email send to relevent teams
    }
}
