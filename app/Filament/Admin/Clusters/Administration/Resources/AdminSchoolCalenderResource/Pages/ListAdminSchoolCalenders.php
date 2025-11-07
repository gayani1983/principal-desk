<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSchoolCalenders extends ListRecords
{
    protected static string $resource = AdminSchoolCalenderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
