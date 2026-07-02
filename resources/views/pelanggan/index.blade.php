@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center font-sans">
    <div>
        <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Data Pelanggan / Member</h3>
        <p class="text-sm text-slate-500">Kelola hak akses dan informasi member PadelZone.</p>
    </div>
    <a href="{{ route('pelanggan.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 transition-all">
        <i class="fa-solid fa-user-plus text-xs"></i> Tambah Pelanggan
    </a>
</div>

<div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden font-sans">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">No. Telepon</th>
                    <th class="px-6 py-4">Bergabung Pada</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">

                @forelse($pelanggan as $p)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            <i class="fa-regular fa-user text-indigo-500 mr-2"></i> {{ $p->nama }}
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $p->email }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-semibold bg-sky-50 text-sky-600 rounded-lg border border-sky-100">
                                {{ $p->telepon }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-400 text-sm">
                            {{ $p->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('pelanggan.edit', $p->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-xl transition-colors" title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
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
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <i class="fa-solid fa-users-slash text-4xl text-slate-300"></i>
                                <p class="text-sm">Belum ada data pelanggan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>
@endsection
