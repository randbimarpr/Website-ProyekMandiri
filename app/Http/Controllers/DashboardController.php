<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Announcement;
use App\Models\Grade;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function getIndonesianDay($engDay)
    {
        $days = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        return $days[$engDay] ?? 'Senin';
    }

    public function index()
    {
        $user = Auth::user();
        $announcements = Announcement::with('author')->latest()->take(3)->get();

        if ($user->role === 'siswa') {
            return $this->siswaDashboard($user, $announcements);
        } elseif ($user->role === 'guru') {
            return $this->guruDashboard($user, $announcements);
        } elseif ($user->role === 'admin') {
            return $this->adminDashboard($user, $announcements);
        } elseif ($user->role === 'kepala_sekolah') {
            return $this->kepsekDashboard($user, $announcements);
        }

        return redirect()->route('login');
    }

    private function siswaDashboard($user, $announcements)
    {
        // Get classroom
        $classroom = $user->classrooms()->first();
        
        // Schedules for today
        $todayIndo = $this->getIndonesianDay(Carbon::now()->format('l'));
        $todaySchedules = collect();
        if ($classroom) {
            $todaySchedules = Schedule::where('classroom_id', $classroom->id)
                ->where('day', $todayIndo)
                ->with(['subject.teacher'])
                ->orderBy('start_time')
                ->get();
        }

        // Attendance summary
        $attendanceTotal = Attendance::where('student_id', $user->id)->count();
        $attendanceHadir = Attendance::where('student_id', $user->id)->where('status', 'hadir')->count();
        $attendanceSakit = Attendance::where('student_id', $user->id)->where('status', 'sakit')->count();
        $attendanceIzin = Attendance::where('student_id', $user->id)->where('status', 'izin')->count();
        $attendanceAlpha = Attendance::where('student_id', $user->id)->where('status', 'alpha')->count();
        $attendanceRate = $attendanceTotal > 0 ? round(($attendanceHadir / $attendanceTotal) * 100, 1) : 0;

        // Latest grades
        $latestGrades = Grade::where('student_id', $user->id)
            ->with('subject')
            ->latest()
            ->take(5)
            ->get();

        // Average final grade
        $avgGrade = Grade::where('student_id', $user->id)->avg('final_grade') ?? 0;

        return view('dashboard.siswa', compact(
            'classroom',
            'todaySchedules',
            'attendanceTotal',
            'attendanceHadir',
            'attendanceSakit',
            'attendanceIzin',
            'attendanceAlpha',
            'attendanceRate',
            'latestGrades',
            'avgGrade',
            'announcements'
        ));
    }

    private function guruDashboard($user, $announcements)
    {
        // Subjects taught
        $subjects = Subject::where('teacher_id', $user->id)->get();
        $subjectIds = $subjects->pluck('id');

        // Homeroom class
        $homeroomClass = Classroom::where('homeroom_teacher_id', $user->id)->with('students')->first();

        // Today's schedule
        $todayIndo = $this->getIndonesianDay(Carbon::now()->format('l'));
        $todaySchedules = Schedule::whereIn('subject_id', $subjectIds)
            ->where('day', $todayIndo)
            ->with(['classroom', 'subject'])
            ->orderBy('start_time')
            ->get();

        // Total teaching schedule count
        $totalSchedulesCount = Schedule::whereIn('subject_id', $subjectIds)->count();

        // Count of students in homeroom
        $totalHomeroomStudents = $homeroomClass ? $homeroomClass->students->count() : 0;

        // Today's attendance log for homeroom students (if homeroom teacher)
        $todayAttendanceCount = 0;
        if ($homeroomClass) {
            $todayAttendanceCount = Attendance::whereIn('student_id', $homeroomClass->students->pluck('id'))
                ->where('date', Carbon::now()->format('Y-m-d'))
                ->count();
        }

        return view('dashboard.guru', compact(
            'subjects',
            'homeroomClass',
            'todaySchedules',
            'totalSchedulesCount',
            'totalHomeroomStudents',
            'todayAttendanceCount',
            'announcements'
        ));
    }

    private function adminDashboard($user, $announcements)
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        // System activities (mocked audit log based on database states)
        $recentUsers = User::latest()->take(3)->get();
        $recentAnnouncements = Announcement::latest()->take(3)->get();
        
        $activities = collect();
        foreach ($recentUsers as $u) {
            $activities->push([
                'title' => "Pengguna Baru Terdaftar",
                'desc' => "Pengguna dengan nama {$u->name} ({$u->role}) telah ditambahkan.",
                'time' => $u->created_at->diffForHumans(),
                'icon' => 'person_add',
                'color' => 'bg-green-100 text-green-700'
            ]);
        }
        foreach ($recentAnnouncements as $a) {
            $activities->push([
                'title' => "Pengumuman Dibuat",
                'desc' => "Pengumuman baru: '{$a->title}' telah diterbitkan.",
                'time' => $a->created_at->diffForHumans(),
                'icon' => 'campaign',
                'color' => 'bg-blue-100 text-blue-700'
            ]);
        }
        $activities = $activities->sortByDesc('time')->take(5);

        return view('dashboard.admin', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'activities',
            'announcements'
        ));
    }

    private function kepsekDashboard($user, $announcements)
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        // Overall attendance rate today
        $todayDate = Carbon::now()->format('Y-m-d');
        $todayAttendance = Attendance::where('date', $todayDate)->get();
        $attendanceRateToday = 100;
        if ($todayAttendance->count() > 0) {
            $hadir = $todayAttendance->where('status', 'hadir')->count();
            $attendanceRateToday = round(($hadir / $todayAttendance->count()) * 100, 1);
        } else {
            // fallback historical avg
            $totalAtt = Attendance::count();
            $hadirAtt = Attendance::where('status', 'hadir')->count();
            $attendanceRateToday = $totalAtt > 0 ? round(($hadirAtt / $totalAtt) * 100, 1) : 95.5;
        }

        // Academic performance: avg grade per subject
        $subjectPerformance = Grade::join('subjects', 'grades.subject_id', '=', 'subjects.id')
            ->select('subjects.name', DB::raw('ROUND(AVG(grades.final_grade), 2) as average_grade'))
            ->groupBy('subjects.id', 'subjects.name')
            ->get();

        // Class attendance stats
        $classroomAttendance = Classroom::with('students')->get()->map(function($class) {
            $studentIds = $class->students->pluck('id');
            $total = Attendance::whereIn('student_id', $studentIds)->count();
            $hadir = Attendance::whereIn('student_id', $studentIds)->where('status', 'hadir')->count();
            $rate = $total > 0 ? round(($hadir / $total) * 100, 1) : 100;
            return [
                'name' => $class->name,
                'rate' => $rate,
                'total_students' => $class->students->count(),
            ];
        });

        // Overall average final grade
        $overallAvgGrade = round(Grade::avg('final_grade') ?? 0, 1);

        return view('dashboard.kepsek', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'attendanceRateToday',
            'subjectPerformance',
            'classroomAttendance',
            'overallAvgGrade',
            'announcements'
        ));
    }
}
