<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use App\Models\TimelinePost;
use App\Models\TimelineComment;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TimelineController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $childrenClassIds = \App\Models\Siswa::where('wali_murid_id', $user->id)
            ->with('kelas')
            ->get()
            ->flatMap(fn($siswa) => $siswa->kelas->pluck('id'))
            ->unique();

        $query = TimelinePost::with(['user', 'kelas.tahun_ajaran', 'media', 'approvedComments.user'])
            ->where('is_published', true)
            ->where(function ($q) use ($childrenClassIds) {
                $q->where('tipe', 'sekolah')
                  ->orWhereIn('kelas_id', $childrenClassIds);
            })
            ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->paginate(10)->withQueryString();

        return Inertia::render('WaliMurid/Timeline/Index', [
            'posts' => $posts,
            'filters' => $request->only(['search']),
        ]);
    }

    public function storeComment(Request $request, $postId)
    {
        $validated = $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        $post = TimelinePost::where('is_published', true)->findOrFail($postId);

        TimelineComment::create([
            'timeline_post_id' => $post->id,
            'user_id' => auth()->id(),
            'komentar' => $validated['komentar'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Comment berhasil dikirim.');
    }

    public function destroyComment($id)
    {
        $comment = TimelineComment::where('user_id', auth()->id())->findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment berhasil dihapus.');
    }

    public function updateComment(Request $request, $id)
    {
        $validated = $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        $comment = TimelineComment::where('user_id', auth()->id())->findOrFail($id);
        
        $comment->update([
            'komentar' => $validated['komentar'],
        ]);

        return back()->with('success', 'Comment berhasil diperbarui.');
    }
}




