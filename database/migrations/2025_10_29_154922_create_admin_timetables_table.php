<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_timetables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_allocation_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('staff_id');
            $table->unsignedBigInteger('period_time_slot_id');
            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedTinyInteger('week_day');
            $table->unsignedTinyInteger('version')->default(1);
            $table->unsignedBigInteger('academic_year_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['class_allocation_id', 'period_time_slot_id', 'week_day', 'version'],
                'uk_admin_timetables_class_period_weekday_version'
            );
            $table->unique(
                ['staff_id', 'period_time_slot_id', 'week_day', 'academic_year_id', 'version'],
                'uk_admin_timetables_staff_period_weekday_year_version'
            );
            $table->unique(
                ['room_id', 'period_time_slot_id', 'week_day', 'academic_year_id', 'version'],
                'uk_admin_timetables_room_period_weekday_year_version'
            );

            $table->index('class_allocation_id', 'idx_admin_timetables_class_allocation_id');
            $table->index('subject_id', 'idx_admin_timetables_subject_id');
            $table->index('staff_id', 'idx_admin_timetables_staff_id');
            $table->index('period_time_slot_id', 'idx_admin_timetables_period_time_slot_id');
            $table->index('week_day', 'idx_admin_timetables_week_day');
            $table->index('version', 'idx_admin_timetables_version');
            $table->index('academic_year_id', 'idx_admin_timetables_academic_year_id');
            $table->index(['academic_year_id', 'version', 'week_day', 'period_time_slot_id'], 'idx_admin_timetables_year_version_week_period');

            $table->foreign('class_allocation_id')
                ->references('id')
                ->on('admin_class_allocations')
                ->cascadeOnDelete();

            $table->foreign('subject_id')
                ->references('id')
                ->on('master_subjects')
                ->cascadeOnDelete();

            $table->foreign('staff_id')
                ->references('id')
                ->on('master_staff')
                ->cascadeOnDelete();

            $table->foreign('period_time_slot_id')
                ->references('id')
                ->on('admin_period_time_slots')
                ->cascadeOnDelete();

            $table->foreign('room_id')
                ->references('id')
                ->on('master_resources')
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

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement(
                'alter table admin_timetables add constraint chk_admin_timetables_week_day check (week_day between 1 and 7)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_timetables');
    }
};
