<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\OrangTua;
use App\Models\AlamatSiswa;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PerkembanganSiswa;
use App\Models\Presensi;


class SiswaController extends Controller{
    public function index(Request $request){
        $siswa = Siswa::with('rombel');
        $rombel = Rombel::orderBy('nama_rombel')->get();

        if($request->search){

            $siswa->where(function($q) use ($request){

                $q->where(
                    'nama_lengkap',
                    'like',
                    '%'.$request->search.'%'
                )

                ->orWhere(
                    'nomor_induk',
                    'like',
                    '%'.$request->search.'%'
                );

            });
        }

        $siswa = $siswa->get();
        $totalSiswa = Siswa::count();
        $totalLaki = Siswa::where('jenis_kelamin','Laki-laki')->count();
        $totalPerempuan = Siswa::where('jenis_kelamin','Perempuan')->count();


        return view(
            'pages.admin.siswa.index',
            compact('siswa', 'totalSiswa', 'totalLaki', 'totalPerempuan', 'rombel')
        );
    }

    public function create(){
        $rombel = Rombel::all();

        return view(
            'pages.admin.siswa.create',
            compact('rombel')
        );
    }

    public function store(Request $request){
        DB::beginTransaction();

        try{

            $request->validate([
                'nama_lengkap' => 'required',
                'nama_panggilan' => 'required'
            ]);

            $umur = \Carbon\Carbon::parse($request->tanggal_lahir)->age;

            if ($umur < 4 || $umur > 7) {
                return back()
                    ->withErrors([
                        'tanggal_lahir' => 'Usia siswa harus antara 4 sampai 7 tahun.'
                    ])
                    ->withInput();
            }

            $foto = null;

            if ($request->hasFile('foto')) {

                $namaFoto = time() . '_' . $request->file('foto')->getClientOriginalName();

                $request->file('foto')->move(
                    public_path('foto_siswa'),
                    $namaFoto
                );

                $foto = 'foto_siswa/' . $namaFoto;
            }

            $siswa = Siswa::create([
                'nomor_induk' => $request->nomor_induk,
                'nama_lengkap' => $request->nama_lengkap,
                'nama_panggilan' => $request->nama_panggilan,
                'id_rombel' => $request->id_rombel,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama,
                'anak_ke' => $request->anak_ke,
                'foto' => $foto
            ]);

            OrangTua::create([
                'id_siswa' => $siswa->id_siswa,
                'nama_lengkap' => $request->ayah_nama,
                'peran' => 'ayah',
                'pekerjaan' => $request->ayah_pekerjaan
            ]);

            OrangTua::create([
                'id_siswa' => $siswa->id_siswa,
                'nama_lengkap' => $request->ibu_nama,
                'peran' => 'ibu',
                'pekerjaan' => $request->ibu_pekerjaan
            ]);

            AlamatSiswa::create([
                'id_siswa' => $siswa->id_siswa,
                'jalan' => $request->jalan,
                'desa' => $request->desa,
                'kecamatan' => $request->kecamatan,
                'kabupaten' => $request->kabupaten,
                'provinsi' => $request->provinsi
            ]);

            DB::commit();

        } catch(\Exception $e){

            DB::rollBack();

            dd($e->getMessage());
        }

        return redirect('/admin/siswa');
    }

    public function edit($id){
        $siswa = Siswa::findOrFail($id);

        $rombel = Rombel::all();

        $ortu = OrangTua::where(
            'id_siswa',
            $id
        )->get();

        $ayah = $ortu->where(
            'peran',
            'ayah'
        )->first();

        $ibu = $ortu->where(
            'peran',
            'ibu'
        )->first();

        $alamat = AlamatSiswa::where(
            'id_siswa',
            $id
        )->first();

        return view(
            'pages.admin.siswa.edit',
            compact(
                'siswa',
                'rombel',
                'ayah',
                'ibu',
                'alamat'
            )
        );
    }

    public function update(Request $request, $id){
        DB::beginTransaction();
        $umur = \Carbon\Carbon::parse($request->tanggal_lahir)->age;

        if ($umur < 4 || $umur > 7) {
            return back()
                ->withErrors([
                    'tanggal_lahir' => 'Usia siswa harus antara 4 sampai 7 tahun.'
                ])
                ->withInput();
        }

        try {
            $siswa = Siswa::findOrFail($id);
            $foto = $siswa->foto;

            if ($request->hasFile('foto')) {

                // Hapus foto lama
                if ($foto && file_exists(public_path($foto))) {
                    unlink(public_path($foto));
                }

                // Upload foto baru
                $namaFoto = time().'_'.$request->file('foto')->getClientOriginalName();

                $request->file('foto')->move(
                    public_path('foto_siswa'),
                    $namaFoto
                );

                $foto = 'foto_siswa/'.$namaFoto;
            }

            Siswa::where('id_siswa', $id)->update([
                'nomor_induk' => $request->nomor_induk,
                'nama_lengkap' => $request->nama_lengkap,
                'nama_panggilan' => $request->nama_panggilan,
                'id_rombel' => $request->id_rombel,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama,
                'anak_ke' => $request->anak_ke,
                'foto' => $foto
            ]);

            $ayah = OrangTua::where('id_siswa', $id)
                ->where('peran', 'ayah')
                ->first();

            if ($ayah) {
                $ayah->update([
                    'nama_lengkap' => $request->ayah_nama,
                    'pekerjaan' => $request->ayah_pekerjaan
                ]);
            }

            $ibu = OrangTua::where('id_siswa', $id)
                ->where('peran', 'ibu')
                ->first();

            if ($ibu) {
                $ibu->update([
                    'nama_lengkap' => $request->ibu_nama,
                    'pekerjaan' => $request->ibu_pekerjaan
                ]);
            }

            $alamat = AlamatSiswa::where('id_siswa', $id)->first();

            if ($alamat) {
                $alamat->update([
                    'jalan' => $request->jalan,
                    'desa' => $request->desa,
                    'kecamatan' => $request->kecamatan,
                    'kabupaten' => $request->kabupaten,
                    'provinsi' => $request->provinsi
                ]);
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            dd($e->getMessage());
        }

        return redirect('/admin/siswa');
    }

    private function hapusSiswa(array $ids)
    {
        DB::transaction(function () use ($ids) {

            AlamatSiswa::whereIn('id_siswa', $ids)->delete();
            OrangTua::whereIn('id_siswa', $ids)->delete();
            PerkembanganSiswa::whereIn('id_siswa', $ids)->delete();
            Presensi::whereIn('id_siswa', $ids)->delete();

            Siswa::destroy($ids);
        });
    }

    public function destroy($id)
    {
        try {

            $this->hapusSiswa([$id]);

            return redirect('/admin/siswa')
                ->with('success', 'Siswa berhasil dihapus.');

        } catch (\Exception $e) {

            return back()
                ->with('error', $e->getMessage());

        }
    }

    public function export($id){
        $siswa = Siswa::findOrFail($id);

        $ortu = OrangTua::where(
            'id_siswa',
            $id
        )->get();

        $ayah = $ortu->where(
            'peran',
            'ayah'
        )->first();

        $ibu = $ortu->where(
            'peran',
            'ibu'
        )->first();

        $alamat = AlamatSiswa::where(
            'id_siswa',
            $id
        )->first();

        $pdf = Pdf::loadView(
            'pages.admin.siswa.export',
            compact(
                'siswa',
                'ayah',
                'ibu',
                'alamat'
            )
        );

        return $pdf->download(
            'data_siswa_'.$siswa->nama_lengkap.'.pdf'
        );
    }

    public function qr($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view(
            'pages.admin.siswa.qr',
            compact('siswa')
        );
    }



    public function bulkDelete(Request $request)
    {
        try {

            $this->hapusSiswa($request->ids);

            return response()->json([
                'success' => true
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);

        }
    }

    public function bulkMove(Request $request)
    {
        Siswa::whereIn(
            'id_siswa',
            $request->ids
        )->update([

            'id_rombel' => $request->id_rombel

        ]);

        return response()->json([
            'success' => true
        ]);
    }
    
}