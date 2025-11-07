<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceStaffResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceStaffResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFinanceStaff extends CreateRecord
{
    protected static string $resource = FinanceStaffResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
