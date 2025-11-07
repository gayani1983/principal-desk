<?php

namespace App\Models\Curriculum;

use App\Models\Admin\AdminClassAllocation;
use App\Models\Admin\AdminPeriodTimeSlot;
use App\Models\MasterAcademicYear;
use App\Models\MasterStaff;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculumClassRecord extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'curriculum_class_records';

    protected $fillable = [
        'class_allocation_id',
        'period_time_slot_id',
        'record_date',
        'scheduled_teacher_id',
        'actual_teacher_id',
        'subject_id',
        'academic_year_id',
        'status',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'record_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
    }

    public function periodTimeSlot(): BelongsTo
    {
        return $this->belongsTo(AdminPeriodTimeSlot::class, 'period_time_slot_id');
    }

    public function scheduledTeacher(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'scheduled_teacher_id');
    }

    public function actualTeacher(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'actual_teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class, 'subject_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
    }

    public function exerciseBooks(): HasMany
    {
        return $this->hasMany(CurriculumExerciseBook::class, 'class_record_id');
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
