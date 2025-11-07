<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('doc_locations')) {
            return;
        }

        Schema::create('doc_locations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('circular_id')->constrained('circulars')->cascadeOnDelete();
            $table->string('almirah_no', 50);
            $table->string('track_no', 50)->nullable();
            $table->string('shelf_label', 50)->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['almirah_no', 'track_no', 'circular_id'], 'uk_doc_locations_unique');
            $table->index('almirah_no', 'idx_doc_locations_almirah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_locations');
    }
};
