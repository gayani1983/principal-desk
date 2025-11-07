<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_academic_terms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('circular_log_id')
                ->constrained('admin_ministry_circular_logs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedTinyInteger('term_number');
            $table->unsignedTinyInteger('phase_number');
            $table->date('start_date');
            $table->date('end_date');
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

            $table->unique(['circular_log_id', 'term_number', 'phase_number'], 'uk_circular_term_phase');
            $table->index('start_date', 'idx_start_date');
            $table->index('end_date', 'idx_end_date');
            $table->index('created_by', 'idx_term_created_by');
            $table->index('updated_by', 'idx_term_updated_by');
            $table->index('deleted_by', 'idx_term_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_academic_terms');
    }
};
