<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Plan\Resources\AdminMinistryCircularLogResource as PlanAdminMinistryCircularLogResource;

// Legacy shim to keep historical routes working while new Plan cluster handles navigation.
class AdminMinistryCircularLogResource extends PlanAdminMinistryCircularLogResource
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
