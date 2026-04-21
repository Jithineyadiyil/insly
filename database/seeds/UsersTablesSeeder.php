<?php

use Illuminate\Database\Seeder;
use App\User;
class UsersTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // $role=['ROLE_MANAGEMENT_ADMIN'];
        //$role=['ROLE_SALES_MANAGER'];
        $role=['ROLE_SALES'];
       // $role=['ROLE_FINANCE_MANAGER'];
       //$role=['ROLE_FINANCE'];
        //$role=['ROLE_OPERATION_MANAGER'];        
       // $role=['ROLE_OPERATION'];
        //$role=['ROLE_TECHNICAL_MANAGER','ROLE_TECHNICAL_HEAD'];
        //$role=['ROLE_TECHNICAL'];
        //$role=['CUSTOMER_MANAGER'];
        User::create([
            'name'              =>'Abdullah Saad Alghamdi',
            'email'             =>'a.alghamdi@dbroker.com.sa',
            'password'          =>Hash::make('12345678'),
            'remember_token'    =>str_random(10),
            'roles'             => $role,
            'user_type'         =>'user',
            'department'        =>'sales'
            ]);

        

        // User::create([
        //     'name'              =>'Sara Altammami',
        //     'email'             =>'saltammami@ways-sa.com',
        //     'password'          =>Hash::make('12345678'),
        //     'remember_token'    =>str_random(10),
        //     'roles'             => $role,
        //     'user_type'         =>'customer',
        //     'customer_id'       =>1594
            
           
        //     ]);
    }
}
