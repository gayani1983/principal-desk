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
        Schema::create('admin_class_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_allocation_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('academic_year_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['class_allocation_id', 'subject_id', 'academic_year_id'], 'uk_admin_class_subjects_class_subject_year');

            $table->index('class_allocation_id', 'idx_admin_class_subjects_class_allocation_id');
            $table->index('subject_id', 'idx_admin_class_subjects_subject_id');
            $table->index('academic_year_id', 'idx_admin_class_subjects_academic_year_id');
            $table->index(['academic_year_id', 'class_allocation_id'], 'idx_admin_class_subjects_year_class');

            $table->foreign('class_allocation_id')
                ->references('id')
                ->on('admin_class_allocations')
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
        Schema::dropIfExists('admin_class_subjects');
    }
};
