<?php

namespace Database\Seeders\Plan;

use App\Models\Plan\PlanDataSource;
use App\Models\Plan\PlanExpenseSource;
use App\Models\Plan\PlanIncomeSource;
use App\Models\Plan\PlanKpi;
use App\Models\Plan\PlanRisk;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlanCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        if (! $adminId) {
            return;
        }

        PlanKpi::factory()
            ->count(8)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->create();

        PlanDataSource::factory()
            ->count(6)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->create();

        PlanRisk::factory()
            ->count(6)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->create();

        PlanIncomeSource::factory()
            ->count(5)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->create();

        PlanExpenseSource::factory()
            ->count(5)
            ->state(fn () => [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ])
            ->create();
    }
}
