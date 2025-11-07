<?php

namespace App\Models\Plan;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanFiveYearPlan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_five_year_plans';

    protected $fillable = [
        'academic_year_id',
        'plan_thrust_area_id',
        'plan_component_id',
        'plan_impact_id',
        'plan_outcome_id',
        'plan_output_id',
        'plan_activity_id',
        'impact_kpi_id',
        'impact_data_source_id',
        'impact_risk_id',
        'outcome_kpi_id',
        'outcome_data_source_id',
        'outcome_risk_id',
        'output_kpi_id',
        'output_data_source_id',
        'output_risk_id',
        'activity_kpi_id',
        'activity_responsibility',
        'physical_target_year_1',
        'physical_target_year_2',
        'physical_target_year_3',
        'physical_target_year_4',
        'physical_target_year_5',
        'financial_target_year_1',
        'financial_target_year_2',
        'financial_target_year_3',
        'financial_target_year_4',
        'financial_target_year_5',
        'status',
        'notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'physical_target_year_1' => 'decimal:2',
        'physical_target_year_2' => 'decimal:2',
        'physical_target_year_3' => 'decimal:2',
        'physical_target_year_4' => 'decimal:2',
        'physical_target_year_5' => 'decimal:2',
        'financial_target_year_1' => 'decimal:2',
        'financial_target_year_2' => 'decimal:2',
        'financial_target_year_3' => 'decimal:2',
        'financial_target_year_4' => 'decimal:2',
        'financial_target_year_5' => 'decimal:2',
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

    public function impactKpi(): BelongsTo
    {
        return $this->belongsTo(PlanKpi::class, 'impact_kpi_id');
    }

    public function impactDataSource(): BelongsTo
    {
        return $this->belongsTo(PlanDataSource::class, 'impact_data_source_id');
    }

    public function impactRisk(): BelongsTo
    {
        return $this->belongsTo(PlanRisk::class, 'impact_risk_id');
    }

    public function outcomeKpi(): BelongsTo
    {
        return $this->belongsTo(PlanKpi::class, 'outcome_kpi_id');
    }

    public function outcomeDataSource(): BelongsTo
    {
        return $this->belongsTo(PlanDataSource::class, 'outcome_data_source_id');
    }

    public function outcomeRisk(): BelongsTo
    {
        return $this->belongsTo(PlanRisk::class, 'outcome_risk_id');
    }

    public function outputKpi(): BelongsTo
    {
        return $this->belongsTo(PlanKpi::class, 'output_kpi_id');
    }

    public function outputDataSource(): BelongsTo
    {
        return $this->belongsTo(PlanDataSource::class, 'output_data_source_id');
    }

    public function outputRisk(): BelongsTo
    {
        return $this->belongsTo(PlanRisk::class, 'output_risk_id');
    }

    public function activityKpi(): BelongsTo
    {
        return $this->belongsTo(PlanKpi::class, 'activity_kpi_id');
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
