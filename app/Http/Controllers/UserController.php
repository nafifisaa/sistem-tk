<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guru;
use App\Models\KepalaSekolah;
use App\Models\Role;
use App\Models\Rombel;
use App\Models\GuruRombel;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with([
            'role',
            'guru',
            'kepsek'
        ]);

        if($request->search){

            $users->where(function($q) use ($request){

                $q->where(
                    'username',
                    'like',
                    '%'.$request->search.'%'
                )

                ->orWhereHas('guru', function($g) use ($request){

                    $g->where(
                        'nama_lengkap',
                        'like',
                        '%'.$request->search.'%'
                    );

                })

                ->orWhereHas('kepsek', function($k) use ($request){

                    $k->where(
                        'nama_lengkap',
                        'like',
                        '%'.$request->search.'%'
                    );

                });

            });
        }

        $users = $users->get();

        return view(
            'pages.admin.user.index',
            compact('users')
        );
    }

    public function destroy($id)
    {
        $user = User::with([
            'guru',
            'kepsek'
        ])->find($id);

        if($user->guru){

            GuruRombel::where(
                'id_guru',
                $user->guru->id_guru
            )->delete();
        }

        $guru = $user->guru;
        $kepsek = $user->kepsek;

        $user->delete();

        if($guru){
            $guru->delete();
        }

        if($kepsek){
            $kepsek->delete();
        }

        return redirect('/admin/user');
    }

    public function edit($id)
    {
        $user = User::with([
            'guru',
            'kepsek',
            'role'
        ])->find($id);

        $roles = Role::all();

        $rombels = Rombel::all();

        $guruRombel = null;

        if($user->guru){

        $guruRombel = GuruRombel::where(
            'id_guru',
            $user->guru->id_guru
        )->first();}

        return view(
            'pages.admin.user.edit',
            compact(
                'user',
                'roles',
                'rombels',
                'guruRombel'
            )
        );
    }

    public function update(Request $request, $id)
     {
        $user = User::find($id);

        $data = [
            'username' => $request->username,
            'id_role' => $request->id_role
        ];

        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if($user->guru){
            GuruRombel::where(
                'id_guru',
                $user->guru->id_guru
            )->delete();

            if($request->id_rombel){

                GuruRombel::create([
                    'id_guru' => $user->guru->id_guru,
                    'id_rombel' => $request->id_rombel,
                    'peran' => $request->peran
                ]);
            }
        }

        if($user->kepsek){
            $user->kepsek->update([
                'nama_lengkap' =>$request->nama_lengkap,
                'nip' => $request->nip
            ]);
        }

        return redirect('/admin/user');
    }

    public function create()
    {
        $roles = Role::all();
        $rombels = Rombel::all();

        return view(
            'pages.admin.user.create',
            compact('roles', 'rombels')
        );
    }

    public function store(Request $request)
    {
        $id_guru = null;
        $id_kepsek = null;

        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if($request->id_role == 2){

            $guru = Guru::create([
                'nama_lengkap' => $request->nama_lengkap,
                'nip' => $request->nip
            ]);

            if($request->id_rombel){
                GuruRombel::create([
                    'id_guru' => $guru->id_guru,
                    'id_rombel' => $request->id_rombel,
                    'peran' => $request->peran
                ]);
            }


            $id_guru = $guru->id_guru;
        }

        if($request->id_role == 3){

            $kepsek = KepalaSekolah::create([
                'nama_lengkap' => $request->nama_lengkap,
                'nip' => $request->nip
            ]);

            $id_kepsek = $kepsek->id_kepsek;
        }

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'id_role' => $request->id_role,
            'id_guru' => $id_guru,
            'id_kepsek' => $id_kepsek
        ]);

        return redirect('/admin/user');
    } 
}