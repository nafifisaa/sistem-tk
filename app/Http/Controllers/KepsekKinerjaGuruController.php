<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\PerkembanganSiswa;
use App\Models\KegiatanPembelajaran;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KepsekKinerjaGuruController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->periode ?? 'minggu';

        if($periode == 'minggu'){

            $mulai = Carbon::now()->startOfWeek();
            $selesai = Carbon::now()->endOfWeek();

        }elseif($periode == 'bulan'){

            $mulai = Carbon::now()->startOfMonth();
            $selesai = Carbon::now()->endOfMonth();

        }else{

            if(now()->month <= 6){

                $mulai = Carbon::create(
                    now()->year,
                    1,
                    1
                );

                $selesai = Carbon::create(
                    now()->year,
                    6,
                    30
                );

            }else{

                $mulai = Carbon::create(
                    now()->year,
                    7,
                    1
                );

                $selesai = Carbon::create(
                    now()->year,
                    12,
                    31
                );

            }

        }

        $totalLaporan = PerkembanganSiswa::whereBetween(
            'tanggal',
            [$mulai,$selesai]
        )->count();

        $totalKegiatan = KegiatanPembelajaran::whereBetween(
            'tanggal',
            [$mulai,$selesai]
        )->count();

        $totalGuru = Guru::count();

        $guruAktif = PerkembanganSiswa::whereBetween(
            'tanggal',
            [$mulai,$selesai]
        )
        ->distinct('id_guru')
        ->count('id_guru');

        $rombels = Rombel::with([
            'guruRombel.guru'
        ])->get();

        $rincianAdministrasi = $rombels->map(function ($rombel) use ($mulai,$selesai,$periode){

            $jumlahSiswa = Siswa::where(
                'id_rombel',
                $rombel->id_rombel
            )->count();

            $guruIds = $rombel
                ->guruRombel
                ->pluck('id_guru');

            $namaGuru = $rombel
                ->guruRombel
                ->map(function($item){

                    return $item->guru->nama_lengkap;

                });

            $jumlahHari = match ($periode) {

                'minggu' => 5,

                'bulan' => now()->daysInMonth,

                default => now()->month <= 6
                    ? 181
                    : 184

            };

            $targetLaporan =

                $jumlahSiswa

                *

                $jumlahHari;

            $laporan = PerkembanganSiswa::whereIn(
                'id_guru',
                $guruIds
            )
            ->whereBetween(
                'tanggal',
                [$mulai,$selesai]
            )
            ->count();

            $kegiatan = KegiatanPembelajaran::whereIn(
                'id_guru',
                $guruIds
            )
            ->whereBetween(
                'tanggal',
                [$mulai,$selesai]
            )
            ->distinct('tanggal')
            ->count('tanggal');

            $presensi = Presensi::whereIn(
                'id_guru',
                $guruIds
            )
            ->whereBetween(
                'tanggal',
                [$mulai,$selesai]
            )
            ->distinct('tanggal')
            ->count('tanggal');

            $targetKegiatan = $jumlahHari;

            $targetPresensi = $jumlahHari;

            $persenLaporan = $targetLaporan ?
                round( $laporan / $targetLaporan  * 100 ) :0;

            $persenKegiatan = $targetKegiatan ?
                round( min($kegiatan,$targetKegiatan)  / $targetKegiatan * 100) :0;

            $persenPresensi = $targetPresensi ?
                round( min($presensi,$targetPresensi) / $targetPresensi * 100) :0;

            $total = round(( $persenLaporan + $persenKegiatan + $persenPresensi ) / 3);

            if($total>=90){
                $status='Sangat Baik';
            }elseif($total>=75){
                $status='Baik';
            }elseif($total>=50){
                $status='Cukup';
            }else{
                $status='Perlu Pendampingan';
            }

            return [
                'kelas'=>$rombel->nama_rombel,
                'jumlahSiswa'=>$jumlahSiswa,
                'guru'=>$namaGuru,
                'laporan'=>$persenLaporan,
                'kegiatan'=>$persenKegiatan,
                'presensi'=>$persenPresensi,
                'total'=>$total,
                'status'=>$status
            ];
        });

        $kontribusiGuru = $rombels->map(function ($rombel) use ($mulai, $selesai) {

            $hasilGuru = $rombel->guruRombel->map(function ($item) use ($mulai, $selesai) {

                $laporan = PerkembanganSiswa::where(
                    'id_guru',
                    $item->id_guru
                )
                ->whereBetween(
                    'tanggal',
                    [$mulai, $selesai]
                )
                ->count();

                $kegiatan = KegiatanPembelajaran::where(
                    'id_guru',
                    $item->id_guru
                )
                ->whereBetween(
                    'tanggal',
                    [$mulai, $selesai]
                )
                ->count();

                $presensi = Presensi::where(
                    'id_guru',
                    $item->id_guru
                )
                ->whereBetween(
                    'tanggal',
                    [$mulai, $selesai]
                )
                ->distinct('tanggal')
                ->count('tanggal');

                $total = $laporan + $kegiatan + $presensi;

                return [

                    'nama' => $item->guru->nama_lengkap,

                    'laporan' => $laporan,

                    'kegiatan' => $kegiatan,

                    'presensi' => $presensi,

                    'total' => $total

                ];

            });

            return [

                'kelas' => $rombel->nama_rombel,

                'guru' => $hasilGuru

            ];

        });
        
        return view(
            'pages.kepsek.kinerjaGuru',
            compact(
                'periode',
                'totalLaporan',
                'totalKegiatan',
                'totalGuru',
                'guruAktif',
                'rincianAdministrasi',
                'kontribusiGuru'
            )
        );
    }
}
