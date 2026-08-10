<?php

namespace App\Http\Controllers;

use App\Models\Elemen;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Models\PerkembanganSiswa;
use Illuminate\Support\Facades\DB;

class GuruLaporanController extends Controller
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

        $elemen = Elemen::all();


        return view(
            'pages.guru.index',
            compact('siswa', 'elemen', 'rombel', 'guru')
        );
    }
    
    public function riwayat(Request $request)
    {
        $elemen = Elemen::all();
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel.rombel')
            ->findOrFail($idGuru);

        $rombel = $guru
            ->guruRombel
            ->first()
            ->rombel;

        $query = PerkembanganSiswa::with('siswa')
            ->where(
                'id_guru',
                session('id_guru')
            );

        if($request->search){

            $query->where(function($q) use ($request){

                $q->where(
                    'aktivitas',
                    'like',
                    '%'.$request->search.'%'
                )
                ->orWhere(
                    'catatan',
                    'like',
                    '%'.$request->search.'%'
                    )
                ->orWhereHas('elemen', function($q) use ($request){
                    $q->where(
                        'nama_elemen',
                        'like',
                        '%'.$request->search.'%'
                    );
                })
                ->orWhereHas(
                    'siswa',
                    function($siswa) use ($request){

                        $siswa->where(
                            'nama_lengkap',
                            'like',
                            '%'.$request->search.'%'
                        );

                    }
                );

            });

        }

        if($request->tanggal){

            $query->where(
                'tanggal',
                $request->tanggal
            );

        }

        $laporan = $query
            ->orderBy('tanggal','desc')
            ->get();

        $laporanPerTanggal = $laporan->groupBy('tanggal');

        $totalLaporan = $laporan->count();

        return view(
            'pages.guru.riwayatLaporan',
            compact(
                'elemen',
                'laporanPerTanggal',
                'totalLaporan',
                'rombel', 'guru'
            )
        );
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try{

            foreach( $request->laporan as $item){
                PerkembanganSiswa::create([
                'id_siswa' => $item['id_siswa'],
                'id_guru' => session('id_guru'),
                'tanggal' => $item['tanggal'],
                'id_elemen' => $item['id_elemen'],
                'id_sub_elemen' => $item['id_sub_elemen'],
                'mood' => $item['mood'],
                'aktivitas' => $item['aktivitas'],
                'catatan' => $item['catatan']
            ]);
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

    public function show($id)
    {
        return response()->json(
            PerkembanganSiswa::findOrFail($id)
        );
    }

    public function update( Request $request, $id )
    {
        $laporan = PerkembanganSiswa::findOrFail($id);

        $laporan->update([
            'tanggal' => $request->tanggal,
            'id_elemen' => $request->id_elemen,
            'id_sub_elemen' => $request->id_sub_elemen,
            'mood' => $request->mood,
            'aktivitas' => $request->aktivitas,
            'catatan' => $request->catatan
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function destroy($id)
    {
        PerkembanganSiswa::findOrFail($id)
            ->delete();

        return response()->json([
            'success' => true
        ]);
    }
}