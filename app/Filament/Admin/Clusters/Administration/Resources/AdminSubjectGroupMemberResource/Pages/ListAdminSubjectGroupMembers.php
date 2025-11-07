<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupMemberResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSubjectGroupMembers extends ListRecords
{
    protected static string $resource = AdminSubjectGroupMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
