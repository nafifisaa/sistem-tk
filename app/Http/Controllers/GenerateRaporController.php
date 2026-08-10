<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\PerkembanganSiswa;
use Illuminate\Http\Request;
use App\Models\TahunAjaran;
use App\Models\Rapor;
use App\Services\OpenRouterService;
use App\Models\Galeri;
use App\Models\Rombel;
use App\Models\Guru;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateRaporController extends Controller
{
    protected $openRouter;

    public function __construct(
        OpenRouterService $openRouter
    ){
        $this->openRouter = $openRouter;
    }

    public function index()
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel.rombel')
            ->findOrFail($idGuru);

        $idRombel = $guru
            ->guruRombel
            ->first()
            ->id_rombel;

        $rombelGuru = $guru
            ->guruRombel
            ->first()
            ->rombel;

        $siswa = Siswa::where(
                'id_rombel',
                $idRombel
            )
            ->orderBy('nama_lengkap')
            ->get();

        $tahunAjaran = TahunAjaran::all();

        $today = now();

        if ($today->month >= 7) {

            $tahun = $today->year . '/' . ($today->year + 1);
            $semester = 'Ganjil';

        } else {

            $tahun = ($today->year - 1) . '/' . $today->year;
            $semester = 'Genap';

        }

        $tahunAjaranAktif = TahunAjaran::where('tahun_ajaran', $tahun)
            ->where('semester', $semester)
            ->first();

        $rombel = Rombel::where('id_rombel', $idRombel)
            ->orWhere('nama_rombel', 'Semua Kelas')
            ->orderBy('nama_rombel')
            ->get();

        $idSiswaDipilih = request('id_siswa');
        $idTahunAjaran = request('id_tahun_ajaran');

        $laporanPerElemen = collect();
        $rapor = collect();
        $pesan = null;
        
        if($idSiswaDipilih && $idTahunAjaran){

            $periode = TahunAjaran::findOrFail($idTahunAjaran);

            [$tahunAwal, $tahunAkhir] = explode('/', $periode->tahun_ajaran);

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
            ->whereBetween('tanggal',[$mulai,$selesai])
            ->get();

            $laporanPerElemen = $laporan->groupBy('id_elemen');

            $rapor = Rapor::where('id_siswa',$idSiswaDipilih)
                ->where('id_tahun_ajaran',$idTahunAjaran)
                ->get()
                ->keyBy('id_elemen');

            if($laporan->isEmpty()){
                $pesan = 'Belum ada laporan perkembangan pada periode yang dipilih';
            }
        }

        return view(
            'pages.guru.generateRapor',
            compact(
                'siswa',
                'tahunAjaran',
                'tahunAjaranAktif',
                'rombel',
                'rombelGuru',
                'idSiswaDipilih',
                'idTahunAjaran',
                'laporanPerElemen',
                'rapor',
                'pesan', 'guru'
            )
        );
    }

    public function loadData(Request $request)
    {
        $laporan = PerkembanganSiswa::with([
            'elemen',
            'subElemen',
            'siswa'
        ])
        ->where(
            'id_siswa',
            $request->id_siswa
        )
        ->get();

        $laporanPerElemen =
        $laporan->groupBy(
            'id_elemen'
        );

        return response()->json(
            $laporanPerElemen
        );
    }

    public function simpanRapor(Request $request)
    {
        try{

            foreach($request->narasi as $idElemen => $narasi){

                Rapor::updateOrCreate(

                    [
                        'id_siswa' => $request->id_siswa,
                        'id_tahun_ajaran' => $request->id_tahun_ajaran,
                        'id_elemen' => $idElemen
                    ],

                    [
                        'narasi' => $narasi,
                        'foto' => $request->foto[$idElemen] ?? null
                    ]

                );

            }

            return back()->with(
                'success',
                'Rapor berhasil disimpan'
            );

        }catch(\Throwable $e){

            dd($e->getMessage(), $e->getFile(), $e->getLine());

        }
    }

    public function generateAI(Request $request)
    {
        try{
            $laporan = PerkembanganSiswa::with(
                'subElemen'
            )
            ->where(
                'id_siswa',
                $request->id_siswa
            )
            ->where(
                'id_elemen',
                $request->id_elemen
            )
            ->get();

            $prompt = '';

            foreach($laporan as $item){

                $prompt .=
                    "Sub Elemen : "
                    . $item->subElemen->nama_sub_elemen
                    . "\n";

                $prompt .=
                    "Aktivitas : "
                    . $item->aktivitas
                    . "\n";

                $prompt .=
                    "Catatan : "
                    . $item->catatan
                    . "\n\n";

            }

            $narasi =
                $this->openRouter
                ->generateNarasi($prompt);

            return response()->json([
                'narasi' => $narasi
            ]);
        }catch (\Throwable $e) {

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ],500);

        }
    }

    public function getGaleri()
    {
        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel')
            ->findOrFail($idGuru);

        $idRombel = $guru
            ->guruRombel
            ->first()
            ->id_rombel;

        $galeri = Galeri::with('rombel')
            ->where(function ($q) use ($idRombel) {

                $q->where('id_rombel', $idRombel)
                ->orWhereNull('id_rombel');

            })
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json($galeri);
    }

    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:4096'
        ]);

        $idGuru = session('id_guru');

        $guru = Guru::with('guruRombel')
            ->findOrFail($idGuru);

        $idRombel = $guru
            ->guruRombel
            ->first()
            ->id_rombel;

        $uploadedFile = $request->file('foto');
        $originalName = pathinfo(
            $uploadedFile->getClientOriginalName(),
            PATHINFO_FILENAME
        );
        $extension = $uploadedFile->extension();
        $namaFile = time() . '_' . Str::slug($originalName) . '.' . $extension;

        $uploadedFile->storeAs(
            'galeri',
            $namaFile,
            'public'
        );

        Galeri::create([
            'judul_kegiatan' => 'Upload Guru',
            'tanggal' => now(),
            'foto' => $namaFile,
            'id_rombel' => $idRombel
        ]);

        return response()->json([
            'success' => true,
            'foto' => $namaFile
        ]);
    }
}