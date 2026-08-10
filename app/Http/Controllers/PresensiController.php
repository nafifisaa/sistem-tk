<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    public function index()
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel.rombel')
            ->findOrFail($idGuru);

        $idRombel = $guru
            ->guruRombel
            ->first()
            ->id_rombel;

        $rombel = $guru
            ->guruRombel
            ->first()
            ->rombel;

        $siswa = Siswa::where(
            'id_rombel',
            $idRombel
        )
        ->orderBy('nama_lengkap')
        ->get();

        $tanggalHariIni = now()->toDateString();

        $totalSiswa = $siswa->count();

        $hadir = Presensi::where(
            'tanggal',
            $tanggalHariIni
        )
        ->where(
            'status',
            'hadir'
        )
        ->whereHas('siswa', function($q) use ($idRombel){

            $q->where(
                'id_rombel',
                $idRombel
            );

        })
        ->count();

        $tidakHadir = Presensi::where(
            'tanggal',
            $tanggalHariIni
        )
        ->where(
            'status',
            'tidak_hadir'
        )
        ->count();

        $sakit = Presensi::where(
            'tanggal',
            $tanggalHariIni
        )
        ->where(
            'status',
            'sakit'
        )
        ->count();

        return view(
            'pages.guru.presensi',
            compact(
                'siswa',
                'rombel',
                'totalSiswa',
                'hadir',
                'tidakHadir',
                'sakit', 'guru'
            )
        );
    }

    public function simpan(Request $request)
    {
        DB::beginTransaction();

        try{

            foreach(
                $request->presensi
                as $item
            ){

                Presensi::updateOrCreate(

                    [
                        'id_siswa' => $item['id_siswa'],
                        'tanggal' => date('Y-m-d')
                    ],

                    [
                        'id_guru' => session('id_guru'),
                        'status' => $item['status'],
                        'jam_presensi' => now()->format('H:i:s'),
                        'metode' => 'manual'
                    ]

                );
            }

            DB::commit();

            return response()->json([
                'success' => true
            ]);

        }catch(\Exception $e){

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],500);

        }
    }
}