<?php

namespace App\Reports\Renderers\Contracts;

use App\Models\Report\ReportDefinition;
use App\Reports\Renderers\ReportRenderResult;

interface ReportRendererContract
{
    /**
     * Render the given report definition with data rows.
     *
     * @param  iterable<int, array<string, mixed>>  $data
     * @param  array<string, mixed>  $context
     */
    public function render(ReportDefinition $definition, iterable $data, array $context = []): ReportRenderResult;

    /**
     * Determine whether this renderer supports the requested output format.
     */
    public function supports(string $format): bool;
}
