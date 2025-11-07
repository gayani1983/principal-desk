<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScienceLabStocks extends ListRecords
{
    protected static string $resource = ScienceLabStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
