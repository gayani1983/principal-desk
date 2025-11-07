<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_educational_qualifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('qualification_name', 191);
            $table->string('institution', 191);
            $table->date('effective_date')->nullable();
            $table->json('subjects')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'effective_date']);
        });

        Schema::create('staff_professional_qualifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('qualification_name', 191);
            $table->string('institution', 191);
            $table->date('effective_date')->nullable();
            $table->json('subjects')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'effective_date']);
        });

        Schema::create('staff_service_history', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('school_name', 191);
            $table->date('from_date');
            $table->date('to_date')->nullable();
            $table->string('zone', 191)->nullable();
            $table->string('province', 191)->nullable();
            $table->enum('scope', ['national', 'provincial']);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'from_date']);
        });

        Schema::create('staff_teaching_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('school_year', 9);
            $table->string('grade', 50);
            $table->string('subject', 191);
            $table->boolean('is_document_attached')->default(false);
            $table->string('evidence_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'school_year']);
        });

        Schema::create('staff_promotion_history', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('promoted_grade', 191);
            $table->date('promotion_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('evidence_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'promotion_date']);
        });

        Schema::create('staff_projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('service_history_id')->constrained('staff_service_history')->cascadeOnDelete();
            $table->string('project_title', 191);
            $table->string('type', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('document_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'service_history_id']);
        });

        Schema::create('staff_achievements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('service_history_id')->constrained('staff_service_history')->cascadeOnDelete();
            $table->string('achievement_type', 191);
            $table->text('description');
            $table->json('evidence_urls')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'achievement_type']);
        });

        Schema::create('staff_professional_development', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('course_name', 191);
            $table->string('provider', 191)->nullable();
            $table->date('completion_date')->nullable();
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->string('certificate_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'completion_date']);
        });

        Schema::create('staff_performance_appraisals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('review_year', 9);
            $table->foreignId('reviewer_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->enum('overall_rating', ['outstanding', 'exceeds_expectations', 'meets_expectations', 'needs_improvement']);
            $table->text('strengths_summary')->nullable();
            $table->text('areas_for_growth')->nullable();
            $table->date('review_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['staff_id', 'review_year']);
        });

        Schema::create('staff_growth_goals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('appraisal_id')->nullable()->constrained('staff_performance_appraisals')->nullOnDelete();
            $table->text('goal_description');
            $table->date('target_completion_date')->nullable();
            $table->enum('status', ['not_started', 'in_progress', 'completed', 'deferred'])->default('not_started');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'status']);
        });

        Schema::create('staff_recognitions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->date('recognition_date')->nullable();
            $table->foreignId('awarded_by_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->string('recognition_type', 191);
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'recognition_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_recognitions');
        Schema::dropIfExists('staff_growth_goals');
        Schema::dropIfExists('staff_performance_appraisals');
        Schema::dropIfExists('staff_professional_development');
        Schema::dropIfExists('staff_achievements');
        Schema::dropIfExists('staff_projects');
        Schema::dropIfExists('staff_promotion_history');
        Schema::dropIfExists('staff_teaching_assignments');
        Schema::dropIfExists('staff_service_history');
        Schema::dropIfExists('staff_professional_qualifications');
        Schema::dropIfExists('staff_educational_qualifications');
    }
};
