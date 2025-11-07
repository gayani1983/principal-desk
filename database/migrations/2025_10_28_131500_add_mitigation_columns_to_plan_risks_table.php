<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plan_risks', function (Blueprint $table) {
            $table->text('mitigation_en')->nullable()->after('description_si_ttf');
            $table->text('mitigation_ta')->nullable()->after('mitigation_en');
            $table->text('mitigation_si')->nullable()->after('mitigation_ta');
            $table->text('mitigation_ta_ttf')->nullable()->after('mitigation_si');
            $table->text('mitigation_si_ttf')->nullable()->after('mitigation_ta_ttf');
        });
    }

    public function down(): void
    {
        Schema::table('plan_risks', function (Blueprint $table) {
            $table->dropColumn([
                'mitigation_en',
                'mitigation_ta',
                'mitigation_si',
                'mitigation_ta_ttf',
                'mitigation_si_ttf',
            ]);
        });
    }
};
