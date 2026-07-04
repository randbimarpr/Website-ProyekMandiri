<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->input('role', 'siswa');
        $users = User::where('role', $role)->get();
        return view('admin.users.index', compact('users', 'role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'identity_number' => 'required|string|max:50|unique:users',
            'role' => 'required|string|in:siswa,guru,admin,kepala_sekolah',
            'gender' => 'required|string|in:L,P',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'identity_number' => $request->identity_number,
            'role' => $request->role,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make('password'), // default password
        ]);

        return redirect()->route('admin.users.index', ['role' => $request->role])
            ->with('success', 'Akun pengguna baru berhasil dibuat dengan password default "password".');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'identity_number' => 'required|string|max:50|unique:users,identity_number,' . $user->id,
            'gender' => 'required|string|in:L,P',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user->update($request->only('name', 'email', 'identity_number', 'gender', 'phone', 'address'));

        return redirect()->route('admin.users.index', ['role' => $user->role])
            ->with('success', 'Detail pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();

        return redirect()->route('admin.users.index', ['role' => $role])
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
