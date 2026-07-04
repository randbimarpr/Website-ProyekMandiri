<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')->latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    public function show($id)
    {
        $announcement = Announcement::with('author')->findOrFail($id);
        return view('announcements.show', compact('announcement'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'guru') {
            abort(403, 'Anda tidak diizinkan untuk membuat pengumuman.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|in:akademik,agenda,umum',
        ]);

        Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'author_id' => $user->id,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman baru berhasil diterbitkan.');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $announcement->author_id !== $user->id) {
            abort(403, 'Anda tidak diizinkan menghapus pengumuman ini.');
        }

        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
