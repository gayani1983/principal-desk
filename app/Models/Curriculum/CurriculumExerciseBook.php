<?php

namespace App\Models\Curriculum;

use App\Models\MasterAcademicYear;
use App\Models\MasterStudent;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculumExerciseBook extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'curriculum_exercise_books';

    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_year_id',
        'note_date',
        'note_details',
        'class_record_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'note_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterStudent::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class, 'subject_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
    }

    public function classRecord(): BelongsTo
    {
        return $this->belongsTo(CurriculumClassRecord::class, 'class_record_id');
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
