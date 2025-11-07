<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterCalendarDayTamilSinhala extends Model
{
    use HasFactory;

    protected $table = 'master_calendar_days_tamil_sinhala';

    protected $fillable = [
        'master_academic_year_id',
        'date',
        'day_of_week',
        'is_school_day',
        'day_type',
        'term_number',
        'phase_number',
        'week_of_year',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'date' => 'date',
        'is_school_day' => 'boolean',
        'day_type' => 'string',
        'term_number' => 'integer',
        'phase_number' => 'integer',
        'week_of_year' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'master_academic_year_id');
    }
}
