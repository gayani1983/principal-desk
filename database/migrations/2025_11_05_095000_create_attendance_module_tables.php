<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_leave_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 191)->unique();
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->unsignedSmallInteger('max_allowed_days')->nullable();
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

        Schema::create('attendance_leave_reasons', function (Blueprint $table): void {
            $table->id();
            $table->string('reason_text_en', 191)->unique();
            $table->string('reason_text_ta_uni', 191)->nullable();
            $table->string('reason_text_si_uni', 191)->nullable();
            $table->string('reason_text_ta_ttf', 191)->nullable();
            $table->string('reason_text_si_ttf', 191)->nullable();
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

        Schema::create('attendance_leave_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('leave_type_id')->nullable()->constrained('attendance_leave_types')->nullOnDelete();
            $table->foreignId('leave_reason_id')->nullable()->constrained('attendance_leave_reasons')->nullOnDelete();
            $table->text('reason_details_en')->nullable();
            $table->text('reason_details_ta_uni')->nullable();
            $table->text('reason_details_si_uni')->nullable();
            $table->text('reason_details_ta_ttf')->nullable();
            $table->text('reason_details_si_ttf')->nullable();
            $table->date('applied_date');
            $table->date('from_date');
            $table->date('to_date');
            $table->boolean('is_form_submitted')->default(false);
            $table->enum('payment_type', ['with_pay', 'no_pay', 'half_pay', 'other'])->default('with_pay');
            $table->enum('application_status', ['pending', 'approved', 'not_approved'])->default('pending');
            $table->foreignId('approved_by_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['staff_id', 'application_status']);
            $table->index(['from_date', 'to_date']);
        });

        Schema::create('attendance_student_attendance', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->enum('status', ['present', 'absent'])->default('absent');
            $table->text('remarks_en')->nullable();
            $table->text('remarks_ta_uni')->nullable();
            $table->text('remarks_si_uni')->nullable();
            $table->text('remarks_ta_ttf')->nullable();
            $table->text('remarks_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'attendance_date']);
            $table->index('attendance_date');
        });

        Schema::create('attendance_staff_attendance', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->enum('status', ['full_day', 'half_day', 'absent'])->default('half_day');
            $table->foreignId('leave_application_id')->nullable()->constrained('attendance_leave_applications')->nullOnDelete();
            $table->text('remarks_en')->nullable();
            $table->text('remarks_ta_uni')->nullable();
            $table->text('remarks_si_uni')->nullable();
            $table->text('remarks_ta_ttf')->nullable();
            $table->text('remarks_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['staff_id', 'attendance_date']);
            $table->index('attendance_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_staff_attendance');
        Schema::dropIfExists('attendance_student_attendance');
        Schema::dropIfExists('attendance_leave_applications');
        Schema::dropIfExists('attendance_leave_reasons');
        Schema::dropIfExists('attendance_leave_types');
    }
};
