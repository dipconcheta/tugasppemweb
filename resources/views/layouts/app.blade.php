<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BarberDip')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: { DEFAULT: '#C9A84C', light: '#E8C96A', dark: '#A8872E' },
                        dark: { DEFAULT: '#0A0A0A', card: '#141414', border: '#2A2A2A', muted: '#1E1E1E' },
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body: ['"Lato"', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0A0A0A; color: #E5E5E5; font-family: 'Lato', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .text-gold { color: #C9A84C; }
        .bg-gold { background-color: #C9A84C; }
        .border-gold { border-color: #C9A84C; }
        .input-dark { background:#1E1E1E; border:1px solid #2A2A2A; color:#E5E5E5; transition: border-color 0.2s, box-shadow 0.2s; }
        .input-dark:focus { border-color:#C9A84C; box-shadow:0 0 0 3px rgba(201,168,76,0.15); outline:none; }
        .input-dark::placeholder { color:#555; }
        .btn-gold { background:#C9A84C; color:#0A0A0A; font-weight:700; letter-spacing:0.1em; transition: background 0.2s, transform 0.1s; }
        .btn-gold:hover { background:#E8C96A; transform: translateY(-1px); }
        .btn-gold:active { transform:translateY(0); }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.5s ease forwards; }
        .stagger-1 { animation-delay:0.1s; opacity:0; }
        .stagger-2 { animation-delay:0.2s; opacity:0; }
        .stagger-3 { animation-delay:0.3s; opacity:0; }
        .stagger-4 { animation-delay:0.4s; opacity:0; }
        .stagger-5 { animation-delay:0.5s; opacity:0; }
        .stagger-6 { animation-delay:0.6s; opacity:0; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">
    @yield('content')
    @stack('scripts')
</body>
</html>
