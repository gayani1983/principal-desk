<?php

namespace App\Models\ScienceLab;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScienceLabStaffAssignment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'science_lab_staff_assignments';

    protected $fillable = [
        'staff_id',
        'role_en',
        'role_ta_uni',
        'role_si_uni',
        'role_ta_ttf',
        'role_si_ttf',
        'assigned_date',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'assigned_date' => 'date',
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
