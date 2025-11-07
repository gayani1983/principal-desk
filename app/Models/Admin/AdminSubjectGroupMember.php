<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterGrade;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminSubjectGroupMember extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_subject_group_members';

    protected $fillable = [
        'subject_group_id',
        'subject_id',
        'grade_id',
        'academic_year_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Scope members for a given academic year.
     */
    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(AdminSubjectGroup::class, 'subject_group_id');
    }

    public function subjectGroup(): BelongsTo
    {
        return $this->belongsTo(AdminSubjectGroup::class, 'subject_group_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(MasterGrade::class);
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
