<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminCalendarOverride extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_calendar_overrides';

    protected $fillable = [
        'master_academic_year_id',
        'school_type',
        'date',
        'is_school_day',
        'reason_en',
        'reason_ta',
        'reason_si',
        'reason_ta_ttf',
        'reason_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date' => 'date',
        'is_school_day' => 'boolean',
        'school_type' => 'string',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'master_academic_year_id');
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
