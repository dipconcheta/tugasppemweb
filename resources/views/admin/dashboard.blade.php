<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — BarberDip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background:#0A0A0A; color:#E5E5E5; font-family:'Lato',sans-serif; }
        .text-gold { color:#C9A84C; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="text-center px-6">
        <h1 class="text-2xl font-bold text-gold mb-2" style="font-family:'Playfair Display',serif;">Dashboard Admin</h1>
        <p class="text-gray-500 mb-6">Selamat datang, {{ auth()->user()->Nama }}!</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl text-sm uppercase tracking-wider font-bold border border-red-700 text-red-400 hover:bg-red-900/20 transition-colors">
                Logout
            </button>
        </form>
    </div>
</body>
</html>
