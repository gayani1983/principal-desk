<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_sba_assignments')) {
            return;
        }

        Schema::create('evaluation_sba_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_year_id')
                ->constrained('master_academic_years')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('class_allocation_id')
                ->constrained('admin_class_allocations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('subject_id')
                ->constrained('master_subjects')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->decimal('max_marks', 5, 2);
            $table->date('due_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index(['academic_year_id', 'class_allocation_id', 'subject_id'], 'idx_eval_sba_year_class_subject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_sba_assignments');
    }
};
