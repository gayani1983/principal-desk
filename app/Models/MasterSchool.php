<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSchool extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'master_schools';

    protected $fillable = [
        'school_code',
        'name_en',
        'name_ta',
        'name_si',
        'name_ta_ttf',
        'name_si_ttf',
        'address_en',
        'address_ta',
        'address_si',
        'address_ta_ttf',
        'address_si_ttf',
        'phone',
        'email',
        'website',
        'logo_url',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relations to user audit fields.
     */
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

    /**
     * Scope: only active schools.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Simple helper to return name by locale (falls back to name_en).
     */
    public function getNameByLocale(string $locale = 'en'): ?string
    {
        $col = 'name_'.$locale;

        return $this->{$col} ?: $this->name_en;
    }
}
