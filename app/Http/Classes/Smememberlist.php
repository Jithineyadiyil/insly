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
 * Description of Smememberlist
 *
 * @author j.mani
 */
class Smememberlist {

    public $insurer;
    public $memberlistId;
    public $memberlist;
    public $genderarray;
    public $relationarray;
    public $nationalarray;
    public $maritalstatusarray;
    private $genderKeys;
    private $nationalityKeys;
    private $maritalstatusKeys;
    private $relationkeys;
    private $memberlistArray = array();
    private $insurername;

    public function __construct($insurerId, $maintableId) {
        $this->insurer = $insurerId;
        $this->memberlistId = $maintableId;
        $this->memberlist = $this->getMemberlist();
        $this->genderarray = $this->genderList();
        $this->relationarray = $this->getrelationship();
        $this->nationalarray = $this->getNationality();
        $this->maritalstatusarray = $this->getMaritalStatus();
        $this->genderKeys = array_keys($this->genderarray);
        $this->nationalityKeys = array_keys($this->nationalarray);
        $this->maritalstatusKeys = array_keys($this->maritalstatusarray);
        $this->relationkeys = array_keys($this->relationarray);
        $this->insurername = $this->getInsurername();
        Log::info('Start to create memberlist of '.$this->insurername);
    }

    public function memberlistbupa() {

        //$this->memberlistArray[0] = ["Full Name", "Gender", "ID Type", "ID Number", "ID Expiry Date", "Sponsor ID", "Scheme", "Birth Date", "Nationality", "Marital Status", "Relationship", "Medical", "Declaration Exist", "Mobile No", "Bank", "Bank Account Name", "Saudis Only –CCHI City", "Saudis Only –Job Code", "IsVIP?"];
        $i = 0;

        foreach ($this->memberlist as $members) {

            $this->memberlistArray[$i]["Full Name"] = $members->name_english;
            $this->memberlistArray[$i]["ID Number"] = $members->iqama_number;
            $this->memberlistArray[$i]["ID Expiry Date"] = (!empty($members->expiry_date) && $members->expiry_date != '') ? date('d/m/Y', strtotime($members->expiry_date)) : $members->expiry_date;
            $this->memberlistArray[$i]["Sponsor ID"] = (strtolower(trim($members->relation)) == 'employee') ? $members->sponserId : $members->dependent_id;
            $this->memberlistArray[$i]["Scheme"] = $members->class;
            $this->memberlistArray[$i]["Medical"] = "";
            $this->memberlistArray[$i]["Declaration Exist"] = "";
            $this->memberlistArray[$i]["Mobile No"] = $members->mobile_number;
            $this->memberlistArray[$i]["Bank"] = "";
            $this->memberlistArray[$i]["Bank Account Name"] = "";
            $this->memberlistArray[$i]["Saudis Only –CCHI City"] = "";
            $this->memberlistArray[$i]["Saudis Only –Job Code"] = "";
            $this->memberlistArray[$i]["IsVIP"] = "";

            //gender

            $this->memberlistArray[$i]["Gender"] = $this->findGenderMatch($members->gender);

            //idtype
            if (is_numeric($members->iqama_number) && isset(strval($members->iqama_number)[0]) && strval($members->iqama_number)[0] == '1') {
                $this->memberlistArray[$i]["ID Type"] = 'National Id';
            } else {
                $this->memberlistArray[$i]["ID Type"] = 'Iqama';
            }

            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["Birth Date"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["Birth Date"] = '';
            }
            //Corresponding nationality
            $this->memberlistArray[$i]["Nationality"] = $this->findCountryMatch($members->country);

            //marital status

            $this->memberlistArray[$i]["Marital Status"] = $this->findMarriedMatch($members->marital_status);

            //relationship

            $this->memberlistArray[$i]["Relationship"] = $this->generateRelationship($members);

            $i++;
        }
        return $this->buildExcel();
    }

    public function memberlisttawuniya() {

        //$memberlistArray[0] = ["employeeId","dependentId","name","dob","membertype","gender","class","mobile","sponsorid","maritalstatus","elmrelation"];

        $i = 0;

        foreach ($this->memberlist as $members) {

            $this->memberlistArray[$i]["name"] = $members->name_english;
            $this->memberlistArray[$i]["employeeId"] = $members->iqama_number;
            $this->memberlistArray[$i]["sponsorid"] = $members->sponserId;
            $this->memberlistArray[$i]["class"] = $members->class;
            $this->memberlistArray[$i]["mobile"] = $members->mobile_number;
            $this->memberlistArray[$i]["dependentId"] = $members->dependent_id;

            //gender

            $gender = $this->findGenderMatch($members->gender);
            $this->memberlistArray[$i]["gender"] = ($gender != null) ? $this->genderarray[$gender]['code'] : $members->gender;

            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }


            //marital status
            $maritalstatus = $this->findMarriedMatch($members->marital_status);
            $this->memberlistArray[$i]["maritalstatus"] = ($maritalstatus != null) ? $this->maritalstatusarray[$maritalstatus]['code'] : $members->marital_status;

            //relationship
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["membertype"] = $relationship;

            //elm relationship
            $elmrelationship = $this->generateTawuniyaElmrelation($members);
            $this->memberlistArray[$i]["elmrelation"] = $elmrelationship;

            $i++;
        }
        return $this->buildExcel();
    }

    public function memberlistmedgulf() {
        //$memberlistArray[0] = ["gender","relation","dob","nationality","class","identity","ExclMat"];

        $i = 0;

        foreach ($this->memberlist as $members) {
            //gender
            $gender = $this->findGenderMatch($members->gender);
            $this->memberlistArray[$i]["gender"] = ($gender != null) ? $this->genderarray[$gender]['code'] : $members->gender;
            $this->memberlistArray[$i]["identity"] = $members->iqama_number;
            $this->memberlistArray[$i]["class"] = $members->class;

            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }


            //relationship
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["relation"] = $relationship;

            // Nationality
            //Corresponding nationality
            $country = $this->findCountryMatch($members->country);
            $this->memberlistArray[$i]["nationality"] = ($country !== null) ? $country : null;

            // ExclMat 
            $this->memberlistArray[$i]["ExclMat"] = $this->generateExclMat($members);
            $i++;
        }

        return $this->buildExcel();
    }

    public function memberlistmalath() {
        //$memberlistArray[0] = ["identity","relation","code1","combineduid","class","code2","mobile","dob","maritalstatus","code3"];

        $i = 0;

        foreach ($this->memberlist as $members) {


            $this->memberlistArray[$i]["identity"] = $members->iqama_number;
            //relationship
            $this->memberlistArray[$i]["relation"] = $this->findMalathRelation($members);
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["code1"] = ($relationship != 0) ? $relationship : null;
            $this->memberlistArray[$i]["combineduid"] = (strtolower(trim($members->relation)) == 'employee') ? $members->iqama_number : $members->dependent_id;
            
            $this->memberlistArray[$i]["class"] = $members->class;
            $this->memberlistArray[$i]["code2"] = $members->class;

            $this->memberlistArray[$i]["mobile"] = $members->mobile_number;

            //gender
            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }


            //marital status
            $maritalstatus = $this->findMarriedMatch($members->marital_status);
            $this->memberlistArray[$i]["maritalstatus"] = ($maritalstatus != null) ? $this->maritalstatusarray[$maritalstatus]['title'] : null;
            $this->memberlistArray[$i]["code3"] = ($maritalstatus != null) ? $this->maritalstatusarray[$maritalstatus]['code'] : null;

           

            $i++;
        }
        return $this->buildExcel();
    }

    public function memberlistalrajhi() {
        //$memberlistArray[0] = ["name","relation","identity","sponsorid","dob","nationality","class","mobile"];


        $i = 0;

        foreach ($this->memberlist as $members) {
            //gender


            $this->memberlistArray[$i]["name"] = $members->name_english;
            $this->memberlistArray[$i]["identity"] = $members->iqama_number;
            $this->memberlistArray[$i]["class"] = $members->class;
            $this->memberlistArray[$i]["sponsorid"] = (strtolower(trim($members->relation)) == 'employee') ? $members->sponserId : $members->dependent_id;

            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }

            //iqama expiry date
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["expiry_date"] = date('d/m/Y', strtotime($members->expiry_date));
            } else {
                $this->memberlistArray[$i]["expiry_date"] = '';
            }


            //relationship
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["relation"] = $relationship;

            //marital status
            $marriedstatus = $this->findMarriedMatch($members->marital_status);

            $this->memberlistArray[$i]["Marital_Status"] = ($marriedstatus != null) ? $this->maritalstatusarray[strtolower($marriedstatus)]['code'] : null;
            //gender

            $gender = $this->findGenderMatch($members->gender);

            $this->memberlistArray[$i]["gender"] = ($gender != null) ? $this->genderarray[strtolower($gender)]['code'] : $members->gender;

            $this->memberlistArray[$i]["mobile"] = $members->mobile_number;
            $i++;
        }

        return $this->buildExcel();
    }

    public function memberlistenaya() {
        //$memberlistArray[0] = ["name","relation","identity","sponsorid","dob","nationality","class","maritalstatus","mobile"];
        $i = 0;

        foreach ($this->memberlist as $members) {

            $this->memberlistArray[$i]["name"] = $members->name_english;
            $this->memberlistArray[$i]["identity"] = $members->iqama_number;
            $this->memberlistArray[$i]["sponsorid"] = (strtolower(trim($members->relation)) == 'employee') ? $members->sponserId : $members->dependent_id;
            $this->memberlistArray[$i]["class"] = $members->class;
            $this->memberlistArray[$i]["mobile"] = $members->mobile_number;

            //gender
            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }


            //marital status
            $maritalstatus = $this->findMarriedMatch($members->marital_status);
            $this->memberlistArray[$i]["maritalstatus"] = ($maritalstatus != null) ? $this->maritalstatusarray[$maritalstatus]['code'] : $members->marital_status;

            //relationship
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["relation"] = ($relationship != 0) ? $relationship : null;

            // Nationality
            //Corresponding nationality
            $country = $this->findCountryMatch($members->country);
            $this->memberlistArray[$i]["nationality"] = ($country !== null) ? $this->nationalarray[$country]['code'] : $members->country;

            $i++;
        }

        return $this->buildExcel();
    }

    public function memberlistwalaa() {

        //$memberlistArray[0] = ["name","relation","identity","sponsorid","dob","nationality","class","mobile"]; 


        $i = 0;

        foreach ($this->memberlist as $members) {
            //gender


            $this->memberlistArray[$i]["name"] = $members->name_english;
            $this->memberlistArray[$i]["identity"] = $members->iqama_number;
            $this->memberlistArray[$i]["class"] = $members->class;
            $this->memberlistArray[$i]["sponsorid"] = (strtolower(trim($members->relation)) == 'employee') ? $members->sponserId : $members->dependent_id;

            //birthdate
            if (!empty($members->dob) && $members->dob != '') {
                $this->memberlistArray[$i]["dob"] = date('d/m/Y', strtotime($members->dob));
            } else {
                $this->memberlistArray[$i]["dob"] = '';
            }


            //relationship
            $relationship = $this->generateRelationship($members);
            $this->memberlistArray[$i]["relation"] = $relationship;

            // Nationality
            //Corresponding nationality
            $country = $this->findCountryMatch($members->country);
            $this->memberlistArray[$i]["nationality"] = ($country !== null) ? $country : null;

            $this->memberlistArray[$i]["mobile"] = $members->mobile_number;
            $i++;
        }

        return $this->buildExcel();
    }

    /**
     * 
     * @return type
     */
    private function getMemberlist() {
        $temptableDetails = DB::table('dib_memberlist_import as ml')->where('ml.id', $this->memberlistId)->select('ml.tablename')->first();
        $tablename = $temptableDetails->tablename;
        $insertedData = DB::select("SELECT * FROM `{$tablename}`");
        return $insertedData;
    }

    /**
     * 
     * @return type
     */
    private function genderList() {
        $genderType = DB::table('gender_details as g')->where('insurer_id', $this->insurer)->where('status', '=', '1')->select('g.*')->get();
        $genderArray = [];
        foreach ($genderType as $gender) {
            $genderArray[strtolower(trim($gender->gender_title))] = array('title' => $gender->gender_title, 'code' => $gender->code);
        }
        return $genderArray;
    }

    /**
     * 
     * @return type
     */
    private function getrelationship() {
        $relationshipdetails = DB::table('insurer_relation as r')->where('insurer_id', $this->insurer)->where('status', '=', '1')->select('r.*')->get();
        $relationArray = [];
        foreach ($relationshipdetails as $relation) {
            $relationArray[strtolower(trim($relation->relation))] = array('title' => $relation->relation, 'code' => $relation->code);
        }
        return $relationArray;
    }

    /**
     * 
     * @return type
     */
    private function getNationality() {
        $countrylistdetails = DB::table('country_list as c')->where('insurer_id', $this->insurer)->where('status', "=", "1")->select('c.*')->get();
        $countryArray = [];
        foreach ($countrylistdetails as $country) {
            $countryArray[strtolower(trim($country->country_name))] = array('title' => $country->country_name, 'code' => $country->country_code);
        }
        return $countryArray;
    }

    /**
     * 
     * @return type
     */
    private function getMaritalStatus() {
        $maritalstatus = DB::table('db_marital_status as m')->where('insurer_id', $this->insurer)->where('status', '=', '1')->select('m.*')->get();
        $maritalstatusArray = [];
        foreach ($maritalstatus as $status) {
            $maritalstatusArray[strtolower(trim($status->title))] = array('title' => $status->title, 'code' => $status->code);
        }
        return $maritalstatusArray;
    }

    /**
     * 
     * @return type
     */
    private function getInsurername() {
        $insurerdetails = DB::table('insurer_details')->where('id', $this->insurer)->where('status', "=", '1')->select('insurer_name')->first();

        return $insurerdetails->insurer_name;
    }

    /**
     * 
     */
    private function buildExcel() {


        $dateobj = date('Ymdhis');
        ini_set('max_execution_time', 0);
        $filename = 'memberlist_' . $this->insurername . "_" . $dateobj;
        $memberlist = collect($this->memberlistArray);
        $insurerId = $this->insurer;
        $templates = [
            1 => 'smememberlist/bupalist',
            2 => 'smememberlist/tawuniyalist',
            3 => 'smememberlist/medgulflist',
            24 =>'smememberlist/malathlist',
            27 => 'smememberlist/alrajhilist',
            43 => 'smememberlist/enayalist',
            48 => 'smememberlist/walaalist',
        ];

        $template = $templates[$insurerId] ?? null;

        Excel::create($filename, function ($excel) use ($memberlist, $insurerId, $template) {

            $excel->sheet('List', function ($sheet) use ($memberlist, $insurerId, $template) {

                $sheet->loadView($template, array("memberDetails" => $memberlist));

                $sheet->getStyle('A1:S1')->applyFromArray(array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => '03A9F3')
                    )
                ));
            });
            $excel->getActiveSheet()->setShowGridlines(true);
        })->store('xlsx', storage_path('app/memberlist'));

        Log::info('Generated memberlist of '.$this->insurername);
        return $filename . ".xlsx";
    }

    /**
     * 
     * @param type $memberdetail
     * @return type
     */
    private function generateRelationship($memberdetail) {

        $insurerMethods = [
            1 => 'generateBuparelation',
            2 => 'generateTawuniyarelation',
            3 => 'generateMedgulfrelation',
            24 => 'generateMalathrelation',
            27 => 'generateARTrelation',
            43 => 'generateEnayarelation',
            48 => 'generateWalaarelation',
        ];

        if (isset($insurerMethods[$this->insurer])) {
            $method = $insurerMethods[$this->insurer];
            $relation = $this->$method($memberdetail);
        } else {
            $relation = null;
        }


        return $relation;
    }

    /**
     * 
     * @param type $memberdetail
     * @return string
     */
    private function generateBuparelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $gender = strtolower(trim($memberdetail->gender));
        $status = strtolower(trim($memberdetail->marital_status));

        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {
            case ($relationInput === 'employee' && $gender === 'female' && $status === 'married'):
                return 'Female Employee with Maternity';

            case (in_array($relationInput, ['spouse', 'wife']) && $gender === 'female' && $status === 'married'):
                return 'Wife with Maternity';

            case ($isChild && $gender === 'female'):
                return 'Daughter';

            case ($isChild && $gender === 'male'):
                return 'Son';

            case ($relationInput === 'spouse' && $gender === 'female'):
                return 'Wife';

            case ($relationInput === 'parent' && $gender === 'male'):
                return 'Father';

            case ($relationInput === 'parent' && $gender === 'female'):
                return 'Mother';

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['title'];

            default:
                return 'others';
        }
    }

    /**
     * 
     * @param type $input
     * @return null
     */
    private function findCountryMatch($input) {
        $input = strtolower(trim($input));

        // Step 1: Exact match (case-insensitive)
        foreach ($this->nationalityKeys as $country) {
            if (strtolower($country) === $input) {
                return $country;
            }
        }

        // Step 2: Starts with match
        foreach ($this->nationalityKeys as $country) {
            if (stripos(strtolower($country), $input) === 0) {
                return $country;
            }
        }

        // Step 3: Contains match
        foreach ($this->nationalityKeys as $country) {
            if (stripos(strtolower($country), $input) !== false) {
                return $country;
            }
        }

        // Step 4: Fuzzy match
        foreach ($this->nationalityKeys as $country) {
            similar_text($input, strtolower($country), $percent);
            if ($percent > 70) {
                return $country;
            }
        }

        return null; // No match found
    }

    /**
     * 
     * @param type $input
     * @return null
     */
    private function findGenderMatch($input) {


        $input = strtolower(trim($input));

        // Step 1: Exact match (case-insensitive)
        foreach ($this->genderKeys as $gender) {
            if (strtolower($gender) === $input) {
                return $gender;
            }
        }

        // Step 2: Partial match (starts with)
        foreach ($this->genderKeys as $gender) {
            if (stripos($gender, $input) === 0) { // starts with input
                return $gender;
            }
        }

        // Step 3: Partial match (anywhere)
        foreach ($this->genderKeys as $gender) {
            if (stripos($gender, $input) !== false) {
                return $gender;
            }
        }

        return null; // No match found
    }

    /**
     * 
     * @param type $input
     * @return null
     */
    private function findMarriedMatch($input) {
        $input = strtolower(trim($input));

        // Step 1: Exact match (case-insensitive)
        foreach ($this->maritalstatusKeys as $mstatus) {
            if (strtolower($mstatus) === $input) {
                return $mstatus;
            }
        }

        // Step 2: Partial match (starts with)
        foreach ($this->maritalstatusKeys as $mstatus) {
            if (stripos($mstatus, $input) === 0) { // starts with input
                return $mstatus;
            }
        }

        // Step 3: Partial match (anywhere)
        foreach ($this->maritalstatusKeys as $mstatus) {
            if (stripos($mstatus, $input) !== false) {
                return $mstatus;
            }
        }

        return null; // No match found 
    }

    /**
     * 
     * @param type $memberdetail
     * @return int
     */
    private function generateTawuniyarelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $gender = strtolower(trim($memberdetail->gender));

        //Employee Spouse Children Parent Others
        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {
            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['code'];
            case (in_array($relationInput, ['spouse', 'wife']) && $gender === 'female' ):
                return 2;

            case ($isChild ):
                return 3;

            default:
                return 5;
        }
    }

    private function generateTawuniyaElmrelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $gender = strtolower(trim($memberdetail->gender));

        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);
        switch (true) {
            case ($relationInput === 'employee'):
                return 0;

            case ($isChild && $gender === 'male'):
                return 1;

            case ($isChild && $gender === 'female'):
                return 2;

            case (in_array($relationInput, ['spouse', 'wife']) ):
                return 3;

            case ($relationInput === 'brother' ):
                return 4;

            case ($relationInput === 'sister' ):
                return 5;

            case ($relationInput === 'parent' ):
                return 6;

            case ($relationInput === 'husband'):
                return 8;
            default:
                return 9;
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return int
     */
    private function generateEnayarelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $gender = strtolower(trim($memberdetail->gender));
        $status = strtolower(trim($memberdetail->marital_status));
        //Employee Spouse Children Parent Others
        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {

            case ($relationInput === 'employee' && $gender === 'male'):
                return 29;
            case ($relationInput === 'employee' && $gender === 'female' && $status === 'married'):
                return 30;

            case ($relationInput === 'employee' && $gender === 'female'):
                return 31;

            case ($isChild && $gender === 'female'):
                return 35;

            case ($isChild && $gender === 'male'):
                return 34;

            case ($relationInput === 'parent' && $gender === 'male'):
                return 37;

            case ($relationInput === 'parent' && $gender === 'female'):
                return 39;

            case ($relationInput === 'sister' && $gender === 'female' && $status === 'married'):
                return 54;

            case ($relationInput === 'sister' && $gender === 'female'):
                return 53;
            case (in_array($relationInput, ['spouse', 'wife']) && $gender === 'female' ):
                return 33;

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['code'];

            default:
                return 0;
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return string
     */
    private function generateMedgulfrelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        //Employee Spouse Children Parent Others
        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {


            case ($isChild):
                return 'C';

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['title'];

            default:
                return 'E';
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return string|null
     */
    private function generateARTrelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $isChild = in_array($relationInput, ['child', 'children']);
        switch (true) {


            case (in_array($relationInput, ['spouse', 'wife']) ):
                return 'SPOUSE / زوجة أو زوج';

            case ($isChild):
                return 'CHILD أبن أو أبنه';

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['code'];

            default:
                return null;
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return string
     */
    private function generateExclMat($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        $isRelation = in_array($relationInput, ['employee', 'spouse', 'wife']);
        $gender = strtolower(trim($memberdetail->gender));
        $status = strtolower(trim($memberdetail->marital_status));
        switch (true) {


            case ($isRelation && $gender === 'female' && $status === 'married'):
                return '0';

            default:
                return '1';
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return string|null
     */
    private function generateWalaarelation($memberdetail) {

        $relationInput = strtolower(trim($memberdetail->relation));
        $gender = strtolower(trim($memberdetail->gender));
        $status = strtolower(trim($memberdetail->marital_status));
        $iqamaFirstChar = substr((string) $memberdetail->iqama_number, 0, 1);

        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {
            // Employee Cases
            case ($relationInput === 'employee' && $gender === 'male' && $status === 'single'):
                return 'Principal [MS]';
            case ($relationInput === 'employee' && $gender === 'male'):
                return 'Principal [M]';

            case ($relationInput === 'employee' && $gender === 'female' && $status === 'single'):
                return 'Principal - [FS]';

            case ($relationInput === 'employee' && $gender === 'female' && $status === 'married'):
                return 'Principal - [FM]';

            // Children
            case ($isChild && $gender === 'female' && $iqamaFirstChar === '1'):
                return "Daughter of Citizen";
            case ($isChild && $gender === 'female'):
                return "Child - [F]";
            case ($isChild && $gender === 'male' && $iqamaFirstChar === '1'):
                return 'Son of Citizen';
            case ($isChild && $gender === 'male'):
                return 'Child [M]';

            // Parents
            case ($relationInput === 'parent' && $gender === 'male'):
                return 'Father';

            case ($relationInput === 'parent' && $gender === 'female' && $status === 'single'):
                return 'Mother [S]';
            case ($relationInput === 'parent' && $gender === 'female'):
                return 'Mother';

            // Spouse
            case (in_array($relationInput, ['spouse', 'wife']) && $gender === 'female'):
                return 'Spouse - [F]';
            case ($relationInput === 'husband' && $gender === 'male' && $iqamaFirstChar === '1'):
                return 'Principal - Husband of Saudi Citizen';
            case ($relationInput === 'husband'):
                return 'Spouse - [M]';

            // Other custom relations
            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['title'];

            default:
                return null;
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return int
     */
    private function generateMalathrelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        //Employee Spouse Children Parent Others
        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['code'];

            case ($isChild):
                return 3;

            case (in_array($relationInput, ['spouse', 'wife']) ):
                return 2;

            default:
                return 5;
        }
    }

    /**
     * 
     * @param type $memberdetail
     * @return string
     */
    private function findMalathRelation($memberdetail) {
        $relationInput = strtolower(trim($memberdetail->relation));
        //Employee Spouse Children Parent Others
        // Normalize relation for children
        $isChild = in_array($relationInput, ['child', 'children']);

        switch (true) {

            case (in_array($relationInput, $this->relationkeys)):
                return $this->relationarray[$relationInput]['title'];

            case ($isChild):
                return 'Children';

            case (in_array($relationInput, ['spouse', 'wife']) ):
                return 'Spouse';

            default:
                return 'Others';
        }
    }
}
