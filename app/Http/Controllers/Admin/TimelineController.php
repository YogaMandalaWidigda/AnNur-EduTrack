<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimelinePost;
use App\Models\TimelineComment;
use App\Models\TimelineMedia;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

/**
 * Class TimelineController
 * 
 * Manages school and class activity posts (Timeline) in the administrative panel.
 */
class TimelineController extends Controller
{
    /**
     * Display a listing of timeline posts with filters.
     */
    public function index(Request $request)
    {
        $query = TimelinePost::with(['user', 'kelas.tahun_ajaran', 'media', 'comments.user'])
            ->latest();

        // Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $posts = $query->paginate(10)->withQueryString();

        // Get available classes for the current active school year
        $activeYear = TahunAjaran::where('is_active', true)->first();
        $kelasList = $activeYear
            ? Kelas::where('tahun_ajaran_id', $activeYear->id)->get()
            : collect();

        return Inertia::render('Admin/Timeline/Index', [
            'posts'     => $posts,
            'kelasList' => $kelasList,
            'filters'   => $request->only(['search', 'tipe', 'kelas_id']),
        ]);
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePostRequest($request);

        $post = TimelinePost::create([
            'user_id'      => auth()->id(),
            'judul'        => $validated['judul'],
            'konten'       => $validated['konten'],
            'tipe'         => $validated['tipe'],
            'kelas_id'     => $validated['tipe'] === 'kelas' ? $validated['kelas_id'] : null,
            'is_published' => $validated['is_published'] ?? true,
        ]);

        $this->handleMediaUpload($request, $post);

        return back()->with('success', 'Postingan timeline berhasil dibuat.');
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, $id)
    {
        $post = TimelinePost::findOrFail($id);
        $validated = $this->validatePostRequest($request, true);

        $post->update([
            'judul'        => $validated['judul'],
            'konten'       => $validated['konten'],
            'tipe'         => $validated['tipe'],
            'kelas_id'     => $validated['tipe'] === 'kelas' ? $validated['kelas_id'] : null,
            'is_published' => $validated['is_published'] ?? true,
        ]);

        // Handle media removal
        if (!empty($validated['removed_media_ids'])) {
            $this->removeMediaByIds($validated['removed_media_ids'], $post->id);
        }

        // Handle new media upload
        $this->handleMediaUpload($request, $post);

        return back()->with('success', 'Postingan timeline berhasil diperbarui.');
    }

    /**
     * Remove the specified post from storage.
     */
    public function destroy($id)
    {
        $post = TimelinePost::findOrFail($id);

        // Delete all associated media files from storage
        foreach ($post->media as $media) {
            Storage::disk('public')->delete($media->file_path);
        }

        $post->delete();

        return back()->with('success', 'Postingan timeline berhasil dihapus.');
    }

    /**
     * Store a comment for a post.
     */
    public function storeComment(Request $request, $postId)
    {
        $validated = $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        TimelinePost::findOrFail($postId);

        TimelineComment::create([
            'timeline_post_id' => $postId,
            'user_id'          => auth()->id(),
            'komentar'         => $validated['komentar'],
            'is_approved'      => true, // Admins auto-approve their comments
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    /**
     * Remove a comment.
     */
    public function destroyComment($id)
    {
        $comment = TimelineComment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    /**
     * Update an existing comment.
     */
    public function updateComment(Request $request, $id)
    {
        $validated = $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        $comment = TimelineComment::findOrFail($id);
        if ($comment->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $comment->update([
            'komentar' => $validated['komentar'],
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * Helper to validate post requests.
     */
    protected function validatePostRequest(Request $request, $isUpdate = false)
    {
        $rules = [
            'judul'        => 'required|string|max:255',
            'konten'       => 'required|string',
            'tipe'         => 'required|in:sekolah,kelas',
            'kelas_id'     => 'nullable|required_if:tipe,kelas|exists:kelas,id',
            'is_published' => 'boolean',
            'media'        => 'nullable|array|max:10',
            'media.*'      => 'file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',
        ];

        if ($isUpdate) {
            $rules['removed_media_ids']   = 'nullable|array';
            $rules['removed_media_ids.*'] = 'integer|exists:timeline_media,id';
        }

        return $request->validate($rules);
    }

    /**
     * Helper to handle media uploads.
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
     * Helper to remove media by IDs.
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
