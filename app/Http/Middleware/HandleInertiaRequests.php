<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $anakList = [];
        $selectedAnakId = null;

        if ($user && $user->hasRole('wali_murid')) {
            $anakList = \App\Models\Siswa::where('wali_murid_id', $user->id)
                ->get()
                ->map(function ($siswa) {
                    $kelas = $siswa->kelas()->latest()->first();
                    return [
                        'id' => $siswa->id,
                        'nama_lengkap' => $siswa->nama_lengkap,
                        'nama_panggilan' => $siswa->nama_panggilan,
                        'kelas_nama' => $kelas ? $kelas->nama : '-',
                        'kelas_id' => $kelas ? $kelas->id : null,
                    ];
                })->toArray();

            $selectedAnakId = session('parent_selected_anak_id');
            if (empty($selectedAnakId) && count($anakList) === 1) {
                $selectedAnakId = $anakList[0]['id'];
                session(['parent_selected_anak_id' => $selectedAnakId]);
            }
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user'  => $user,
                'roles' => $user ? $user->getRoleNames() : [],
                'anak'  => $anakList,
                'selected_anak_id' => $selectedAnakId,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
            ],
        ];
    }
}

