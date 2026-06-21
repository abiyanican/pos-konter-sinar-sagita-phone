<x-guest-layout>

<style>

body{
background:
linear-gradient(
135deg,
#111827,
#1e3a8a
);
}

.login-card{

width:100%;
max-width:430px;

background:white;

padding:35px 30px;

border-radius:24px;

box-shadow:
0 15px 40px rgba(0,0,0,.15);

}

.logo-box{

text-align:center;
margin-bottom:30px;

}

.logo-box h1{

font-size:28px;
font-weight:800;

color:#111827;

margin-bottom:5px;

}

.logo-box p{

color:#6b7280;
font-size:14px;

}

.input-label{

font-weight:600;
margin-bottom:6px;

display:block;

}

.auth-input{

width:100%;

border:1px solid #d1d5db;

border-radius:14px;

padding:12px 15px;

transition:.2s;

}

.auth-input:focus{

border-color:#2563eb;

box-shadow:
0 0 0 4px rgba(37,99,235,.15);

outline:none;

}

.auth-btn{

width:100%;

background:#2563eb;

color:white;

padding:12px;

border:none;

border-radius:14px;

font-weight:700;

transition:.2s;

}

.auth-btn:hover{

background:#1d4ed8;

}

.auth-link{

font-size:14px;

text-decoration:none;

}

.auth-link:hover{

text-decoration:underline;

}

@media(max-width:576px){

.login-card{

padding:28px 20px;

border-radius:20px;

}

.logo-box h1{

font-size:24px;

}

}

</style>



<div class="d-flex justify-content-center align-items-center min-vh-100 px-3">

<div class="login-card">


<div class="logo-box">

<h1>
📱 SINAR SAGITA
</h1>

<p>
Phone Store & POS System
</p>

</div>



<x-auth-session-status
class="mb-4"
:status="session('status')" />



<form method="POST"
action="{{ route('login') }}">

@csrf



<div class="mb-3">

<label class="input-label">
Email
</label>

<input
type="email"
name="email"
value="{{ old('email') }}"
required
autofocus
class="auth-input">

<x-input-error
:messages="$errors->get('email')"
class="mt-2" />

</div>





<div class="mb-3">

<label class="input-label">
Password
</label>

<input
type="password"
name="password"
required
class="auth-input">

<x-input-error
:messages="$errors->get('password')"
class="mt-2" />

</div>





<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<label class="d-flex align-items-center gap-2">

<input type="checkbox"
name="remember">

<span style="font-size:14px">
Remember me
</span>

</label>



@if (Route::has('password.request'))

<a
href="{{ route('password.request') }}"
class="auth-link">

Forgot Password?

</a>

@endif

</div>





@if(session('error'))

<div class="alert alert-danger">

{{ session('error') }}

</div>

@endif





<button class="auth-btn">

Login

</button>





<div class="text-center mt-4">

<a href="{{ route('register') }}"
class="auth-link">

Belum punya akun?
Register

</a>

</div>

</form>

</div>

</div>

</x-guest-layout>