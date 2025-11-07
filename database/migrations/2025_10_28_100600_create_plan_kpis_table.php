<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_kpis')) {
            return;
        }

        Schema::create('plan_kpis', function (Blueprint $table) {
            $table->id();
            $table->string('kpi_code', 50);
            $table->string('name_en', 200);
            $table->string('name_ta', 200)->nullable();
            $table->string('name_si', 200)->nullable();
            $table->string('name_ta_ttf', 200)->nullable();
            $table->string('name_si_ttf', 200)->nullable();
            $table->string('unit', 50);
            $table->enum('status', ['draft', 'active', 'archived'])->default('active');
            $table->unsignedSmallInteger('order_no')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('kpi_code', 'uk_plan_kpi_code');
            $table->index('kpi_code', 'idx_plan_kpi_code');
            $table->index('status', 'idx_plan_kpi_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_kpis');
    }
};
