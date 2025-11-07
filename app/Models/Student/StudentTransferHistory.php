<?php

namespace App\Models\Student;

use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentTransferHistory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'student_transfer_history';

    protected $fillable = [
        'student_id',
        'previous_school_name',
        'date_left',
        'reason_for_leaving',
        'records_url',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date_left' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterStudent::class, 'student_id');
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
