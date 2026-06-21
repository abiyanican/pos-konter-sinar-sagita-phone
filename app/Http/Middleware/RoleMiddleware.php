<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response
    {

        if(!Auth::check()){
            return redirect('/login');
        }


        $user=Auth::user();


        // cek akun nonaktif
        if($user->status!='aktif'){

            Auth::logout();

            $request->session()
            ->invalidate();

            $request->session()
            ->regenerateToken();

            return redirect('/login');
        }


        // cek role
        if(
            !in_array(
                $user->role,
                $roles
            )
        ){
            abort(403,'Akses ditolak');
        }


        return $next($request);

    }
}