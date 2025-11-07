<?php

namespace Database\Seeders\Plan;

use App\Models\Plan\PlanActivity;
use App\Models\Plan\PlanComponent;
use App\Models\Plan\PlanDataSource;
use App\Models\Plan\PlanExpenseSource;
use App\Models\Plan\PlanImpact;
use App\Models\Plan\PlanIncomeSource;
use App\Models\Plan\PlanKpi;
use App\Models\Plan\PlanOutcome;
use App\Models\Plan\PlanOutput;
use App\Models\Plan\PlanRisk;
use App\Models\Plan\PlanThrustArea;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class PlanHierarchySeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        if (! $adminId) {
            return;
        }

        PlanThrustArea::factory()
            ->count(2)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->has(
                PlanComponent::factory()
                    ->count(2)
                    ->state(fn () => [
                        'created_by' => $adminId,
                        'updated_by' => $adminId,
                    ])
                    ->has(
                        PlanImpact::factory()
                            ->count(2)
                            ->state(fn () => [
                                'created_by' => $adminId,
                                'updated_by' => $adminId,
                            ])
                            ->has(
                                PlanOutcome::factory()
                                    ->count(2)
                                    ->state(fn () => [
                                        'created_by' => $adminId,
                                        'updated_by' => $adminId,
                                    ])
                                    ->has(
                                        PlanOutput::factory()
                                            ->count(2)
                                            ->state(fn () => [
                                                'created_by' => $adminId,
                                                'updated_by' => $adminId,
                                            ])
                                            ->has(
                                                PlanActivity::factory()
                                                    ->count(3)
                                                    ->state(fn () => [
                                                        'created_by' => $adminId,
                                                        'updated_by' => $adminId,
                                                    ]),
                                                'activities'
                                            ),
                                        'outputs'
                                    ),
                                'outcomes'
                            ),
                        'impacts'
                    ),
                'components'
            )
            ->create();

        $kpis = PlanKpi::query()->pluck('id');
        $dataSources = PlanDataSource::query()->pluck('id');
        $risks = PlanRisk::query()->pluck('id');
        $incomeSources = PlanIncomeSource::query()->pluck('id');
        $expenseSources = PlanExpenseSource::query()->pluck('id');

        PlanImpact::query()->each(function (PlanImpact $impact) use ($kpis, $dataSources, $risks) {
            $impact->kpis()->sync($this->pickRandomIds($kpis));
            $impact->dataSources()->sync($this->pickRandomIds($dataSources));
            $impact->risks()->sync($this->pickRandomIds($risks));
        });

        PlanOutcome::query()->each(function (PlanOutcome $outcome) use ($kpis, $dataSources, $risks) {
            $outcome->kpis()->sync($this->pickRandomIds($kpis));
            $outcome->dataSources()->sync($this->pickRandomIds($dataSources));
            $outcome->risks()->sync($this->pickRandomIds($risks));
        });

        PlanOutput::query()->each(function (PlanOutput $output) use ($kpis, $dataSources, $risks) {
            $output->kpis()->sync($this->pickRandomIds($kpis));
            $output->dataSources()->sync($this->pickRandomIds($dataSources));
            $output->risks()->sync($this->pickRandomIds($risks));
        });

        PlanActivity::query()->each(function (PlanActivity $activity) use ($kpis, $dataSources, $risks, $incomeSources, $expenseSources) {
            $activity->kpis()->sync($this->pickRandomIds($kpis));
            $activity->dataSources()->sync($this->pickRandomIds($dataSources));
            $activity->risks()->sync($this->pickRandomIds($risks));
            $activity->incomeSources()->sync($this->pickRandomIds($incomeSources));
            $activity->expenseSources()->sync($this->pickRandomIds($expenseSources));
        });
    }

    protected function pickRandomIds(Collection $ids, int $max = 3): array
    {
        $count = min($ids->count(), $max);

        if ($count === 0) {
            return [];
        }

        $take = random_int(1, $count);
        $selection = $ids->random($take);

        return collect($selection)->unique()->values()->all();
    }
}
