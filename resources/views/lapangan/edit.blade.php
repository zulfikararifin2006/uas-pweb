@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('lapangan.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-indigo-600 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar
    </a>

    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-amber-50/30">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-video-slash text-amber-500"></i> Edit Data Lapangan
            </h3>
        </div>

        <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Lapangan</label>
                <select name="tipe" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 transition-all" required>
                    <option value="Indoor" {{ $lapangan->tipe == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="Outdoor" {{ $lapangan->tipe == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga Per Jam (Rp)</label>
                <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-indigo-500 transition-all">
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="grow bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold py-3 rounded-xl shadow-lg transition-all">
                    Perbarui Lapangan
                </button>
                <a href="{{ route('lapangan.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
