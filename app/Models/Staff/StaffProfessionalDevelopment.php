<?php

namespace App\Models\Staff;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffProfessionalDevelopment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'staff_professional_development';

    protected $fillable = [
        'staff_id',
        'course_name',
        'provider',
        'completion_date',
        'duration_hours',
        'certificate_url',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'completion_date' => 'date',
        'duration_hours' => 'int',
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
