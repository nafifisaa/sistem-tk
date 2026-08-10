<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Rombel;
use App\Models\Presensi;
use Carbon\Carbon;
use App\Models\PerkembanganSiswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();

        $totalGuru = Guru::count();

        $totalKelas = Rombel::count();
        
        $totalLaporan = PerkembanganSiswa::whereMonth(
            'tanggal',
            now()->month
        )
        ->whereYear(
            'tanggal',
            now()->year
        )
        ->count();
        
        $totalPresensi = Presensi::count();

        $totalHadir = Presensi::where(
            'status',
            'hadir'
        )->count();

        $rataKehadiran = $totalPresensi > 0
            ? round(($totalHadir / $totalPresensi) * 100)
            : 0;


        $kehadiranMingguan = [];

        for($i = 0; $i < 5; $i++){

            $tanggal = Carbon::now()
                ->startOfWeek()
                ->addDays($i);

            $jumlah = Presensi::whereDate(
                'tanggal',
                $tanggal
            )
            ->where(
                'status',
                'hadir'
            )
            ->count();

            $kehadiranMingguan[] = [
                'hari' => $tanggal->translatedFormat('D'),
                'jumlah' => $jumlah
            ];
        }

        $distribusiSiswa = Rombel::withCount('siswa')
            ->orderBy('nama_rombel')
            ->get();


        $laporanBulanan = [];

        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        for($tanggal = $awalBulan->copy(); $tanggal <= $akhirBulan; $tanggal->addDay()){

            $jumlah = PerkembanganSiswa::whereDate(
                'tanggal',
                $tanggal
            )->count();

            $laporanBulanan[] = [
                'tanggal' => $tanggal->format('d'),
                'jumlah' => $jumlah
            ];
        }

        $kinerjaGuru = Guru::withCount('perkembangan')
            ->orderByDesc('perkembangan_count')
            ->take(5)
            ->get();

        return view(
            'pages.admin.dashboard',
            compact(
                'totalSiswa',
                'totalGuru',
                'totalKelas',
                'totalLaporan',
                'rataKehadiran',
                'kehadiranMingguan',
                'distribusiSiswa',
                'laporanBulanan',
                'kinerjaGuru'
            )
        );
            }
}