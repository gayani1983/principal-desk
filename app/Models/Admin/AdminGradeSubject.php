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

class AdminGradeSubject extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_grade_subjects';

    protected $fillable = [
        'grade_id',
        'subject_id',
        'academic_year_id',
        'is_compulsory',
        'stream_label',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_compulsory' => 'bool',
    ];

    /**
     * Scope active grade-subject mappings.
     */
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

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class);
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
