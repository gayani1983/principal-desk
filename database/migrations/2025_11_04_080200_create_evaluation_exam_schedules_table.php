<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_exam_schedules')) {
            return;
        }

        Schema::create('evaluation_exam_schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exam_id')
                ->constrained('evaluation_exams')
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
            $table->date('exam_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['exam_id', 'class_allocation_id', 'subject_id'], 'uk_eval_exam_schedule_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_exam_schedules');
    }
};
