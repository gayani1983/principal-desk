<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterGrade;
use App\Models\MasterResource;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminClassAllocation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_class_allocations';

    protected $fillable = [
        'class_code',
        'grade_id',
        'academic_year_id',
        'class_name',
        'class_teacher_id',
        'max_students',
        'room_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'max_students' => 'int',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(MasterGrade::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
    }

    public function classTeacher(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'class_teacher_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(MasterResource::class, 'room_id');
    }

    public function classSubjects(): HasMany
    {
        return $this->hasMany(AdminClassSubject::class, 'class_allocation_id');
    }

    public function teacherSubjectAllocations(): HasMany
    {
        return $this->hasMany(AdminTeacherSubjectAllocation::class, 'class_allocation_id');
    }

    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(AdminStudentEnrollment::class, 'class_allocation_id');
    }

    public function timetables(): HasMany
    {
        return $this->hasMany(AdminTimetable::class, 'class_allocation_id');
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
