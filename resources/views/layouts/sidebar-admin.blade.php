<style>

.admin-sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;

background:
linear-gradient(
180deg,
#111827,
#1e3a8a
);

color:white;
padding:25px 18px;

box-shadow:
4px 0 20px rgba(0,0,0,.08);

z-index:1000;

overflow-y:auto;

transition:.3s;
}



/* MOBILE */

@media(max-width:992px){

.admin-sidebar{

left:-260px;

}

.admin-sidebar.active{

left:0;

}

}



/* OVERLAY */

.sidebar-overlay{

position:fixed;
left:0;
top:0;

width:100%;
height:100%;

background:rgba(0,0,0,.5);

z-index:999;

display:none;

}

.sidebar-overlay.active{
display:block;
}



/* TOGGLE BUTTON */

.sidebar-toggle{

position:fixed;
top:15px;
left:15px;

z-index:1100;

border:none;

background:#2563eb;
color:white;

width:45px;
height:45px;

border-radius:12px;

font-size:20px;

display:none;

box-shadow:
0 5px 15px rgba(0,0,0,.2);

}


@media(max-width:992px){

.sidebar-toggle{
display:block;
}

}



/* LOGO */

.admin-logo{
text-align:center;
margin-bottom:35px;
padding-bottom:18px;
border-bottom:1px solid rgba(255,255,255,.15);
}

.admin-logo h3{
margin:0;
font-weight:700;
}

.admin-logo small{
opacity:.8;
}



/* MENU */

.admin-menu a{

display:block;
padding:14px 18px;
margin-bottom:12px;

color:#fff;
text-decoration:none;

border-radius:14px;

transition:.2s;

}

.admin-menu a:hover{

background:rgba(
255,255,255,.12
);

transform:translateX(4px);

}

.admin-menu a.active{

background:#2563eb;

box-shadow:
0 8px 18px rgba(
37,99,235,.35
);

}



/* LOGOUT */

.logout-btn{
margin-top:30px;
}

.logout-btn button{

border:none;
border-radius:14px;

padding:12px;
font-weight:600;

}

</style>





<!-- TOGGLE -->
<button
class="sidebar-toggle"
onclick="toggleSidebar()">

☰

</button>



<!-- OVERLAY -->
<div
class="sidebar-overlay"
id="sidebarOverlay"
onclick="toggleSidebar()">

</div>





<div
class="admin-sidebar"
id="adminSidebar">


<div class="admin-logo">

<h3>
📱 SINAR SAGITA
</h3>

<small>
Admin Panel
</small>

</div>





<div class="admin-menu">


<a
href="{{ url('/admin/dashboard') }}"
class="{{ request()->is('admin/dashboard') ? 'active' : '' }}"
>
🏠 Dashboard
</a>




<a
href="{{route('produk.index')}}"
class="
{{request()->routeIs('produk.*')
?'active':''}}
">

📦 Produk

</a>





<a
href="{{route('stok.index')}}"
class="
{{request()->routeIs('stok.*')
?'active':''}}
">

📱 Stok

</a>





<a
href="{{route('pos.index')}}"
class="
{{request()->routeIs('pos.*')
?'active':''}}
">

💰 POS Kasir

</a>

<a
href="{{route('admin.pesanan')}}"
class="
{{request()->routeIs('admin.pesanan*')
?'active':''}}
">

📦 Data Pesanan

</a>



<a
href="{{route('laporan.index')}}"
class="
{{request()->routeIs('laporan.*')
?'active':''}}
">

🧾 Invoice

</a>




</div>





<form
action="{{route('logout')}}"
method="POST"
class="logout-btn">

@csrf

<button
class="btn btn-danger w-100">

Logout

</button>

</form>



</div>





<script>

function toggleSidebar(){

document
.getElementById('adminSidebar')
.classList.toggle('active');


document
.getElementById('sidebarOverlay')
.classList.toggle('active');

}

</script>