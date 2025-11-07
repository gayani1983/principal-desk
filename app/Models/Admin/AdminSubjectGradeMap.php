<?php

namespace App\Models\Admin;

use App\Models\MasterGrade;
use App\Models\MasterSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminSubjectGradeMap extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'admin_subject_grade_map';

    protected $fillable = [
        'subject_id',
        'grade_id',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(MasterGrade::class);
    }
}
