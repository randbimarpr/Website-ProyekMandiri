<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'siswa') {
            $attendances = Attendance::where('student_id', $user->id)
                ->orderBy('date', 'desc')
                ->get();

            $total = $attendances->count();
            $hadir = $attendances->where('status', 'hadir')->count();
            $sakit = $attendances->where('status', 'sakit')->count();
            $izin = $attendances->where('status', 'izin')->count();
            $alpha = $attendances->where('status', 'alpha')->count();
            $rate = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

            return view('attendance.siswa', compact('attendances', 'total', 'hadir', 'sakit', 'izin', 'alpha', 'rate'));
        }

        if ($user->role === 'guru') {
            // Guru homeroom classes and classes they teach
            $classroom = Classroom::where('homeroom_teacher_id', $user->id)->first();
            $classrooms = Classroom::all(); // for selection

            return view('attendance.guru', compact('classroom', 'classrooms'));
        }

        if ($user->role === 'admin' || $user->role === 'kepala_sekolah') {
            $classrooms = Classroom::with('students')->get();
            return view('attendance.admin', compact('classrooms'));
        }
    }

    // Input attendance interface
    public function inputAttendance($classId, Request $request)
    {
        $classroom = Classroom::findOrFail($classId);
        $date = $request->input('date', Carbon::now()->format('Y-m-d'));
        $students = $classroom->students;

        $attendances = Attendance::where('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('attendance.input', compact('classroom', 'date', 'students', 'attendances'));
    }

    // Store attendance
    public function storeAttendance(Request $request, $classId)
    {
        $classroom = Classroom::findOrFail($classId);
        $date = $request->input('date', Carbon::now()->format('Y-m-d'));
        $attendanceData = $request->input('attendance', []);

        foreach ($attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                ],
                [
                    'status' => $status,
                    'notes' => $request->input("notes.{$studentId}") ?? null,
                ]
            );
        }

        return redirect()->route('attendance.index')->with('success', "Absensi siswa tanggal {$date} berhasil disimpan.");
    }

    // View specific student's attendance history
    public function viewStudentAttendance($studentId)
    {
        $student = User::where('role', 'siswa')->findOrFail($studentId);
        $attendances = Attendance::where('student_id', $studentId)->orderBy('date', 'desc')->get();
        $classroom = $student->classrooms()->first();

        $total = $attendances->count();
        $hadir = $attendances->where('status', 'hadir')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $alpha = $attendances->where('status', 'alpha')->count();
        $rate = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

        return view('attendance.view-student', compact('student', 'attendances', 'classroom', 'total', 'hadir', 'sakit', 'izin', 'alpha', 'rate'));
    }
}
