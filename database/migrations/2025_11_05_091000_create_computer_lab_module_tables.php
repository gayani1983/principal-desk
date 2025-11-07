<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_device_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 150)->unique();
            $table->string('name_ta_uni', 150)->nullable();
            $table->string('name_si_uni', 150)->nullable();
            $table->string('name_ta_ttf', 150)->nullable();
            $table->string('name_si_ttf', 150)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lab_devices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_type_id')->constrained('lab_device_types')->cascadeOnDelete();
            $table->string('device_tag_id', 100)->unique();
            $table->string('model_name_en', 191)->nullable();
            $table->string('model_name_ta_uni', 191)->nullable();
            $table->string('model_name_si_uni', 191)->nullable();
            $table->string('model_name_ta_ttf', 191)->nullable();
            $table->string('model_name_si_ttf', 191)->nullable();
            $table->string('serial_number', 150)->nullable()->unique();
            $table->date('purchase_date')->nullable();
            $table->string('location_en', 191)->nullable();
            $table->string('location_ta_uni', 191)->nullable();
            $table->string('location_si_uni', 191)->nullable();
            $table->string('location_ta_ttf', 191)->nullable();
            $table->string('location_si_ttf', 191)->nullable();
            $table->enum('current_status', ['working', 'not_working', 'in_repair'])->default('working');
            $table->text('specifications_en')->nullable();
            $table->text('specifications_ta_uni')->nullable();
            $table->text('specifications_si_uni')->nullable();
            $table->text('specifications_ta_ttf')->nullable();
            $table->text('specifications_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('current_status');
        });

        Schema::create('lab_device_status_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_id')->constrained('lab_devices')->cascadeOnDelete();
            $table->enum('status', ['working', 'not_working', 'in_repair']);
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('reported_by_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['device_id', 'status']);
        });

        Schema::create('lab_repair_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('status_log_id')->constrained('lab_device_status_logs')->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('lab_devices')->cascadeOnDelete();
            $table->string('sent_to_vendor_en', 191);
            $table->string('sent_to_vendor_ta_uni', 191)->nullable();
            $table->string('sent_to_vendor_si_uni', 191)->nullable();
            $table->string('sent_to_vendor_ta_ttf', 191)->nullable();
            $table->string('sent_to_vendor_si_ttf', 191)->nullable();
            $table->date('sent_date');
            $table->date('expected_return_date')->nullable();
            $table->date('actual_return_date')->nullable();
            $table->decimal('repair_cost', 10, 2)->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lab_staff_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('role_en', 191);
            $table->string('role_ta_uni', 191)->nullable();
            $table->string('role_si_uni', 191)->nullable();
            $table->string('role_ta_ttf', 191)->nullable();
            $table->string('role_si_ttf', 191)->nullable();
            $table->date('assigned_date')->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('staff_id');
        });

        Schema::create('lab_committees', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->string('role_en', 191);
            $table->string('role_ta_uni', 191)->nullable();
            $table->string('role_si_uni', 191)->nullable();
            $table->string('role_ta_ttf', 191)->nullable();
            $table->string('role_si_ttf', 191)->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'academic_year_id']);
        });

        Schema::create('lab_bookings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('timetable_id')->constrained('admin_timetables')->cascadeOnDelete();
            $table->foreignId('booked_by_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('timetable_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_bookings');
        Schema::dropIfExists('lab_committees');
        Schema::dropIfExists('lab_staff_assignments');
        Schema::dropIfExists('lab_repair_logs');
        Schema::dropIfExists('lab_device_status_logs');
        Schema::dropIfExists('lab_devices');
        Schema::dropIfExists('lab_device_types');
    }
};
