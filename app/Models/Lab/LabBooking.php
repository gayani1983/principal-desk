<?php

namespace App\Models\Lab;

use App\Models\Admin\AdminTimetable;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabBooking extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lab_bookings';

    protected $fillable = [
        'timetable_id',
        'booked_by_staff_id',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function timetable(): BelongsTo
    {
        return $this->belongsTo(AdminTimetable::class, 'timetable_id');
    }

    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'booked_by_staff_id');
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
