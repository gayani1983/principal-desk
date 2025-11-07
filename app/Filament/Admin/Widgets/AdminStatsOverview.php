<?php

namespace App\Filament\Admin\Widgets;

use App\Models\MasterStaff;
use App\Models\MasterStudent;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $staffTotal = MasterStaff::query()->count();
        $staffActive = MasterStaff::query()->where('status', 'active')->count();

        $studentTotal = MasterStudent::query()->count();
        $studentActive = MasterStudent::query()->where('status', 'active')->count();

        return [
            Stat::make('Staff', (string) $staffTotal)->description($staffActive.' active')->descriptionIcon('heroicon-o-user-group')->color('info'),
            Stat::make('Students', (string) $studentTotal)->description($studentActive.' active')->descriptionIcon('heroicon-o-academic-cap')->color('success'),
        ];
    }

    protected function getColumns(): int
    {
        return 2;
    }
}
