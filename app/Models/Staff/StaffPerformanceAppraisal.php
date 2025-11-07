<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffPerformanceAppraisal extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_performance_appraisals';

    protected $fillable = [
        'staff_id',
        'review_year',
        'reviewer_staff_id',
        'overall_rating',
        'strengths_summary',
        'areas_for_growth',
        'review_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'review_date' => 'date',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'reviewer_staff_id');
    }

    public function growthGoals(): HasMany
    {
        return $this->hasMany(StaffGrowthGoal::class, 'appraisal_id');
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
