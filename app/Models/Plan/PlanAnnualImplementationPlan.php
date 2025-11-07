<?php

namespace App\Models\Plan;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanAnnualImplementationPlan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_annual_implementation_plans';

    protected $fillable = [
        'academic_year_id',
        'plan_thrust_area_id',
        'plan_component_id',
        'plan_impact_id',
        'plan_outcome_id',
        'plan_output_id',
        'plan_activity_id',
        'objective_summary',
        'timeframe_t1',
        'timeframe_t2',
        'timeframe_t3',
        'physical_target',
        'fund_source_id',
        'expenditure_code',
        'amount_recurrent',
        'amount_capital',
        'amount_total',
        'responsibility',
        'kpi_id',
        'review_data_source_id',
        'status',
        'notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'timeframe_t1' => 'boolean',
        'timeframe_t2' => 'boolean',
        'timeframe_t3' => 'boolean',
        'physical_target' => 'decimal:2',
        'amount_recurrent' => 'decimal:2',
        'amount_capital' => 'decimal:2',
        'amount_total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function thrustArea(): BelongsTo
    {
        return $this->belongsTo(PlanThrustArea::class, 'plan_thrust_area_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(PlanComponent::class, 'plan_component_id');
    }

    public function impact(): BelongsTo
    {
        return $this->belongsTo(PlanImpact::class, 'plan_impact_id');
    }

    public function outcome(): BelongsTo
    {
        return $this->belongsTo(PlanOutcome::class, 'plan_outcome_id');
    }

    public function output(): BelongsTo
    {
        return $this->belongsTo(PlanOutput::class, 'plan_output_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(PlanActivity::class, 'plan_activity_id');
    }

    public function fundSource(): BelongsTo
    {
        return $this->belongsTo(PlanIncomeSource::class, 'fund_source_id');
    }

    public function kpi(): BelongsTo
    {
        return $this->belongsTo(PlanKpi::class, 'kpi_id');
    }

    public function reviewDataSource(): BelongsTo
    {
        return $this->belongsTo(PlanDataSource::class, 'review_data_source_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
