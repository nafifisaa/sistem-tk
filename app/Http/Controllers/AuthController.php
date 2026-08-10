<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        return view('pages.login');
    }

    public function login(Request $request)
    {
        $user = User::where(
            'username',
            $request->username
        )->first();

        if(!$user){
            return back()->with(
                'error',
                'Username tidak ditemukan'
            );
        }

        // ADMIN
        if(
            $user->username === 'admin'
            &&
            $user->password === $request->password
        ){

            session([
                'id_login' => $user->id_login,
                'id_role' => $user->id_role
            ]);

            return redirect('/admin/dashboard');
        }

        // GURU & KEPSEK
        if(
            password_verify(
                $request->password,
                $user->password
            )
        ){

            session([
                'id_login' => $user->id_login,
                'id_role' => $user->id_role,
                'id_guru' => $user->id_guru,
                'id_kepsek' => $user->id_kepsek
            ]);

            if($user->id_role == 2){
                return redirect('/guru/laporan');
            }

            if($user->id_role == 3){
                return redirect('/kepsek/dashboard');
            }
        }

        return back()->with(
            'error',
            'Password salah'
        );
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}