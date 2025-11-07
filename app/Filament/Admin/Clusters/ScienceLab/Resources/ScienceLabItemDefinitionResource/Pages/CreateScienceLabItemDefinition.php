<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateScienceLabItemDefinition extends CreateRecord
{
    protected static string $resource = ScienceLabItemDefinitionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
