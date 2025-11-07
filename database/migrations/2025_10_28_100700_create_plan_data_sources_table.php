<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_data_sources')) {
            return;
        }

        Schema::create('plan_data_sources', function (Blueprint $table) {
            $table->id();
            $table->string('data_source_code', 50);
            $table->string('name_en', 200);
            $table->string('name_ta', 200)->nullable();
            $table->string('name_si', 200)->nullable();
            $table->string('name_ta_ttf', 200)->nullable();
            $table->string('name_si_ttf', 200)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ta')->nullable();
            $table->text('description_si')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('active');
            $table->unsignedSmallInteger('order_no')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('data_source_code', 'uk_plan_data_source_code');
            $table->index('data_source_code', 'idx_plan_data_source_code');
            $table->index('status', 'idx_plan_data_source_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_data_sources');
    }
};
