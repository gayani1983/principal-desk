<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffGrowthGoal extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_growth_goals';

    protected $fillable = [
        'staff_id',
        'appraisal_id',
        'goal_description',
        'target_completion_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'target_completion_date' => 'date',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(StaffPerformanceAppraisal::class, 'appraisal_id');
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
