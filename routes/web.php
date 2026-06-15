<?php

use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\BerandaController as AdminBeranda;
use App\Http\Controllers\Admin\KelasController as AdminKelas;
use App\Http\Controllers\Admin\NarasiPenilaianController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\TemaPembelajaranController;
use App\Http\Controllers\Admin\TimelineController as AdminTimeline;
use App\Http\Controllers\Guru\BerandaController as GuruBeranda;
use App\Http\Controllers\Guru\KelasController as GuruKelas;
use App\Http\Controllers\Guru\PenilaianController as GuruPenilaian;
use App\Http\Controllers\Guru\PresensiController;
use App\Http\Controllers\Guru\RaportController as GuruRaport;
use App\Http\Controllers\Guru\TimelineController as GuruTimeline;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\WaliMurid\PerkembanganAnakController;
use App\Http\Controllers\WaliMurid\BerandaController as WaliBeranda;
use App\Http\Controllers\WaliMurid\PenilaianController as WaliPenilaian;
use App\Http\Controllers\WaliMurid\RaportController as WaliRaport;
use App\Http\Controllers\WaliMurid\TimelineController as WaliTimeline;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Route;

// Root → halaman login
Route::get('/', fn() => redirect()->route('login'));

// Redirect /beranda ke dashboard sesuai role pengguna
Route::get('/beranda', function () {
    $user = auth()->user();
    if ($user->hasRole('admin'))      return redirect()->route('admin.dashboard');
    if ($user->hasRole('guru'))       return redirect()->route('guru.dashboard');
    if ($user->hasRole('wali_murid')) return redirect()->route('wali-murid.dashboard');
    return abort(403, 'Anda tidak memiliki akses tersebut.');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/beranda', [AdminBeranda::class, 'index'])->name('dashboard');

        Route::get('/profil',    [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil',  [ProfilController::class, 'update'])->name('profil.update');
        Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

        Route::resource('pengguna', PenggunaController::class);

        // Tahun Ajaran
        Route::patch('tahun-ajaran/{tahun_ajaran}/toggle-active', [TahunAjaranController::class, 'toggleActive'])->name('tahun-ajaran.toggle-active');
        Route::resource('tahun-ajaran', TahunAjaranController::class);

        // Tema & Tujuan Pembelajaran
        Route::get('tahun-ajaran/{tahun_ajaran_id}/temas',        [TemaPembelajaranController::class, 'index'])->name('tahun-ajaran.temas.index');
        Route::get('tahun-ajaran/{tahun_ajaran_id}/temas/create', [TemaPembelajaranController::class, 'createTema'])->name('tahun-ajaran.temas.create');
        Route::post('tahun-ajaran/{tahun_ajaran_id}/temas',       [TemaPembelajaranController::class, 'storeTema'])->name('tahun-ajaran.temas.store');
        Route::patch('temas/{id}',                                [TemaPembelajaranController::class, 'updateTema'])->name('tahun-ajaran.temas.update');
        Route::delete('temas/{id}',                               [TemaPembelajaranController::class, 'destroyTema'])->name('tahun-ajaran.temas.destroy');
        Route::post('temas/{id}/tujuans',                         [TemaPembelajaranController::class, 'storeTujuan'])->name('tahun-ajaran.tujuans.store');
        Route::get('temas/{id}/tujuans/template',                 [TemaPembelajaranController::class, 'templateTujuan'])->name('tahun-ajaran.tujuans.template');
        Route::post('temas/{id}/tujuans/import',                  [TemaPembelajaranController::class, 'importTujuan'])->name('tahun-ajaran.tujuans.import');
        Route::patch('tujuans/{id}',                              [TemaPembelajaranController::class, 'updateTujuan'])->name('tahun-ajaran.tujuans.update');
        Route::delete('tujuans/{id}',                             [TemaPembelajaranController::class, 'destroyTujuan'])->name('tahun-ajaran.tujuans.destroy');

        // Narasi Penilaian
        Route::get('narasi-penilaian',        [NarasiPenilaianController::class, 'index'])->name('narasi-penilaian.index');
        Route::post('narasi-penilaian',       [NarasiPenilaianController::class, 'store'])->name('narasi-penilaian.store');
        Route::patch('narasi-penilaian/{id}', [NarasiPenilaianController::class, 'update'])->name('narasi-penilaian.update');
        Route::delete('narasi-penilaian/{id}',[NarasiPenilaianController::class, 'destroy'])->name('narasi-penilaian.destroy');

        // Elemen Dasar
        Route::get('elemen',         [TemaPembelajaranController::class, 'indexElemen'])->name('tahun-ajaran.elemen.index');
        Route::post('elemen',        [TemaPembelajaranController::class, 'storeElemen'])->name('tahun-ajaran.elemen.store');
        Route::patch('elemen/{id}',  [TemaPembelajaranController::class, 'updateElemen'])->name('tahun-ajaran.elemen.update');
        Route::delete('elemen/{id}', [TemaPembelajaranController::class, 'destroyElemen'])->name('tahun-ajaran.elemen.destroy');

        // Redirect ke temas tahun aktif
        Route::get('tujuan-pembelajaran', function () {
            $year = TahunAjaran::where('is_active', true)->first() ?? TahunAjaran::first();
            if ($year) return redirect()->route('admin.tahun-ajaran.temas.index', $year->id);
            return redirect()->route('admin.tahun-ajaran.index')->with('error', 'Silakan buat Tahun Ajaran terlebih dahulu.');
        })->name('tujuan-pembelajaran.redirect');

        // Kelas
        Route::post('kelas/{id}/assign-student', [AdminKelas::class, 'assignStudent'])->name('kelas.assign-student');
        Route::post('kelas/{id}/remove-student', [AdminKelas::class, 'removeStudent'])->name('kelas.remove-student');
        Route::resource('kelas', AdminKelas::class);

        // Siswa
        Route::get('siswa/export',               [SiswaController::class, 'export'])->name('siswa.export');
        Route::get('siswa/{id}/cetak-identitas', [SiswaController::class, 'cetakIdentitas'])->name('siswa.cetak-identitas');
        Route::get('siswa/{id}/duplicate',       [SiswaController::class, 'duplicate'])->name('siswa.duplicate');
        Route::post('siswa/{id}/duplicate',      [SiswaController::class, 'storeDuplicate'])->name('siswa.store-duplicate');
        Route::resource('siswa', SiswaController::class);

        // Arsip
        Route::get('arsip',                          [ArsipController::class, 'index'])->name('arsip.index');
        Route::get('arsip/{id}',                     [ArsipController::class, 'show'])->name('arsip.show');
        Route::get('arsip/{yearId}/kelas/{kelasId}', [ArsipController::class, 'detailKelas'])->name('arsip.kelas.detail');

        // Timeline
        Route::get('timeline',                                [AdminTimeline::class, 'index'])->name('timeline.index');
        Route::post('timeline',                               [AdminTimeline::class, 'store'])->name('timeline.store');
        Route::post('timeline/{id}',                          [AdminTimeline::class, 'update'])->name('timeline.update');
        Route::delete('timeline/{id}',                        [AdminTimeline::class, 'destroy'])->name('timeline.destroy');
        Route::patch('timeline/{id}/toggle-publish',          [AdminTimeline::class, 'togglePublish'])->name('timeline.toggle-publish');
        Route::patch('timeline/comment/{id}/toggle-approval', [AdminTimeline::class, 'toggleCommentApproval'])->name('timeline.comment.toggle-approval');
        Route::post('timeline/{id}/comment',                  [AdminTimeline::class, 'storeComment'])->name('timeline.comment.store');
        Route::put('timeline/comment/{id}',                   [AdminTimeline::class, 'updateComment'])->name('timeline.comment.update');
        Route::delete('timeline/comment/{id}',                [AdminTimeline::class, 'destroyComment'])->name('timeline.comment.destroy');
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
        Route::get('/beranda', [GuruBeranda::class, 'index'])->name('dashboard');

        Route::get('/kelas',      [GuruKelas::class, 'index'])->name('kelas.index');
        Route::get('/kelas/{id}', [GuruKelas::class, 'show'])->name('kelas.show');

        Route::get('/presensi',       [PresensiController::class, 'index'])->name('presensi.index');
        Route::post('/presensi',      [PresensiController::class, 'store'])->name('presensi.store');
        Route::get('/presensi/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap');

        Route::get('/penilaian',              [GuruPenilaian::class, 'index'])->name('penilaian.index');
        Route::post('/penilaian',             [GuruPenilaian::class, 'store'])->name('penilaian.store');
        Route::get('/penilaian/{id}/arsip',   [GuruPenilaian::class, 'arsip'])->name('penilaian.arsip');
        Route::delete('/penilaian/{id}/foto', [GuruPenilaian::class, 'deleteFoto'])->name('penilaian.foto.delete');

        Route::get('/raport',                [GuruRaport::class, 'index'])->name('raport.index');
        Route::get('/raport/{siswaId}',      [GuruRaport::class, 'show'])->name('raport.show');
        Route::post('/raport',               [GuruRaport::class, 'store'])->name('raport.store');
        Route::patch('/raport/{id}/publish', [GuruRaport::class, 'publish'])->name('raport.publish');

        Route::get('/timeline',                 [GuruTimeline::class, 'index'])->name('timeline.index');
        Route::post('/timeline',                [GuruTimeline::class, 'store'])->name('timeline.store');
        Route::post('/timeline/{id}',           [GuruTimeline::class, 'update'])->name('timeline.update');
        Route::delete('/timeline/{id}',         [GuruTimeline::class, 'destroy'])->name('timeline.destroy');
        Route::post('/timeline/{id}/comment',   [GuruTimeline::class, 'storeComment'])->name('timeline.comment.store');
        Route::put('/timeline/comment/{id}',    [GuruTimeline::class, 'updateComment'])->name('timeline.comment.update');
        Route::delete('/timeline/comment/{id}', [GuruTimeline::class, 'destroyComment'])->name('timeline.comment.destroy');

        Route::get('/profil',    [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil',  [ProfilController::class, 'update'])->name('profil.update');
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
        Route::get('/beranda',     [WaliBeranda::class, 'index'])->name('dashboard');
        Route::post('/pilih-anak', [WaliBeranda::class, 'pilihAnak'])->name('pilih-anak');
        Route::get('/anak',        [PerkembanganAnakController::class, 'index'])->name('anak.index');
        Route::redirect('/laporan', '/wali-murid/raport');

        Route::get('/penilaian', [WaliPenilaian::class, 'index'])->name('penilaian.index');
        Route::get('/raport',    [WaliRaport::class, 'index'])->name('raport.index');

        Route::get('/timeline',                  [WaliTimeline::class, 'index'])->name('timeline.index');
        Route::post('/timeline/{id}/comment',    [WaliTimeline::class, 'storeComment'])->name('timeline.comment');
        Route::put('/timeline/comment/{id}',     [WaliTimeline::class, 'updateComment'])->name('timeline.comment.update');
        Route::delete('/timeline/comment/{id}',  [WaliTimeline::class, 'destroyComment'])->name('timeline.comment.destroy');

        Route::get('/profil',    [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil',  [ProfilController::class, 'update'])->name('profil.update');
        Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
    });

require __DIR__ . '/auth.php';
