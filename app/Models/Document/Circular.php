<?php

namespace App\Models\Document;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Circular extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'circulars';

    protected $fillable = [
        'doc_type_id',
        'circular_code',
        'date_issued',
        'title_en',
        'title_ta_ui',
        'title_si_ui',
        'title_ta_ttf',
        'title_si_ttf',
        'signed_by',
        'ministry_id',
        'source_url',
        'is_amended',
        'tags_for_search',
        'summary',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date_issued' => 'date',
        'tags_for_search' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(DocType::class, 'doc_type_id');
    }

    public function ministry(): BelongsTo
    {
        return $this->belongsTo(DocMinistry::class, 'ministry_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(DocLocation::class, 'circular_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(CircularAttachment::class, 'circular_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(DocTag::class, 'circular_tag', 'circular_id', 'doc_tag_id')
            ->withPivot(['created_at', 'created_by']);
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
