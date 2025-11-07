<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('curriculum_activity_plans')) {
            return;
        }

        Schema::create('curriculum_activity_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teacher_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('class_allocation_id')->constrained('admin_class_allocations')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('master_subjects')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->enum('term', ['term_1', 'term_2', 'term_3']);
            $table->text('competency');
            $table->string('competency_level', 191)->nullable();
            $table->text('learning_outcome');
            $table->decimal('marks', 5, 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index(['teacher_id', 'class_allocation_id', 'subject_id'], 'idx_curriculum_activity_plans_teacher_class_subject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_activity_plans');
    }
};
