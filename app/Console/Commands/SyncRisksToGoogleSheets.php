<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GoogleSheetsRiskSync;

class SyncRisksToGoogleSheets extends Command
{
    protected $signature = 'risks:syncSheets';
    protected $description = 'Sync risks to Google Sheets';

    public function handle(GoogleSheetsRiskSync $sync): int
    {
        $sync->syncRisksToSheet();
        $this->info('Sync completed');
        return self::SUCCESS;
    }
}