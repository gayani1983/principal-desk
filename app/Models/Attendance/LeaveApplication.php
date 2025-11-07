<?php

namespace App\Models\Attendance;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveApplication extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'attendance_leave_applications';

    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'leave_reason_id',
        'reason_details_en',
        'reason_details_ta_uni',
        'reason_details_si_uni',
        'reason_details_ta_ttf',
        'reason_details_si_ttf',
        'applied_date',
        'from_date',
        'to_date',
        'is_form_submitted',
        'payment_type',
        'application_status',
        'approved_by_staff_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'applied_date' => 'date',
        'from_date' => 'date',
        'to_date' => 'date',
        'is_form_submitted' => 'bool',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function leaveReason(): BelongsTo
    {
        return $this->belongsTo(LeaveReason::class, 'leave_reason_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'approved_by_staff_id');
    }

    public function staffAttendances(): HasMany
    {
        return $this->hasMany(StaffAttendance::class, 'leave_application_id');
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
