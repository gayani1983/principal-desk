<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScienceLabStockTransactions extends ListRecords
{
    protected static string $resource = ScienceLabStockTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
