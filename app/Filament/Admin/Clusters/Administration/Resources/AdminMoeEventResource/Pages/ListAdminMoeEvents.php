<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminMoeEvents extends ListRecords
{
    protected static string $resource = AdminMoeEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
