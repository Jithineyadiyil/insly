<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseBackUp extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Weekly back up of database';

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

        try {
            $filename = "backup-" . Carbon::now()->format('Y-m-d') . ".sql";

            $backupPath = storage_path("app/backup/$filename");
            $backupPath = str_replace('/', '\\', $backupPath); // Fix slashes for Windows

            $dumpPath = env('MYSQL_DUMP_PATH'); // MUST BE mysqldump.exe

            $command = 'cmd /c "' .
                    $dumpPath . ' --single-transaction --quick --lock-tables=false --routines --triggers --events ' .
                    '--user=' . env('DB_USERNAME_A') . ' ' .
                    '--password=' . ' ' . // <-- FIX FOR EMPTY PASSWORD
                    '--host=' . env('DB_HOST_A') . ' ' .
                    env('DB_DATABASE_A') . ' > "' . $backupPath . '" "';
            $returnVar = NULL;
            $output = NULL;

            exec($command, $output, $returnVar);

            \Log::info('Database back up-' . date('Y-m-d H:i:s'));
            $datetime = date('Y-m-d H:i');
            $insert_data = array(
                'file_name' => $filename,
                'created_date' => $datetime
            );
            DB::table('db_backup_details')->whereRaw('date(created_date)=?', date('Y-m-d'))->delete();
            DB::table('db_backup_details')->insertGetId($insert_data);
            $this->info('Database back up-' . date('Y-m-d H:i:s'));
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
        }
    }

    public function importdb() {
        try {


            $returnVar = NULL;
            $output = NULL;

            $filename = "dibportal.sql";

            $mysql = env('MYSQL_CLIENT_PATH');   // <-- MUST POINT TO mysql.exe
            $filepath = storage_path("app/backup/$filename");

// Fix path slashes for Windows
            $mysql = str_replace('/', '\\', $mysql);
            $filepath = str_replace('/', '\\', $filepath);

            $command = 'cmd /c "' .
                    $mysql . ' --user=' . env('DB_USERNAME_A') .
                    ' --password=' . env('DB_PASSWORD_A') .
                    ' --host=' . env('DB_HOST_A') .
                    ' ' . env('DB_DATABASE_A') .
                    ' < "' . $filepath . '" "';

            exec($command, $output, $returnVar);

            \Log::info('Database import-' . date('Y-m-d H:i:s'));
            $this->info('Database import-' . date('Y-m-d H:i:s'));
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
        }
    }
}
