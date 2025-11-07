<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceAccountResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceAccountResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFinanceAccount extends EditRecord
{
    protected static string $resource = FinanceAccountResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
