<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use App\Models\Rombel;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $galeri = Galeri::with('rombel');

        if($request->search){

            $galeri->where(function($q) use ($request){

                $q->where(
                    'judul_kegiatan',
                    'like',
                    '%'.$request->search.'%'
                );

            });

        }

        if($request->id_rombel){

            $galeri->where(
                'id_rombel',
                $request->id_rombel
            );

        }

        $galeri = $galeri->orderBy('tanggal','desc')->get();
        $rombel = Rombel::all();
        $bulanIni = Galeri::whereMonth(
            'tanggal',
            Carbon::now()->month
        )
        ->whereYear(
            'tanggal',
            Carbon::now()->year
        )
        ->count();

        return view(
            'pages.admin.galeri.index',
            compact('galeri', 'rombel', 'bulanIni')
        );
    }

    public function create()
    {
        $rombel = Rombel::all();

        return view(
            'pages.admin.galeri.create',
            compact('rombel')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_kegiatan' => 'required|string|max:255',
            'id_rombel' => 'nullable|exists:rombel,id_rombel',
            'tanggal' => 'required|date',
            'foto' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $namaFile = null;

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $namaFile = time().'.'.$request->foto->extension();

            $request->foto->storeAs(
                'galeri',
                $namaFile,
                'public'
            );
        }

        Galeri::create([
            'id_rombel' => $validated['id_rombel'] ?? null,
            'judul_kegiatan' => $validated['judul_kegiatan'],
            'tanggal' => $validated['tanggal'],
            'foto' => $namaFile,
        ]);

        return redirect('/admin/galeri');
    }

    public function image($filename)
    {
        $filename = rawurldecode($filename);
        $path = 'galeri/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            $fullPath = Storage::disk('public')->path($path);

            return response()->file($fullPath, [
                'Cache-Control' => 'public, max-age=2592000'
            ]);
        }

        $publicPath = public_path('galeri/image/' . $filename);

        if (file_exists($publicPath)) {
            return response()->file($publicPath, [
                'Cache-Control' => 'public, max-age=2592000'
            ]);
        }

        abort(404);
    }

    public function logo($filename)
    {
        $filename = rawurldecode($filename);
        $publicPath = public_path($filename);

        if (file_exists($publicPath) && is_file($publicPath)) {
            return response()->file($publicPath, [
                'Cache-Control' => 'public, max-age=2592000'
            ]);
        }

        abort(404);
    }

    public function edit($id)
    {
        $galeri = Galeri::find($id);

        $rombel = Rombel::all();

        return view(
            'pages.admin.galeri.edit',
            compact('galeri', 'rombel')
        );
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::find($id);

        $namaFile = $galeri->foto;

        if($request->hasFile('foto')){
            if($galeri->foto){
                Storage::disk('public')->delete(
                    'galeri/' . $galeri->foto
                );
            }

            $namaFile = time().'.'.$request->foto->extension();

            $request->foto->storeAs(
                'galeri',
                $namaFile,
                'public'
            );
        }

        $galeri->update([

            'judul_kegiatan' => $request->judul_kegiatan,
            'id_rombel' => $request->id_rombel,
            'tanggal' => $request->tanggal,
            'foto' => $namaFile

        ]);

        return redirect('/admin/galeri');
    }

    public function destroy($id)
    {
        $galeri = Galeri::find($id);

        if($galeri->foto){

            Storage::disk('public')->delete(
                'galeri/' . $galeri->foto
            );
        }

        $galeri->delete();

        return redirect('/admin/galeri');
    }
}