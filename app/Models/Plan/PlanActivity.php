<?php

namespace App\Models\Plan;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanActivity extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_activities';

    protected $fillable = [
        'output_id',
        'code',
        'title_en',
        'title_ta',
        'title_si',
        'title_ta_ttf',
        'title_si_ttf',
        'expense_code',
        'income_code',
        'responsibility',
        'status',
        'order_no',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function output(): BelongsTo
    {
        return $this->belongsTo(PlanOutput::class, 'output_id');
    }

    public function kpis(): BelongsToMany
    {
        return $this->belongsToMany(PlanKpi::class, 'plan_activity_kpi', 'activity_id', 'kpi_id')
            ->withTimestamps();
    }

    public function dataSources(): BelongsToMany
    {
        return $this->belongsToMany(PlanDataSource::class, 'plan_activity_data_source', 'activity_id', 'data_source_id')
            ->withTimestamps();
    }

    public function risks(): BelongsToMany
    {
        return $this->belongsToMany(PlanRisk::class, 'plan_activity_risk', 'activity_id', 'risk_id')
            ->withTimestamps();
    }

    public function incomeSources(): BelongsToMany
    {
        return $this->belongsToMany(PlanIncomeSource::class, 'plan_activity_income_source', 'activity_id', 'income_source_id')
            ->withTimestamps();
    }

    public function expenseSources(): BelongsToMany
    {
        return $this->belongsToMany(PlanExpenseSource::class, 'plan_activity_expense_source', 'activity_id', 'expense_source_id')
            ->withTimestamps();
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
