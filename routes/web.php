<?php

use App\Http\Controllers\ProfilController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect (berdasarkan role)
|--------------------------------------------------------------------------
*/
Route::get('/beranda', function () {
    $user = auth()->user();
    
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('guru')) {
        return redirect()->route('guru.dashboard');
    } elseif ($user->hasRole('wali_murid')) {
        return redirect()->route('wali-murid.dashboard');
    }

    return abort(403, 'Anda tidak memiliki akses tersebut.');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
||
BUAT ADMIN 
||
*/
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/beranda', [\App\Http\Controllers\Admin\BerandaController::class, 'index'])->name('dashboard');

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

        Route::resource('pengguna', \App\Http\Controllers\Admin\PenggunaController::class);
        Route::patch('tahun-ajaran/{tahun_ajaran}/toggle-active', [\App\Http\Controllers\Admin\TahunAjaranController::class, 'toggleActive'])->name('tahun-ajaran.toggle-active');
        Route::resource('tahun-ajaran', \App\Http\Controllers\Admin\TahunAjaranController::class);
        Route::get('tahun-ajaran/{tahun_ajaran_id}/temas/create', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'createTema'])->name('tahun-ajaran.temas.create');
        Route::post('tahun-ajaran/{tahun_ajaran_id}/temas', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'storeTema'])->name('tahun-ajaran.temas.store');
        Route::patch('temas/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'updateTema'])->name('tahun-ajaran.temas.update');
        Route::get('tahun-ajaran/{tahun_ajaran_id}/temas', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'index'])->name('tahun-ajaran.temas.index');
        Route::delete('temas/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'destroyTema'])->name('tahun-ajaran.temas.destroy');
        Route::post('temas/{id}/tujuans', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'storeTujuan'])->name('tahun-ajaran.tujuans.store');
        Route::get('temas/{id}/tujuans/template', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'templateTujuan'])->name('tahun-ajaran.tujuans.template');
        Route::post('temas/{id}/tujuans/import', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'importTujuan'])->name('tahun-ajaran.tujuans.import');
        Route::get('temas/{id}/narasi/template', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'templateNarasi'])->name('tahun-ajaran.narasi.template');
        Route::post('temas/{id}/narasi/import', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'importNarasi'])->name('tahun-ajaran.narasi.import');
        Route::patch('tujuans/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'updateTujuan'])->name('tahun-ajaran.tujuans.update');
        Route::delete('tujuans/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'destroyTujuan'])->name('tahun-ajaran.tujuans.destroy');
        
        Route::get('elemen', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'indexElemen'])->name('tahun-ajaran.elemen.index');
        Route::post('elemen', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'storeElemen'])->name('tahun-ajaran.elemen.store');
        Route::patch('elemen/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'updateElemen'])->name('tahun-ajaran.elemen.update');
        Route::delete('elemen/{id}', [\App\Http\Controllers\Admin\TemaPembelajaranController::class, 'destroyElemen'])->name('tahun-ajaran.elemen.destroy');
        
        Route::get('tujuan-pembelajaran', function() {
            $activeYear = \App\Models\TahunAjaran::where('is_active', true)->first() ?? \App\Models\TahunAjaran::first();
            if ($activeYear) {
                return redirect()->route('admin.tahun-ajaran.temas.index', $activeYear->id);
            }
            return redirect()->route('admin.tahun-ajaran.index')->with('error', 'Silakan buat Tahun Ajaran terlebih dahulu.');
        })->name('tujuan-pembelajaran.redirect');
        
        Route::post('kelas/{id}/assign-student', [\App\Http\Controllers\Admin\KelasController::class, 'assignStudent'])->name('kelas.assign-student');
        Route::post('kelas/{id}/remove-student', [\App\Http\Controllers\Admin\KelasController::class, 'removeStudent'])->name('kelas.remove-student');
        Route::resource('kelas', \App\Http\Controllers\Admin\KelasController::class);
        Route::get('siswa/export', [\App\Http\Controllers\Admin\SiswaController::class, 'export'])->name('siswa.export');
        Route::resource('siswa', \App\Http\Controllers\Admin\SiswaController::class);

        // Arsip Data
        Route::get('arsip', [\App\Http\Controllers\Admin\ArsipController::class, 'index'])->name('arsip.index');
        Route::get('arsip/{id}', [\App\Http\Controllers\Admin\ArsipController::class, 'show'])->name('arsip.show');
        Route::get('arsip/{yearId}/kelas/{kelasId}', [\App\Http\Controllers\Admin\ArsipController::class, 'detailKelas'])->name('arsip.kelas.detail');

        // Timeline Kegiatan
        Route::get('timeline', [\App\Http\Controllers\Admin\TimelineController::class, 'index'])->name('timeline.index');
        Route::post('timeline', [\App\Http\Controllers\Admin\TimelineController::class, 'store'])->name('timeline.store');
        Route::post('timeline/{id}', [\App\Http\Controllers\Admin\TimelineController::class, 'update'])->name('timeline.update');
        Route::delete('timeline/{id}', [\App\Http\Controllers\Admin\TimelineController::class, 'destroy'])->name('timeline.destroy');
        Route::patch('timeline/{id}/toggle-publish', [\App\Http\Controllers\Admin\TimelineController::class, 'togglePublish'])->name('timeline.toggle-publish');
        Route::patch('timeline/comment/{id}/toggle-approval', [\App\Http\Controllers\Admin\TimelineController::class, 'toggleCommentApproval'])->name('timeline.comment.toggle-approval');
        Route::post('timeline/{id}/comment', [\App\Http\Controllers\Admin\TimelineController::class, 'storeComment'])->name('timeline.comment.store');
        Route::delete('timeline/comment/{id}', [\App\Http\Controllers\Admin\TimelineController::class, 'destroyComment'])->name('timeline.comment.destroy');


    });

/*
|--------------------------------------------------------------------------
| Guru Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/beranda', [\App\Http\Controllers\Guru\BerandaController::class, 'index'])->name('dashboard');

        // Kelas yang diampu
        Route::get('/kelas', [\App\Http\Controllers\Guru\KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/{id}', [\App\Http\Controllers\Guru\KelasController::class, 'show'])->name('kelas.show');

        // Presensi
        Route::get('/presensi', [\App\Http\Controllers\Guru\PresensiController::class, 'index'])->name('presensi.index');
        Route::post('/presensi', [\App\Http\Controllers\Guru\PresensiController::class, 'store'])->name('presensi.store');
        Route::get('/presensi/rekap', [\App\Http\Controllers\Guru\PresensiController::class, 'rekap'])->name('presensi.rekap');

        // Penilaian
        Route::get('/penilaian', [\App\Http\Controllers\Guru\PenilaianController::class, 'index'])->name('penilaian.index');
        Route::post('/penilaian', [\App\Http\Controllers\Guru\PenilaianController::class, 'store'])->name('penilaian.store');
        Route::get('/penilaian/{id}/arsip', [\App\Http\Controllers\Guru\PenilaianController::class, 'arsip'])->name('penilaian.arsip');
        Route::delete('/penilaian/{id}/foto', [\App\Http\Controllers\Guru\PenilaianController::class, 'deleteFoto'])->name('penilaian.foto.delete');

        // Raport
        Route::get('/raport', [\App\Http\Controllers\Guru\RaportController::class, 'index'])->name('raport.index');
        Route::get('/raport/{siswaId}', [\App\Http\Controllers\Guru\RaportController::class, 'show'])->name('raport.show');
        Route::post('/raport', [\App\Http\Controllers\Guru\RaportController::class, 'store'])->name('raport.store');
        Route::patch('/raport/{id}/publish', [\App\Http\Controllers\Guru\RaportController::class, 'publish'])->name('raport.publish');

        // Timeline Kegiatan
        Route::get('/timeline', [\App\Http\Controllers\Guru\TimelineController::class, 'index'])->name('timeline.index');
        Route::post('/timeline', [\App\Http\Controllers\Guru\TimelineController::class, 'store'])->name('timeline.store');
        Route::post('/timeline/{id}', [\App\Http\Controllers\Guru\TimelineController::class, 'update'])->name('timeline.update');
        Route::delete('/timeline/{id}', [\App\Http\Controllers\Guru\TimelineController::class, 'destroy'])->name('timeline.destroy');
        Route::post('/timeline/{id}/comment', [\App\Http\Controllers\Guru\TimelineController::class, 'storeComment'])->name('timeline.comment.store');
        Route::delete('/timeline/comment/{id}', [\App\Http\Controllers\Guru\TimelineController::class, 'destroyComment'])->name('timeline.comment.destroy');

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
    });

/*
|--------------------------------------------------------------------------
| Wali Murid Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:wali_murid'])
    ->prefix('wali-murid')
    ->name('wali-murid.')
    ->group(function () {
        Route::get('/beranda', [App\Http\Controllers\WaliMurid\BerandaController::class, 'index'])->name('dashboard');
        Route::get('/anak', [App\Http\Controllers\WaliMurid\AnakController::class, 'index'])->name('anak.index');
        Route::get('/laporan', [App\Http\Controllers\WaliMurid\LaporanController::class, 'index'])->name('laporan.index');

        // Penilaian & Raport Anak
        Route::get('/penilaian', [App\Http\Controllers\WaliMurid\PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/raport', [App\Http\Controllers\WaliMurid\RaportController::class, 'index'])->name('raport.index');

        // Timeline Kegiatan
        Route::get('/timeline', [App\Http\Controllers\WaliMurid\TimelineController::class, 'index'])->name('timeline.index');
        Route::post('/timeline/{id}/comment', [App\Http\Controllers\WaliMurid\TimelineController::class, 'storeComment'])->name('timeline.comment');
        Route::delete('/timeline/comment/{id}', [App\Http\Controllers\WaliMurid\TimelineController::class, 'destroyComment'])->name('timeline.comment.destroy');

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
    });

require __DIR__.'/auth.php';

