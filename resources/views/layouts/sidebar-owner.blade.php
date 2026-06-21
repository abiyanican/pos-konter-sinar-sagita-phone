<style>

.sidebar{

position:fixed;
left:0;
top:0;

width:260px;
height:100vh;

background:
linear-gradient(
180deg,
#111827,
#1f2937
);

padding:25px 18px;

color:white;

overflow:auto;

z-index:1000;

transition:.3s;

}



/* MOBILE */

@media(max-width:992px){

.sidebar{

left:-270px;

}

.sidebar.active{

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

.logo-box{
text-align:center;
padding-bottom:20px;
border-bottom:1px solid #374151;
}

.logo-box h3{
font-weight:700;
margin:0;
}

.logo-box small{
color:#9ca3af;
}



/* MENU */

.menu a{

display:block;
padding:14px 18px;
margin-bottom:12px;

border-radius:14px;

color:#fff;
text-decoration:none;

transition:.2s;
font-weight:500;

}


.menu a:hover{
background:#2563eb;
transform:translateX(4px);
}


.menu a.active{

background:#2563eb;

box-shadow:
0 6px 20px rgba(37,99,235,.35);

}



/* LOGOUT */

.logout-box{
margin-top:30px;
}


.logout-btn{

width:100%;
border:none;

background:#dc3545;
color:white;

padding:13px;

border-radius:14px;
font-weight:600;

}

.logout-btn:hover{
background:#bb2d3b;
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
class="sidebar"
id="ownerSidebar">

<div class="logo-box">

<h3>
📱 SINAR SAGITA
</h3>

<small>
Owner Panel
</small>

</div>



<div class="menu mt-4">

<a href="{{route('owner.dashboard')}}"
class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
🏠 Dashboard
</a>

<a href="{{route('produk.index')}}"
class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
📦 Produk
</a>

<a href="{{route('stok.index')}}"
class="{{ request()->routeIs('stok.*') ? 'active' : '' }}">
📱 Stok
</a>

<a href="{{route('pos.index')}}"
class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">
💰 Transaksi
</a>

<a href="{{route('admin.pesanan')}}"
class="{{ request()->routeIs('admin.pesanan*') ? 'active' : '' }}">
📦 Data Pesanan
</a>

<a href="{{route('laporan.index')}}"
class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
📑 Laporan
</a>

<a href="{{route('users.index')}}"
class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
👥 User
</a>

</div>



<div class="logout-box">

<form
action="{{route('logout')}}"
method="POST">

@csrf

<button class="logout-btn">
Logout
</button>

</form>

</div>

</div>





<script>

function toggleSidebar(){

document
.getElementById('ownerSidebar')
.classList.toggle('active');


document
.getElementById('sidebarOverlay')
.classList.toggle('active');

}

</script>