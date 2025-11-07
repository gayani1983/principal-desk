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
        if (Schema::hasTable('master_staff')) {
            return;
        }

        Schema::create('master_staff', function (Blueprint $table) {
            $table->id();
            $table->string('emp_no', 64)->unique()->nullable();
            $table->string('nic_no', 32)->unique()->nullable();
            $table->string('email', 191)->nullable()->index();
            $table->string('phone', 64)->nullable();

            $table->string('first_name_en', 100)->nullable();
            $table->string('first_name_ta', 100)->nullable();
            $table->string('first_name_si', 100)->nullable();
            $table->string('first_name_ta_ttf', 100)->nullable();
            $table->string('first_name_si_ttf', 100)->nullable();

            $table->string('last_name_en', 100)->nullable();
            $table->string('last_name_ta', 100)->nullable();
            $table->string('last_name_si', 100)->nullable();
            $table->string('last_name_ta_ttf', 100)->nullable();
            $table->string('last_name_si_ttf', 100)->nullable();

            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('dob')->nullable();

            $table->foreignId('appointed_subject_id')
                ->nullable()
                ->constrained('master_subjects')
                ->nullOnDelete();

            $table->string('type_of_appointment', 191)->nullable();
            $table->string('photo_url', 191)->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active')->index();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_staff');
    }
};
