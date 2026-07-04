<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['student_id', 'subject_id', 'academic_year', 'semester', 'daily_grade', 'uts', 'uas', 'final_grade', 'notes'])]
class Grade extends Model
{
    // The student this grade belongs to
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // The subject of this grade
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
