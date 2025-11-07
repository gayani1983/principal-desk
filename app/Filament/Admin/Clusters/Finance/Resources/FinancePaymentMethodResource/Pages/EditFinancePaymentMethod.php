<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFinancePaymentMethod extends EditRecord
{
    protected static string $resource = FinancePaymentMethodResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
