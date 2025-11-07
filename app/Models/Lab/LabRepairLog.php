<?php

namespace App\Models\Lab;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabRepairLog extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lab_repair_logs';

    protected $fillable = [
        'status_log_id',
        'device_id',
        'sent_to_vendor_en',
        'sent_to_vendor_ta_uni',
        'sent_to_vendor_si_uni',
        'sent_to_vendor_ta_ttf',
        'sent_to_vendor_si_ttf',
        'sent_date',
        'expected_return_date',
        'actual_return_date',
        'repair_cost',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'sent_date' => 'date',
        'expected_return_date' => 'date',
        'actual_return_date' => 'date',
        'repair_cost' => 'decimal:2',
    ];

    public function statusLog(): BelongsTo
    {
        return $this->belongsTo(LabDeviceStatusLog::class, 'status_log_id');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(LabDevice::class, 'device_id');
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
