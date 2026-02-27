<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;
use App\Models\Risk;
use Filament\Notifications\Notification;

class ImportRisks extends Page
{
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $navigationLabel = 'Import Risks';

    public function getView(): string
    {
        return 'filament.pages.import-risks';
    }

    public ?array $data = [];

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Forms\Components\FileUpload::make('csv')
                    ->label('CSV File')
                    ->acceptedFileTypes(['text/csv', 'text/plain', '.csv'])
                    ->disk('local')
                    ->directory('imports')
                    ->required(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('process')
                ->label('Process Import')
                ->action(function () {
                    $path = $this->data['csv'] ?? null;

                    if (! $path) {
                       Notification::make()
                         ->title('CSV belum di upload')
                         ->danger()
                         ->send();
                        return;
                    }

                    $fullPath = Storage::disk('local')->path($path);
                    $handle = fopen($fullPath, 'r');

                    if (! $handle) {
                        Notification::make()
                         ->title('Gagal membuka file CSV')
                        ->danger()
                         ->send();
                        return;
                    }

                    $header = fgetcsv($handle);
                    if (! $header) {
                        fclose($handle);
                       Notification::make()
                        ->title('CSV kosong')
                        ->danger()
                        ->send();
                        return;
                    }

                    $map = array_flip(array_map('trim', $header));
                    $count = 0;

                    while (($row = fgetcsv($handle)) !== false) {
                        $title = $row[$map['title'] ?? -1] ?? null;
                        if (! $title) {
                            continue;
                        }

                        Risk::create([
                            'title' => $title,
                            'category' => $row[$map['category'] ?? -1] ?? null,
                            'likelihood' => (int) ($row[$map['likelihood'] ?? -1] ?? 0),
                            'impact' => (int) ($row[$map['impact'] ?? -1] ?? 0),
                            'status' => $row[$map['status'] ?? -1] ?? 'Open',
                            'owner' => $row[$map['owner'] ?? -1] ?? null,
                            'department' => $row[$map['department'] ?? -1] ?? null,
                            'due_date' => $row[$map['due_date'] ?? -1] ?? null,
                        ]);

                        $count++;
                    }

                    fclose($handle);

                    Notification::make()
                     ->title('Import selesai')
                        ->body("Total masuk: {$count}")
                     ->success()
                        ->send();
                }),
        ];
    }
}
