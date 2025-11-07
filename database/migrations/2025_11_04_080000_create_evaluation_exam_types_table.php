<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('evaluation_exam_types')) {
            return;
        }

        Schema::create('evaluation_exam_types', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique('uk_eval_exam_type_code');
            $table->string('name_en', 191);
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_exam_types');
    }
};
