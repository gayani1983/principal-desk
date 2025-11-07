<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definition_columns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('field_key', 150);
            $table->string('label_en', 200)->nullable();
            $table->string('label_ta', 200)->nullable();
            $table->string('label_si', 200)->nullable();
            $table->string('label_ta_ttf', 200)->nullable();
            $table->string('label_si_ttf', 200)->nullable();
            $table->boolean('visible')->default(true);
            $table->integer('order_no')->default(0);
            $table->decimal('width_mm', 6, 2)->nullable();
            $table->enum('align', ['left', 'center', 'right'])->default('left');
            $table->enum('format', ['text', 'number', 'date', 'datetime', 'currency', 'boolean', 'html'])->default('text');
            $table->json('options_json')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['definition_id', 'field_key'], 'uk_report_definition_columns_field');
            $table->index(['definition_id', 'order_no'], 'idx_report_definition_columns_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_definition_columns');
    }
};
