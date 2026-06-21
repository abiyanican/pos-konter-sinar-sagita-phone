<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

public function index(Request $request)
{

$search=$request->search;

$users=
User::when(
$search,
function($q) use($search){

$q->where(
'name',
'like',
"%$search%"
)

->orWhere(
'email',
'like',
"%$search%"
);

}
)
->paginate(10);


return view(
'users.index',
compact(
'users',
'search'
)
);

}



public function updateRole(
Request $request,
$id
){

$user=
User::findOrFail($id);


if($user->role=='owner'){
return back();
}

$user->update([
'role'=>$request->role
]);

return back()
->with(
'success',
'Role diubah'
);

}



public function updateStatus(
Request $request,
$id
){

$user=
User::findOrFail($id);


if($user->role=='owner'){
return back();
}

$user->update([
'status'=>$request->status
]);

return back()
->with(
'success',
'Status diubah'
);

}

}