<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_students')) {
            return;
        }

        Schema::create('master_students', function (Blueprint $table) {
            $table->id();
            $table->string('admission_no', 64)->unique()->nullable();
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
            $table->string('photo_url', 191)->nullable();

            $table->foreignId('family_id')
                ->nullable()
                ->constrained('master_families')
                ->nullOnDelete();

            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->index('idx_master_students_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_students');
    }
};
