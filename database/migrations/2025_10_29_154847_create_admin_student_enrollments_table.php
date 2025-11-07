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
        Schema::create('admin_student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('class_allocation_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->date('enrollment_date');
            $table->date('exit_date')->nullable();
            $table->enum('exit_reason', ['graduated', 'transferred', 'withdrawn', 'other'])->nullable();
            $table->enum('status', ['enrolled', 'completed', 'transferred'])->default('enrolled');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'class_allocation_id', 'academic_year_id'], 'uk_admin_student_enrollments_student_class_year');
            $table->unique(['student_id', 'academic_year_id'], 'uk_admin_student_enrollments_student_year');

            $table->index('student_id', 'idx_admin_student_enrollments_student_id');
            $table->index('class_allocation_id', 'idx_admin_student_enrollments_class_allocation_id');
            $table->index('academic_year_id', 'idx_admin_student_enrollments_academic_year_id');
            $table->index(['academic_year_id', 'student_id'], 'idx_admin_student_enrollments_year_student');
            $table->index('enrollment_date', 'idx_admin_student_enrollments_enrollment_date');
            $table->index('status', 'idx_admin_student_enrollments_status');

            $table->foreign('student_id')
                ->references('id')
                ->on('master_students')
                ->cascadeOnDelete();

            $table->foreign('class_allocation_id')
                ->references('id')
                ->on('admin_class_allocations')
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
        Schema::dropIfExists('admin_student_enrollments');
    }
};
