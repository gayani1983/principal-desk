<?php

namespace App\Reports\DataSources\Plan;

use App\Models\Plan\PlanImpact;
use App\Models\Plan\PlanOutcome;
use App\Reports\DataSources\AbstractReportDataSource;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class PlanHierarchySummaryDataSource extends AbstractReportDataSource
{
    public static function fields(): array
    {
        return [
            ['key' => 'impact_code', 'label' => 'Impact Code', 'type' => 'text'],
            ['key' => 'impact_title_en', 'label' => 'Impact Title (EN)', 'type' => 'text'],
            ['key' => 'outcome_code', 'label' => 'Outcome Code', 'type' => 'text'],
            ['key' => 'outcome_title_en', 'label' => 'Outcome Title (EN)', 'type' => 'text'],
            ['key' => 'outputs_count', 'label' => 'Outputs', 'type' => 'number'],
            ['key' => 'activities_count', 'label' => 'Activities', 'type' => 'number'],
            ['key' => 'kpi_total', 'label' => 'KPIs Linked', 'type' => 'number'],
            ['key' => 'risk_total', 'label' => 'Risks Linked', 'type' => 'number'],
        ];
    }

    public static function filters(): array
    {
        $impacts = PlanImpact::query()
            ->select(['id', 'code', 'title_en'])
            ->orderBy('order_no')
            ->orderBy('code')
            ->get();

        return [
            [
                'key' => 'status',
                'label' => 'Outcome Status',
                'type' => 'select',
                'options' => [
                    ['label' => 'Draft', 'value' => 'draft'],
                    ['label' => 'Active', 'value' => 'active'],
                    ['label' => 'Archived', 'value' => 'archived'],
                ],
            ],
            [
                'key' => 'impact_id',
                'label' => 'Impact',
                'type' => 'select',
                'multiple' => true,
                'options' => $impacts->map(fn (PlanImpact $impact) => [
                    'value' => $impact->id,
                    'label' => trim(($impact->code ? $impact->code.' - ' : '').$impact->title_en),
                ])->all(),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return iterable<int, array<string, mixed>>
     */
    public function fetch(array $params = []): iterable
    {
        $status = Arr::get($params, 'status');
        $impactIds = Arr::wrap(Arr::get($params, 'impact_id'));
        $impactIds = array_filter($impactIds, fn ($value) => filled($value));

        $query = PlanOutcome::query()
            ->with(['impact', 'outputs.activities'])
            ->withCount(['outputs', 'kpis', 'risks']);

        if ($status) {
            $query->where('status', $status);
        }

        if (! empty($impactIds)) {
            $query->whereIn('impact_id', $impactIds);
        }

        /** @var Collection<int, PlanOutcome> $outcomes */
        $outcomes = $query->get();

        $sorted = $outcomes->sortBy([
            fn (PlanOutcome $outcome) => $outcome->impact?->order_no ?? 0,
            fn (PlanOutcome $outcome) => $outcome->impact?->code ?? '',
            fn (PlanOutcome $outcome) => $outcome->order_no ?? 0,
            fn (PlanOutcome $outcome) => $outcome->code ?? '',
        ])->values();

        return $sorted->map(function (PlanOutcome $outcome) {
            $activitiesCount = $outcome->outputs->reduce(
                fn (int $carry, $output) => $carry + $output->activities->count(),
                0
            );

            return [
                'impact_code' => $outcome->impact?->code,
                'impact_title_en' => $outcome->impact?->title_en,
                'outcome_code' => $outcome->code,
                'outcome_title_en' => $outcome->title_en,
                'outputs_count' => (int) ($outcome->outputs_count ?? $outcome->outputs->count()),
                'activities_count' => $activitiesCount,
                'kpi_total' => (int) ($outcome->kpis_count ?? $outcome->kpis()->count()),
                'risk_total' => (int) ($outcome->risks_count ?? $outcome->risks()->count()),
            ];
        })->all();
    }
}
