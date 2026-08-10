<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Elemen;
use App\Models\SubElemen;
use App\Models\Guru;
use App\Models\KegiatanPembelajaran;
use Illuminate\Support\Facades\DB;

class KegiatanController extends Controller
{
    public function index()
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel.rombel')
            ->findOrFail($idGuru);

        $rombel = $guru
            ->guruRombel
            ->first()
            ->rombel;

        $elemen = Elemen::all();

        return view(
            'pages.guru.kegiatan',
            compact('elemen', 'rombel', 'guru')
        );
        
    }

    public function getSubElemen($id){
        return response()->json(
            SubElemen::where(
                'id_elemen',
                $id
            )->get()
        );
    }

    public function simpan(Request $request){

        DB::beginTransaction();

        try{
            foreach($request->kegiatan as $item){
                KegiatanPembelajaran::create([

                    'id_guru' => session('id_guru'),
                    'id_elemen' => $item['id_elemen'],

                    'id_sub_elemen' => $item['id_sub_elemen'], 
                    'tanggal' => $item['tanggal'],
                    'kegiatan' => $item['kegiatan'],
                    'catatan' => $item['catatan']

                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true
            ]);
        }
        catch(\Exception $e){

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ],500);

        }
    }

    public function show($id)
    {
        $kegiatan = KegiatanPembelajaran::where(
                'id_kegiatan',
                $id
            )
            ->where(
                'id_guru',
                session('id_guru')
            )
            ->firstOrFail();

        return response()->json($kegiatan);
    }

    public function update( Request $request, $id )
    {
        $kegiatan = KegiatanPembelajaran::where(
                'id_kegiatan',
                $id
            )
            ->where(
                'id_guru',
                session('id_guru')
            )
            ->firstOrFail();

        $kegiatan->update([

            'tanggal' =>
            $request->tanggal,

            'id_elemen' =>
            $request->id_elemen,

            'id_sub_elemen' =>
            $request->id_sub_elemen,

            'kegiatan' =>
            $request->kegiatan,

            'catatan' =>
            $request->catatan

        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function riwayat(Request $request)
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel.rombel')
            ->findOrFail($idGuru);

        $rombel = $guru
            ->guruRombel
            ->first()
            ->rombel;

        $elemen = Elemen::all();

        $query = KegiatanPembelajaran::with('elemen')
            ->where(
                'id_guru',
                session('id_guru')
            );

        if($request->search){

            $query->where(function($q) use ($request){

                $q->where(
                    'kegiatan',
                    'like',
                    '%'.$request->search.'%'
                )
                ->orWhere(
                    'catatan',
                    'like',
                    '%'.$request->search.'%'
                )
                ->orWhereHas(
                    'elemen',
                    function($elemen) use ($request){

                        $elemen->where(
                            'nama_elemen',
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

        $kegiatan = $query
            ->orderBy('tanggal','desc')
            ->get();

        $kegiatanPerTanggal =
        $kegiatan->groupBy('tanggal');

        $totalKegiatan =
        $kegiatan->count();

        return view(
            'pages.guru.riwayatKegiatan',
            compact(
                'elemen',
                'kegiatanPerTanggal',
                'totalKegiatan',
                'rombel', 'guru'
            )
        );
    }

    public function destroy($id)
    {
        $kegiatan = KegiatanPembelajaran::where(
                'id_kegiatan',
                $id
            )
            ->where(
                'id_guru',
                session('id_guru')
            )
            ->firstOrFail();

        $kegiatan->delete();

        return response()->json([
            'success' => true
        ]);
    }
}