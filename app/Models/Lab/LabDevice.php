<?php

namespace App\Models\Lab;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabDevice extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'lab_devices';

    protected $fillable = [
        'device_type_id',
        'device_tag_id',
        'model_name_en',
        'model_name_ta_uni',
        'model_name_si_uni',
        'model_name_ta_ttf',
        'model_name_si_ttf',
        'serial_number',
        'purchase_date',
        'location_en',
        'location_ta_uni',
        'location_si_uni',
        'location_ta_ttf',
        'location_si_ttf',
        'current_status',
        'specifications_en',
        'specifications_ta_uni',
        'specifications_si_uni',
        'specifications_ta_ttf',
        'specifications_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(LabDeviceType::class, 'device_type_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(LabDeviceStatusLog::class, 'device_id');
    }

    public function repairLogs(): HasMany
    {
        return $this->hasMany(LabRepairLog::class, 'device_id');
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
