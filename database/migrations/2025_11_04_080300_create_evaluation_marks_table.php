<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_marks')) {
            return;
        }

        Schema::create('evaluation_marks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exam_schedule_id')
                ->constrained('evaluation_exam_schedules')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('student_id')
                ->constrained('master_students')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('marks', 5, 2);
            $table->boolean('is_absent')->default(false);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['exam_schedule_id', 'student_id'], 'uk_eval_mark_schedule_student');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_marks');
    }
};
