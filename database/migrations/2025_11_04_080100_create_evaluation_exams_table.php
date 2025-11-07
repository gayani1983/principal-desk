<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_exams')) {
            return;
        }

        Schema::create('evaluation_exams', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_year_id')
                ->constrained('master_academic_years')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('exam_type_id')
                ->constrained('evaluation_exam_types')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('name', 191);
            $table->date('exam_date');
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['academic_year_id', 'exam_type_id', 'name'], 'uk_eval_exam_year_type_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_exams');
    }
};
