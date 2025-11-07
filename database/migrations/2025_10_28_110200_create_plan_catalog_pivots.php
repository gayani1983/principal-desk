<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $this->createPivotTables();

        if (Schema::hasColumn('plan_outcomes', 'kpi_id')) {
            DB::table('plan_outcomes')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                $kpiRows = [];
                $dataSourceRows = [];
                $riskRows = [];

                foreach ($rows as $row) {
                    if (! empty($row->kpi_id)) {
                        $kpiRows[] = [
                            'outcome_id' => $row->id,
                            'kpi_id' => $row->kpi_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->data_source_id)) {
                        $dataSourceRows[] = [
                            'outcome_id' => $row->id,
                            'data_source_id' => $row->data_source_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->risk_id)) {
                        $riskRows[] = [
                            'outcome_id' => $row->id,
                            'risk_id' => $row->risk_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (! empty($kpiRows)) {
                    DB::table('plan_outcome_kpi')->upsert($kpiRows, ['outcome_id', 'kpi_id'], ['updated_at']);
                }

                if (! empty($dataSourceRows)) {
                    DB::table('plan_outcome_data_source')->upsert($dataSourceRows, ['outcome_id', 'data_source_id'], ['updated_at']);
                }

                if (! empty($riskRows)) {
                    DB::table('plan_outcome_risk')->upsert($riskRows, ['outcome_id', 'risk_id'], ['updated_at']);
                }
            });
        }

        if (Schema::hasColumn('plan_outputs', 'kpi_id')) {
            DB::table('plan_outputs')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                $kpiRows = [];
                $dataSourceRows = [];
                $riskRows = [];

                foreach ($rows as $row) {
                    if (! empty($row->kpi_id)) {
                        $kpiRows[] = [
                            'output_id' => $row->id,
                            'kpi_id' => $row->kpi_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->data_source_id)) {
                        $dataSourceRows[] = [
                            'output_id' => $row->id,
                            'data_source_id' => $row->data_source_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->risk_id)) {
                        $riskRows[] = [
                            'output_id' => $row->id,
                            'risk_id' => $row->risk_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (! empty($kpiRows)) {
                    DB::table('plan_output_kpi')->upsert($kpiRows, ['output_id', 'kpi_id'], ['updated_at']);
                }

                if (! empty($dataSourceRows)) {
                    DB::table('plan_output_data_source')->upsert($dataSourceRows, ['output_id', 'data_source_id'], ['updated_at']);
                }

                if (! empty($riskRows)) {
                    DB::table('plan_output_risk')->upsert($riskRows, ['output_id', 'risk_id'], ['updated_at']);
                }
            });
        }

        if (Schema::hasColumn('plan_activities', 'kpi_id')) {
            DB::table('plan_activities')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                $kpiRows = [];
                $dataSourceRows = [];
                $riskRows = [];
                $incomeRows = [];
                $expenseRows = [];

                foreach ($rows as $row) {
                    if (! empty($row->kpi_id)) {
                        $kpiRows[] = [
                            'activity_id' => $row->id,
                            'kpi_id' => $row->kpi_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->data_source_id)) {
                        $dataSourceRows[] = [
                            'activity_id' => $row->id,
                            'data_source_id' => $row->data_source_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->risk_id)) {
                        $riskRows[] = [
                            'activity_id' => $row->id,
                            'risk_id' => $row->risk_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->income_source_id)) {
                        $incomeRows[] = [
                            'activity_id' => $row->id,
                            'income_source_id' => $row->income_source_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (! empty($row->expense_source_id)) {
                        $expenseRows[] = [
                            'activity_id' => $row->id,
                            'expense_source_id' => $row->expense_source_id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if (! empty($kpiRows)) {
                    DB::table('plan_activity_kpi')->upsert($kpiRows, ['activity_id', 'kpi_id'], ['updated_at']);
                }

                if (! empty($dataSourceRows)) {
                    DB::table('plan_activity_data_source')->upsert($dataSourceRows, ['activity_id', 'data_source_id'], ['updated_at']);
                }

                if (! empty($riskRows)) {
                    DB::table('plan_activity_risk')->upsert($riskRows, ['activity_id', 'risk_id'], ['updated_at']);
                }

                if (! empty($incomeRows)) {
                    DB::table('plan_activity_income_source')->upsert($incomeRows, ['activity_id', 'income_source_id'], ['updated_at']);
                }

                if (! empty($expenseRows)) {
                    DB::table('plan_activity_expense_source')->upsert($expenseRows, ['activity_id', 'expense_source_id'], ['updated_at']);
                }
            });
        }

        if (Schema::hasColumn('plan_outcomes', 'kpi_id')) {
            Schema::table('plan_outcomes', function (Blueprint $table) {
                $table->dropForeign('fk_plan_outcomes_kpi');
                $table->dropForeign('fk_plan_outcomes_data_source');
                $table->dropForeign('fk_plan_outcomes_risk');
                $table->dropIndex('idx_plan_outcome_kpi');
                $table->dropIndex('idx_plan_outcome_data_source');
                $table->dropIndex('idx_plan_outcome_risk');
                $table->dropColumn(['kpi_id', 'data_source_id', 'risk_id']);
            });
        }

        if (Schema::hasColumn('plan_outputs', 'kpi_id')) {
            Schema::table('plan_outputs', function (Blueprint $table) {
                $table->dropForeign('fk_plan_outputs_kpi');
                $table->dropForeign('fk_plan_outputs_data_source');
                $table->dropForeign('fk_plan_outputs_risk');
                $table->dropIndex('idx_plan_output_kpi');
                $table->dropIndex('idx_plan_output_data_source');
                $table->dropIndex('idx_plan_output_risk');
                $table->dropColumn(['kpi_id', 'data_source_id', 'risk_id']);
            });
        }

        if (Schema::hasColumn('plan_activities', 'kpi_id')) {
            Schema::table('plan_activities', function (Blueprint $table) {
                $table->dropForeign('fk_plan_activities_kpi');
                $table->dropForeign('fk_plan_activities_data_source');
                $table->dropForeign('fk_plan_activities_risk');
                $table->dropForeign('fk_plan_activities_income_source');
                $table->dropForeign('fk_plan_activities_expense_source');
                $table->dropIndex('idx_plan_activity_kpi');
                $table->dropIndex('idx_plan_activity_data_source');
                $table->dropIndex('idx_plan_activity_risk');
                $table->dropIndex('idx_plan_activity_income');
                $table->dropIndex('idx_plan_activity_expense');
                $table->dropColumn([
                    'kpi_id',
                    'data_source_id',
                    'risk_id',
                    'income_source_id',
                    'expense_source_id',
                ]);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('plan_outcomes', 'kpi_id')) {
            Schema::table('plan_outcomes', function (Blueprint $table) {
                $table->unsignedBigInteger('kpi_id')->nullable()->after('impact_id');
                $table->unsignedBigInteger('data_source_id')->nullable()->after('kpi_id');
                $table->unsignedBigInteger('risk_id')->nullable()->after('data_source_id');
                $table->index('kpi_id', 'idx_plan_outcome_kpi');
                $table->index('data_source_id', 'idx_plan_outcome_data_source');
                $table->index('risk_id', 'idx_plan_outcome_risk');
                $table->foreign('kpi_id', 'fk_plan_outcomes_kpi')->references('id')->on('plan_kpis')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('data_source_id', 'fk_plan_outcomes_data_source')->references('id')->on('plan_data_sources')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('risk_id', 'fk_plan_outcomes_risk')->references('id')->on('plan_risks')->cascadeOnUpdate()->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('plan_outputs', 'kpi_id')) {
            Schema::table('plan_outputs', function (Blueprint $table) {
                $table->unsignedBigInteger('kpi_id')->nullable()->after('outcome_id');
                $table->unsignedBigInteger('data_source_id')->nullable()->after('kpi_id');
                $table->unsignedBigInteger('risk_id')->nullable()->after('data_source_id');
                $table->index('kpi_id', 'idx_plan_output_kpi');
                $table->index('data_source_id', 'idx_plan_output_data_source');
                $table->index('risk_id', 'idx_plan_output_risk');
                $table->foreign('kpi_id', 'fk_plan_outputs_kpi')->references('id')->on('plan_kpis')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('data_source_id', 'fk_plan_outputs_data_source')->references('id')->on('plan_data_sources')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('risk_id', 'fk_plan_outputs_risk')->references('id')->on('plan_risks')->cascadeOnUpdate()->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('plan_activities', 'kpi_id')) {
            Schema::table('plan_activities', function (Blueprint $table) {
                $table->unsignedBigInteger('kpi_id')->nullable()->after('output_id');
                $table->unsignedBigInteger('data_source_id')->nullable()->after('kpi_id');
                $table->unsignedBigInteger('risk_id')->nullable()->after('data_source_id');
                $table->unsignedBigInteger('income_source_id')->nullable()->after('risk_id');
                $table->unsignedBigInteger('expense_source_id')->nullable()->after('income_source_id');
                $table->index('kpi_id', 'idx_plan_activity_kpi');
                $table->index('data_source_id', 'idx_plan_activity_data_source');
                $table->index('risk_id', 'idx_plan_activity_risk');
                $table->index('income_source_id', 'idx_plan_activity_income');
                $table->index('expense_source_id', 'idx_plan_activity_expense');
                $table->foreign('kpi_id', 'fk_plan_activities_kpi')->references('id')->on('plan_kpis')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('data_source_id', 'fk_plan_activities_data_source')->references('id')->on('plan_data_sources')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('risk_id', 'fk_plan_activities_risk')->references('id')->on('plan_risks')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('income_source_id', 'fk_plan_activities_income_source')->references('id')->on('plan_income_sources')->cascadeOnUpdate()->nullOnDelete();
                $table->foreign('expense_source_id', 'fk_plan_activities_expense_source')->references('id')->on('plan_expense_sources')->cascadeOnUpdate()->nullOnDelete();
            });
        }

        $now = now();

        if (Schema::hasTable('plan_outcome_kpi')) {
            DB::table('plan_outcome_kpi')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outcomes')->where('id', $row->outcome_id)->update(['kpi_id' => $row->kpi_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_outcome_data_source')) {
            DB::table('plan_outcome_data_source')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outcomes')->where('id', $row->outcome_id)->update(['data_source_id' => $row->data_source_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_outcome_risk')) {
            DB::table('plan_outcome_risk')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outcomes')->where('id', $row->outcome_id)->update(['risk_id' => $row->risk_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_output_kpi')) {
            DB::table('plan_output_kpi')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outputs')->where('id', $row->output_id)->update(['kpi_id' => $row->kpi_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_output_data_source')) {
            DB::table('plan_output_data_source')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outputs')->where('id', $row->output_id)->update(['data_source_id' => $row->data_source_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_output_risk')) {
            DB::table('plan_output_risk')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_outputs')->where('id', $row->output_id)->update(['risk_id' => $row->risk_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_activity_kpi')) {
            DB::table('plan_activity_kpi')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_activities')->where('id', $row->activity_id)->update(['kpi_id' => $row->kpi_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_activity_data_source')) {
            DB::table('plan_activity_data_source')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_activities')->where('id', $row->activity_id)->update(['data_source_id' => $row->data_source_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_activity_risk')) {
            DB::table('plan_activity_risk')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_activities')->where('id', $row->activity_id)->update(['risk_id' => $row->risk_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_activity_income_source')) {
            DB::table('plan_activity_income_source')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_activities')->where('id', $row->activity_id)->update(['income_source_id' => $row->income_source_id, 'updated_at' => $now]);
                }
            });
        }

        if (Schema::hasTable('plan_activity_expense_source')) {
            DB::table('plan_activity_expense_source')->orderBy('id')->chunk(200, function ($rows) use ($now) {
                foreach ($rows as $row) {
                    DB::table('plan_activities')->where('id', $row->activity_id)->update(['expense_source_id' => $row->expense_source_id, 'updated_at' => $now]);
                }
            });
        }

        Schema::dropIfExists('plan_activity_expense_source');
        Schema::dropIfExists('plan_activity_income_source');
        Schema::dropIfExists('plan_activity_risk');
        Schema::dropIfExists('plan_activity_data_source');
        Schema::dropIfExists('plan_activity_kpi');
        Schema::dropIfExists('plan_output_risk');
        Schema::dropIfExists('plan_output_data_source');
        Schema::dropIfExists('plan_output_kpi');
        Schema::dropIfExists('plan_outcome_risk');
        Schema::dropIfExists('plan_outcome_data_source');
        Schema::dropIfExists('plan_outcome_kpi');
        Schema::dropIfExists('plan_impact_risk');
        Schema::dropIfExists('plan_impact_data_source');
        Schema::dropIfExists('plan_impact_kpi');
    }

    private function createPivotTables(): void
    {
        if (! Schema::hasTable('plan_impact_kpi')) {
            Schema::create('plan_impact_kpi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('impact_id')->constrained('plan_impacts')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('kpi_id')->constrained('plan_kpis')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['impact_id', 'kpi_id'], 'uk_plan_impact_kpi');
            });
        }

        if (! Schema::hasTable('plan_impact_data_source')) {
            Schema::create('plan_impact_data_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('impact_id')->constrained('plan_impacts')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('data_source_id')->constrained('plan_data_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['impact_id', 'data_source_id'], 'uk_plan_impact_data_source');
            });
        }

        if (! Schema::hasTable('plan_impact_risk')) {
            Schema::create('plan_impact_risk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('impact_id')->constrained('plan_impacts')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('risk_id')->constrained('plan_risks')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['impact_id', 'risk_id'], 'uk_plan_impact_risk');
            });
        }

        if (! Schema::hasTable('plan_outcome_kpi')) {
            Schema::create('plan_outcome_kpi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('outcome_id')->constrained('plan_outcomes')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('kpi_id')->constrained('plan_kpis')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['outcome_id', 'kpi_id'], 'uk_plan_outcome_kpi');
            });
        }

        if (! Schema::hasTable('plan_outcome_data_source')) {
            Schema::create('plan_outcome_data_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('outcome_id')->constrained('plan_outcomes')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('data_source_id')->constrained('plan_data_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['outcome_id', 'data_source_id'], 'uk_plan_outcome_data_source');
            });
        }

        if (! Schema::hasTable('plan_outcome_risk')) {
            Schema::create('plan_outcome_risk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('outcome_id')->constrained('plan_outcomes')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('risk_id')->constrained('plan_risks')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['outcome_id', 'risk_id'], 'uk_plan_outcome_risk');
            });
        }

        if (! Schema::hasTable('plan_output_kpi')) {
            Schema::create('plan_output_kpi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('output_id')->constrained('plan_outputs')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('kpi_id')->constrained('plan_kpis')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['output_id', 'kpi_id'], 'uk_plan_output_kpi');
            });
        }

        if (! Schema::hasTable('plan_output_data_source')) {
            Schema::create('plan_output_data_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('output_id')->constrained('plan_outputs')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('data_source_id')->constrained('plan_data_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['output_id', 'data_source_id'], 'uk_plan_output_data_source');
            });
        }

        if (! Schema::hasTable('plan_output_risk')) {
            Schema::create('plan_output_risk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('output_id')->constrained('plan_outputs')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('risk_id')->constrained('plan_risks')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['output_id', 'risk_id'], 'uk_plan_output_risk');
            });
        }

        if (! Schema::hasTable('plan_activity_kpi')) {
            Schema::create('plan_activity_kpi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained('plan_activities')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('kpi_id')->constrained('plan_kpis')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['activity_id', 'kpi_id'], 'uk_plan_activity_kpi');
            });
        }

        if (! Schema::hasTable('plan_activity_data_source')) {
            Schema::create('plan_activity_data_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained('plan_activities')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('data_source_id')->constrained('plan_data_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['activity_id', 'data_source_id'], 'uk_plan_activity_data_source');
            });
        }

        if (! Schema::hasTable('plan_activity_risk')) {
            Schema::create('plan_activity_risk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained('plan_activities')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('risk_id')->constrained('plan_risks')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['activity_id', 'risk_id'], 'uk_plan_activity_risk');
            });
        }

        if (! Schema::hasTable('plan_activity_income_source')) {
            Schema::create('plan_activity_income_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained('plan_activities')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('income_source_id')->constrained('plan_income_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['activity_id', 'income_source_id'], 'uk_plan_activity_income_source');
            });
        }

        if (! Schema::hasTable('plan_activity_expense_source')) {
            Schema::create('plan_activity_expense_source', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained('plan_activities')->cascadeOnUpdate()->cascadeOnDelete();
                $table->foreignId('expense_source_id')->constrained('plan_expense_sources')->cascadeOnUpdate()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['activity_id', 'expense_source_id'], 'uk_plan_activity_expense_source');
            });
        }
    }
};
