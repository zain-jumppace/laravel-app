<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;

class AttendanceReport extends ChartWidget
{
    protected ?string $heading = 'Attendance This Week';

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date' => $date->format('D'),
                'present' => Attendance::whereDate('date', $date)->where('status', 'present')->count(),
                'absent' => Attendance::whereDate('date', $date)->where('status', 'absent')->count(),
            ];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Present',
                    'data' => $days->pluck('present')->toArray(),
                    'backgroundColor' => '#22c55e',
                ],
                [
                    'label' => 'Absent',
                    'data' => $days->pluck('absent')->toArray(),
                    'backgroundColor' => '#ef4444',
                ],
            ],
            'labels' => $days->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
