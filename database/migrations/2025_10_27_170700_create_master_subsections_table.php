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
        Schema::create('master_subsections', function (Blueprint $table) {
            $table->id();
            $table->string('subsection_code', 32)->unique();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained('master_sections')
                ->nullOnDelete();

            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->unsignedInteger('order_no')->nullable()->index('idx_subsection_order');

            $table->enum('status', ['active', 'inactive'])->default('active')->index('idx_subsection_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('section_id', 'idx_subsection_section');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_subsections');
    }
};
