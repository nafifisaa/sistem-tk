<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Elemen;
use App\Models\PerkembanganSiswa;
use Illuminate\Http\Request;

class KepsekPerkembanganSiswaController extends Controller
{
    public function index(Request $request)
    {
        $totalElemen = Elemen::count();

        $rombel = Rombel::all();

        $siswa = Siswa::with('rombel');

        if ($request->search) {

            $siswa->where(
                'nama_lengkap',
                'like',
                '%' . $request->search . '%'
            );

        }

        if ($request->id_rombel) {

            $siswa->where(
                'id_rombel',
                $request->id_rombel
            );

        }

        $siswa = $siswa
            ->orderBy('nama_lengkap')
            ->get();

        $totalSiswa = $siswa->count();

        $sudahLengkap = 0;
        $perluDilengkapi = 0;
        $belumObservasi = 0;

        foreach($siswa as $item){

            $jumlahElemen = PerkembanganSiswa::where(
                    'id_siswa',
                    $item->id_siswa
                )
                ->distinct('id_elemen')
                ->count('id_elemen');

            if($jumlahElemen == 0){

                $belumObservasi++;

            }
            elseif($jumlahElemen >= $totalElemen){

                $sudahLengkap++;

            }
            else{

                $perluDilengkapi++;

            }

        }

        return view(
            'pages.kepsek.perkembanganSiswa',
            compact(
                'rombel',
                'siswa',
                'totalSiswa',
                'sudahLengkap',
                'perluDilengkapi',
                'belumObservasi',
                'totalElemen'
            )
        );
    }
}