<?php

namespace App\Reports\Renderers\Concerns;

use App\Models\Report\ReportDefinition;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait PreparesReportView
{
    /**
     * @param  iterable<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    protected function buildViewData(ReportDefinition $definition, iterable $rows, array $context = []): array
    {
        $requestParams = Arr::get($context, 'request_params', []);

        return [
            'definition' => $definition,
            'template' => $definition->template,
            'columns' => $this->mapColumns($definition->columns),
            'rows' => $this->normalizeRows($rows),
            'context' => [
                'filters' => $this->mapFilters($definition->filters, $requestParams),
                'sorts' => $this->mapSorts($definition->sorts),
                'request_params' => $requestParams,
            ] + Arr::except($context, ['request_params']),
            'title' => $definition->name_en ?? $definition->template?->name_en,
            'sections' => $definition->template?->sections?->where('is_active', true)->sortBy('order_no')->values()->all() ?? [],
        ];
    }

    /**
     * @param  iterable<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeRows(iterable $rows): array
    {
        $normalized = [];

        foreach ($rows as $row) {
            $normalized[] = is_array($row) ? $row : (array) $row;
        }

        return $normalized;
    }

    /**
     * @param  Collection<int, mixed>|iterable<int, mixed>  $columns
     * @return array<int, array<string, mixed>>
     */
    protected function mapColumns(iterable $columns): array
    {
        $collection = $columns instanceof Collection ? $columns : collect($columns);

        return $collection
            ->filter(fn ($column) => (bool) ($column->visible ?? true))
            ->map(function ($column) {
                $label = $column->label_en
                    ?? $column->label
                    ?? Str::headline(str_replace('_', ' ', $column->field_key ?? 'column'));

                return [
                    'field' => $column->field_key,
                    'label' => $label,
                    'align' => $column->align ?? 'left',
                    'format' => $column->format ?? 'text',
                    'width_mm' => $column->width_mm,
                    'options' => $column->options_json ?? [],
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, mixed>|iterable<int, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    protected function mapFilters(iterable $filters, array $requestParams = []): array
    {
        $collection = $filters instanceof Collection ? $filters : collect($filters);

        return $collection
            ->map(function ($filter) use ($requestParams) {
                $value = $requestParams[$filter->field_key] ?? null;

                if (is_array($value)) {
                    $value = implode(', ', array_filter($value, fn ($item) => $item !== null && $item !== ''));
                }

                return [
                    'field' => $filter->field_key,
                    'operator' => $filter->operator,
                    'value' => $value,
                    'logic_group' => $filter->logic_group,
                    'options' => $filter->value_json ?? [],
                    'label' => $filter->label_en
                        ?? Str::headline(str_replace('_', ' ', $filter->field_key ?? 'filter')),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, mixed>|iterable<int, mixed>  $sorts
     * @return array<int, array<string, mixed>>
     */
    protected function mapSorts(iterable $sorts): array
    {
        $collection = $sorts instanceof Collection ? $sorts : collect($sorts);

        return $collection
            ->map(function ($sort) {
                return [
                    'field' => $sort->field_key,
                    'direction' => $sort->direction ?? 'asc',
                    'label' => Str::headline(str_replace('_', ' ', $sort->field_key ?? 'Sort')),
                ];
            })
            ->values()
            ->all();
    }
}
