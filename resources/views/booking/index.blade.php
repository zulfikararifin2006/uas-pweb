@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Reservasi</h3>
        <p class="text-sm text-slate-500">Daftar seluruh transaksi booking lapangan padel.</p>
    </div>
    <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-600/20 transition-all">
        <i class="fa-solid fa-calendar-plus text-xs"></i> Reservasi Baru
    </a>
</div>

<div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Lapangan</th>
                    <th class="px-6 py-4">Jadwal Main</th>
                    <th class="px-6 py-4">Total Bayar</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs text-slate-400">#BK-{{ $booking->id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-900">{{ $booking->pelanggan->nama }}</p>
                            <span class="text-xs text-slate-400">{{ $booking->pelanggan->telepon }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-700">
                                {{ $booking->lapangan->nama_lapangan }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <p class="font-semibold text-slate-800"><i class="fa-regular fa-calendar mr-1"></i> {{ date('d M Y', strtotime($booking->tanggal_main)) }}</p>
                            <p class="text-slate-400 mt-0.5"><i class="fa-regular fa-clock mr-1"></i> {{ date('H:i', strtotime($booking->jam_mulai)) }} - {{ date('H:i', strtotime($booking->jam_selesai)) }}</p>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($booking->status == 'pending')
                                <span class="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 rounded-lg border border-amber-100">Pending</span>
                            @elseif($booking->status == 'lunas')
                                <span class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100">Lunas</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-medium bg-rose-50 text-rose-700 rounded-lg border border-rose-100">Batal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-1">
                                @if($booking->status == 'pending')
                                    <form action="{{ route('booking.update', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="lunas">
                                        <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-xl" title="Set Lunas"><i class="fa-solid fa-check"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Hapus/Batalkan reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-xl"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <i class="fa-solid fa-calendar-xmark text-4xl text-slate-300"></i>
                                <p class="text-sm">Belum ada transaksi reservasi.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
