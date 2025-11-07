<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('definition_code', 50)->unique('uk_report_definition_code');
            $table->string('name_en', 200);
            $table->string('name_ta', 200)->nullable();
            $table->string('name_si', 200)->nullable();
            $table->string('name_ta_ttf', 200)->nullable();
            $table->string('name_si_ttf', 200)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ta')->nullable();
            $table->text('description_si')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('template_id')->constrained('report_templates')->restrictOnDelete();
            $table->string('data_source_class', 255);
            $table->string('view_path_override', 255)->nullable();
            $table->json('default_params')->nullable();
            $table->string('output_filename_pattern', 255)->nullable();
            $table->enum('render_engine', ['snappy', 'dompdf'])->default('snappy');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('template_id', 'idx_report_definitions_template');
            $table->index(['status', 'render_engine'], 'idx_report_definitions_status_engine');
            $table->index('data_source_class', 'idx_report_definitions_datasource');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_definitions');
    }
};
