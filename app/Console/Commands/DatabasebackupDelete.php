<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabasebackupDelete extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backupdelete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Database backup delete if the created date is over 30days';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {


        $backupdetails = DB::table('db_backup_details')->where('status', 1)->whereRaw('DATEDIFF(now(),created_date) > 30')->get();
        \Log::info("Database backup delete cron run start");
        foreach ($backupdetails as $details) {
            try {
                $filename = $details->file_name;
                $filepath = storage_path() . "/app/backup/" . $filename;
                if (file_exists($filepath)) {
                    unlink($filepath);
                    DB::table('db_backup_details')->where('id', $details->id)->update(array('status' => 0));
                } else {

                    echo $filepath . " is not exist";
                }
            } catch (\Exception $e) {
                \Log::info($e->getMessage());
            }
        }

        \Log::info("Database backup delete cron run end");
    }
}
