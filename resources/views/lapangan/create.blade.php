@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('lapangan.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-indigo-600 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar
    </a>

    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-900">Tambah Lapangan Baru</h3>
        </div>

        <form action="{{ route('lapangan.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" required placeholder="Contoh: Court A (Indoor)"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Lapangan</label>
                <select name="tipe" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 transition-all" required>
                    <option value="Indoor">Indoor</option>
                    <option value="Outdoor">Outdoor</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga Per Jam (Rp)</label>
                <input type="number" name="harga_per_jam" required placeholder="Contoh: 150000"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all">
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="grow bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-3 rounded-xl shadow-lg shadow-indigo-600/10 transition-all">
                    Simpan Lapangan
                </button>
                <a href="{{ route('lapangan.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
