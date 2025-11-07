<?php

namespace App\Models\Report;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportGenerationJob extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'report_generation_jobs';

    protected $fillable = [
        'definition_id',
        'requested_by',
        'request_params',
        'priority',
        'status',
        'engine',
        'output_format',
        'queued_at',
        'started_at',
        'completed_at',
        'failed_at',
        'storage_path',
        'file_size_bytes',
        'page_count',
        'attempt_count',
        'last_error',
        'correlation_id',
        'expires_at',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'request_params' => 'array',
        'queued_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function definition(): BelongsTo
    {
        return $this->belongsTo(ReportDefinition::class, 'definition_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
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

    public function scopeQueued($query)
    {
        return $query->where('status', 'queued');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }
}
