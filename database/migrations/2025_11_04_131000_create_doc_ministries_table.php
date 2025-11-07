<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('doc_ministries')) {
            return;
        }

        Schema::create('doc_ministries', function (Blueprint $table): void {
            $table->id();
            $table->string('ministry_name', 191)->unique('uk_doc_ministries_name');
            $table->string('ministry_code', 32)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('ministry_code', 'idx_doc_ministries_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_ministries');
    }
};
