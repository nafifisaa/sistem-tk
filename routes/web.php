<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruLaporanController;
use App\Http\Controllers\DashboardKepsekController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\GenerateRaporController;
use App\Http\Controllers\DataSiswaController;
use App\Http\Controllers\ExportRaporController;
use App\Http\Controllers\KepsekPerkembanganSiswaController;
use App\Http\Controllers\KepsekKinerjaGuruController;
use App\Http\Controllers\KepsekMonitorKegiatanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/galeri/foto/{filename}', [GaleriController::class, 'image']);
Route::get('/logo/{filename}', [GaleriController::class, 'logo']);

Route::get('/login', [AuthController::class,'index']);
Route::post('/login', [AuthController::class,'login']);
Route::get('/logout', [AuthController::class,'logout']);

Route::middleware('admin') ->group(function(){
    Route::get('/admin/dashboard', [DashboardController::class,'index']);

    Route::get('/admin/user', [UserController::class, 'index']);
    Route::get('/admin/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('/admin/user/edit/{id}', [UserController::class, 'update']);
    Route::delete('/admin/user/{id}', [UserController::class, 'destroy']);
    Route::get('/admin/user/create', [UserController::class, 'create']);
    Route::post('/admin/user/store', [UserController::class, 'store']);

    Route::get('/admin/siswa', [SiswaController::class, 'index']);
    Route::get('/admin/siswa/create', [SiswaController::class, 'create']);
    Route::post('/admin/siswa/store', [SiswaController::class, 'store']);
    Route::get('/admin/siswa/edit/{id}', [SiswaController::class, 'edit']);
    Route::post('/admin/siswa/edit/{id}', [SiswaController::class, 'update']);
    Route::delete('/admin/siswa/{id}', [SiswaController::class, 'destroy']);
    Route::get('/admin/siswa/export/{id}', [SiswaController::class, 'export']);
    Route::get('/admin/siswa/qr/{id}', [SiswaController::class, 'qr']);
    Route::post('/admin/siswa/bulk-delete',[SiswaController::class,'bulkDelete']);
    Route::post('/admin/siswa/bulk-move', [SiswaController::class,'bulkMove']);

    Route::get('/admin/kelas', [KelasController::class, 'index']);
    Route::get('/admin/kelas/create', [KelasController::class, 'create']);
    Route::post('/admin/kelas/store', [KelasController::class, 'store']);
    Route::get('/admin/kelas/edit/{id}', [KelasController::class, 'edit']);
    Route::post('/admin/kelas/edit/{id}', [KelasController::class, 'update']);
    Route::delete('/admin/kelas/{id}', [KelasController::class, 'destroy']);

    Route::get('/admin/galeri', [GaleriController::class, 'index']);
    Route::get('/admin/galeri/create', [GaleriController::class, 'create']);
    Route::post('/admin/galeri/store', [GaleriController::class, 'store']);
    Route::get('/admin/galeri/edit/{id}', [GaleriController::class, 'edit']);
    Route::post('/admin/galeri/edit/{id}', [GaleriController::class, 'update']);
    Route::delete('/admin/galeri/{id}', [GaleriController::class, 'destroy']);
    Route::get('/image/galeri/{filename}', [GaleriController::class, 'image']);

    Route::get('/admin/pengaturan', [PengaturanController::class, 'index']);
    Route::post('/admin/pengaturan/storeTahunAjaran', [PengaturanController::class, 'storeTahunAjaran']);
    Route::post('/admin/pengaturan', [PengaturanController::class, 'update']);
});

Route::middleware('guru') ->group(function(){
    Route::get('/guru/laporan', [GuruLaporanController::class, 'index']);
    Route::post('/guru/laporan/store', [GuruLaporanController::class, 'store']);
    Route::post('/guru/laporan/simpan', [GuruLaporanController::class, 'simpan']);
    Route::get('/guru/riwayat-laporan', [GuruLaporanController::class,'riwayat']);

    Route::get( '/guru/laporan/{id}', [GuruLaporanController::class,'show']);
    Route::put( '/guru/laporan/{id}', [GuruLaporanController::class,'update']);
    Route::delete( '/guru/laporan/{id}', [GuruLaporanController::class,'destroy']);
    Route::get('/guru/sub-elemen{id}', [GuruLaporanController::class, 'getSubElemen']);

    Route::get('/guru/presensi',[PresensiController::class,'index']);
    Route::post('/guru/presensi/simpan',[PresensiController::class,'simpan']);

    Route::get('/guru/kegiatan',[KegiatanController::class,'index']);
    Route::get('/guru/kegiatan/{id}', [KegiatanController::class,'show']);
    Route::put('/guru/kegiatan/{id}', [KegiatanController::class,'update']);
    Route::delete('/guru/kegiatan/{id}', [KegiatanController::class,'destroy']);
    Route::get('/guru/sub-elemen/{id}', [KegiatanController::class,'getSubElemen']);
    Route::post('/guru/kegiatan/simpan',[KegiatanController::class,'simpan']);

    Route::get('/guru/riwayat-kegiatan', [KegiatanController::class, 'riwayat']);

    Route::get('/guru/rapor', [GenerateRaporController::class,'index']);
    Route::get('/guru/generate-rapor', [GenerateRaporController::class,'index']);
    Route::post('/guru/rapor/load', [GenerateRaporController::class,'loadData']);
    Route::post('/guru/rapor/simpan', [GenerateRaporController::class, 'simpanRapor']);
    Route::post('/guru/generate-ai', [GenerateRaporController::class, 'generateAI']);

    Route::post('/guru/upload-foto', [GenerateRaporController::class,'uploadFoto']);

    Route::get('/guru/galeri', [GenerateRaporController::class, 'galeri']);
    Route::get('/guru/galeri', [GenerateRaporController::class, 'getGaleri']);

    Route::get('/guru/data-siswa',[DataSiswaController::class, 'index']);

    Route::get('/guru/export-rapor', [ExportRaporController::class,'index']);
    Route::get('/guru/export-rapor/{id_siswa}/{id_tahun_ajaran}', [ExportRaporController::class,'export']);
});

Route::middleware('kepsek') ->group(function(){
    Route::get('/kepsek/dashboard', [DashboardKepsekController::class,'index']);
    Route::get('/kepsek/perkembangan-siswa',[KepsekPerkembanganSiswaController::class, 'index']);
    Route::get('/kepsek/kinerja-guru',[KepsekKinerjaGuruController::class, 'index']);
    Route::get('/kepsek/monitor-kegiatan',[KepsekMonitorKegiatanController::class,'index']);
});