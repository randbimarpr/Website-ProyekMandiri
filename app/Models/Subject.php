<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'code', 'teacher_id'])]
class Subject extends Model
{
    // The teacher who teaches this subject
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Schedules associated with this subject
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Grades for this subject
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
