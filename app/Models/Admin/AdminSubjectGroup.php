<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminSubjectGroup extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_subject_groups';

    protected $fillable = [
        'group_code',
        'group_name',
        'academic_year_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Scope subject groups for a given academic year.
     */
    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(AdminSubjectGroupMember::class, 'subject_group_id');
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
