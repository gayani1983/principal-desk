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
        Schema::create('admin_period_time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('period_code', 50);
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedBigInteger('academic_year_id');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('period_code', 'idx_admin_period_time_slots_period_code');
            $table->index('academic_year_id', 'idx_admin_period_time_slots_academic_year_id');

            $table->unique(['academic_year_id', 'period_code'], 'uk_admin_period_time_slots_year_code');
            $table->unique(['academic_year_id', 'start_time'], 'uk_admin_period_time_slots_year_start');
            $table->unique(['academic_year_id', 'end_time'], 'uk_admin_period_time_slots_year_end');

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
                'alter table admin_period_time_slots add constraint chk_admin_period_time_slots_order check (start_time < end_time)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_period_time_slots');
    }
};
