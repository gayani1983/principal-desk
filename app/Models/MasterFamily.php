<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFamily extends Model
{
    /** @use HasFactory<\Database\Factories\MasterFamilyFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'master_families';

    protected $fillable = [
        'family_code',
        'family_name_en',
        'family_name_ta',
        'family_name_si',
        'family_name_ta_ttf',
        'family_name_si_ttf',
        'contact_name_en',
        'contact_name_ta',
        'contact_name_si',
        'contact_name_ta_ttf',
        'contact_name_si_ttf',
        'contact_phone',
        'contact_email',
        'address_en',
        'address_ta',
        'address_si',
        'address_ta_ttf',
        'address_si_ttf',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(MasterStudent::class, 'family_id');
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
