<?php

namespace App\Models\Admin;

use App\Models\MasterResource;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminSchoolCalender extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_school_calender';

    protected $fillable = [
        'date',
        'type',
        'title_en',
        'title_ta',
        'title_si',
        'title_ta_ttf',
        'title_si_ttf',
        'note',
        'start_time',
        'end_time',
        'organizer_staff_id',
        'venue_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i:s',
        'end_time' => 'datetime:H:i:s',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'organizer_staff_id');
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(MasterResource::class, 'venue_id');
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
