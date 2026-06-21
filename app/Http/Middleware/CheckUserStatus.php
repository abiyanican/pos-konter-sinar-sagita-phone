<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
public function handle(
$request,
Closure $next
){

if(Auth::check()){

if(
Auth::user()->status!='aktif'
){

Auth::logout();

return redirect('/login');

}

}

return $next($request);

}
}