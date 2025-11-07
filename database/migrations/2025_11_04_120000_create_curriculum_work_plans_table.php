<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('curriculum_work_plans')) {
            return;
        }

        Schema::create('curriculum_work_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teacher_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('class_allocation_id')->constrained('admin_class_allocations')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('master_subjects')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->enum('term', ['term_1', 'term_2', 'term_3']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('plan_details')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['teacher_id', 'class_allocation_id', 'subject_id', 'term', 'academic_year_id'], 'uk_curriculum_work_plans_teacher_class_subject_term_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_work_plans');
    }
};
