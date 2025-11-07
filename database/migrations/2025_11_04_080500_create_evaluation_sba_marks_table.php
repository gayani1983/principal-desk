<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_sba_marks')) {
            return;
        }

        Schema::create('evaluation_sba_marks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sba_assignment_id')
                ->constrained('evaluation_sba_assignments')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('student_id')
                ->constrained('master_students')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('marks', 5, 2);
            $table->text('remarks')->nullable();
            $table->date('submission_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['sba_assignment_id', 'student_id'], 'uk_eval_sba_assignment_student');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_sba_marks');
    }
};
