<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceTransactionResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceTransactionResource;
use App\Models\Finance\FinanceAccount;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFinanceTransaction extends CreateRecord
{
    protected static string $resource = FinanceTransactionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        if (isset($data['finance_account_id'])) {
            $data['type'] = FinanceAccount::query()->find($data['finance_account_id'])?->type ?? $data['type'];
        }

        return $data;
    }
}
