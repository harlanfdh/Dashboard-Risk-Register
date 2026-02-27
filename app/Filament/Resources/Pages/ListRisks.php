<?php

namespace App\Filament\Resources\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;    
use Filament\Notifications\Notification;
use App\Services\GoogleSheetsRiskSync;

class ListRisks extends Page
{
    // HAPUS type hint biar kompatibel dengan Filament
    protected static $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static $navigationLabel = 'Risks';
    protected static $navigationGroup = 'Risk Management'; // atau hapus baris ini kalau tidak perlu
    protected static $navigationSort = 1;

    protected static string $view = 'filament.resources.pages.list-risks';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncGoogleSheets')
                ->label('Sync to Google Sheets')
                ->icon('heroicon-o-arrow-up-tray')
                ->requiresConfirmation()
                ->action(function (GoogleSheetsRiskSync $sync) {
                    $result = $sync->sync();

                    if (!($result['ok'] ?? false)) {
                        Notification::make()
                            ->title('Gagal sync ke Google Sheets')
                            ->danger()
                            ->body($result['message'] ?? 'Unknown error')
                            ->send();
                        return;
                    }

                    Notification::make()
                        ->title('Berhasil sync ke Google Sheets')
                        ->success()
                        ->body('Rows: ' . ($result['inserted'] ?? 0))
                        ->send();
                }),
        ];
    }
}