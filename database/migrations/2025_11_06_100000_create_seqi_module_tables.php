<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_fields', function (Blueprint $table): void {
            $table->id();
            $table->integer('field_number')->unique();
            $table->string('name_en', 191);
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('evaluation_standards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_field_id')->constrained('evaluation_fields')->cascadeOnDelete();
            $table->text('description_en');
            $table->text('description_si')->nullable();
            $table->text('description_ta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('evaluation_requirements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_standard_id')->constrained('evaluation_standards')->cascadeOnDelete();
            $table->text('description_en');
            $table->text('description_si')->nullable();
            $table->text('description_ta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('evaluation_criteria', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_requirement_id')->constrained('evaluation_requirements')->cascadeOnDelete();
            $table->string('criterion_code', 50)->unique();
            $table->string('name_en', 191);
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('evaluation_indicators', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_criterion_id')->constrained('evaluation_criteria')->cascadeOnDelete();
            $table->string('indicator_code', 50)->unique();
            $table->text('description_en');
            $table->text('description_si')->nullable();
            $table->text('description_ta')->nullable();
            $table->unsignedTinyInteger('max_marks')->default(6);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('evaluation_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_field_id')->constrained('evaluation_fields')->cascadeOnDelete();
            $table->string('question_code', 50)->unique();
            $table->text('question_en');
            $table->text('question_si')->nullable();
            $table->text('question_ta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('school_evaluations', function (Blueprint $table): void {
            $table->id();
            $table->integer('year');
            $table->enum('evaluation_type', ['internal', 'external']);
            $table->enum('status', ['in_progress', 'completed', 'approved'])->default('in_progress');
            $table->decimal('final_seqi_score', 5, 2)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['year', 'evaluation_type'], 'uk_year_type');
        });

        Schema::create('evaluation_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_evaluation_id')->constrained('school_evaluations')->cascadeOnDelete();
            $table->foreignId('evaluation_indicator_id')->constrained('evaluation_indicators')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->text('evaluator_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['school_evaluation_id', 'evaluation_indicator_id'], 'uk_score_indicator');
        });

        Schema::create('evaluation_evidence_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('evaluation_score_id')->constrained('evaluation_scores')->cascadeOnDelete();
            $table->string('linkable_module', 191);
            $table->unsignedBigInteger('linkable_record_id');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['linkable_module', 'linkable_record_id'], 'idx_module_record');
        });

        Schema::create('evaluation_qualitative_feedback', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_evaluation_id')->constrained('school_evaluations')->cascadeOnDelete();
            $table->foreignId('evaluation_question_id')->constrained('evaluation_questions')->cascadeOnDelete();
            $table->text('areas_to_be_developed')->nullable();
            $table->text('future_actions')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['school_evaluation_id', 'evaluation_question_id'], 'uk_feedback_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_qualitative_feedback');
        Schema::dropIfExists('evaluation_evidence_links');
        Schema::dropIfExists('evaluation_scores');
        Schema::dropIfExists('school_evaluations');
        Schema::dropIfExists('evaluation_questions');
        Schema::dropIfExists('evaluation_indicators');
        Schema::dropIfExists('evaluation_criteria');
        Schema::dropIfExists('evaluation_requirements');
        Schema::dropIfExists('evaluation_standards');
        Schema::dropIfExists('evaluation_fields');
    }
};
