<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_health_checks', function (Blueprint $table): void {
            if (! Schema::hasColumn('student_health_checks', 'notes_en')) {
                $table->text('notes_en')->nullable()->after('notes');
                $table->text('notes_ta_uni')->nullable()->after('notes_en');
                $table->text('notes_si_uni')->nullable()->after('notes_ta_uni');
                $table->text('notes_ta_ttf')->nullable()->after('notes_si_uni');
                $table->text('notes_si_ttf')->nullable()->after('notes_ta_ttf');
            }
        });

        DB::table('student_health_checks')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_health_checks')
                        ->where('id', $record->id)
                        ->update([
                            'notes_en' => $record->notes,
                        ]);
                }
            });

        Schema::table('student_health_checks', function (Blueprint $table): void {
            if (Schema::hasColumn('student_health_checks', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_health_checks', function (Blueprint $table): void {
            $table->text('notes')->nullable()->after('weight_kg');
        });

        DB::table('student_health_checks')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_health_checks')
                        ->where('id', $record->id)
                        ->update([
                            'notes' => $record->notes_en,
                        ]);
                }
            });

        Schema::table('student_health_checks', function (Blueprint $table): void {
            $table->dropColumn([
                'notes_en',
                'notes_ta_uni',
                'notes_si_uni',
                'notes_ta_ttf',
                'notes_si_ttf',
            ]);
        });
    }
};
