<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassroomController;

// Redirect home to dashboard or login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Academic (Schedules, Grades, Subjects)
    Route::prefix('academic')->name('academic.')->group(function () {
        // Schedules
        Route::get('/schedules', [AcademicController::class, 'schedules'])->name('schedules');
        Route::post('/schedules', [AcademicController::class, 'storeSchedule'])->name('schedules.store');
        Route::delete('/schedules/{id}', [AcademicController::class, 'deleteSchedule'])->name('schedules.delete');
        
        // Grades
        Route::get('/grades', [AcademicController::class, 'grades'])->name('grades');
        Route::get('/grades/input/{classId}/{subjectId}', [AcademicController::class, 'inputGrades'])->name('grades.input');
        Route::post('/grades/input/{classId}/{subjectId}', [AcademicController::class, 'storeGrades'])->name('grades.store');
        Route::get('/grades/view-student/{studentId}', [AcademicController::class, 'viewStudentGrades'])->name('grades.view-student');

        // Subjects
        Route::get('/subjects', [AcademicController::class, 'subjects'])->name('subjects');
        Route::post('/subjects', [AcademicController::class, 'storeSubject'])->name('subjects.store');
        Route::delete('/subjects/{id}', [AcademicController::class, 'deleteSubject'])->name('subjects.delete');
    });

    // 2. Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/input/{classId}', [AttendanceController::class, 'inputAttendance'])->name('input');
        Route::post('/input/{classId}', [AttendanceController::class, 'storeAttendance'])->name('store');
        Route::get('/view-student/{studentId}', [AttendanceController::class, 'viewStudentAttendance'])->name('view-student');
    });

    // 3. Announcements
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/show/{id}', [AnnouncementController::class, 'show'])->name('show');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::delete('/{id}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    // 4. Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password');
    });

    // 5. Admin-only Management
    Route::middleware(['can:is-admin'])->group(function () {
        // Users CRUD
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Classrooms CRUD
        Route::get('/admin/classrooms', [ClassroomController::class, 'index'])->name('admin.classrooms.index');
        Route::post('/admin/classrooms', [ClassroomController::class, 'store'])->name('admin.classrooms.store');
        Route::put('/admin/classrooms/{id}', [ClassroomController::class, 'update'])->name('admin.classrooms.update');
        Route::delete('/admin/classrooms/{id}', [ClassroomController::class, 'destroy'])->name('admin.classrooms.destroy');
        Route::get('/admin/classrooms/{id}/students', [ClassroomController::class, 'editStudents'])->name('admin.classrooms.students');
        Route::post('/admin/classrooms/{id}/students', [ClassroomController::class, 'updateStudents'])->name('admin.classrooms.students.update');
    });
});
