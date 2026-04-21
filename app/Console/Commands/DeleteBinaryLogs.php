<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeleteBinaryLogs extends Command {

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:deletebinarybackup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'After mysqldump, delete all binary backup folder';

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
   public function handle()
    {
        $backupPath = storage_path('app/backups/');

        if (!is_dir($backupPath)) {
            $this->warn("Backup path does not exist: $backupPath");
            return;
        }

        $folders = scandir($backupPath);

        foreach ($folders as $folder) {
            if ($folder === '.' || $folder === '..') {
                continue;
            }

            $fullPath = $backupPath . DIRECTORY_SEPARATOR . $folder;

            if (is_dir($fullPath)) {
                $this->info("Deleting folder: $fullPath");
                $this->deleteFolderRecursively($fullPath);
            }
        }

        $this->info("All binary backup folders deleted.");
    }

    public function deleteFolderRecursively($folderPath)
    {
        if (!is_dir($folderPath)) {
            return false;
        }

        $items = scandir($folderPath);

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $fullPath = $folderPath . DIRECTORY_SEPARATOR . $item;

            if (is_dir($fullPath)) {
                $this->deleteFolderRecursively($fullPath); // Recursive delete
            } else {
                unlink($fullPath); // Delete file
            }
        }

        // Now delete the (now empty) folder
        return rmdir($folderPath);
    }
}

