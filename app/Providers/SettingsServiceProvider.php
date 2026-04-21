<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class SettingsServiceProvider extends ServiceProvider {

    /**
     * Register services.
     *
     * @return void
     */
    public function register() {
        $this->app->singleton('SettingsService', function ($app) {
            return new MyService();
        });
    }

    public function boot() {

        // ✅ Fetch settings from the database and cache them
        $settings = cache()->rememberForever('crm_statusdetails', function () {
            return DB::table('crm_status')->where('isactive', 1)->pluck('title', 'sort_order')->toArray();
        });

        $endorsementSettings = cache()->rememberForever('endorsement_crm_statusdetails', function () {
            return DB::table('endorsement_crm_status')->where('isactive', 1)->pluck('title', 'sort_order')->toArray();
        });

        $endorsementTypeArray = cache()->rememberForever('endorsement_crm_typearray', function () {
            $typeArray = [1 => 'Addition', 'CCHI', 'Deletion', 'Downgrade', 'Corrections', 'Certificate', 'Active List', 'Invoices Request', 'Upgrade', 'Others' ];
            $typeArray[11] = 'Others';
            $typeArray[12] = 'Medical approval';
            $typeArray[17] = 'Announcement';
            $typeArray[18] = 'Submission';
            $typeArray[19] = 'Ex - Gratia';
            $typeArray[20] = 'Monthly Invoice';
            $typeArray[21] = 'Statement of Account';
            $typeArray[22] = 'Medical approval enquiry';
            $typeArray[23] = 'Policy performance';
            $typeArray[24] = 'Najm approval';
            

            return $typeArray;
        });

    
        Config::set('crm_statusdetails', $settings);
        Config::set('endorsement_crm_statusdetails', $endorsementSettings);
        Config::set('endorsement_crm_typedetails', $endorsementTypeArray);
    }
}
