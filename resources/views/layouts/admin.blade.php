<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — BarberDip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { background:#0A0A0A; color:#E5E5E5; font-family:'Lato',sans-serif; }

        #sidebar {
            position:fixed; top:0; left:0; bottom:0; width:220px;
            background:#111111; border-right:1px solid #1e1e1e;
            display:flex; flex-direction:column; z-index:200;
            transition:transform 0.3s ease;
        }
        #main { margin-left:220px; min-height:100vh; transition:margin-left 0.3s ease; }

        @media(max-width:768px){
            #sidebar { transform:translateX(-220px); }
            #sidebar.open { transform:translateX(0); }
            #main { margin-left:0; }
            #mob-overlay { display:block; }
        }
        #mob-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.75); z-index:199;
        }
        #mob-overlay.show { display:block; }

        .nav-link {
            display:flex; align-items:center; gap:11px;
            padding:10px 14px; border-radius:9px; color:#777;
            text-decoration:none; font-size:13.5px; font-weight:600;
            transition:background 0.15s, color 0.15s; margin-bottom:2px;
        }
        .nav-link:hover { background:#1a1a1a; color:#ccc; }
        .nav-link.active { background:rgba(201,168,76,0.12); color:#C9A84C; }

        .tbl { width:100%; border-collapse:collapse; font-size:13.5px; }
        .tbl th {
            text-align:left; padding:10px 16px;
            color:#555; font-size:11px; font-weight:700;
            letter-spacing:0.07em; text-transform:uppercase;
            border-bottom:1px solid #1a1a1a; background:#0d0d0d;
        }
        .tbl td { padding:11px 16px; border-bottom:1px solid #161616; color:#bbb; vertical-align:middle; }
        .tbl tr:last-child td { border-bottom:none; }
        .tbl tbody tr:hover td { background:#131313; }

        .badge { display:inline-block; padding:3px 10px; border-radius:99px; font-size:11px; font-weight:700; }
        .b-pending   { background:rgba(234,179,8,.15);  color:#eab308; border:1px solid rgba(234,179,8,.3); }
        .b-confirmed { background:rgba(59,130,246,.15); color:#60a5fa; border:1px solid rgba(59,130,246,.3); }
        .b-completed { background:rgba(34,197,94,.15);  color:#4ade80; border:1px solid rgba(34,197,94,.3); }
        .b-cancelled { background:rgba(239,68,68,.15);  color:#f87171; border:1px solid rgba(239,68,68,.3); }
        .b-paid      { background:rgba(34,197,94,.15);  color:#4ade80; border:1px solid rgba(34,197,94,.3); }
        .b-active    { background:rgba(34,197,94,.15);  color:#4ade80; border:1px solid rgba(34,197,94,.3); }
        .b-inactive  { background:rgba(107,114,128,.15);color:#9ca3af; border:1px solid rgba(107,114,128,.3); }

        .btn { padding:8px 18px; border-radius:8px; font-size:13px; font-weight:700; cursor:pointer; border:none; transition:all 0.2s; letter-spacing:0.04em; }
        .btn-gold { background:#C9A84C; color:#000; }
        .btn-gold:hover { background:#E8C96A; }
        .btn-sm { padding:5px 12px; font-size:12px; border-radius:7px; }
        .btn-ghost { background:transparent; color:#777; border:1px solid #2a2a2a; }
        .btn-ghost:hover { border-color:#444; color:#ccc; }
        .btn-red { background:transparent; color:#f87171; border:1px solid rgba(248,113,113,.3); }
        .btn-red:hover { background:rgba(127,29,29,.25); }

        .inp {
            background:#1a1a1a; border:1px solid #2a2a2a; color:#E5E5E5;
            border-radius:8px; padding:9px 13px; font-size:13.5px;
            font-family:'Lato',sans-serif; width:100%;
            transition:border-color 0.2s, box-shadow 0.2s;
        }
        .inp:focus { border-color:#C9A84C; box-shadow:0 0 0 3px rgba(201,168,76,.12); outline:none; }
        .inp::placeholder { color:#3a3a3a; }
        label.lbl { display:block; color:#666; font-size:11px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; margin-bottom:6px; }

        .modal-wrap { display:none; position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:500; align-items:center; justify-content:center; padding:16px; }
        .modal-wrap.open { display:flex; }
        .modal-box { background:#141414; border:1px solid #252525; border-radius:14px; width:100%; max-width:440px; max-height:90vh; overflow-y:auto; }

        .card { background:#141414; border:1px solid #1e1e1e; border-radius:12px; }

        ::-webkit-scrollbar { width:4px; }
        ::-webkit-scrollbar-track { background:#0a0a0a; }
        ::-webkit-scrollbar-thumb { background:#2a2a2a; border-radius:4px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
        .fade-up { animation:fadeUp 0.35s ease forwards; }
    </style>
    @stack('styles')
</head>
<body>

<div id="mob-overlay" onclick="closeSidebar()"></div>

<aside id="sidebar">

    <div style="padding:22px 18px 18px; border-bottom:1px solid #1a1a1a;">
        <p style="font-family:'Playfair Display',serif; font-size:16px; font-weight:700; letter-spacing:0.18em; color:#C9A84C;">BARBERDIP</p>
        <p style="color:#333; font-size:10px; margin-top:2px; letter-spacing:0.12em; text-transform:uppercase;">Admin Panel</p>
    </div>

    <nav style="flex:1; padding:14px 10px; overflow-y:auto;">

        <p style="color:#2a2a2a; font-size:10px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase; padding:0 6px; margin-bottom:8px;">Menu</p>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-3a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z"/></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Booking
            @php $pendingCount = \App\Models\Booking::where('Status','pending')->count(); @endphp
            @if($pendingCount > 0)
                <span style="margin-left:auto;background:#C9A84C;color:#000;font-size:10px;font-weight:700;padding:1px 7px;border-radius:99px;">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.layanans.index') }}"
           class="nav-link {{ request()->routeIs('admin.layanans.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
            Layanan
        </a>

        <a href="{{ route('admin.barbers.index') }}"
           class="nav-link {{ request()->routeIs('admin.barbers.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Barber
        </a>

        <a href="{{ route('admin.customers.index') }}"
           class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Customer
        </a>

    </nav>

    <div style="padding:12px 10px; border-top:1px solid #1a1a1a;">
        <div style="display:flex;align-items:center;gap:9px;padding:10px 12px;background:#191919;border-radius:9px;border:1px solid #222;margin-bottom:8px;">
            <div style="width:30px;height:30px;border-radius:50%;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="14" height="14" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div style="min-width:0;">
                <p style="color:#ddd;font-size:12px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->Nama ?? 'Admin' }}</p>
                <p style="color:#3a3a3a;font-size:10px;">Administrator</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;font-size:12.5px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>

</aside>

<div id="main">

    <header style="position:sticky;top:0;z-index:100;background:rgba(10,10,10,0.95);backdrop-filter:blur(8px);border-bottom:1px solid #1a1a1a;padding:14px 24px;display:flex;align-items:center;gap:14px;">
        <button onclick="openSidebar()" style="display:none;background:none;border:none;color:#777;cursor:pointer;" id="hamburger">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div>
            <h1 style="font-size:15px;font-weight:700;color:#E5E5E5;">@yield('page-title', 'Dashboard')</h1>
          
        </div>

        @if(session('success'))
        <div id="flash" style="margin-left:auto;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#4ade80;padding:7px 14px;border-radius:8px;font-size:12.5px;">
            ✓ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div id="flash" style="margin-left:auto;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;padding:7px 14px;border-radius:8px;font-size:12.5px;">
            ✗ {{ session('error') }}
        </div>
        @endif
    </header>

    <main style="padding:28px 24px;">
        @yield('content')
    </main>

</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('mob-overlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('mob-overlay').classList.remove('show');
        document.body.style.overflow = '';
    }
    function checkMobile() {
        document.getElementById('hamburger').style.display = window.innerWidth <= 768 ? 'block' : 'none';
    }
    checkMobile();
    window.addEventListener('resize', checkMobile);

    setTimeout(() => {
        const f = document.getElementById('flash');
        if (f) { f.style.transition='opacity 0.5s'; f.style.opacity='0'; setTimeout(()=>f.remove(),500); }
    }, 3000);
</script>
@stack('scripts')
</body>
</html>
