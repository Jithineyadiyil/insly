<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;
use Auth;
use Session;

class Controller extends BaseController {

    use AuthorizesRequests,
        DispatchesJobs,
        ValidatesRequests;

    public function __construct() {
        
    }

    public function dibprint($array) {

        echo "###########################<h3><pre>";
        print_r($array);
        echo "</pre></h3>###########################";
        exit;
    }

    public function jeddahManager() {
        $jeddahmanager = array();
        if (isset(Auth::user()->name)) {
            $managers = DB::table('users')->select('email', 'name', 'office_flag', 'roles')->where('status', '1')->where('roles', 'like', "%ROLE_SALES_MANAGER%")->where('id', '!=', Auth::user()->id)->orderBy('id', 'asc')->get();
            // 1 is Riyadh office && 2 is Jeddah office

            if (count($managers) > 0) {
                foreach ($managers as $manager) {
                    $officeflags = explode(',', $manager->office_flag);
                    if (count($officeflags) == 1 && in_array(2, $officeflags)) {
                        $jeddahmanager['name'] = $manager->name;
                        $jeddahmanager['email'] = $manager->email;
                    }
                }
            }
        }

        return $jeddahmanager;
    }

    /**
     * To send email
     * @param string $to
     * @param string $data
     */
    public function send_dpibemail($maidetails, $data, $template = null) {
        //New quote request is raised

        $maidetails['template'] = $template;
        $maidetails['data'] = $data;

        $job = (new SendEmailJob($maidetails))
                ->delay(Carbon::now()->addMinutes(1));

        dispatch($job);
    }
/**
 * Function to update the customer details
 * @param type $customerId
 * @param type $updateArray
 */
    public function customerupdatedate($customerId, $updateArray) {

        DB::table('customers')->where('id', $customerId)
                ->update($updateArray);
    }
    
    public function getQueryDetails($objectname) {
       dd($objectname->toSql(),$objectname->getBindings());  
    }
}
