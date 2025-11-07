<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('student_medical_profiles', 'notes_en')) {
            Schema::table('student_medical_profiles', function (Blueprint $table): void {
                $table->text('notes_en')->nullable()->after('blood_group');
                $table->text('notes_ta_uni')->nullable()->after('notes_en');
                $table->text('notes_si_uni')->nullable()->after('notes_ta_uni');
                $table->text('notes_ta_ttf')->nullable()->after('notes_si_uni');
                $table->text('notes_si_ttf')->nullable()->after('notes_ta_ttf');
            });
        }

        DB::table('student_medical_profiles')
            ->orderBy('student_id')
            ->chunkById(100, function ($profiles): void {
                foreach ($profiles as $profile) {
                    DB::table('student_medical_profiles')
                        ->where('student_id', $profile->student_id)
                        ->update([
                            'notes_en' => $profile->notes,
                        ]);
                }
            }, 'student_id');

        if (Schema::hasColumn('student_medical_profiles', 'notes')) {
            Schema::table('student_medical_profiles', function (Blueprint $table): void {
                $table->dropColumn('notes');
            });
        }
    }

    public function down(): void
    {
        Schema::table('student_medical_profiles', function (Blueprint $table): void {
            $table->text('notes')->nullable()->after('blood_group');
        });

        DB::table('student_medical_profiles')
            ->orderBy('student_id')
            ->chunkById(100, function ($profiles): void {
                foreach ($profiles as $profile) {
                    DB::table('student_medical_profiles')
                        ->where('student_id', $profile->student_id)
                        ->update([
                            'notes' => $profile->notes_en,
                        ]);
                }
            }, 'student_id');

        Schema::table('student_medical_profiles', function (Blueprint $table): void {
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
