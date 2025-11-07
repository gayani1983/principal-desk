<?php

namespace App\Models\Lab;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabDeviceStatusLog extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lab_device_status_logs';

    protected $fillable = [
        'device_id',
        'status',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'reported_by_staff_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(LabDevice::class, 'device_id');
    }

    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'reported_by_staff_id');
    }

    public function repairLog(): HasOne
    {
        return $this->hasOne(LabRepairLog::class, 'status_log_id');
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
