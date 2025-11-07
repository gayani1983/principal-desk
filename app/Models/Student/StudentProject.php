<?php

namespace App\Models\Student;

use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentProject extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'student_projects';

    protected $fillable = [
        'student_id',
        'project_name',
        'date_completed',
        'status',
        'description',
        'project_url',
        'team_members',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date_completed' => 'date',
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
