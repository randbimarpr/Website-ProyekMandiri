<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;
use App\Models\User;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with(['homeroomTeacher', 'students'])->get();
        $teachers = User::where('role', 'guru')->get();
        return view('admin.classrooms.index', compact('classrooms', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
        ]);

        Classroom::create($request->only('name', 'academic_year', 'homeroom_teacher_id'));

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
            'homeroom_teacher_id' => 'nullable|exists:users,id',
        ]);

        $classroom->update($request->only('name', 'academic_year', 'homeroom_teacher_id'));

        return redirect()->route('admin.classrooms.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dihapus.');
    }

    // Manage students inside a classroom
    public function editStudents($id)
    {
        $classroom = Classroom::findOrFail($id);
        $allStudents = User::where('role', 'siswa')->get();
        $currentStudents = $classroom->students->pluck('id')->toArray();

        return view('admin.classrooms.students', compact('classroom', 'allStudents', 'currentStudents'));
    }

    // Update students inside a classroom
    public function updateStudents(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);
        $studentIds = $request->input('students', []);

        $classroom->students()->sync($studentIds);

        return redirect()->route('admin.classrooms.index')->with('success', 'Daftar siswa dalam kelas berhasil diperbarui.');
    }
}
