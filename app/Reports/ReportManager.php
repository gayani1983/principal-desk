<?php

namespace App\Reports;

use App\Models\Report\ReportDefinition;
use App\Reports\DataSources\ReportDataSourceResolver;
use App\Reports\Renderers\ReportRendererResolver;
use App\Reports\Renderers\ReportRenderResult;

class ReportManager
{
    public function __construct(
        private ReportRendererResolver $rendererResolver,
    ) {}

    /**
     * @param  array<string, mixed>  $params
     * @param  array<string, mixed>  $context
     */
    public function generate(ReportDefinition $definition, array $params = [], array $context = []): ReportRenderResult
    {
        $definition->loadMissing(['template.sections', 'columns', 'filters', 'sorts']);

        $dataSource = ReportDataSourceResolver::make($definition->data_source_class);

        $resolvedParams = array_merge($definition->default_params ?? [], $params);

        $rows = $dataSource->fetch($resolvedParams);

        $renderer = $this->rendererResolver->resolve($definition->render_engine);

        return $renderer->render($definition, $rows, [
            'columns' => $definition->columns,
            'filters' => $definition->filters,
            'sorts' => $definition->sorts,
            'request_params' => $resolvedParams,
        ] + $context);
    }
}
