<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_families')) {
            return;
        }

        Schema::create('master_families', function (Blueprint $table) {
            $table->id();
            $table->string('family_code', 64)->unique();

            $table->string('family_name_en', 191)->nullable();
            $table->string('family_name_ta', 191)->nullable();
            $table->string('family_name_si', 191)->nullable();
            $table->string('family_name_ta_ttf', 191)->nullable();
            $table->string('family_name_si_ttf', 191)->nullable();

            $table->string('contact_name_en', 191)->nullable();
            $table->string('contact_name_ta', 191)->nullable();
            $table->string('contact_name_si', 191)->nullable();
            $table->string('contact_name_ta_ttf', 191)->nullable();
            $table->string('contact_name_si_ttf', 191)->nullable();

            $table->string('contact_phone', 64)->nullable();
            $table->string('contact_email', 191)->nullable();

            $table->text('address_en')->nullable();
            $table->text('address_ta')->nullable();
            $table->text('address_si')->nullable();
            $table->text('address_ta_ttf')->nullable();
            $table->text('address_si_ttf')->nullable();

            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->index('idx_master_families_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_families');
    }
};
