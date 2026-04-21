<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Auth;

class customer extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customers';
    public $timestamps = true;
    public $officeflag = array(1);

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'type' => '0',
        'add_contact_person_flag' => '0',
        'status' => '1'
    ];

    public function policies() {
        return $this->hasMany(policy::class, 'customer_id', 'id');
    }

    public function crmrequests() {
        return $this->hasMany(crmRequest::class, 'customer_id', 'id');
    }

    public function customerrelationofficer() {
        return $this->belongsTo(user::class, 'customer_management_user', 'id');
    }

    public function policyadmin() {
        return $this->belongsTo(user::class, 'policy_admin', 'id');
    }
    
    public function crmemails() {
        return $this->hasMany(Customeremail::class, 'customer_id', 'id');
    }

    /**
     * Collect the detail of selected customer using their id
     * @param type $id
     * @return type
     */
    public function getCustomerDetails($id) {

        $customer = DB::table('customers as c')
                        ->leftJoin('users as u', 'u.id', '=', 'c.customer_management_user')
                        ->leftJoin('users as pu', 'pu.id', '=', 'c.policy_admin')
                        ->leftJoin('users as su', 'su.id', '=', 'c.sales_person')
                        ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                        ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                        ->leftJoin('insurer_details as ins', 'ins.id', '=', 'c.current_insurer')
                        ->leftJoin('line_of_business as lob', 'lob.id', '=', 'c.current_lob')
                        ->leftJoin('dib_cities as dc', 'dc.id', '=', 'c.city_id')
                        ->select('c.*',
                                'ca.*',
                                'cp.*',
                                'dc.*',
                                'pu.name as policyAdmin',
                                'c.id as customId',
                                'c.email as customerEmail',
                                'c.phone as customerPhone',
                                'cp.email as contactEmail',
                                'cp.phone as contactPhone',
                                'c.name as customerName',
                                'ca.id as addressId',
                                'u.name as accountManager',
                                'su.name as saleperson',
                                'ins.insurer_name as currentIns',
                                'lob.title as currentLob',
                                'dc.id as cityId', DB::raw("(SELECT 
   name
FROM users as au  where au.id=c.customer_assignedby
  ) as assignedby"))
                        ->where('c.id', $id)
                        ->get()->first();

        return $customer;
    }

    /**
     * Function to collect all the customer data
     * @return type
     */
    public function getAllCustomerDetails($individualFlag = false, $jeddahDataflag = false) {
        $customer = DB::table('customers as c')
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id')
                ->orderBy('c.updated_at', 'desc')
                ->groupby('c.id')
                ->select('c.*', 'ca.*', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId');
        $customer->where('c.company_status', 1);
        if ($individualFlag) {
            $customer->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id);
        }
        if ($jeddahDataflag) {
            $customer->where('su.office_flag', 'like', "2")->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id)->orWhere('cu.office_flag', 'like', "2");
        }

        $customerDetails = $customer->get();

        return $customerDetails;
    }

    /**
     * To get the filtered customer details
     * @param array $whereCondition filter condition
     * @return type
     */
    public function getFilteredCustomer($whereCondition) {

        $whereArray = [];
        $jeddahDataflag = false;
        $individualFlag = false;

        if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles)) {

            if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && count($this->officeflag) == 1 && in_array(2, $this->officeflag)) {
                $jeddahDataflag = true;
            }
        } else if (in_array('ROLE_SALES', Auth::user()->roles)) {
            $individualFlag = true;
        } else {
            $individualFlag = true;
        }



        $customer = DB::table('customers as c')
                ->join('policies as p', 'p.customer_id', '=', 'c.id')
                ->leftJoin('customer_address as ca', 'c.id', '=', 'ca.customer_id')
                ->leftJoin('customer_contact_person_info as cp', 'c.id', '=', 'cp.customer_id')
                ->leftJoin('users as u', 'c.customer_management_user', '=', 'u.id')
                ->leftJoin('users as su', 'c.sales_person', '=', 'su.id')
                ->leftJoin('users as cu', 'c.created_user', '=', 'cu.id');
        if ($whereCondition['filter_customer_name'] != '') {

            $whereArray[] = ['c.name', 'LIKE', '%' . $whereCondition['filter_customer_name'] . '%'];
        }
        if ($whereCondition['filter_customer_idcode'] != '') {
            $whereArray[] = ['c.customer_code', 'LIKE', $whereCondition['filter_customer_idcode']];
        }
        if ($whereCondition['filter_customer_contactperson'] != '') {
            $whereArray[] = ['cp.person_name', 'LIKE', $whereCondition['filter_customer_name']];
        }
        if ($whereCondition['filter_customer_type'] != '') {
            $whereArray[] = ['c.type', '=', $whereCondition['filter_customer_type']];
        }
        if ($whereCondition['filter_customergroup_oid'] != '') {
            $whereArray[] = ['c.customer_group', '=', $whereCondition['filter_customergroup_oid']];
        }

        if ($whereCondition['filter_broker_person_oid'] != '') {
            $whereArray[] = ['c.customer_management_user', '=', $whereCondition['filter_broker_person_oid']];
        }


        if (count($whereArray) > 0) {
            $customer->where($whereArray);
        }



        if ($individualFlag) {
            $customer->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id);
        }
        if ($jeddahDataflag) {
            $customer->where('su.office_flag', 'like', "2")->where('c.created_user', Auth::user()->id)->orWhere('c.sales_person', Auth::user()->id)->orWhere('cu.office_flag', 'like', "2");
        }

        $customerDetails = $customer
                        ->select('c.*', 'ca.*', 'cp.*', 'c.id as customId', 'c.email as customerEmail', 'c.phone as customerPhone', 'cp.email as contactEmail', 'cp.phone as contactPhone', 'u.name as userName', 'c.name as customerName', 'ca.id as addressId', 'su.name as saleperson')
                        ->orderBy('c.updated_at', 'desc')->groupBy('c.id')->get();

        return $customerDetails;
    }

    /**
     * Insert log data to the table
     * @param String $tableName
     * @param array  $insertArray
     */
    public function logInsert($tableName, $insertArray) {
        DB::table($tableName)->insert($insertArray); // Query Builder approach
    }

    public function logData($customerId) {
        $customerLog = DB::table('customers as c')
                ->leftJoin('customer_log as cl', 'c.id', '=', 'cl.customer_id')
                ->leftJoin('users as u', 'cl.edited_by', '=', 'u.id')
                ->orderBy('cl.updated_at', 'desc')
                ->select('c.*', 'cl.*', 'u.name as loggedUser')
                ->where('c.id', $customerId)
                ->get();

        return $customerLog;
    }

    public function activePoliciesForCount() {
        return $this->hasMany(\App\policy::class, 'customer_id', 'id')->where('policy_status', 2);
    }
}
