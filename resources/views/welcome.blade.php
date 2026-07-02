<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PadelZone — Hit The Court!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Space+Grotesk:wght@500;700@display=swap"
        rel="stylesheet">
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
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>

<body
    class="bg-dot-pattern text-slate-950 antialiased overflow-x-hidden bg-[radial-gradient(#000000_1px,transparent_1px)] [bg-size:24px_24px] bg-opacity-40">

    <div class="bg-black text-white py-2 overflow-hidden border-b-4 border-black sticky top-0 z-50">
        <div class="flex whitespace-nowrap animate-marquee font-bold text-xs uppercase tracking-widest gap-8">
            <span>⚡ DISKON 20% UNTUK MEMBER BARU YANG DAFTAR BULAN INI •</span>
            <span>🎾 READY COURT INDOOR & OUTDOOR SORE INI •</span>
            <span>⚡ DISKON 20% UNTUK MEMBER BARU YANG DAFTAR BULAN INI •</span>
            <span>🎾 READY COURT INDOOR & OUTDOOR SORE INI •</span>
        </div>
    </div>

    <header
        class="mx-4 md:mx-12 mt-4 bg-white border-4 border-black p-4 flex justify-between items-center rounded-2xl neo-brutalism-shadow-sm relative z-40">
        <div class="flex items-center gap-2">
            <div
                class="w-9 h-9 bg-neonLime border-2 border-black rounded-xl flex items-center justify-center text-black">
                <i class="fa-solid fa-table-tennis-paddle-ball text-base transform -rotate-12"></i>
            </div>
            <span class="font-extrabold text-xl tracking-tight uppercase">Padel<span
                    class="bg-cyberViolet text-white px-1.5 py-0.5 rounded ml-0.5">Zone</span></span>
        </div>

        <nav class="hidden md:flex items-center gap-8 font-bold text-sm tracking-wide">
            <a href="#court" class="hover:text-cyberViolet transition-colors">Pilih Lapangan</a>
            <a href="#fasilitas" class="hover:text-cyberViolet transition-colors">Fasilitas</a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="font-bold text-sm hover:text-cyberViolet transition-colors">
                Masuk
            </a>
            <a href="{{ route('register') }}"
                class="bg-neonLime text-black border-2 border-black font-bold text-xs uppercase px-4 py-2.5 rounded-xl tracking-wider transition-all neo-brutalism-shadow-sm hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[2px_2px_0px_0px_#000]">
                Daftar Member
            </a>
        </div>
    </header>

    <section
        class="px-4 md:px-12 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center max-w-7xl mx-auto relative">
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <div
                class="inline-block bg-cyberViolet text-neonLime font-bold text-xs uppercase tracking-widest px-3 py-1.5 rounded-lg border-2 border-black transform -rotate-1">
                🔥 Sistem Booking Lapangan Tercepat
            </div>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight leading-[0.95] text-black">
                HIT THE BALL, <br><span
                    class="text-white bg-black px-3 py-1 my-1 inline-block transform rotate-1 rounded-xl">OWN THE
                    COURT!</span>
            </h1>
            <p class="font-body text-slate-900 text-base md:text-lg font-bold max-w-xl mx-auto lg:mx-0">
                Bosan dengan olahraga yang itu-itu saja? Gabung jadi member PadelZone hari ini, pilih jam bermainmu, dan
                kunci slot lapangannya langsung secara instan.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="{{ route('register') }}"
                    class="bg-black text-white border-4 border-black font-extrabold text-base uppercase px-8 py-4 rounded-2xl neo-brutalism-shadow transition-all hover:bg-cyberViolet hover:text-white text-center">
                    Buat Akun & Booking Sekarang
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 relative flex justify-center">
            <div
                class="bg-white border-4 border-black p-8 rounded-3xl w-full max-w-sm neo-brutalism-shadow transform rotate-2 hover:rotate-0 transition-transform duration-300 relative bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [bg-size:16px_16px]">
                <div
                    class="absolute -top-5 -right-4 bg-orange-400 text-white border-2 border-black font-bold text-xs uppercase px-3 py-1 rounded-full transform rotate-12">
                    Slot Hari Ini
                </div>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-black uppercase leading-none">Indoor Court</h4>
                        <span class="font-body text-xs text-slate-500 font-bold">Panoramic Frame</span>
                    </div>
                    <span class="text-2xl font-black text-cyberViolet">IDR 200K<span
                            class="text-xs font-normal text-slate-400">/jam</span></span>
                </div>

                <div class="space-y-4 font-body">
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-1">
                            <span>Sisa Lapangan Tersedia</span>
                            <span class="text-red-500 font-extrabold">Hampir Penuh!</span>
                        </div>
                        <div class="w-full bg-slate-100 border-2 border-black h-4 rounded-full overflow-hidden">
                            <div class="bg-red-500 h-full w-[85%] border-r-2 border-black"></div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('login') }}"
                    class="w-full mt-6 bg-neonLime text-black font-extrabold text-xs uppercase py-3 border-2 border-black rounded-xl text-center block hover:bg-black hover:text-white transition-colors">
                    Masuk Untuk Cek Jadwal
                </a>
            </div>
        </div>
    </section>

    <section id="court"
        class="py-16 bg-cyberViolet border-t-4 border-b-4 border-black text-white bg-[radial-gradient(#7c3aed_1px,transparent_1px)] [bg-size:20px_20px]">
        <div class="max-w-7xl mx-auto px-4 md:px-12">
            <div class="mb-12 text-center md:text-left flex flex-col md:flex-row justify-between items-end gap-4">
                <div>
                    <h2 class="text-4xl font-black uppercase tracking-tight text-neonLime">Pilih Arena Bermain</h2>
                    <p class="font-body text-indigo-200 text-sm mt-1">Gunakan tombol untuk melihat perbedaan tipe
                        lapangan kami.</p>
                </div>

                <div
                    class="flex border-2 border-black rounded-xl p-1 bg-white font-bold text-xs uppercase self-center md:self-auto shadow-[2px_2px_0px_0px_#000]">
                    <button onclick="switchCourt('indoor')" id="btn-indoor"
                        class="px-4 py-2 bg-black text-white rounded-lg transition-all">Indoor</button>
                    <button onclick="switchCourt('outdoor')" id="btn-outdoor"
                        class="px-4 py-2 text-black rounded-lg transition-all">Outdoor</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-black">
                <div class="bg-white border-4 border-black p-6 rounded-2xl neo-brutalism-shadow-sm">
                    <div
                        class="w-full h-40 bg-slate-200 border-2 border-black rounded-xl mb-4 flex items-center justify-center font-black text-slate-400 uppercase text-xs">
                        [ Tampilan Lapangan ]
                    </div>
                    <h3 id="court-title-1" class="text-xl font-black uppercase">Panoramic Glass V1</h3>
                    <p class="font-body text-slate-600 text-xs mt-1 mb-4">Menggunakan kaca tempered 12mm tanpa tiang
                        besi di sudut pandang.</p>
                    <div class="flex gap-2 flex-wrap">
                        <span
                            class="px-2 py-1 bg-slate-100 border border-black rounded text-[10px] font-bold uppercase">WPT
                            Standard</span>
                        <span id="court-badge-1"
                            class="px-2 py-1 bg-indigo-100 border border-black rounded text-[10px] font-bold uppercase">Air
                            Circulation</span>
                    </div>
                </div>

                <div class="bg-white border-4 border-black p-6 rounded-2xl neo-brutalism-shadow-sm">
                    <div
                        class="w-full h-40 bg-slate-200 border-2 border-black rounded-xl mb-4 flex items-center justify-center font-black text-slate-400 uppercase text-xs">
                        [ Tekstur Lantai ]
                    </div>
                    <h3 class="text-xl font-black uppercase">Mondo Turf Carpet</h3>
                    <p class="font-body text-slate-600 text-xs mt-1 mb-4">Karpet official World Padel Tour untuk
                        pergerakan kaki yang presisi.</p>
                    <div class="flex gap-2">
                        <span
                            class="px-2 py-1 bg-slate-100 border border-black rounded text-[10px] font-bold uppercase">Premium
                            Grip</span>
                        <span
                            class="px-2 py-1 bg-yellow-100 border border-black rounded text-[10px] font-bold uppercase">Anti-Injury</span>
                    </div>
                </div>

                <div
                    class="bg-black text-white p-6 rounded-2xl flex flex-col justify-between items-start border-4 border-black">
                    <div>
                        <div
                            class="w-8 h-8 bg-neonLime text-black rounded-lg flex items-center justify-center font-bold text-sm mb-4">
                            <i class="fa-solid fa-circle-nodes"></i>
                        </div>
                        <h3 class="text-xl font-black uppercase text-neonLime">Alat Sewa Gratis</h3>
                        <p class="font-body text-slate-400 text-xs mt-2 leading-relaxed">
                            Belum punya raket padel sendiri? Tenang, setiap pemesanan lapangan sudah include gratis
                            peminjaman **4 raket pro** beserta bolanya!
                        </p>
                    </div>
                    <span class="font-body text-[10px] font-bold uppercase tracking-wider text-slate-500 mt-4">Tanpa
                        Biaya Tambahan</span>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-black text-white text-center py-6 font-bold text-xs tracking-wider">
        ⚡ PADELZONE — © 2026 RESERVASI ONLINE MEMBER PLATFORM
    </footer>

    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>
