<?php

namespace App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource\Pages;

use App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource;
use Filament\Resources\Pages\ListRecords;

class ListFinancePaymentMethods extends ListRecords
{
    protected static string $resource = FinancePaymentMethodResource::class;
}
