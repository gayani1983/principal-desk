<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_projects', function (Blueprint $table): void {
            if (! Schema::hasColumn('student_projects', 'project_name_en')) {
                $table->string('project_name_en', 191)->default('')->after('student_id');
                $table->string('project_name_ta_uni', 191)->nullable()->after('project_name_en');
                $table->string('project_name_si_uni', 191)->nullable()->after('project_name_ta_uni');
                $table->string('project_name_ta_ttf', 191)->nullable()->after('project_name_si_uni');
                $table->string('project_name_si_ttf', 191)->nullable()->after('project_name_ta_ttf');
            }

            if (! Schema::hasColumn('student_projects', 'description_en')) {
                $table->text('description_en')->nullable()->after('status');
                $table->text('description_ta_uni')->nullable()->after('description_en');
                $table->text('description_si_uni')->nullable()->after('description_ta_uni');
                $table->text('description_ta_ttf')->nullable()->after('description_si_uni');
                $table->text('description_si_ttf')->nullable()->after('description_ta_ttf');
            }
        });

        DB::table('student_projects')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_projects')
                        ->where('id', $record->id)
                        ->update([
                            'project_name_en' => $record->project_name ?? '',
                            'description_en' => $record->description,
                        ]);
                }
            });

        Schema::table('student_projects', function (Blueprint $table): void {
            if (Schema::hasColumn('student_projects', 'project_name')) {
                $table->dropColumn('project_name');
            }

            if (Schema::hasColumn('student_projects', 'description')) {
                $table->dropColumn('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_projects', function (Blueprint $table): void {
            $table->string('project_name', 191)->after('student_id');
            $table->text('description')->nullable()->after('status');
        });

        DB::table('student_projects')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_projects')
                        ->where('id', $record->id)
                        ->update([
                            'project_name' => $record->project_name_en,
                            'description' => $record->description_en,
                        ]);
                }
            });

        Schema::table('student_projects', function (Blueprint $table): void {
            $table->dropColumn([
                'project_name_en',
                'project_name_ta_uni',
                'project_name_si_uni',
                'project_name_ta_ttf',
                'project_name_si_ttf',
                'description_en',
                'description_ta_uni',
                'description_si_uni',
                'description_ta_ttf',
                'description_si_ttf',
            ]);
        });
    }
};
