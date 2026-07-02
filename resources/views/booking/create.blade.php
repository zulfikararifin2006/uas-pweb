@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-indigo-600 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Riwayat
    </a>

    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-900 text-white">
            <h3 class="text-lg font-bold">Formulir Reservasi Baru</h3>
            <p class="text-xs text-slate-400 mt-1">Sistem akan mengalkulasi total harga sewa secara otomatis.</p>
        </div>

        <form action="{{ route('booking.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Pelanggan</label>
                <select name="pelanggan_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500" required>
                    <option value="">-- Pilih --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->telepon }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Lapangan</label>
                <select name="lapangan_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500" required>
                    <option value="">-- Pilih --</option>
                    @foreach($lapangans as $lapangan)
                        <option value="{{ $lapangan->id }}">{{ $lapangan->nama_lapangan }} - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Main</label>
                <input type="date" name="tanggal_main" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500" required>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="grow bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-3 rounded-xl shadow-lg transition-all">
                    Kunci Jadwal Booking 🚀
                </button>
                <a href="{{ route('booking.index') }}" class="px-5 py-3 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl text-center">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
