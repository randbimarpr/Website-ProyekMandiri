<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'identity_number', 'role', 'avatar', 'phone', 'address', 'gender'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    
    // Students belong to many classrooms
    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_student', 'student_id', 'classroom_id');
    }

    // Students have many grades
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    // Students have many attendances
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    // Teachers teach many subjects
    public function subjects()
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    // Teachers manage a classroom as homeroom teacher
    public function homeroomClassroom()
    {
        return $this->hasOne(Classroom::class, 'homeroom_teacher_id');
    }

    // Announcements written by users
    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }
}
