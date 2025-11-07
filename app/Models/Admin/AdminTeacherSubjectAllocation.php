<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterStaff;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminTeacherSubjectAllocation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_teacher_subject_allocations';

    protected $fillable = [
        'staff_id',
        'subject_id',
        'class_allocation_id',
        'academic_year_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class);
    }

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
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
