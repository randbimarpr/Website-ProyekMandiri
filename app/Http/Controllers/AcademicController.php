<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Grade;

class AcademicController extends Controller
{
    // ==========================================
    // 1. SCHEDULES
    // ==========================================
    public function schedules()
    {
        $user = Auth::user();
        
        if ($user->role === 'siswa') {
            $classroom = $user->classrooms()->first();
            $schedules = $classroom 
                ? Schedule::where('classroom_id', $classroom->id)->with('subject.teacher')->get()
                : collect();
            return view('academic.schedules.siswa', compact('classroom', 'schedules'));
        } 
        
        if ($user->role === 'guru') {
            $subjects = Subject::where('teacher_id', $user->id)->pluck('id');
            $schedules = Schedule::whereIn('subject_id', $subjects)->with(['classroom', 'subject'])->get();
            return view('academic.schedules.guru', compact('schedules'));
        }

        if ($user->role === 'admin' || $user->role === 'kepala_sekolah') {
            $classrooms = Classroom::with(['schedules.subject.teacher'])->get();
            $teachers = User::where('role', 'guru')->get();
            $subjects = Subject::all();
            return view('academic.schedules.admin', compact('classrooms', 'teachers', 'subjects'));
        }
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'required|string',
        ]);

        Schedule::create($request->only('classroom_id', 'subject_id', 'day', 'start_time', 'end_time', 'room'));

        return back()->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function deleteSchedule($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
        return back()->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    // ==========================================
    // 2. GRADES (NILAI)
    // ==========================================
    public function grades()
    {
        $user = Auth::user();

        if ($user->role === 'siswa') {
            $grades = Grade::where('student_id', $user->id)->with('subject.teacher')->get();
            $avgGrade = $grades->avg('final_grade') ?? 0;
            return view('academic.grades.siswa', compact('grades', 'avgGrade'));
        }

        if ($user->role === 'guru') {
            // Get subjects taught by this teacher
            $subjects = Subject::where('teacher_id', $user->id)->get();
            
            // Get classrooms that have these subjects in their schedule
            $classroomIds = Schedule::whereIn('subject_id', $subjects->pluck('id'))->pluck('classroom_id')->unique();
            $classrooms = Classroom::whereIn('id', $classroomIds)->with('students')->get();

            return view('academic.grades.guru', compact('subjects', 'classrooms'));
        }

        if ($user->role === 'admin' || $user->role === 'kepala_sekolah') {
            $classrooms = Classroom::with('students')->get();
            return view('academic.grades.admin', compact('classrooms'));
        }
    }

    // Show input interface for grades (Guru only)
    public function inputGrades($classId, $subjectId)
    {
        $classroom = Classroom::findOrFail($classId);
        $subject = Subject::findOrFail($subjectId);
        
        // Ensure teacher teaches this subject
        if (Auth::user()->role === 'guru' && $subject->teacher_id !== Auth::id()) {
            abort(403, 'Anda tidak mengampu mata pelajaran ini.');
        }

        $students = $classroom->students;

        // Get existing grades
        $grades = Grade::where('subject_id', $subjectId)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('academic.grades.input', compact('classroom', 'subject', 'students', 'grades'));
    }

    // Save grades (Guru only)
    public function storeGrades(Request $request, $classId, $subjectId)
    {
        $classroom = Classroom::findOrFail($classId);
        $subject = Subject::findOrFail($subjectId);

        if (Auth::user()->role === 'guru' && $subject->teacher_id !== Auth::id()) {
            abort(403, 'Anda tidak mengampu mata pelajaran ini.');
        }

        $gradesData = $request->input('grades', []);

        foreach ($gradesData as $studentId => $data) {
            $daily = floatval($data['daily'] ?? 0);
            $uts = floatval($data['uts'] ?? 0);
            $uas = floatval($data['uas'] ?? 0);
            $final = ($daily * 0.4) + ($uts * 0.3) + ($uas * 0.3);

            Grade::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'academic_year' => $classroom->academic_year,
                ],
                [
                    'semester' => 2, // Default Semester 2
                    'daily_grade' => $daily,
                    'uts' => $uts,
                    'uas' => $uas,
                    'final_grade' => round($final, 2),
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('academic.grades')->with('success', 'Nilai akademik siswa berhasil disimpan.');
    }

    // View specific student's report (Admin, Kepsek, Guru)
    public function viewStudentGrades($studentId)
    {
        $student = User::where('role', 'siswa')->findOrFail($studentId);
        $grades = Grade::where('student_id', $studentId)->with('subject.teacher')->get();
        $classroom = $student->classrooms()->first();
        
        return view('academic.grades.view-student', compact('student', 'grades', 'classroom'));
    }

    // ==========================================
    // 3. SUBJECTS (MATA PELAJARAN)
    // ==========================================
    public function subjects()
    {
        $subjects = Subject::with('teacher')->get();
        $teachers = User::where('role', 'guru')->get();
        return view('academic.subjects.index', compact('subjects', 'teachers'));
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
            'teacher_id' => 'required|exists:users,id',
        ]);

        Subject::create($request->only('name', 'code', 'teacher_id'));

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function deleteSubject($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
