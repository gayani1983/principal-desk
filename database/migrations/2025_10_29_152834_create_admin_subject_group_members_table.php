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
        Schema::create('admin_subject_group_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('subject_group_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('grade_id')->nullable();
            $table->unsignedBigInteger('academic_year_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['subject_group_id', 'subject_id', 'academic_year_id'],
                'uk_admin_subject_group_members_group_subject_year'
            );

            $table->index('grade_id', 'idx_admin_subject_group_members_grade_id');
            $table->index('subject_group_id', 'idx_admin_subject_group_members_group_id');
            $table->index('subject_id', 'idx_admin_subject_group_members_subject_id');
            $table->index('academic_year_id', 'idx_admin_subject_group_members_academic_year_id');

            $table->foreign('subject_group_id')
                ->references('id')
                ->on('admin_subject_groups')
                ->cascadeOnDelete();

            $table->foreign('subject_id')
                ->references('id')
                ->on('master_subjects')
                ->cascadeOnDelete();

            $table->foreign('grade_id')
                ->references('id')
                ->on('master_grades')
                ->nullOnDelete()
                ->cascadeOnUpdate();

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
        Schema::dropIfExists('admin_subject_group_members');
    }
};
