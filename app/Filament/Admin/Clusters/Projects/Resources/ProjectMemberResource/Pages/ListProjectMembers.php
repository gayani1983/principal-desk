<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectMembers extends ListRecords
{
    protected static string $resource = ProjectMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
