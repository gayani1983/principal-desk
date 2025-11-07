<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_generation_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('report_definitions')->restrictOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('request_params')->nullable();
            $table->unsignedTinyInteger('priority')->default(3);
            $table->enum('status', ['queued', 'processing', 'success', 'failed', 'canceled'])->default('queued');
            $table->enum('engine', ['snappy', 'dompdf'])->nullable();
            $table->enum('output_format', ['pdf', 'csv', 'xlsx', 'zip'])->default('pdf');
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->string('storage_path', 500)->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->unsignedInteger('page_count')->nullable();
            $table->unsignedSmallInteger('attempt_count')->default(0);
            $table->text('last_error')->nullable();
            $table->string('correlation_id', 100)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('definition_id', 'idx_report_generation_jobs_definition');
            $table->index('requested_by', 'idx_report_generation_jobs_requested_by');
            $table->index(['status', 'priority'], 'idx_report_generation_jobs_status_priority');
            $table->index(['queued_at', 'started_at', 'completed_at'], 'idx_report_generation_jobs_times');
            $table->index('correlation_id', 'idx_report_generation_jobs_correlation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_generation_jobs');
    }
};
