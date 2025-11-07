<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_annual_implementation_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('plan_thrust_area_id')->constrained('plan_thrust_areas')->cascadeOnDelete();
            $table->foreignId('plan_component_id')->constrained('plan_components')->cascadeOnDelete();
            $table->foreignId('plan_impact_id')->constrained('plan_impacts')->cascadeOnDelete();
            $table->foreignId('plan_outcome_id')->nullable()->constrained('plan_outcomes')->nullOnDelete();
            $table->foreignId('plan_output_id')->nullable()->constrained('plan_outputs')->nullOnDelete();
            $table->foreignId('plan_activity_id')->unique()->constrained('plan_activities')->cascadeOnDelete();
            $table->string('objective_summary', 200)->nullable();
            $table->boolean('timeframe_t1')->default(false);
            $table->boolean('timeframe_t2')->default(false);
            $table->boolean('timeframe_t3')->default(false);
            $table->decimal('physical_target', 12, 2)->nullable();
            $table->foreignId('fund_source_id')->nullable()->constrained('plan_income_sources')->nullOnDelete();
            $table->string('expenditure_code', 50)->nullable();
            $table->decimal('amount_recurrent', 16, 2)->nullable();
            $table->decimal('amount_capital', 16, 2)->nullable();
            $table->decimal('amount_total', 16, 2)->nullable();
            $table->string('responsibility', 191)->nullable();
            $table->foreignId('kpi_id')->nullable()->constrained('plan_kpis')->nullOnDelete();
            $table->foreignId('review_data_source_id')->nullable()->constrained('plan_data_sources')->nullOnDelete();
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_annual_implementation_plans');
    }
};
