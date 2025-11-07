<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_resources')) {
            return;
        }

        Schema::create('master_resources', function (Blueprint $table) {
            $table->id();
            $table->string('resource_code', 64)->unique();

            $table->foreignId('school_id')
                ->nullable()
                ->constrained('master_schools')
                ->nullOnDelete();

            $table->enum('type', ['room', 'lab', 'hall', 'equipment', 'vehicle', 'other'])
                ->default('room')
                ->index('idx_master_resources_type');

            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->string('location_en', 191)->nullable();
            $table->string('location_ta', 191)->nullable();
            $table->string('location_si', 191)->nullable();
            $table->string('location_ta_ttf', 191)->nullable();
            $table->string('location_si_ttf', 191)->nullable();

            $table->unsignedInteger('capacity')->nullable();

            $table->enum('status', ['active', 'maintenance', 'inactive'])
                ->default('active')
                ->index('idx_master_resources_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_resources');
    }
};
