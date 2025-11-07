<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationField extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_fields';

    protected $fillable = [
        'field_number',
        'name_en',
        'name_si',
        'name_ta',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function standards(): HasMany
    {
        return $this->hasMany(EvaluationStandard::class, 'evaluation_field_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(EvaluationQuestion::class, 'evaluation_field_id');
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
