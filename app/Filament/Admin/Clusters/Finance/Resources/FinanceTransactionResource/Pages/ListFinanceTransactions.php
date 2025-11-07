<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinanceTransactionResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinanceTransactionResource;
use Filament\Resources\Pages\ListRecords;

class ListFinanceTransactions extends ListRecords
{
    protected static string $resource = FinanceTransactionResource::class;
}
