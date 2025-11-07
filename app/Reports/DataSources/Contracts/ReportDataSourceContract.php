<?php

namespace App\Reports\DataSources\Contracts;

interface ReportDataSourceContract
{
    /**
     * Describe the available fields that can be exposed in reports.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fields(): array;

    /**
     * Provide metadata for supported filters.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function filters(): array;

    /**
     * Fetch the data rows for a report.
     *
     * @param  array<string, mixed>  $params
     * @return iterable<int, array<string, mixed>>
     */
    public function fetch(array $params = []): iterable;
}
