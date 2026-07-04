<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['classroom_id', 'subject_id', 'day', 'start_time', 'end_time', 'room'])]
class Schedule extends Model
{
    // Classroom of this schedule
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Subject of this schedule
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
