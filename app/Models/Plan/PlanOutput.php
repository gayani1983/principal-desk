<?php

namespace App\Models\Plan;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanOutput extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_outputs';

    protected $fillable = [
        'outcome_id',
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

    public function outcome(): BelongsTo
    {
        return $this->belongsTo(PlanOutcome::class, 'outcome_id');
    }

    public function kpis(): BelongsToMany
    {
        return $this->belongsToMany(PlanKpi::class, 'plan_output_kpi', 'output_id', 'kpi_id')
            ->withTimestamps();
    }

    public function dataSources(): BelongsToMany
    {
        return $this->belongsToMany(PlanDataSource::class, 'plan_output_data_source', 'output_id', 'data_source_id')
            ->withTimestamps();
    }

    public function risks(): BelongsToMany
    {
        return $this->belongsToMany(PlanRisk::class, 'plan_output_risk', 'output_id', 'risk_id')
            ->withTimestamps();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(PlanActivity::class, 'output_id');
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
