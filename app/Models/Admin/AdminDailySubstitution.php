<?php

namespace App\Models\Admin;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminDailySubstitution extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_daily_substitutions';

    protected $fillable = [
        'substitution_date',
        'class_allocation_id',
        'period_time_slot_id',
        'original_staff_id',
        'substitute_staff_id',
        'reason',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'substitution_date' => 'date',
    ];

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
    }

    public function periodTimeSlot(): BelongsTo
    {
        return $this->belongsTo(AdminPeriodTimeSlot::class, 'period_time_slot_id');
    }

    public function originalStaff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'original_staff_id');
    }

    public function substituteStaff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'substitute_staff_id');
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
