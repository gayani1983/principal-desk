<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('circulars')) {
            return;
        }

        Schema::create('circulars', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('doc_type_id')->constrained('doc_types')->restrictOnDelete();
            $table->string('circular_code', 64)->unique('uk_circulars_code');
            $table->date('date_issued');
            $table->string('title_en', 255);
            $table->string('title_ta_ui', 255)->nullable();
            $table->string('title_si_ui', 255)->nullable();
            $table->string('title_ta_ttf', 255)->nullable();
            $table->string('title_si_ttf', 255)->nullable();
            $table->string('signed_by', 191)->nullable();
            $table->foreignId('ministry_id')->nullable()->constrained('doc_ministries')->nullOnDelete();
            $table->string('source_url', 500)->nullable();
            $table->enum('is_amended', ['yes', 'no'])->default('no');
            $table->json('tags_for_search')->nullable();
            $table->text('summary')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('date_issued', 'idx_circulars_date_issued');
            $table->index('signed_by', 'idx_circulars_signed_by');
            $table->index('is_amended', 'idx_circulars_is_amended');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('circulars');
    }
};
