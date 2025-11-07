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
        Schema::table('admin_timetables', function (Blueprint $table) {
            if (! Schema::hasColumn('admin_timetables', 'version')) {
                $table->unsignedTinyInteger('version')->default(1)->after('week_day');
            }
        });

        if (! Schema::hasColumn('admin_timetables', 'version')) {
            return;
        }

        $hasOldClassIndex = $this->indexExists('admin_timetables', 'uk_admin_timetables_class_period_weekday');
        $hasOldStaffIndex = $this->indexExists('admin_timetables', 'uk_admin_timetables_staff_period_weekday_year');
        $hasOldRoomIndex = $this->indexExists('admin_timetables', 'uk_admin_timetables_room_period_weekday_year');
        $hasOldCompositeIndex = $this->indexExists('admin_timetables', 'idx_admin_timetables_year_week_period');

        Schema::table('admin_timetables', function (Blueprint $table) use (
            $hasOldClassIndex,
            $hasOldStaffIndex,
            $hasOldRoomIndex,
            $hasOldCompositeIndex
        ) {
            if (! $this->indexExists('admin_timetables', 'idx_admin_timetables_room_id')) {
                $table->index('room_id', 'idx_admin_timetables_room_id');
            }

            if ($hasOldClassIndex) {
                $table->dropUnique('uk_admin_timetables_class_period_weekday');
            }

            if ($hasOldStaffIndex) {
                $table->dropUnique('uk_admin_timetables_staff_period_weekday_year');
            }

            if ($hasOldRoomIndex) {
                $table->dropUnique('uk_admin_timetables_room_period_weekday_year');
            }

            if ($hasOldCompositeIndex) {
                $table->dropIndex('idx_admin_timetables_year_week_period');
            }

            if (! $this->indexExists('admin_timetables', 'idx_admin_timetables_version')) {
                $table->index('version', 'idx_admin_timetables_version');
            }

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_class_period_weekday_version')) {
                $table->unique(
                    ['class_allocation_id', 'period_time_slot_id', 'week_day', 'version'],
                    'uk_admin_timetables_class_period_weekday_version'
                );
            }

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_staff_period_weekday_year_version')) {
                $table->unique(
                    ['staff_id', 'period_time_slot_id', 'week_day', 'academic_year_id', 'version'],
                    'uk_admin_timetables_staff_period_weekday_year_version'
                );
            }

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_room_period_weekday_year_version')) {
                $table->unique(
                    ['room_id', 'period_time_slot_id', 'week_day', 'academic_year_id', 'version'],
                    'uk_admin_timetables_room_period_weekday_year_version'
                );
            }

            if (! $this->indexExists('admin_timetables', 'idx_admin_timetables_year_version_week_period')) {
                $table->index(
                    ['academic_year_id', 'version', 'week_day', 'period_time_slot_id'],
                    'idx_admin_timetables_year_version_week_period'
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('admin_timetables', 'version')) {
            return;
        }

        Schema::table('admin_timetables', function (Blueprint $table) {
            if ($this->indexExists('admin_timetables', 'uk_admin_timetables_class_period_weekday_version')) {
                $table->dropUnique('uk_admin_timetables_class_period_weekday_version');
            }

            if ($this->indexExists('admin_timetables', 'uk_admin_timetables_staff_period_weekday_year_version')) {
                $table->dropUnique('uk_admin_timetables_staff_period_weekday_year_version');
            }

            if ($this->indexExists('admin_timetables', 'uk_admin_timetables_room_period_weekday_year_version')) {
                $table->dropUnique('uk_admin_timetables_room_period_weekday_year_version');
            }

            if ($this->indexExists('admin_timetables', 'idx_admin_timetables_version')) {
                $table->dropIndex('idx_admin_timetables_version');
            }

            if ($this->indexExists('admin_timetables', 'idx_admin_timetables_year_version_week_period')) {
                $table->dropIndex('idx_admin_timetables_year_version_week_period');
            }

            $table->dropColumn('version');

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_class_period_weekday')) {
                $table->unique(
                    ['class_allocation_id', 'period_time_slot_id', 'week_day'],
                    'uk_admin_timetables_class_period_weekday'
                );
            }

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_staff_period_weekday_year')) {
                $table->unique(
                    ['staff_id', 'period_time_slot_id', 'week_day', 'academic_year_id'],
                    'uk_admin_timetables_staff_period_weekday_year'
                );
            }

            if (! $this->indexExists('admin_timetables', 'uk_admin_timetables_room_period_weekday_year')) {
                $table->unique(
                    ['room_id', 'period_time_slot_id', 'week_day', 'academic_year_id'],
                    'uk_admin_timetables_room_period_weekday_year'
                );
            }

            if (! $this->indexExists('admin_timetables', 'idx_admin_timetables_year_week_period')) {
                $table->index(
                    ['academic_year_id', 'week_day', 'period_time_slot_id'],
                    'idx_admin_timetables_year_week_period'
                );
            }
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        return match ($driver) {
            'mysql' => ! empty($connection->select('show index from '.$table.' where Key_name = ?', [$index])),
            'pgsql' => ! empty($connection->select(
                'select indexname from pg_indexes where tablename = ? and indexname = ?',
                [$table, $index]
            )),
            default => false,
        };
    }
};
