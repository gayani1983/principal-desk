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
        Schema::create('admin_class_allocations', function (Blueprint $table) {
            $table->id();
            $table->string('class_code', 50);
            $table->unsignedBigInteger('grade_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->string('class_name', 100);
            $table->unsignedBigInteger('class_teacher_id')->nullable();
            $table->integer('max_students')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            $table->enum('status', ['active', 'inactive', 'completed'])->default('active');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('class_code', 'idx_admin_class_allocations_class_code');
            $table->index('grade_id', 'idx_admin_class_allocations_grade_id');
            $table->index('academic_year_id', 'idx_admin_class_allocations_academic_year_id');
            $table->index('class_teacher_id', 'idx_admin_class_allocations_class_teacher_id');
            $table->index('room_id', 'idx_admin_class_allocations_room_id');
            $table->index('status', 'idx_admin_class_allocations_status');

            $table->unique(['class_code', 'academic_year_id'], 'uk_admin_class_allocations_code_year');

            $table->foreign('grade_id')
                ->references('id')
                ->on('master_grades')
                ->cascadeOnDelete();

            $table->foreign('academic_year_id')
                ->references('id')
                ->on('master_academic_years')
                ->cascadeOnDelete();

            $table->foreign('class_teacher_id')
                ->references('id')
                ->on('master_staff')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('room_id')
                ->references('id')
                ->on('master_resources')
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
        Schema::dropIfExists('admin_class_allocations');
    }
};
