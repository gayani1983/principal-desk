<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminSubjectPeriod extends EditRecord
{
    protected static string $resource = AdminSubjectPeriodResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
