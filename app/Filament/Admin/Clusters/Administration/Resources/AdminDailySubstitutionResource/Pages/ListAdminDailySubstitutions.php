<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminDailySubstitutions extends ListRecords
{
    protected static string $resource = AdminDailySubstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
