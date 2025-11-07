<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSchoolVisions extends ListRecords
{
    protected static string $resource = AdminSchoolVisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
