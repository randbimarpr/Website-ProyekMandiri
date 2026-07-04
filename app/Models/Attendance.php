<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['student_id', 'date', 'status', 'notes'])]
class Attendance extends Model
{
    // The student this attendance record belongs to
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
