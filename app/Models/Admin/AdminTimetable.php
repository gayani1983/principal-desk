<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterResource;
use App\Models\MasterStaff;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminTimetable extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_timetables';

    protected $fillable = [
        'class_allocation_id',
        'subject_id',
        'staff_id',
        'period_time_slot_id',
        'room_id',
        'week_day',
        'version',
        'academic_year_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'week_day' => 'int',
        'version' => 'int',
    ];

    protected $attributes = [
        'version' => 1,
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeForVersion($query, int $version)
    {
        return $query->where('version', $version);
    }

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class);
    }

    public function periodTimeSlot(): BelongsTo
    {
        return $this->belongsTo(AdminPeriodTimeSlot::class, 'period_time_slot_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(MasterResource::class, 'room_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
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
