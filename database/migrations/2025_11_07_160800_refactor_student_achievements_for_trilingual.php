<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_achievements', function (Blueprint $table): void {
            if (! Schema::hasColumn('student_achievements', 'title_en')) {
                $table->string('title_en', 191)->default('')->after('type');
                $table->string('title_ta_uni', 191)->nullable()->after('title_en');
                $table->string('title_si_uni', 191)->nullable()->after('title_ta_uni');
                $table->string('title_ta_ttf', 191)->nullable()->after('title_si_uni');
                $table->string('title_si_ttf', 191)->nullable()->after('title_ta_ttf');
            }

            if (! Schema::hasColumn('student_achievements', 'description_en')) {
                $table->text('description_en')->nullable()->after('title_si_ttf');
                $table->text('description_ta_uni')->nullable()->after('description_en');
                $table->text('description_si_uni')->nullable()->after('description_ta_uni');
                $table->text('description_ta_ttf')->nullable()->after('description_si_uni');
                $table->text('description_si_ttf')->nullable()->after('description_ta_ttf');
            }
        });

        DB::table('student_achievements')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_achievements')
                        ->where('id', $record->id)
                        ->update([
                            'title_en' => $record->title ?? '',
                            'description_en' => $record->description,
                        ]);
                }
            });

        Schema::table('student_achievements', function (Blueprint $table): void {
            if (Schema::hasColumn('student_achievements', 'title')) {
                $table->dropColumn('title');
            }

            if (Schema::hasColumn('student_achievements', 'description')) {
                $table->dropColumn('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_achievements', function (Blueprint $table): void {
            $table->string('title', 191)->after('type');
            $table->text('description')->nullable()->after('title');
        });

        DB::table('student_achievements')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_achievements')
                        ->where('id', $record->id)
                        ->update([
                            'title' => $record->title_en,
                            'description' => $record->description_en,
                        ]);
                }
            });

        Schema::table('student_achievements', function (Blueprint $table): void {
            $table->dropColumn([
                'title_en',
                'title_ta_uni',
                'title_si_uni',
                'title_ta_ttf',
                'title_si_ttf',
                'description_en',
                'description_ta_uni',
                'description_si_uni',
                'description_ta_ttf',
                'description_si_ttf',
            ]);
        });
    }
};
