<?php

namespace App\Models\Plan;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanOutcome extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_outcomes';

    protected $fillable = [
        'impact_id',
        'code',
        'title_en',
        'title_ta',
        'title_si',
        'title_ta_ttf',
        'title_si_ttf',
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

    public function impact(): BelongsTo
    {
        return $this->belongsTo(PlanImpact::class, 'impact_id');
    }

    public function kpis(): BelongsToMany
    {
        return $this->belongsToMany(PlanKpi::class, 'plan_outcome_kpi', 'outcome_id', 'kpi_id')
            ->withTimestamps();
    }

    public function dataSources(): BelongsToMany
    {
        return $this->belongsToMany(PlanDataSource::class, 'plan_outcome_data_source', 'outcome_id', 'data_source_id')
            ->withTimestamps();
    }

    public function risks(): BelongsToMany
    {
        return $this->belongsToMany(PlanRisk::class, 'plan_outcome_risk', 'outcome_id', 'risk_id')
            ->withTimestamps();
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(PlanOutput::class, 'outcome_id');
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
