@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Data Lapangan Padel</h3>
        <p class="text-sm text-slate-500">Kelola daftar lapangan, tipe, dan harga sewa per jam.</p>
    </div>
    <a href="{{ route('lapangan.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 transition-all">
        <i class="fa-solid fa-plus text-xs"></i> Tambah Lapangan
    </a>
</div>

<div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4">Nama Lapangan</th>
                    <th class="px-6 py-4">Tipe</th>
                    <th class="px-6 py-4">Harga / Jam</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                @forelse($lapangans as $lapangan)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            <i class="fa-solid fa-table-tennis-paddle-ball text-indigo-500 mr-2"></i> {{ $lapangan->nama_lapangan }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-semibold bg-sky-50 text-sky-600 rounded-lg border border-sky-100">
                                {{ $lapangan->tipe }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-emerald-600 font-bold">
                            Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('lapangan.edit', $lapangan->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-xl transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('lapangan.destroy', $lapangan->id) }}" method="POST" onsubmit="return confirm('Hapus lapangan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <i class="fa-solid fa-table-cells-large text-4xl text-slate-300"></i>
                                <p class="text-sm">Belum ada data lapangan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
