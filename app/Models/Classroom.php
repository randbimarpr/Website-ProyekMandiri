<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'academic_year', 'homeroom_teacher_id'])]
class Classroom extends Model
{
    // Homeroom teacher is a User (role: guru)
    public function homeroomTeacher()
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    // Students enrolled in this classroom
    public function students()
    {
        return $this->belongsToMany(User::class, 'classroom_student', 'classroom_id', 'student_id');
    }

    // Schedules for this classroom
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
