<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFinancePaymentMethod extends CreateRecord
{
    protected static string $resource = FinancePaymentMethodResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
