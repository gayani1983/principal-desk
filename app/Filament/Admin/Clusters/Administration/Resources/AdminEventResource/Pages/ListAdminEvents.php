<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminEvents extends ListRecords
{
    protected static string $resource = AdminEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
