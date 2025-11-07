<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_activities')) {
            return;
        }

        Schema::create('plan_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('output_id')->constrained('plan_outputs')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('kpi_id')->nullable();
            $table->unsignedBigInteger('data_source_id')->nullable();
            $table->unsignedBigInteger('risk_id')->nullable();
            $table->string('code', 50);
            $table->string('title_en', 200);
            $table->string('title_ta', 200)->nullable();
            $table->string('title_si', 200)->nullable();
            $table->string('title_ta_ttf', 200)->nullable();
            $table->string('title_si_ttf', 200)->nullable();
            $table->string('expense_code', 50)->nullable();
            $table->string('income_code', 50)->nullable();
            $table->unsignedBigInteger('expense_source_id')->nullable();
            $table->unsignedBigInteger('income_source_id')->nullable();
            $table->string('responsibility', 200)->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('active')->index('idx_plan_activity_status');
            $table->unsignedSmallInteger('order_no')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['output_id', 'code'], 'uk_plan_activity_code_scope');
            $table->index('code', 'idx_plan_activity_code');
            $table->index('kpi_id', 'idx_plan_activity_kpi');
            $table->index('data_source_id', 'idx_plan_activity_data_source');
            $table->index('risk_id', 'idx_plan_activity_risk');
            $table->index('expense_source_id', 'idx_plan_activity_expense');
            $table->index('income_source_id', 'idx_plan_activity_income');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_activities');
    }
};
