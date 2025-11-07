<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_outputs')) {
            return;
        }

        Schema::create('plan_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outcome_id')->constrained('plan_outcomes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('kpi_id')->nullable();
            $table->unsignedBigInteger('data_source_id')->nullable();
            $table->unsignedBigInteger('risk_id')->nullable();
            $table->string('code', 50);
            $table->string('title_en', 200);
            $table->string('title_ta', 200)->nullable();
            $table->string('title_si', 200)->nullable();
            $table->string('title_ta_ttf', 200)->nullable();
            $table->string('title_si_ttf', 200)->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('active')->index('idx_plan_output_status');
            $table->unsignedSmallInteger('order_no')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['outcome_id', 'code'], 'uk_plan_output_code_scope');
            $table->index('code', 'idx_plan_output_code');
            $table->index('kpi_id', 'idx_plan_output_kpi');
            $table->index('data_source_id', 'idx_plan_output_data_source');
            $table->index('risk_id', 'idx_plan_output_risk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_outputs');
    }
};
