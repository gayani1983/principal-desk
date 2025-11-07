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
        Schema::create('admin_club_assignments_staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('club_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->enum('role', ['coordinator', 'assistant', 'advisor', 'member']);
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['staff_id', 'club_id', 'academic_year_id', 'role'], 'uk_admin_club_assignments_staff_staff_club_year_role');

            $table->index('staff_id', 'idx_admin_club_assign_staff_staff_id');
            $table->index('club_id', 'idx_admin_club_assign_staff_club_id');
            $table->index('academic_year_id', 'idx_admin_club_assign_staff_academic_year_id');
            $table->index('from_date', 'idx_admin_club_assign_staff_from_date');
            $table->index('to_date', 'idx_admin_club_assign_staff_to_date');

            $table->foreign('staff_id')
                ->references('id')
                ->on('master_staff')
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
        Schema::dropIfExists('admin_club_assignments_staff');
    }
};
