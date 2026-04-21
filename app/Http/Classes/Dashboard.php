<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace App\Http\Classes;

use Illuminate\Support\Facades\DB;
use Session;
use Auth;
use Illuminate\Support\Carbon;

/**
 * Description of Dashboard
 *
 * @author j.mani
 */
class Dashboard {

    public static function getOperationrequestcount() {
        //Select all operation users

        $userDetails = DB::table('users')->select('id', 'name', 'roles')->where(function ($query) {
                    $query->where('roles', 'like', "%ROLE_OPERATION%")
                             ->where('department', 'like', '%operation%')
                            ->where('roles', 'not like', "%ROLE_OPERATION_MANAGER%")
                           
                             ->where('status', "=", '1');
                })->get();
        $countArray = [];
         
        foreach ($userDetails as $team) {
            $countArray[$team->name] = array('name'=> $team->name,'id'=>$team->id,'counts'=>array());
            $roles = $team->roles ? json_decode($team->roles, true) : [];
        
            $query = DB::table('crm_endorsement as r')
                            ->select(DB::raw('count(r.id) as count'), 'r.status', 'r.assign_to')->where('r.delete_status', "=", 0);

            if (in_array('ROLE_ACCOUNT_HANDLER', $roles) || in_array('ROLE_OPERATION_HEAD', $roles) || in_array('ROLE_OPERATION_LEAD', $roles)) {
                $query->where('assign_to', $team->id)
                        ->orWhere('processed_by', $team->id);
            } else {
                $query->where(function ($q) use($team){
                    $q->where('assign_to', $team->id)
                            ->orWhere('processed_by', $team->id);
                });
            }


            $allrequestCount = $query->groupBy('r.status')->get();

            $countArray[$team->name]['counts'] = Dashboard::createCountDetails($allrequestCount);
            
        }
        return $countArray;
    }

    public static function createCountDetails($allrequestCount) {

        $underprocessArray = [2, 4, 5];
        $completeArray = [3, 6, 7, 8, 9];
        $countDetails = array(1 => 0, 2 => 0, 3 => 0, 4 => 0);
        if (count($allrequestCount) > 0) {

            foreach ($allrequestCount as $individual) {

                if ($individual->status == 1) {
                    $individual->status = 1;
                } else if (in_array($individual->status, $underprocessArray)) {
                    $individual->status = 2;
                } else if (in_array($individual->status, $completeArray)) {
                    $individual->status = 3;
                } else {
                    $individual->status = 4;
                }

                $countDetails[$individual->status] = $countDetails[$individual->status] + $individual->count;
            }
        }
        return $countDetails;
    }
}
