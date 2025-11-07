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
        Schema::create('master_schools', function (Blueprint $table) {
            $table->id();
            $table->string('school_code', 64)->unique();
            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->text('address_en')->nullable();
            $table->text('address_ta')->nullable();
            $table->text('address_si')->nullable();
            $table->text('address_ta_ttf')->nullable();
            $table->text('address_si_ttf')->nullable();

            $table->string('phone', 64)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('website', 191)->nullable();
            $table->text('logo_url')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active')->index();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['name_en'], 'idx_master_schools_name_en');
            $table->index(['phone'], 'idx_master_schools_phone');

            // Foreign keys to users (nullable to avoid ordering issues)
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_schools');
    }
};
