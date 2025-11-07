<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        if (! $this->constraintExists('admin_period_time_slots', 'chk_admin_period_time_slots_order')) {
            DB::statement(
                'alter table admin_period_time_slots add constraint chk_admin_period_time_slots_order check (start_time < end_time)'
            );
        }

        if (! $this->constraintExists('admin_timetables', 'chk_admin_timetables_week_day')) {
            DB::statement(
                'alter table admin_timetables add constraint chk_admin_timetables_week_day check (week_day between 1 and 7)'
            );
        }

        if (! $this->constraintExists('admin_resource_allocations', 'chk_admin_resource_allocations_date_order')) {
            DB::statement(
                'alter table admin_resource_allocations add constraint chk_admin_resource_allocations_date_order check (allocated_from <= coalesce(allocated_to, allocated_from))'
            );
        }

        if (! $this->constraintExists('admin_daily_substitutions', 'chk_admin_daily_substitutions_staff')) {
            DB::statement(
                'alter table admin_daily_substitutions add constraint chk_admin_daily_substitutions_staff check (original_staff_id <> substitute_staff_id)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        if ($this->constraintExists('admin_daily_substitutions', 'chk_admin_daily_substitutions_staff')) {
            DB::statement('alter table admin_daily_substitutions drop check chk_admin_daily_substitutions_staff');
        }

        if ($this->constraintExists('admin_resource_allocations', 'chk_admin_resource_allocations_date_order')) {
            DB::statement('alter table admin_resource_allocations drop check chk_admin_resource_allocations_date_order');
        }

        if ($this->constraintExists('admin_timetables', 'chk_admin_timetables_week_day')) {
            DB::statement('alter table admin_timetables drop check chk_admin_timetables_week_day');
        }

        if ($this->constraintExists('admin_period_time_slots', 'chk_admin_period_time_slots_order')) {
            DB::statement('alter table admin_period_time_slots drop check chk_admin_period_time_slots_order');
        }
    }

    private function constraintExists(string $table, string $constraint): bool
    {
        return DB::selectOne(
            'select constraint_name from information_schema.table_constraints where table_schema = database() and table_name = ? and constraint_name = ? limit 1',
            [$table, $constraint]
        ) !== null;
    }
};
