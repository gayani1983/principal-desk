<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $catalogsExist = Schema::hasTable('plan_kpis')
            && Schema::hasTable('plan_data_sources')
            && Schema::hasTable('plan_risks')
            && Schema::hasTable('plan_income_sources')
            && Schema::hasTable('plan_expense_sources');

        if (! $catalogsExist) {
            return;
        }

        Schema::table('plan_outcomes', function (Blueprint $table) {
            $table->foreign('kpi_id', 'fk_plan_outcomes_kpi')
                ->references('id')->on('plan_kpis')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('data_source_id', 'fk_plan_outcomes_data_source')
                ->references('id')->on('plan_data_sources')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('risk_id', 'fk_plan_outcomes_risk')
                ->references('id')->on('plan_risks')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::table('plan_outputs', function (Blueprint $table) {
            $table->foreign('kpi_id', 'fk_plan_outputs_kpi')
                ->references('id')->on('plan_kpis')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('data_source_id', 'fk_plan_outputs_data_source')
                ->references('id')->on('plan_data_sources')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('risk_id', 'fk_plan_outputs_risk')
                ->references('id')->on('plan_risks')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::table('plan_activities', function (Blueprint $table) {
            $table->foreign('kpi_id', 'fk_plan_activities_kpi')
                ->references('id')->on('plan_kpis')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('data_source_id', 'fk_plan_activities_data_source')
                ->references('id')->on('plan_data_sources')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('risk_id', 'fk_plan_activities_risk')
                ->references('id')->on('plan_risks')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('income_source_id', 'fk_plan_activities_income_source')
                ->references('id')->on('plan_income_sources')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->foreign('expense_source_id', 'fk_plan_activities_expense_source')
                ->references('id')->on('plan_expense_sources')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('plan_outcomes', function (Blueprint $table) {
            $table->dropForeign('fk_plan_outcomes_kpi');
            $table->dropForeign('fk_plan_outcomes_data_source');
            $table->dropForeign('fk_plan_outcomes_risk');
        });

        Schema::table('plan_outputs', function (Blueprint $table) {
            $table->dropForeign('fk_plan_outputs_kpi');
            $table->dropForeign('fk_plan_outputs_data_source');
            $table->dropForeign('fk_plan_outputs_risk');
        });

        Schema::table('plan_activities', function (Blueprint $table) {
            $table->dropForeign('fk_plan_activities_kpi');
            $table->dropForeign('fk_plan_activities_data_source');
            $table->dropForeign('fk_plan_activities_risk');
            $table->dropForeign('fk_plan_activities_income_source');
            $table->dropForeign('fk_plan_activities_expense_source');
        });
    }
};
