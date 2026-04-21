<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable {

    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'roles' => 'array',
    ];

    /*     * *
     * @param string $role
     * @return $this
     */

    public function addRole(string $role) {
        $roles = $this->getRoles();
        $roles[] = $role;

        $roles = array_unique($roles);
        $this->setRoles($roles);

        return $this;
    }

    /**
     * @param array $roles
     * @return $this
     */
    public function setRoles(array $roles) {
        $this->setAttribute('roles', $roles);
        return $this;
    }

    /*     * *
     * @param $role
     * @return mixed
     */

    public function hasRole($role) {
        return in_array($role, $this->getRoles());
    }

    /*     * *
     * @param $roles
     * @return mixed
     */

    public function hasRoles($roles) {
        $currentRoles = $this->getRoles();
        foreach ($roles as $role) {
            if (!in_array($role, $currentRoles)) {
                return false;
            }
        }
        return true;
    }

    /**
     * @return array
     */
    public function getRoles() {
        $roles = $this->getAttribute('roles');

        if (is_null($roles)) {
            $roles = [];
        }

        return $roles;
    }

    public function getOfficeFlag() {
        $officeflags = $this->getAttribute('office_flag');

        if (is_null($officeflags)) {
            $officeflags = array(1);
        } else {
            $officeflags = explode(',', $officeflags);
        }

        return $officeflags;
    }

    public function generateRandomPassword($length = 8) {
        // Define a set of characters to use in the password
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $charactersLength = strlen($characters);
        $randomPassword = '';

        // Loop to generate the random password
        for ($i = 0; $i < $length; $i++) {
            $randomPassword .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomPassword;
    }

    public function getDepartmentwiseEmployee($department) {
        $userDetails = DB::table('users')
                ->select('name', 'department', 'id')
                ->where('status', '=', '1')
                ->where('user_type', 'user')
                ->where('department', 'like', '%' . $department . '%')
                ->where(function ($query) {
                    $query->where('roles', 'like', '%ROLE_ENDORSEMENT_OFFICERS%')
                    ->orWhere('roles', 'like', '%ROLE_FINANCE%');
                })
                ->whereNotIn('id', [6, 8])
                ->orderBy('name', 'asc')
                ->get();

        return $userDetails;
    }

    public function getGroupedEmployee($employeedetails) {

        $groupedEmployee = $employeedetails->groupBy('department')->map(function ($group) {
            return $group->mapWithKeys(function ($item) {
                return [$item->id => $item->name];
            });
        });

        return $groupedEmployee;
    }

    public function getDepartmentwiseprocessor($department) {
        $userDetails = DB::table('users')
                ->where('status', '=', '1')
                ->where('user_type', 'user')
                ->where('department', 'like', '%' . $department . '%')
                ->where(function ($query) {
                    $query->where('roles', 'like', '%ROLE_ENDORSEMENT_OFFICERS%')
                    ->orWhere('roles', 'like', '%ROLE_FINANCE%')
                    ->orWhere('roles', 'like', '%ROLE_ENDORSEMENT_SUPERVISOR%');
                })
                ->whereNotIn('id', [6, 8])
                ->orderBy('name', 'asc')
                ->pluck('name', 'id');

        return $userDetails;
    }

    /**
     * Function to fetch all account handler
     * @return type
     */
    public function getAccountHandler() {
        $userDetails = DB::table('users')
                ->where('status', '=', '1')
                ->where('user_type', 'user')
                ->where(function ($query) {
                    $query->where('roles', 'like', '%ROLE_ACCOUNT_HANDLER%');
                })
                ->whereNotIn('id', [6, 8])
                ->orderBy('name', 'asc')
                ->pluck('name', 'id');

        return $userDetails;
    }

    public function mappedpolicyadmin() {
        return $this->hasMany(Accounthandlermapping::class, 'policy_admin', 'id');
    }

    public function mappedaccounthandler() {
        return $this->hasMany(Accounthandlermapping::class, 'account_handler', 'id');
    }

    public function customers() {
        return $this->hasMany(customer::class, 'customer_management_user', 'id');
    }

    public function policiesThroughCustomers() {
        // users.id → customers.customer_management_user → policies.customer_id
        return $this->hasManyThrough(
                        policy::class,
                        customer::class,
                        'customer_management_user', // FK on customers → users.id
                        'customer_id', // FK on policies   → customers.id
                        'id', // local key on users
                        'id'                        // local key on customers
        );
    }

    public function activeCustomersForCount() {
        return $this->hasMany(\App\Customer::class, 'customer_management_user', 'id')
                        ->whereHas('policies', function ($q) {
                            $q->where('policy_status', 2);
                        });
    }
    
    }
