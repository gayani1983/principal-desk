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

class AdminSubjectPeriod extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_subject_periods';

    protected $fillable = [
        'subject_id',
        'grade_id',
        'academic_year_id',
        'periods_per_week',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'periods_per_week' => 'int',
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeForGrade($query, int $gradeId)
    {
        return $query->where('grade_id', $gradeId);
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
