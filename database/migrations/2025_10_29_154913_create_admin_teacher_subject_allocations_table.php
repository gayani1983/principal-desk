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
        Schema::create('admin_teacher_subject_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('class_allocation_id');
            $table->unsignedBigInteger('academic_year_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['staff_id', 'subject_id', 'class_allocation_id', 'academic_year_id'],
                'uk_admin_teacher_subject_allocations_staff_subject_class_year'
            );

            $table->index('staff_id', 'idx_admin_teacher_subject_allocations_staff_id');
            $table->index('subject_id', 'idx_admin_teacher_subject_allocations_subject_id');
            $table->index('class_allocation_id', 'idx_admin_teacher_subject_allocations_class_allocation_id');
            $table->index('academic_year_id', 'idx_admin_teacher_subject_allocations_academic_year_id');
            $table->index(['academic_year_id', 'staff_id'], 'idx_admin_teacher_subject_allocations_year_staff');

            $table->foreign('staff_id')
                ->references('id')
                ->on('master_staff')
                ->cascadeOnDelete();

            $table->foreign('subject_id')
                ->references('id')
                ->on('master_subjects')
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
        Schema::dropIfExists('admin_teacher_subject_allocations');
    }
};
