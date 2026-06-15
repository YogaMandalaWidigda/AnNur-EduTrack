<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\TimelinePost;
use App\Models\TimelineComment;
use App\Models\TimelineMedia;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

/**
 * Class TimelineController
 * 
 * Manages class activities documentation for Teachers.
 */
class TimelineController extends Controller
{
    /**
     * Display a listing of timeline posts relevant to the teacher.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get teacher's associated classes
        $myClassIds = Kelas::where('guru_id', $user->id)
            ->orWhere('guru_pendamping_id', $user->id)
            ->pluck('id');

        // Show posts from teacher's classes + school-wide posts
        $query = TimelinePost::with(['user', 'kelas.tahun_ajaran', 'media', 'approvedComments.user'])
            ->where(function ($q) use ($myClassIds, $user) {
                $q->where('tipe', 'sekolah')
                  ->orWhereIn('kelas_id', $myClassIds)
                  ->orWhere('user_id', $user->id);
            })
            ->where('is_published', true)
            ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $posts = $query->paginate(10)->withQueryString();

        // Pass classes the teacher teaches for class dropdown
        $activeYear = \App\Models\TahunAjaran::where('is_active', true)->first();
        $kelasList = Kelas::where(function ($q) use ($user) {
                $q->where('guru_id', $user->id)
                  ->orWhere('guru_pendamping_id', $user->id);
            })
            ->where('tahun_ajaran_id', $activeYear?->id)
            ->get();

        return Inertia::render('Guru/Timeline/Index', [
            'posts'     => $posts,
            'kelasList' => $kelasList,
            'filters'   => $request->only(['search', 'tipe']),
        ]);
    }

    /**
     * Store a new activity post for the teacher's active class.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $validated = $this->validatePostRequest($request);

        // Verify that the chosen kelas_id belongs to the teacher's classes
        $myClassIds = Kelas::where('guru_id', $user->id)
            ->orWhere('guru_pendamping_id', $user->id)
            ->pluck('id')
            ->toArray();

        if ($validated['tipe'] === 'kelas' && !in_array($validated['kelas_id'], $myClassIds)) {
            return back()->withErrors(['error' => 'Anda hanya dapat membagikan kegiatan ke kelas yang Anda ajar.']);
        }

        $post = TimelinePost::create([
            'user_id'      => $user->id,
            'judul'        => $validated['judul'],
            'konten'       => $validated['konten'],
            'tipe'         => $validated['tipe'],
            'kelas_id'     => $validated['tipe'] === 'kelas' ? $validated['kelas_id'] : null,
            'is_published' => true,
        ]);

        $this->handleMediaUpload($request, $post);

        return back()->with('success', 'Dokumentasi kegiatan berhasil dibagikan.');
    }

    /**
     * Update an existing post.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $post = TimelinePost::where('user_id', $user->id)->findOrFail($id);
        $validated = $this->validatePostRequest($request, true);

        // Verify that the chosen kelas_id belongs to the teacher's classes
        $myClassIds = Kelas::where('guru_id', $user->id)
            ->orWhere('guru_pendamping_id', $user->id)
            ->pluck('id')
            ->toArray();

        if ($validated['tipe'] === 'kelas' && !in_array($validated['kelas_id'], $myClassIds)) {
            return back()->withErrors(['error' => 'Anda hanya dapat membagikan kegiatan ke kelas yang Anda ajar.']);
        }

        $post->update([
            'judul'    => $validated['judul'],
            'konten'   => $validated['konten'],
            'tipe'     => $validated['tipe'],
            'kelas_id' => $validated['tipe'] === 'kelas' ? $validated['kelas_id'] : null,
        ]);

        if (!empty($validated['removed_media_ids'])) {
            $this->removeMediaByIds($validated['removed_media_ids'], $post->id);
        }

        $this->handleMediaUpload($request, $post);

        return back()->with('success', 'Dokumentasi kegiatan berhasil diperbarui.');
    }

    /**
     * Delete a post.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $post = TimelinePost::where('user_id', $user->id)->findOrFail($id);

        foreach ($post->media as $media) {
            Storage::disk('public')->delete($media->file_path);
        }

        $post->delete();

        return back()->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }

    /**
     * Store a comment (auto-approved for teachers).
     */
    public function storeComment(Request $request, $postId)
    {
        $validated = $request->validate(['komentar' => 'required|string|max:1000']);
        
        TimelinePost::where('is_published', true)->findOrFail($postId);

        TimelineComment::create([
            'timeline_post_id' => $postId,
            'user_id'          => auth()->id(),
            'komentar'         => $validated['komentar'],
            'is_approved'      => true,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    /**
     * Delete teacher's own comment.
     */
    public function destroyComment($id)
    {
        $comment = TimelineComment::where('user_id', auth()->id())->findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    /**
     * Update teacher's own comment.
     */
    public function updateComment(Request $request, $id)
    {
        $validated = $request->validate(['komentar' => 'required|string|max:1000']);
        $comment = TimelineComment::where('user_id', auth()->id())->findOrFail($id);
        
        $comment->update([
            'komentar' => $validated['komentar'],
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * Validation Helper.
     */
    protected function validatePostRequest(Request $request, $isUpdate = false)
    {
        $rules = [
            'judul'    => 'required|string|max:255',
            'konten'   => 'required|string',
            'tipe'     => 'required|in:sekolah,kelas',
            'kelas_id' => 'nullable|required_if:tipe,kelas|exists:kelas,id',
            'media'    => 'nullable|array|max:10',
            'media.*'  => 'file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',
        ];

        if ($isUpdate) {
            $rules['removed_media_ids']   = 'nullable|array';
            $rules['removed_media_ids.*'] = 'integer|exists:timeline_media,id';
        }

        return $request->validate($rules);
    }

    /**
     * Media Handling Helper.
     */
    protected function handleMediaUpload(Request $request, TimelinePost $post)
    {
        if ($request->hasFile('media')) {
            $lastOrder = $post->media()->max('urutan') ?? -1;
            foreach ($request->file('media') as $index => $file) {
                $path = $file->store('timeline', 'public');
                $extension = strtolower($file->getClientOriginalExtension());
                $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);

                TimelineMedia::create([
                    'timeline_post_id' => $post->id,
                    'file_path'        => $path,
                    'file_name'        => $file->getClientOriginalName(),
                    'tipe'             => $isVideo ? 'video' : 'image',
                    'urutan'           => $lastOrder + $index + 1,
                ]);
            }
        }
    }

    /**
     * Media Removal Helper.
     */
    protected function removeMediaByIds(array $ids, int $postId)
    {
        $mediaToRemove = TimelineMedia::whereIn('id', $ids)
            ->where('timeline_post_id', $postId)
            ->get();

        foreach ($mediaToRemove as $media) {
            Storage::disk('public')->delete($media->file_path);
            $media->delete();
        }
    }
}
