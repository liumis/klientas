<?php

namespace App\Console\Commands;

use App\Http\Controllers\SharePointController;
use Illuminate\Console\Command;

class SharePointEnsureSheetCommand extends Command
{
    protected $signature = 'sharepoint:ensure-sheet';

    protected $description = 'Create the export worksheet in the SharePoint Excel file if it does not exist';

    public function handle(): int
    {
        $controller = new SharePointController;
        $sheet = $controller->currentSheetName();

        $this->info("Ensuring worksheet: {$sheet}");

        if ($controller->ensureExportSheet()) {
            $this->info('Worksheet is ready.');

            return self::SUCCESS;
        }

        $this->error('Could not create or prepare the worksheet.');
        $this->line('Run: php artisan sharepoint:diagnose');

        return self::FAILURE;
    }
}
