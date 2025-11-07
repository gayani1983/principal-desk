<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminSubjectPeriod extends CreateRecord
{
    protected static string $resource = AdminSubjectPeriodResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
