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
        Schema::create('admin_staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['staff_id', 'post_id', 'academic_year_id'], 'uk_admin_staff_assignments_staff_post_year');

            $table->index('staff_id', 'idx_admin_staff_assignments_staff_id');
            $table->index('post_id', 'idx_admin_staff_assignments_post_id');
            $table->index('academic_year_id', 'idx_admin_staff_assignments_academic_year_id');
            $table->index('department_id', 'idx_admin_staff_assignments_department_id');
            $table->index('from_date', 'idx_admin_staff_assignments_from_date');
            $table->index('to_date', 'idx_admin_staff_assignments_to_date');

            $table->foreign('staff_id')
                ->references('id')
                ->on('master_staff')
                ->cascadeOnDelete();

            $table->foreign('post_id')
                ->references('id')
                ->on('master_posts')
                ->cascadeOnDelete();

            $table->foreign('academic_year_id')
                ->references('id')
                ->on('master_academic_years')
                ->cascadeOnDelete();

            $table->foreign('department_id')
                ->references('id')
                ->on('master_departments')
                ->nullOnDelete()
                ->cascadeOnUpdate();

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
        Schema::dropIfExists('admin_staff_assignments');
    }
};
