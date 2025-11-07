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
        Schema::create('admin_resource_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resource_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->enum('allocated_to_type', ['class', 'staff', 'club', 'event']);
            $table->unsignedBigInteger('allocated_to_id');
            $table->date('allocated_from');
            $table->date('allocated_to')->nullable();
            $table->text('purpose')->nullable();
            $table->enum('status', ['allocated', 'returned', 'overdue'])->default('allocated');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('resource_id', 'idx_admin_resource_allocations_resource_id');
            $table->index('academic_year_id', 'idx_admin_resource_allocations_academic_year_id');
            $table->index(['allocated_to_type', 'allocated_to_id'], 'idx_admin_resource_allocations_allocated_to');
            $table->index('allocated_from', 'idx_admin_resource_allocations_allocated_from');
            $table->index('allocated_to', 'idx_admin_resource_allocations_allocated_to_date');
            $table->index('status', 'idx_admin_resource_allocations_status');

            $table->foreign('resource_id')
                ->references('id')
                ->on('master_resources')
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

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement(
                'alter table admin_resource_allocations add constraint chk_admin_resource_allocations_date_order check (allocated_from <= coalesce(allocated_to, allocated_from))'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_resource_allocations');
    }
};
