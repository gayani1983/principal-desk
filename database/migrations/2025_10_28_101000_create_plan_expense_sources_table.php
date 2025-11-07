<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('plan_expense_sources')) {
            return;
        }

        Schema::create('plan_expense_sources', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50);
            $table->string('title_en', 200);
            $table->string('title_ta', 200)->nullable();
            $table->string('title_si', 200)->nullable();
            $table->string('title_ta_ttf', 200)->nullable();
            $table->string('title_si_ttf', 200)->nullable();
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

            $table->unique('code', 'uk_plan_expense_source_code');
            $table->index('code', 'idx_plan_expense_source_code');
            $table->index('status', 'idx_plan_expense_source_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_expense_sources');
    }
};
