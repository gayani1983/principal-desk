<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definition_sorts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('field_key', 150);
            $table->enum('direction', ['asc', 'desc'])->default('asc');
            $table->integer('order_no')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['definition_id', 'order_no'], 'uk_report_definition_sorts_order');
            $table->index(['definition_id', 'field_key'], 'idx_report_definition_sorts_field');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_definition_sorts');
    }
};
