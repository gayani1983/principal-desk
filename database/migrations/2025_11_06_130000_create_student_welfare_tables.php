<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_achievements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->date('date_achieved');
            $table->enum('type', ['Academic', 'Sports', 'Arts', 'Leadership', 'Community Service', 'Other']);
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->string('certificate_url', 2048)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'date_achieved']);
        });

        Schema::create('student_projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->string('project_name', 191);
            $table->date('date_completed')->nullable();
            $table->enum('status', ['In Progress', 'Completed', 'On Hold'])->default('In Progress');
            $table->text('description')->nullable();
            $table->string('project_url', 2048)->nullable();
            $table->string('team_members', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_projects');
        Schema::dropIfExists('student_achievements');
    }
};
