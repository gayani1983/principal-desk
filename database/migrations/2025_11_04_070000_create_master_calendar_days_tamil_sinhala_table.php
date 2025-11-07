<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_calendar_days_tamil_sinhala')) {
            return;
        }

        Schema::create('master_calendar_days_tamil_sinhala', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_academic_year_id')
                ->constrained(table: 'master_academic_years', indexName: 'calendar_ta_year_fk')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->date('date');
            $table->unsignedTinyInteger('day_of_week')->comment('1=Monday, 7=Sunday');
            $table->boolean('is_school_day')->default(false);
            $table->enum('day_type', ['school_day', 'weekend', 'public_holiday', 'term_vacation']);
            $table->unsignedTinyInteger('term_number')->nullable();
            $table->unsignedTinyInteger('phase_number')->nullable();
            $table->unsignedTinyInteger('week_of_year');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['master_academic_year_id', 'date'], 'uk_year_date');
            $table->index('date', 'idx_date');
            $table->index('day_type', 'idx_day_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_calendar_days_tamil_sinhala');
    }
};
