<?php

namespace App\Filament\Widgets;

use App\Models\Result;
use Filament\Widgets\ChartWidget;

class ExamResultsSummary extends ChartWidget
{
    protected ?string $heading = 'Exam Results by Grade';

    protected function getData(): array
    {
        $grades = Result::selectRaw('grade, count(*) as total')
            ->groupBy('grade')
            ->pluck('total', 'grade')
            ->toArray();

        return [
            'datasets' => [
                [
                    'data' => array_values($grades),
                    'backgroundColor' => ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#3b82f6'],
                ],
            ],
            'labels' => array_keys($grades),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
