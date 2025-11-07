<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('doc_types')) {
            return;
        }

        Schema::create('doc_types', function (Blueprint $table): void {
            $table->id();
            $table->enum('type_name', ['letter', 'circular', 'handbook'])->unique('uk_doc_types_type_name');
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('is_active', 'idx_doc_types_is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_types');
    }
};
