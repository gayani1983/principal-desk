<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceStaffResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceStaffResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFinanceStaff extends EditRecord
{
    protected static string $resource = FinanceStaffResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
