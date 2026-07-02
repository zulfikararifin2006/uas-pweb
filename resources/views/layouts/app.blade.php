<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PadelZone — Premium Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col justify-between fixed h-full z-10">
            <div>
                <div class="p-6 flex items-center gap-3 border-b border-slate-800">
                    <div
                        class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-600/30">
                        <i class="fa-solid fa-table-tennis-paddle-ball text-lg"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-white tracking-wide">PadelZone</h1>
                        <span class="text-xs text-indigo-400 font-medium">Dashboard Admin</span>
                    </div>
                </div>

                <nav class="p-4 space-y-1.5">
                    <a href="{{ route('lapangan.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition-all {{ Request::is('lapangan*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                        <i class="fa-solid fa-grid-2-plus text-base w-5"></i> Data Lapangan
                    </a>
                    <a href="{{ route('booking.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition-all {{ Request::is('booking*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                        <i class="fa-solid fa-calendar-days text-base w-5"></i> Riwayat Reservasi
                    </a>
                    <a href="{{ route('pelanggan.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition-all {{ Request::is('pelanggan*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                        <i class="fa-solid fa-user-group text-base w-5"></i> Data Pelanggan
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center font-bold text-sm text-white">
                        A</div>
                    <div>
                        <p class="text-xs font-semibold text-white">Administrator</p>
                        <span class="text-[10px] text-slate-500">Online</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-rose-400 transition-colors">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <main class="grow pl-64 flex flex-col min-h-screen">
            <header
                class="bg-white/80 backdrop-blur-md sticky top-0 border-b border-slate-100 px-8 py-4 flex justify-between items-center z-20">
                <h2 class="text-sm font-semibold text-slate-500">Selamat Datang di PadelZone Panel v1.0</h2>
                <div class="flex items-center gap-4">
                    <button class="relative text-slate-400 hover:text-slate-600 transition-colors">
                        <i class="fa-regular fa-bell text-lg"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-rose-500 rounded-full"></span>
                    </button>
                </div>
            </header>

            <div class="p-8 grow">
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-800 text-sm font-medium shadow-sm animate-fade-in">
                        <i class="fa-solid fa-circle-check text-lg text-emerald-500"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>

</html>
