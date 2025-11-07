<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffTeachingAssignment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_teaching_assignments';

    protected $fillable = [
        'staff_id',
        'school_year',
        'grade',
        'subject',
        'is_document_attached',
        'evidence_url',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_document_attached' => 'bool',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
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
