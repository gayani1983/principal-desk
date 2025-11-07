<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_impacts')) {
            return;
        }

        Schema::create('plan_impacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('component_id')->constrained('plan_components')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('title_en', 200);
            $table->string('title_ta', 200)->nullable();
            $table->string('title_si', 200)->nullable();
            $table->string('title_ta_ttf', 200)->nullable();
            $table->string('title_si_ttf', 200)->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('active')->index('idx_plan_impact_status');
            $table->unsignedSmallInteger('order_no')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['component_id', 'code'], 'uk_plan_impact_code_scope');
            $table->index('code', 'idx_plan_impact_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_impacts');
    }
};
