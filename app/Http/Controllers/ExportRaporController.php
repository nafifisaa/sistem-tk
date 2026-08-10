<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Rapor;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportRaporController extends Controller
{
    public function index()
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel')
            ->findOrFail($idGuru);

        $idRombel = $guru
            ->guruRombel
            ->first()
            ->id_rombel;

        $tahunAjaran = TahunAjaran::orderBy(
            'tahun_ajaran',
            'desc'
        )->get();

        $idTahunAjaran = request('id_tahun_ajaran');

        if(!$idTahunAjaran){
            $idTahunAjaran = $tahunAjaran
                ->first()
                ->id_tahun_ajaran;
        }

        $siswa = Siswa::with('rapor')
            ->where('id_rombel', $idRombel)
            ->orderBy('nama_lengkap')
            ->get();

        foreach($siswa as $item){

            $jumlah = $item->rapor
                ->where(
                    'id_tahun_ajaran',
                    $idTahunAjaran
                )
                ->count();

            $item->statusRapor = $jumlah == 3;

        }

        return view(
            'pages.guru.exportRapor.index',
            compact(
                'siswa',
                'tahunAjaran',
                'idTahunAjaran'
            )
        );
    }

    public function export($idSiswa,$idTahunAjaran)
    {

        $siswa = Siswa::with('rombel')
            ->findOrFail($idSiswa);

        $guru = Guru::findOrFail(
            session('id_guru')
        );

        $tahunAjaran = TahunAjaran::findOrFail(
            $idTahunAjaran
        );

        $rapor = Rapor::with('elemen')
            ->where(
                'id_siswa',
                $idSiswa
            )
            ->where(
                'id_tahun_ajaran',
                $idTahunAjaran
            )
            ->orderBy('id_elemen')
            ->get();

        $pdf = Pdf::loadView(
            'pages.guru.exportRapor.export',
            compact(
                'siswa',
                'guru',
                'rapor',
                'tahunAjaran'
            )
        );

        return $pdf->download(
            'rapor_'.$siswa->nama_lengkap.'.pdf'
        );

    }

}