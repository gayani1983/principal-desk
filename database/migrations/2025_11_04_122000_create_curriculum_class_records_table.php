<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('curriculum_class_records')) {
            return;
        }

        Schema::create('curriculum_class_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_allocation_id')->constrained('admin_class_allocations')->cascadeOnDelete();
            $table->foreignId('period_time_slot_id')->constrained('admin_period_time_slots')->cascadeOnDelete();
            $table->date('record_date');
            $table->foreignId('scheduled_teacher_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('actual_teacher_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->foreignId('subject_id')->constrained('master_subjects')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->enum('status', ['conducted', 'substituted', 'cancelled', 'pending'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['class_allocation_id', 'period_time_slot_id', 'record_date'], 'uk_curriculum_class_records_class_period_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_class_records');
    }
};
