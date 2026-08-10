<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuruMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    )
    {
        if(
            !session()->has('id_login')
        ){
            return redirect('/login');
        }

        if(
            session('id_role') != 2
        ){
            return redirect('/login');
        }

        return $next($request);
    }
}