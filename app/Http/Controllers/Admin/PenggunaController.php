<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Class PenggunaController
 * 
 * Manages user accounts (Admin, Guru, Wali Murid) in the administrative panel.
 */
class PenggunaController extends Controller
{
    /**
     * Display a listing of users with optional search and role filtering.
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        // Apply role filter
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = Role::all();
        
        return Inertia::render('Admin/Pengguna/Index', [
            'users' => $users,
            'roles' => $roles,
            'filters' => $request->only(['search', 'role'])
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        $profilePhotoPath = $request->hasFile('profile_photo')
            ? $request->file('profile_photo')->store('profile-photos', 'public')
            : null;

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
            'profile_photo' => $profilePhotoPath,
        ]);
        
        $user->assignRole($validated['role']);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $pengguna)
    {
        $validated = $this->validateRequest($request, $pengguna->id);

        if ($request->hasFile('profile_photo')) {
            $this->deleteOldPhoto($pengguna->profile_photo);
            $pengguna->profile_photo = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $pengguna->update([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'] ?? null,
        ]);

        if ($request->filled('password')) {
            $pengguna->update(['password' => Hash::make($request->password)]);
        }

        $pengguna->syncRoles([$validated['role']]);

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $pengguna)
    {
        $this->deleteOldPhoto($pengguna->profile_photo);
        $pengguna->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Helper to validate user requests.
     */
    protected function validateRequest(Request $request, $id = null)
    {
        $isUpdate = (bool)$id;

        return $request->validate([
            'name'     => 'required|string|regex:/^[a-zA-Z\s\.,]+$/|max:255',
            'username' => 'required|string|alpha_dash|max:255|unique:users,username,' . ($id ?? 'NULL'),
            'email'    => 'required|string|email|max:255|unique:users,email,' . ($id ?? 'NULL'),
            'no_hp'    => 'nullable|string|regex:/^08[0-9]+$/|max:20|unique:users,no_hp,' . ($id ?? 'NULL'),
            'role'     => 'required|string',
            'password' => $isUpdate ? 'nullable|string|min:8' : 'required|string|min:8',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.regex'  => 'Format nama harus berupa huruf.',
            'no_hp.regex' => 'Format nomor handphone harus angka.',
        ]);
    }

    /**
     * Helper to delete old profile photo.
     */
    protected function deleteOldPhoto($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
