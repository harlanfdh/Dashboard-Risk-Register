<?php

namespace App\Filament\Widgets;

use App\Models\Risk;
use Filament\Widgets\ChartWidget;

class RiskLevelChart extends ChartWidget
{
    protected ?string $heading = 'Risk Levels';

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    protected function getData(): array
    {
        $low = Risk::where('level', 'Low')->count();
        $medium = Risk::where('level', 'Medium')->count();
        $high = Risk::where('level', 'High')->count();
        $critical = Risk::where('level', 'Critical')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Count',
                    'data' => [$low, $medium, $high, $critical],
                    'backgroundColor' => ['#00ff1e', '#ffff06', '#f70000', '#5b00f8'],
                ],
            ],
            'labels' => ['Low', 'Medium', 'High', 'Critical'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}