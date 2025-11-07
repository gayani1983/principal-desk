<?php

namespace App\Reports\DataSources;

use App\Reports\DataSources\Contracts\ReportDataSourceContract;
use InvalidArgumentException;

class ReportDataSourceResolver
{
    public static function make(string $class): ReportDataSourceContract
    {
        if (! class_exists($class)) {
            throw new InvalidArgumentException("Report data source [{$class}] does not exist.");
        }

        $instance = app($class);

        if (! $instance instanceof ReportDataSourceContract) {
            throw new InvalidArgumentException("Report data source [{$class}] must implement ".ReportDataSourceContract::class.'.');
        }

        return $instance;
    }
}
