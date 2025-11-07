<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateAdminSchoolCalender extends CreateRecord
{
    protected static string $resource = AdminSchoolCalenderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
