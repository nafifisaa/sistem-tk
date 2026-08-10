<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Presensi;
use App\Models\KegiatanPembelajaran;
use App\Models\GuruRombel;
use App\Models\Rombel;
use Carbon\Carbon;
use App\Models\PerkembanganSiswa;
use Illuminate\Support\Facades\DB;

class DashboardKepsekController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Card Atas
        $totalSiswa = Siswa::count();

        $totalGuru = Guru::count();

        $hadirHariIni = Presensi::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->count();

        $guruIsiLaporan = KegiatanPembelajaran::whereDate('tanggal', $today)
            ->distinct('id_guru')
            ->count('id_guru');

        $totalWaliKelas = GuruRombel::count();

        $ringkasanKelas = Rombel::with([
            'siswa',
            'guruRombel.guru'
        ])->get();

        $progressGuru = Guru::with(['guruRombel.rombel.siswa'])
            ->get()
            ->map(function ($guru) use ($today) {

                $jumlahSiswa = optional(
                    $guru->guruRombel->first()?->rombel
                )->siswa->count() ?? 0;

                $jumlahLaporan = PerkembanganSiswa::whereDate('tanggal', $today)
                    ->where('id_guru', $guru->id_guru)
                    ->count();

                return [

                    'nama' => $guru->nama_lengkap,

                    'jumlah' => $jumlahLaporan,

                    'total' => $jumlahSiswa,

                    'progress' => $jumlahSiswa > 0
                        ? round(($jumlahLaporan / $jumlahSiswa) * 100)
                        : 0

                ];

            });

        $hari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];

        $hadir = [];
        $izin = [];
        $sakit = [];

        $startWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);

        for($i=0; $i<5; $i++){

            $tanggal = $startWeek->copy()->addDays($i);

            $hadir[] = Presensi::whereDate('tanggal',$tanggal)
                ->where('status','hadir')
                ->count();

            $izin[] = Presensi::whereDate('tanggal',$tanggal)
                ->where('status','izin')
                ->count();

            $sakit[] = Presensi::whereDate('tanggal',$tanggal)
                ->where('status','sakit')
                ->count();
        }

        $performaKelas = Rombel::with([
            'guruRombel',
            'siswa'
        ])->get()->map(function ($rombel) use ($today) {

            $guruIds = $rombel->guruRombel->pluck('id_guru');

            $siswaIds = $rombel->siswa->pluck('id_siswa');

            $jumlahKegiatan = KegiatanPembelajaran::whereDate('tanggal', $today)
                ->whereIn('id_guru', $guruIds)
                ->count();

            $jumlahLaporan = PerkembanganSiswa::whereDate('tanggal', $today)
                ->whereIn('id_siswa', $siswaIds)
                ->count();

            return [
                'kelas' => $rombel->nama_rombel,
                'kegiatan' => $jumlahKegiatan,
                'laporan' => $jumlahLaporan
            ];
        });

        return view(
            'pages.kepsek.dashboard',
            compact(
                'totalSiswa',
                'totalGuru',
                'hadirHariIni',
                'guruIsiLaporan',
                'totalWaliKelas',
                'ringkasanKelas',
                'progressGuru',
                'hari',
                'hadir',
                'izin',
                'sakit',
                'performaKelas'
            )
        );
    }
}