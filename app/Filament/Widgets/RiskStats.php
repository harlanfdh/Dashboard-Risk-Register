<?php

namespace App\Filament\Widgets;

use App\Models\Risk;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RiskStats extends StatsOverviewWidget
{
    public function getColumnSpan(): int|string|array
    {
        return 'full';
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Risks', Risk::count())->color('primary'),
            Stat::make('Open Risks', Risk::where('status', 'Open')->count())->color('warning'),
            Stat::make('High Risks', Risk::where('level', 'High')->count())->color('danger'),
            Stat::make('Critical Risks', Risk::where('level', 'Critical')->count())->color('danger'),
        ];
    }
}