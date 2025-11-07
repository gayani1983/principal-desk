<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_transfer_history', function (Blueprint $table): void {
            if (! Schema::hasColumn('student_transfer_history', 'previous_school_name_en')) {
                $table->string('previous_school_name_en', 255)->default('')->after('student_id');
                $table->string('previous_school_name_ta_uni', 255)->nullable()->after('previous_school_name_en');
                $table->string('previous_school_name_si_uni', 255)->nullable()->after('previous_school_name_ta_uni');
                $table->string('previous_school_name_ta_ttf', 255)->nullable()->after('previous_school_name_si_uni');
                $table->string('previous_school_name_si_ttf', 255)->nullable()->after('previous_school_name_ta_ttf');
            }

            if (! Schema::hasColumn('student_transfer_history', 'reason_for_leaving_en')) {
                $table->text('reason_for_leaving_en')->nullable()->after('date_left');
                $table->text('reason_for_leaving_ta_uni')->nullable()->after('reason_for_leaving_en');
                $table->text('reason_for_leaving_si_uni')->nullable()->after('reason_for_leaving_ta_uni');
                $table->text('reason_for_leaving_ta_ttf')->nullable()->after('reason_for_leaving_si_uni');
                $table->text('reason_for_leaving_si_ttf')->nullable()->after('reason_for_leaving_ta_ttf');
            }
        });

        DB::table('student_transfer_history')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_transfer_history')
                        ->where('id', $record->id)
                        ->update([
                            'previous_school_name_en' => $record->previous_school_name ?? '',
                            'reason_for_leaving_en' => $record->reason_for_leaving,
                        ]);
                }
            });

        Schema::table('student_transfer_history', function (Blueprint $table): void {
            if (Schema::hasColumn('student_transfer_history', 'previous_school_name')) {
                $table->dropColumn('previous_school_name');
            }

            if (Schema::hasColumn('student_transfer_history', 'reason_for_leaving')) {
                $table->dropColumn('reason_for_leaving');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_transfer_history', function (Blueprint $table): void {
            $table->string('previous_school_name', 255)->after('student_id');
            $table->text('reason_for_leaving')->nullable()->after('date_left');
        });

        DB::table('student_transfer_history')
            ->orderBy('id')
            ->chunkById(100, function ($records): void {
                foreach ($records as $record) {
                    DB::table('student_transfer_history')
                        ->where('id', $record->id)
                        ->update([
                            'previous_school_name' => $record->previous_school_name_en,
                            'reason_for_leaving' => $record->reason_for_leaving_en,
                        ]);
                }
            });

        Schema::table('student_transfer_history', function (Blueprint $table): void {
            $table->dropColumn([
                'previous_school_name_en',
                'previous_school_name_ta_uni',
                'previous_school_name_si_uni',
                'previous_school_name_ta_ttf',
                'previous_school_name_si_ttf',
                'reason_for_leaving_en',
                'reason_for_leaving_ta_uni',
                'reason_for_leaving_si_uni',
                'reason_for_leaving_ta_ttf',
                'reason_for_leaving_si_ttf',
            ]);
        });
    }
};
