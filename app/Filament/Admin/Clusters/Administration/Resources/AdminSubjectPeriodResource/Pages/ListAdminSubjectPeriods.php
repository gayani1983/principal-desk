<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSubjectPeriods extends ListRecords
{
    protected static string $resource = AdminSubjectPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
