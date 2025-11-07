<?php

namespace App\Filament\Admin\Widgets;

use App\Models\MasterStaff;
use App\Models\MasterStudent;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SuperAdminWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) Auth::user()?->is_super_admin;
    }

    protected function getStats(): array
    {
        $userCount = User::query()->count();
        $staffInactive = MasterStaff::query()->where('status', '!=', 'active')->count();
        $studentsToday = MasterStudent::query()
            ->whereDate('created_at', today())
            ->count();

        return [
            Stat::make('Users', (string) $userCount)
                ->description('Total accounts in the system')
                ->descriptionIcon('heroicon-o-user-plus')
                ->color('primary'),
            Stat::make('Staff Requiring Attention', (string) $staffInactive)
                ->description('Non-active staff members')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('warning'),
            Stat::make('New Students Today', (string) $studentsToday)
                ->description('Admissions created today')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success'),
        ];
    }
}
