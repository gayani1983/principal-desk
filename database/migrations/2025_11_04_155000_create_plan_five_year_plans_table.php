<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_five_year_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('plan_thrust_area_id')->constrained('plan_thrust_areas')->cascadeOnDelete();
            $table->foreignId('plan_component_id')->constrained('plan_components')->cascadeOnDelete();
            $table->foreignId('plan_impact_id')->constrained('plan_impacts')->cascadeOnDelete();
            $table->foreignId('plan_outcome_id')->constrained('plan_outcomes')->cascadeOnDelete();
            $table->foreignId('plan_output_id')->constrained('plan_outputs')->cascadeOnDelete();
            $table->foreignId('plan_activity_id')->unique()->constrained('plan_activities')->cascadeOnDelete();
            $table->foreignId('impact_kpi_id')->nullable()->constrained('plan_kpis')->nullOnDelete();
            $table->foreignId('impact_data_source_id')->nullable()->constrained('plan_data_sources')->nullOnDelete();
            $table->foreignId('impact_risk_id')->nullable()->constrained('plan_risks')->nullOnDelete();
            $table->foreignId('outcome_kpi_id')->nullable()->constrained('plan_kpis')->nullOnDelete();
            $table->foreignId('outcome_data_source_id')->nullable()->constrained('plan_data_sources')->nullOnDelete();
            $table->foreignId('outcome_risk_id')->nullable()->constrained('plan_risks')->nullOnDelete();
            $table->foreignId('output_kpi_id')->nullable()->constrained('plan_kpis')->nullOnDelete();
            $table->foreignId('output_data_source_id')->nullable()->constrained('plan_data_sources')->nullOnDelete();
            $table->foreignId('output_risk_id')->nullable()->constrained('plan_risks')->nullOnDelete();
            $table->foreignId('activity_kpi_id')->nullable()->constrained('plan_kpis')->nullOnDelete();
            $table->string('activity_responsibility', 191)->nullable();
            $table->decimal('physical_target_year_1', 12, 2)->nullable();
            $table->decimal('physical_target_year_2', 12, 2)->nullable();
            $table->decimal('physical_target_year_3', 12, 2)->nullable();
            $table->decimal('physical_target_year_4', 12, 2)->nullable();
            $table->decimal('physical_target_year_5', 12, 2)->nullable();
            $table->decimal('financial_target_year_1', 16, 2)->nullable();
            $table->decimal('financial_target_year_2', 16, 2)->nullable();
            $table->decimal('financial_target_year_3', 16, 2)->nullable();
            $table->decimal('financial_target_year_4', 16, 2)->nullable();
            $table->decimal('financial_target_year_5', 16, 2)->nullable();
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
        Schema::dropIfExists('plan_five_year_plans');
    }
};
