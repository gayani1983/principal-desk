<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_vaccinations', function (Blueprint $table): void {
            if (! Schema::hasColumn('student_vaccinations', 'name_en')) {
                $table->string('name_en', 191)->default('')->after('student_id');
                $table->string('name_ta_uni', 191)->nullable()->after('name_en');
                $table->string('name_si_uni', 191)->nullable()->after('name_ta_uni');
                $table->string('name_ta_ttf', 191)->nullable()->after('name_si_uni');
                $table->string('name_si_ttf', 191)->nullable()->after('name_ta_ttf');
            }

            if (! Schema::hasColumn('student_vaccinations', 'where_taken_en')) {
                $table->string('where_taken_en', 191)->nullable()->after('date_taken');
                $table->string('where_taken_ta_uni', 191)->nullable()->after('where_taken_en');
                $table->string('where_taken_si_uni', 191)->nullable()->after('where_taken_ta_uni');
                $table->string('where_taken_ta_ttf', 191)->nullable()->after('where_taken_si_uni');
                $table->string('where_taken_si_ttf', 191)->nullable()->after('where_taken_ta_ttf');
            }
        });

        DB::table('student_vaccinations')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_vaccinations')
                        ->where('id', $record->id)
                        ->update([
                            'name_en' => $record->name ?? '',
                            'where_taken_en' => $record->where_taken,
                        ]);
                }
            });

        Schema::table('student_vaccinations', function (Blueprint $table): void {
            if (Schema::hasColumn('student_vaccinations', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('student_vaccinations', 'where_taken')) {
                $table->dropColumn('where_taken');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_vaccinations', function (Blueprint $table): void {
            $table->string('name', 191)->after('student_id');
            $table->string('where_taken', 191)->nullable()->after('date_taken');
        });

        DB::table('student_vaccinations')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_vaccinations')
                        ->where('id', $record->id)
                        ->update([
                            'name' => $record->name_en,
                            'where_taken' => $record->where_taken_en,
                        ]);
                }
            });

        Schema::table('student_vaccinations', function (Blueprint $table): void {
            $table->dropColumn([
                'name_en',
                'name_ta_uni',
                'name_si_uni',
                'name_ta_ttf',
                'name_si_ttf',
                'where_taken_en',
                'where_taken_ta_uni',
                'where_taken_si_uni',
                'where_taken_ta_ttf',
                'where_taken_si_ttf',
            ]);
        });
    }
};
