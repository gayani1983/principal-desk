<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminStudentEnrollment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_student_enrollments';

    protected $fillable = [
        'student_id',
        'class_allocation_id',
        'academic_year_id',
        'enrollment_date',
        'exit_date',
        'exit_reason',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'exit_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'enrolled');
    }

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterStudent::class);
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
