<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup';
    protected $description = 'Backup database to SQL file';

    public function handle()
    {
        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $path = storage_path('backups/' . $filename);
        
        // Create backups directory if not exists
        if (!file_exists(storage_path('backups'))) {
            mkdir(storage_path('backups'), 0777, true);
        }

        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host = env('DB_HOST');

        $command = sprintf(
            'C:\xampp\mysql\bin\mysqldump.exe -h %s -u %s %s %s > %s',
            $host,
            $username,
            $password ? '-p' . $password : '',
            $database,
            $path
        );

        exec($command, $output, $return);

        if ($return === 0) {
            $this->info("Database backup created: {$filename}");
        } else {
            $this->error("Backup failed!");
        }
    }
}
