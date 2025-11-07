<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceFundSourceResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceFundSourceResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFinanceFundSource extends EditRecord
{
    protected static string $resource = FinanceFundSourceResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
