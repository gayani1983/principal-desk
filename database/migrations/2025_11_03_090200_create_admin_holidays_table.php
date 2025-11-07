<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_holidays', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('circular_log_id')
                ->constrained('admin_ministry_circular_logs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->date('date');
            $table->enum('holiday_type', ['public', 'poya', 'bank', 'special_event']);
            $table->string('name_en', 191);
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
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

            $table->unique(['circular_log_id', 'date'], 'uk_circular_date');
            $table->index('created_by', 'idx_holiday_created_by');
            $table->index('updated_by', 'idx_holiday_updated_by');
            $table->index('deleted_by', 'idx_holiday_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_holidays');
    }
};
