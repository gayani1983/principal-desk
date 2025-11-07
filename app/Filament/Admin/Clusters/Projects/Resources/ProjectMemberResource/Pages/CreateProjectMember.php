<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource\Pages;

use App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateProjectMember extends CreateRecord
{
    protected static string $resource = ProjectMemberResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
