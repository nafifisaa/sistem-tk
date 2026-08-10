<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\PerkembanganSiswa;
use App\Models\Rapor;
use App\Models\Guru;

class DataSiswaController extends Controller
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
        $tahunAjaran = TahunAjaran::orderBy(
            'tahun_ajaran',
            'desc'
        )->get();

        $idTahunAjaran = request('id_tahun_ajaran');

        if(!$idTahunAjaran){
            $idTahunAjaran = $tahunAjaran ->first() ->id_tahun_ajaran;
        }

        $periode = TahunAjaran::findOrFail($idTahunAjaran);

        [$tahunAwal, $tahunAkhir] = explode('/', $periode->tahun_ajaran);

        if (strtolower($periode->semester) == 'ganjil') {
            $mulai = $tahunAwal . '-07-01';
            $selesai = $tahunAwal . '-12-31';
        } else {
            $mulai = $tahunAkhir . '-01-01';
            $selesai = $tahunAkhir . '-06-30';
        }
        
        $siswa = Siswa::with([
            'presensi',
            'rapor'
        ])
        ->where('id_rombel', $idRombel)
        ->withCount([
            'perkembangan as perkembangan_count' => function ($query) use ($mulai, $selesai) {
                $query->whereBetween('tanggal', [$mulai, $selesai]);
            }
        ])
        ->orderBy('nama_lengkap')
        ->get();
        

        foreach($siswa as $item){
            $presensiSemester = $item->presensi->whereBetween(
                'tanggal',
                [$mulai, $selesai]
            );

            $item->hadir = $presensiSemester
                ->where('status', 'hadir')
                ->count();

            // sakit dianggap izin
            $item->izin = $presensiSemester
                ->where('status', 'sakit')
                ->count();

            // tidak_hadir dianggap alfa
            $item->alfa = $presensiSemester
                ->where('status', 'tidak_hadir')
                ->count();

            $item->totalHari =
                $item->hadir +
                $item->izin +
                $item->alfa;

            $item->persenHadir =$item->totalHari > 0
                ? round(($item->hadir / $item->totalHari) * 100)
                : 0;
            
            $jumlahRapor = $item->rapor
                ->where('id_tahun_ajaran', $idTahunAjaran)
                ->count();
            
            $item->statusRapor = $jumlahRapor == 3;
        }

        $idSiswaDipilih = request('id_siswa');
        $laporanPerElemen = collect();
        $rapor = collect();
        $pesan = null;

        if($idSiswaDipilih && $idTahunAjaran){

            $periode = TahunAjaran::findOrFail(
                $idTahunAjaran
            );

            [$tahunAwal,$tahunAkhir] = explode(
                '/',
                $periode->tahun_ajaran
            );

            if(strtolower($periode->semester) == 'ganjil'){

                $mulai = $tahunAwal.'-07-01';
                $selesai = $tahunAwal.'-12-31';

            }else{

                $mulai = $tahunAkhir.'-01-01';
                $selesai = $tahunAkhir.'-06-30';

            }

            $laporan = PerkembanganSiswa::with([
                'elemen',
                'subElemen'
            ])
            ->where('id_siswa',$idSiswaDipilih)
            ->whereBetween(
                'tanggal',
                [$mulai,$selesai]
            )
            ->get();

            $laporanPerElemen =
                $laporan->groupBy(
                    'id_elemen'
                );

            $rapor = Rapor::where(
                'id_siswa',
                $idSiswaDipilih
            )
            ->where(
                'id_tahun_ajaran',
                $idTahunAjaran
            )
            ->get()
            ->keyBy('id_elemen');

        }

        return view(
            'pages.guru.dataSiswa',
            compact(
                'siswa',
                'tahunAjaran',
                'rombel',
                'laporanPerElemen',
                'idSiswaDipilih',
                'idTahunAjaran',
                'rapor',
                'pesan', 'guru'
            )
        );
    }
}