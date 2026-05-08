<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Fee;
use App\Models\Attendance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Students', Student::count())
                ->description('All registered students')
                ->color('success'),

            Stat::make('Total Teachers', Teacher::count())
                ->description('All registered teachers')
                ->color('info'),

            Stat::make('Fees Pending', Fee::where('status', 'unpaid')->count())
                ->description('Unpaid fees')
                ->color('danger'),

            Stat::make('Present Today', Attendance::whereDate('date', today())
                ->where('status', 'present')->count())
                ->description('Students present today')
                ->color('warning'),
        ];
    }
}
