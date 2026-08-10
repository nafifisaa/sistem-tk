<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;
use App\Models\TahunAjaran;
use App\Models\User as Login;

class PengaturanController extends Controller
{

    public function index()
    {
        $pengaturan = Pengaturan::first();

        $tahun = TahunAjaran::all();

        $admin = Login::where('id_role', 1)->first();

        return view(
            'pages.admin.pengaturan',
            compact(
                'pengaturan',
                'tahun',
                'admin'
            )
        );
    }

    public function storeTahunAjaran(Request $request)
    {
        $cek = TahunAjaran::where(
            'tahun_ajaran',
            $request->tahun_ajaran
        )
        ->where(
            'semester',
            $request->semester
        )
        ->exists();

        if($cek){
            return back()->with(
                'error',
                'Tahun ajaran sudah ada'
            );
        }

        TahunAjaran::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester
        ]);

        return back()->with(
            'success',
            'Tahun ajaran berhasil ditambahkan'
        );
    }

    public function update(Request $request)
    {
        $pengaturan = Pengaturan::first();

        $pengaturan->update([
            'nama_sekolah' => $request->nama_sekolah,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'id_tahun_ajaran' => $request->id_tahun_ajaran
        ]);

        $admin = Login::where(
            'id_role',
            1
        )->first();

        $admin->update([
            'username' => $request->username
        ]);

        if($request->password_baru){
            $admin->update([
                'password' => bcrypt(
                    $request->password_baru
                )
            ]);
        }

        return back()->with(
            'success',
            'Pengaturan berhasil disimpan'
        );
    }
}