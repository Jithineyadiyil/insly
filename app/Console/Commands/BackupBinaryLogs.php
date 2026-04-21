<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BackupBinaryLogs extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:binarybackup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'create the binary backup of the database';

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
            $backupPath = storage_path('app/backups/mysql-binlogs-' . now()->format('Ymd_His'));

            mkdir($backupPath, 0755, true);

            // This copies binary log files from MySQL's data directory

            $sourcePath = 'D:\Xampp_server\mysql\data\mysql-bin.*';
            $destinationPath = str_replace('/', '\\', $backupPath); // Laravel's storage path in Windows format

            $cmd = "copy \"$sourcePath\" \"$destinationPath\"";

            exec($cmd, $output, $status);

            if ($status === 0) {
                $this->info("Binary logs backed up to: $backupPath");
                Log::info("Binary logs backed up to: $backupPath");
            } else {
                $this->error("Failed to backup binary logs.");
                Log::info('Failed to backup binary logs. ');
            }
        } catch (\Exception $e) {
            \Log::info($e->getMessage());
             Log::info("error!!!-".$e->getMessage());
        }
    }
}
