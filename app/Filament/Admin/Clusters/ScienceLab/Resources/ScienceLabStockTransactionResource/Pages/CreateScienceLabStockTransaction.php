<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateScienceLabStockTransaction extends CreateRecord
{
    protected static string $resource = ScienceLabStockTransactionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }
}
