<?php

namespace App\Models\Plan;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanDataSource extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'plan_data_sources';

    protected $fillable = [
        'data_source_code',
        'name_en',
        'name_ta',
        'name_si',
        'name_ta_ttf',
        'name_si_ttf',
        'description_en',
        'description_ta',
        'description_si',
        'description_ta_ttf',
        'description_si_ttf',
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

    public function outcomes(): BelongsToMany
    {
        return $this->belongsToMany(PlanOutcome::class, 'plan_outcome_data_source', 'data_source_id', 'outcome_id')
            ->withTimestamps();
    }

    public function outputs(): BelongsToMany
    {
        return $this->belongsToMany(PlanOutput::class, 'plan_output_data_source', 'data_source_id', 'output_id')
            ->withTimestamps();
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(PlanActivity::class, 'plan_activity_data_source', 'data_source_id', 'activity_id')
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
