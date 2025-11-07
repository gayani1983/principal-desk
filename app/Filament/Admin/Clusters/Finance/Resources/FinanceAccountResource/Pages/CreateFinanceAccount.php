<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceAccountResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceAccountResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFinanceAccount extends CreateRecord
{
    protected static string $resource = FinanceAccountResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
