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
        Schema::create('admin_club_assignments_students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('club_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->enum('role', ['president', 'vice_president', 'secretary', 'treasurer', 'member']);
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'club_id', 'academic_year_id', 'role'], 'uk_admin_club_assignments_students_student_club_year_role');

            $table->index('student_id', 'idx_admin_club_assign_students_student_id');
            $table->index('club_id', 'idx_admin_club_assign_students_club_id');
            $table->index('academic_year_id', 'idx_admin_club_assign_students_academic_year_id');
            $table->index('from_date', 'idx_admin_club_assign_students_from_date');
            $table->index('to_date', 'idx_admin_club_assign_students_to_date');

            $table->foreign('student_id')
                ->references('id')
                ->on('master_students')
                ->cascadeOnDelete();

            $table->foreign('club_id')
                ->references('id')
                ->on('master_clubs')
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
        Schema::dropIfExists('admin_club_assignments_students');
    }
};
