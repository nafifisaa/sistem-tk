<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Rombel;
use App\Models\KegiatanPembelajaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KepsekMonitorKegiatanController extends Controller
{
        public function index(Request $request)
        {
            $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

            $guru = Guru::orderBy('nama_lengkap')->get();
            $rombel = Rombel::orderBy('nama_rombel')->get();

            $kegiatan = KegiatanPembelajaran::with([
                'guru.guruRombel.rombel',
                'elemen',
                'subElemen'
            ]);

            if ($request->tanggal) {

                $kegiatan->whereDate(
                    'tanggal',
                    $request->tanggal
                );

            }

            if($request->id_guru){

                $kegiatan->where(
                    'id_guru',
                    $request->id_guru
                );

            }

            if($request->search){

                $kegiatan->where(function($q) use ($request){

                    $q->where('kegiatan','like','%'.$request->search.'%')
                    ->orWhere('catatan','like','%'.$request->search.'%')

                    ->orWhereHas('guru', function($guru) use ($request){

                            $guru->where(
                                'nama_lengkap',
                                'like',
                                '%'.$request->search.'%'
                            );

                    })

                    ->orWhereHas('elemen', function($elemen) use ($request){

                            $elemen->where(
                                'nama_elemen',
                                'like',
                                '%'.$request->search.'%'
                            );

                    })

                    ->orWhereHas('subElemen', function($sub) use ($request){

                            $sub->where(
                                'nama_sub_elemen',
                                'like',
                                '%'.$request->search.'%'
                            );

                    });

                });

            }

            if($request->id_rombel){

                $kegiatan->whereHas('guru.guruRombel',function($q) use ($request){

                    $q->where(
                        'id_rombel',
                        $request->id_rombel
                    );

                });

            }

            $kegiatan = $kegiatan
                ->orderBy('tanggal', 'desc')
                ->orderBy('id_kegiatan', 'desc')
                ->get();

            $totalKegiatan = $kegiatan->count();

            $guruAktif = $kegiatan
                ->pluck('id_guru')
                ->unique()
                ->count();

            $kelasAktif = $kegiatan
                ->map(function($item){

                    return optional(
                        $item->guru
                            ->guruRombel
                            ->first()
                    )->id_rombel;

                })
                ->filter()
                ->unique()
                ->count();
            
            return view(
                'pages.kepsek.monitorKegiatan',
                compact(
                    'tanggal',
                    'guru',
                    'rombel',
                    'kegiatan',
                    'totalKegiatan',
                    'guruAktif',
                    'kelasAktif'
                )
            );
        }
    }