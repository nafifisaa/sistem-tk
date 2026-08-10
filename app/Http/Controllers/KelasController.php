<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Rombel;
use App\Models\GuruRombel;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Galeri;

class KelasController extends Controller{
    public function index(){
        $kelas = Rombel::with([
            'guruRombel.guru',
            'siswa'
        ])->get();

        $totalKelas = Rombel::count();
        $totalSiswa = Siswa::count();
        $rataRata = $totalKelas ? round($totalSiswa / $totalKelas) : 0;

        return view(
            'pages.admin.kelas.index',
            compact('kelas', 'totalKelas', 'totalSiswa', 'rataRata')
        );
    }

    public function create(){
        $guru = Guru::all();

        $tahun = TahunAjaran::all();
        return view(
        'pages.admin.kelas.create',
        compact('guru', 'tahun'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama_rombel' => 'required',
            'tingkat' => 'required',
            'kapasitas' => 'required|numeric',
            'id_tahun_ajaran' => 'required'
        ]); 

        DB::beginTransaction();

        try{

            $rombel = Rombel::create([

                'nama_rombel' => $request->nama_rombel,
                'ruang_kelas' => $request->ruang_kelas,
                'tingkat' => $request->tingkat,
                'kapasitas' => $request->kapasitas,
                'id_tahun_ajaran' => $request->id_tahun_ajaran

            ]);

            if($request->guru_utama){
                GuruRombel::Create([
                    'id_guru' => $request->guru_utama,
                    'id_rombel' => $rombel->id_rombel,
                    'peran' => 'Utama'
                ]);
            }

            if($request->guru_pendamping){

                GuruRombel::Create([
                    'id_guru' => $request->guru_pendamping,
                    'id_rombel' => $rombel->id_rombel,
                    'peran' => 'Pendamping'
                ]);
            }

            DB::commit();

        } catch(\Exception $e){

            DB::rollBack();

            dd($e->getMessage());
        }

        return redirect('/admin/kelas');
    }

    public function edit($id)
    {
        $kelas = Rombel::find($id);

        $guru = Guru::all();

        $tahun = TahunAjaran::all();

        $guru_utama = GuruRombel::where(
            'id_rombel',
            $id
        )->where(
            'peran',
            'Utama'
        )->first();

        $guru_pendamping = GuruRombel::where(
            'id_rombel',
            $id
        )->where(
            'peran',
            'Pendamping'
        )->first();

        return view(
            'pages.admin.kelas.edit',
            compact(
                'kelas',
                'guru',
                'tahun',
                'guru_utama',
                'guru_pendamping'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_rombel' => 'required',
            'tingkat' => 'required',
            'kapasitas' => 'required|numeric',
            'id_tahun_ajaran' => 'required'
        ]);

        DB::beginTransaction();

        try{

            $kelas = Rombel::find($id);

            $kelas->update([

                'nama_rombel' => $request->nama_rombel,
                'ruang_kelas' => $request->ruang_kelas,
                'tingkat' => $request->tingkat,
                'kapasitas' => $request->kapasitas,
                'id_tahun_ajaran' => $request->id_tahun_ajaran
            ]);

            if($request->guru_utama){

                GuruRombel::updateOrCreate(
                    [
                        'id_rombel' => $id,
                        'peran' => 'Utama'
                    ],
                    [
                        'id_guru' => $request->guru_utama
                    ]
                );
            }

            if($request->guru_pendamping){

                GuruRombel::updateOrCreate(
                    [
                        'id_rombel' => $id,
                        'peran' => 'Pendamping'
                    ],
                    [
                        'id_guru' => $request->guru_pendamping
                    ]
                );
            }

            $kelas->update([
                'nama_rombel' => $request->nama_rombel,
                'ruang_kelas' => $request->ruang_kelas,
                'tingkat' => $request->tingkat,
                'kapasitas' => $request->kapasitas,
                'id_tahun_ajaran' => $request->id_tahun_ajaran
            ]);

            DB::commit();

        } catch(\Exception $e){

            DB::rollBack();

            dd($e->getMessage());
        }

        return redirect('/admin/kelas');
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            GuruRombel::where('id_rombel', $id)->delete();

            Siswa::where('id_rombel', $id)
                ->update([
                    'id_rombel' => null
                ]);

            Galeri::where('id_rombel', $id)
                ->update([
                    'id_rombel' => null
                ]);

            $kelas = Rombel::findOrFail($id);
            $kelas->delete();

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            dd($e->getMessage());

        }

        return redirect('/admin/kelas');
    }
}