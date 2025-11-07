<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects_main', function (Blueprint $table): void {
            $table->enum('participation_mode', ['individual', 'group'])
                ->default('individual')
                ->after('status');
            $table->enum('participant_category', ['students', 'teachers', 'mixed', 'external'])
                ->default('students')
                ->after('participation_mode');
        });

        Schema::table('projects_members', function (Blueprint $table): void {
            $table->boolean('is_group_leader')
                ->default(false)
                ->after('role_in_project');
        });
    }

    public function down(): void
    {
        Schema::table('projects_members', function (Blueprint $table): void {
            $table->dropColumn('is_group_leader');
        });

        Schema::table('projects_main', function (Blueprint $table): void {
            $table->dropColumn(['participation_mode', 'participant_category']);
        });
    }
};
