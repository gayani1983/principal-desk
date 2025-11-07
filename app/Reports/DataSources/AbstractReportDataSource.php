<?php

namespace App\Reports\DataSources;

use App\Reports\DataSources\Contracts\ReportDataSourceContract;

abstract class AbstractReportDataSource implements ReportDataSourceContract
{
    public static function fields(): array
    {
        return [];
    }

    public static function filters(): array
    {
        return [];
    }
}
