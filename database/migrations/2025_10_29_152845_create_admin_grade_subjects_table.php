<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_grade_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grade_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->boolean('is_compulsory')->default(true);
            $table->string('stream_label', 100)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['grade_id', 'subject_id', 'academic_year_id'],
                'uk_admin_grade_subjects_grade_subject_year'
            );

            $table->index('grade_id', 'idx_admin_grade_subjects_grade_id');
            $table->index('subject_id', 'idx_admin_grade_subjects_subject_id');
            $table->index('academic_year_id', 'idx_admin_grade_subjects_academic_year_id');
            $table->index('status', 'idx_admin_grade_subjects_status');

            $table->foreign('grade_id')
                ->references('id')
                ->on('master_grades')
                ->cascadeOnDelete();

            $table->foreign('subject_id')
                ->references('id')
                ->on('master_subjects')
                ->cascadeOnDelete();

            $table->foreign('academic_year_id')
                ->references('id')
                ->on('master_academic_years')
                ->cascadeOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('deleted_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_grade_subjects');
    }
};
