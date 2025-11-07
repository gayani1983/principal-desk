<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_ministry_circular_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_academic_year_id')
                ->constrained('master_academic_years')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('circular_number', 191);
            $table->enum('school_type', ['sinhala_tamil', 'muslim']);
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->foreignId('replaced_circular_log_id')
                ->nullable()
                ->constrained('admin_ministry_circular_logs')
                ->nullOnDelete()
                ->cascadeOnUpdate();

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

            $table->unique(['master_academic_year_id', 'school_type'], 'uk_year_school_type');
            $table->index('status', 'idx_status');
            $table->index('created_by', 'idx_circular_log_created_by');
            $table->index('updated_by', 'idx_circular_log_updated_by');
            $table->index('deleted_by', 'idx_circular_log_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_ministry_circular_logs');
    }
};
