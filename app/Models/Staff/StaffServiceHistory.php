<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffServiceHistory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_service_history';

    protected $fillable = [
        'staff_id',
        'school_name',
        'from_date',
        'to_date',
        'zone',
        'province',
        'scope',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(StaffProject::class, 'service_history_id');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(StaffAchievement::class, 'service_history_id');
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
