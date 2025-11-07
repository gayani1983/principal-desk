<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_code', 50)->unique('uk_report_template_code');
            $table->string('name_en', 200);
            $table->string('name_ta', 200)->nullable();
            $table->string('name_si', 200)->nullable();
            $table->string('name_ta_ttf', 200)->nullable();
            $table->string('name_si_ttf', 200)->nullable();
            $table->string('view_path', 255);
            $table->enum('page_size', ['A5', 'A4', 'A3', 'Letter', 'Legal', 'Custom'])->default('A4');
            $table->enum('orientation', ['portrait', 'landscape'])->default('portrait');
            $table->decimal('margin_top_mm', 5, 2)->default(10.00);
            $table->decimal('margin_bottom_mm', 5, 2)->default(10.00);
            $table->decimal('margin_left_mm', 5, 2)->default(10.00);
            $table->decimal('margin_right_mm', 5, 2)->default(10.00);
            $table->decimal('page_width_mm', 6, 2)->nullable();
            $table->decimal('page_height_mm', 6, 2)->nullable();
            $table->json('options_json')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status', 'idx_report_templates_status');
            $table->index(['page_size', 'orientation'], 'idx_report_templates_page');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_templates');
    }
};
