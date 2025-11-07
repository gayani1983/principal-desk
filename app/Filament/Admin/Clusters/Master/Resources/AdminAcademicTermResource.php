<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Plan\Resources\AdminAcademicTermResource as PlanAdminAcademicTermResource;

// Legacy shim to keep historical routes working while new Plan cluster handles navigation.
class AdminAcademicTermResource extends PlanAdminAcademicTermResource
{
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [];
    }
}
