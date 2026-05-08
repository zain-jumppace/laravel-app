<?php

namespace App\Filament\Widgets;

use App\Models\Fee;
use Filament\Widgets\ChartWidget;

class FeeReport extends ChartWidget
{
    protected  ?string $heading = 'Fee Collection Status';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'data' => [
                        Fee::where('status', 'paid')->count(),
                        Fee::where('status', 'unpaid')->count(),
                        Fee::where('status', 'partial')->count(),
                    ],
                    'backgroundColor' => ['#22c55e', '#ef4444', '#f59e0b'],
                ],
            ],
            'labels' => ['Paid', 'Unpaid', 'Partial'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
