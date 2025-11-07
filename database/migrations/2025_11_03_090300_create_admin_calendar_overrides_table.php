<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_calendar_overrides', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_academic_year_id')
                ->constrained('master_academic_years')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->enum('school_type', ['All', 'Muslim', 'Sinhala_Tamil']);
            $table->date('date');
            $table->boolean('is_school_day');
            $table->string('reason_en', 191)->nullable();
            $table->string('reason_ta', 191)->nullable();
            $table->string('reason_si', 191)->nullable();
            $table->string('reason_ta_ttf', 191)->nullable();
            $table->string('reason_si_ttf', 191)->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('deleted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['master_academic_year_id', 'school_type', 'date'], 'uk_year_type_date');
            $table->index('date', 'idx_date');
            $table->index('created_by', 'idx_override_created_by');
            $table->index('updated_by', 'idx_override_updated_by');
            $table->index('deleted_by', 'idx_override_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_calendar_overrides');
    }
};
