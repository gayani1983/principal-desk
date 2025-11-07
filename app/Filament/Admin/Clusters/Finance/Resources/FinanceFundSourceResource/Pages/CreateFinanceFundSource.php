<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceFundSourceResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceFundSourceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFinanceFundSource extends CreateRecord
{
    protected static string $resource = FinanceFundSourceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
