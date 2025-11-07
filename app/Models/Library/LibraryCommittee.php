<?php

namespace App\Models\Library;

use App\Models\MasterAcademicYear;
use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryCommittee extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_committees';

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'role_en',
        'role_ta_uni',
        'role_si_uni',
        'role_ta_ttf',
        'role_si_ttf',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterStudent::class, 'student_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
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
