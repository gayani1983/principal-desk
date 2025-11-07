<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\AdminStatsOverview;
use App\Filament\Admin\Widgets\EnrollmentTrendChart;
use App\Filament\Admin\Widgets\SuperAdminWidget;
use App\Models\MasterSchool;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    public function getHeading(): string
    {
        $school = MasterSchool::query()->orderBy('id')->first();

        if ($school) {
            return $school->name_en ?? $school->school_code ?? 'Dashboard';
        }

        return 'Dashboard';
    }

    public function getSubheading(): ?string
    {
        return null;
    }

    public function getWidgets(): array
    {
        $widgets = [
            AdminStatsOverview::class,
            EnrollmentTrendChart::class,
        ];

        if (Auth::user()?->is_super_admin) {
            $widgets[] = SuperAdminWidget::class;
        }

        return $widgets;
    }
}
