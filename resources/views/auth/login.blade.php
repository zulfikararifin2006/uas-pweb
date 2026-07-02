<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PadelZone — Masuk Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Space Grotesk', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        neonLime: '#CCFF00',
                        cyberViolet: '#6D28D9',
                    }
                }
            }
        }
    </script>
    <style>
        .neo-brutalism-shadow {
            box-shadow: 6px 6px 0px 0px #000000;
        }
        .neo-brutalism-shadow-lg {
            box-shadow: 10px 10px 0px 0px #000000;
        }
    </style>
</head>
<body class="bg-[#FDE047] text-slate-950 min-h-screen flex items-center justify-center p-4 bg-[radial-gradient(#000000_1px,transparent_1px)] [bg-size:24px_24px] bg-opacity-40">

    <div class="w-full max-w-md relative">

        <a href="/" class="inline-flex items-center gap-2 bg-white border-2 border-black px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider mb-4 transition-all hover:bg-black hover:text-white shadow-[3px_3px_0px_0px_#000]">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
        </a>

        {{-- <div class="absolute top-8 -left-6 bg-cyberViolet text-white border-2 border-black font-extrabold text-xs uppercase px-3 py-1.5 rounded-lg transform -rotate-6 hidden sm:block">
            🎾 Padel Platform v1.0
        </div> --}}

        <div class="bg-white border-4 border-black p-8 rounded-3xl neo-brutalism-shadow-lg relative overflow-hidden">

            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 bg-neonLime border-2 border-black rounded-lg flex items-center justify-center text-black">
                        <i class="fa-solid fa-table-tennis-paddle-ball text-sm transform -rotate-12"></i>
                    </div>
                    <span class="font-extrabold text-xl tracking-tight uppercase">Padel<span class="bg-cyberViolet text-white px-1.5 py-0.5 rounded ml-0.5">Zone</span></span>
                </a>
                <h2 class="text-2xl font-black uppercase tracking-tight">Selamat Datang Kembali!</h2>
                <p class="font-body text-slate-500 text-xs mt-0.5">Masuk untuk mengunci jam tandingmu sore ini.</p>
            </div>

            @if(session('sukses'))
                <div class="bg-emerald-400 border-2 border-black p-3 rounded-xl mb-5 text-xs font-bold font-body flex items-center gap-2 shadow-[2px_2px_0px_0px_#000]">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('sukses') }}</span>
                </div>
            @endif

            @error('login_error')
                <div class="bg-rose-400 border-2 border-black p-3 rounded-xl mb-5 text-xs font-bold font-body flex items-center gap-2 shadow-[2px_2px_0px_0px_#000]">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    <span>{{ $message }}</span>
                </div>
            @endif

            <form action="{{ route('login.auth') }}" method="POST" class="space-y-4 font-body">
                @csrf

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider mb-1.5 text-black">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-sm">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                               class="w-full pl-10 pr-4 py-3 bg-white border-2 border-black rounded-xl text-sm font-semibold focus:outline-none focus:bg-amber-50 transition-all placeholder:text-slate-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider mb-1.5 text-black">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 bg-white border-2 border-black rounded-xl text-sm font-semibold focus:outline-none focus:bg-amber-50 transition-all placeholder:text-slate-400">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-black text-white border-2 border-black font-sans font-black text-sm uppercase py-3.5 rounded-xl tracking-wider transition-all neo-brutalism-shadow hover:bg-cyberViolet hover:text-white hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[4px_4px_0px_0px_#000]">
                        Masuk Ke Sistem <i class="fa-solid fa-arrow-right-to-bracket ml-1 text-xs"></i>
                    </button>
                </div>

                <div class="text-center pt-2">
                    <p class="text-xs font-bold text-slate-600">
                        Belum memiliki akun member?
                        <a href="{{ route('register') }}" class="text-cyberViolet underline font-black hover:text-black">Daftar Sekarang</a>
                    </p>
                </div>
            </form>

        </div>
    </div>

</body>
</html>
