<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffAchievement extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_achievements';

    protected $fillable = [
        'staff_id',
        'service_history_id',
        'achievement_type',
        'description',
        'evidence_urls',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'evidence_urls' => 'array',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function serviceHistory(): BelongsTo
    {
        return $this->belongsTo(StaffServiceHistory::class, 'service_history_id');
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
