<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_template_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('report_templates')->cascadeOnDelete();
            $table->string('section_code', 50);
            $table->enum('section_type', ['header', 'footer', 'watermark', 'cover', 'appendix', 'custom']);
            $table->string('name_en', 200);
            $table->string('name_ta', 200)->nullable();
            $table->string('name_si', 200)->nullable();
            $table->string('name_ta_ttf', 200)->nullable();
            $table->string('name_si_ttf', 200)->nullable();
            $table->string('view_path', 255)->nullable();
            $table->longText('content_html')->nullable();
            $table->integer('order_no')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('options_json')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['template_id', 'section_code'], 'uk_report_template_sections_code');
            $table->index('template_id', 'idx_report_template_sections_template');
            $table->index(['section_type', 'is_active', 'order_no'], 'idx_report_template_sections_type_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_template_sections');
    }
};
