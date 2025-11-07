<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('curriculum_exercise_books')) {
            return;
        }

        Schema::create('curriculum_exercise_books', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('master_subjects')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->date('note_date');
            $table->text('note_details');
            $table->foreignId('class_record_id')->nullable()->constrained('curriculum_class_records')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index(['student_id', 'subject_id', 'note_date'], 'idx_curriculum_exercise_books_student_subject_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_exercise_books');
    }
};
