<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterResource;
use App\Models\MasterSchool;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminEvent extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_events';

    protected $fillable = [
        'event_code',
        'school_id',
        'academic_year_id',
        'title',
        'description',
        'event_date',
        'event_time',
        'end_time',
        'all_day',
        'venue_id',
        'organizer_staff_id',
        'responsibility',
        'event_type',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'all_day' => 'bool',
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(MasterSchool::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(MasterResource::class, 'venue_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'organizer_staff_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(AdminEventParticipant::class, 'event_id');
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
