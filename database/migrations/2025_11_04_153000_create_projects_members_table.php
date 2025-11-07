<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects_members')) {
            return;
        }

        Schema::create('projects_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained('projects_main')->cascadeOnDelete();
            $table->string('member_type', 191)->comment('e.g., App\\Models\\Master\\MasterStaff');
            $table->unsignedBigInteger('member_id');
            $table->string('role_in_project', 191)->nullable()->comment('e.g., Team Lead, Member, Observer');

            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['project_id', 'member_type', 'member_id'], 'uk_projects_members_project_member');
            $table->index(['member_type', 'member_id'], 'idx_projects_members_polymorphic_member');
            $table->index('deleted_at', 'idx_projects_members_deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects_members');
    }
};
