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
        Schema::create('admin_daily_substitutions', function (Blueprint $table) {
            $table->id();
            $table->date('substitution_date');
            $table->unsignedBigInteger('class_allocation_id');
            $table->unsignedBigInteger('period_time_slot_id');
            $table->unsignedBigInteger('original_staff_id');
            $table->unsignedBigInteger('substitute_staff_id');
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['substitution_date', 'class_allocation_id', 'period_time_slot_id'], 'uk_admin_daily_substitutions_date_class_period');

            $table->index('substitution_date', 'idx_admin_daily_substitutions_substitution_date');
            $table->index('class_allocation_id', 'idx_admin_daily_substitutions_class_allocation_id');
            $table->index('period_time_slot_id', 'idx_admin_daily_substitutions_period_time_slot_id');
            $table->index('original_staff_id', 'idx_admin_daily_substitutions_original_staff_id');
            $table->index('substitute_staff_id', 'idx_admin_daily_substitutions_substitute_staff_id');
            $table->index('status', 'idx_admin_daily_substitutions_status');

            $table->foreign('class_allocation_id')
                ->references('id')
                ->on('admin_class_allocations')
                ->cascadeOnDelete();

            $table->foreign('period_time_slot_id')
                ->references('id')
                ->on('admin_period_time_slots')
                ->cascadeOnDelete();

            $table->foreign('original_staff_id')
                ->references('id')
                ->on('master_staff')
                ->cascadeOnDelete();

            $table->foreign('substitute_staff_id')
                ->references('id')
                ->on('master_staff')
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
                'alter table admin_daily_substitutions add constraint chk_admin_daily_substitutions_staff check (original_staff_id <> substitute_staff_id)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_daily_substitutions');
    }
};
