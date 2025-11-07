<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_medical_profiles', function (Blueprint $table): void {
            $table->foreignId('student_id')->primary()->constrained('master_students')->cascadeOnDelete();
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_vaccinations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->string('name', 191);
            $table->date('date_taken');
            $table->string('where_taken', 191)->nullable();
            $table->string('record_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'date_taken']);
        });

        Schema::create('student_transfer_history', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->string('previous_school_name', 255);
            $table->date('date_left')->nullable();
            $table->text('reason_for_leaving')->nullable();
            $table->string('records_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'date_left']);
        });

        Schema::create('student_health_checks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->date('check_date');
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'check_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_health_checks');
        Schema::dropIfExists('student_transfer_history');
        Schema::dropIfExists('student_vaccinations');
        Schema::dropIfExists('student_medical_profiles');
    }
};
