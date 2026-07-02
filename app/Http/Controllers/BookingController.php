<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Menampilkan halaman riwayat seluruh transaksi booking
    public function index()
    {
        $bookings = Booking::with(['pelanggan', 'lapangan'])->latest()->get();
        return view('booking.index', compact('bookings'));
    }

    // Menampilkan formulir pembuatan booking baru
    public function create()
    {
        $pelanggan = Pelanggan::all();
        $lapangans = Lapangan::all();
        return view('booking.create', compact('pelanggan', 'lapangans'));
    }

    // Memproses dan menyimpan transaksi booking baru
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'lapangan_id' => 'required|exists:lapangans,id',
            'tanggal_main' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        // 1. Cek validasi bentrok jadwal di database
        $bentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal_main', $request->tanggal_main)
            ->where(function ($query) use ($request) {
                $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('jam_mulai', '<=', $request->jam_mulai)
                            ->where('jam_selesai', '>=', $request->jam_selesai);
                      });
            })->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal! Lapangan sudah dibooking pada tanggal dan jam tersebut.');
        }

        // 2. Hitung otomatis total durasi dan biaya sewa
        $lapangan = Lapangan::findOrFail($request->lapangan_id);
        $mulai = Carbon::parse($request->jam_mulai);
        $selesai = Carbon::parse($request->jam_selesai);

        $durasiJam = $mulai->diffInMinutes($selesai) / 60;
        $totalHarga = $durasiJam * $lapangan->harga_per_jam;

        // 3. Masukkan data ke database
        Booking::create([
            'pelanggan_id' => $request->pelanggan_id,
            'lapangan_id' => $request->lapangan_id,
            'tanggal_main' => $request->tanggal_main,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        return redirect()->route('booking.index')
            ->with('success', 'Jadwal booking berhasil dikunci! Status saat ini: Pending.');
    }

    // Memperbarui status pembayaran (misal: Mengubah dari Pending menjadi Lunas)
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,lunas,batal',
        ]);

        $booking->update([
            'status' => $request->status
        ]);

        return redirect()->route('booking.index')
            ->with('success', 'Status transaksi reservasi berhasil diperbarui.');
    }

    // Membatalkan atau menghapus data booking
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('booking.index')
            ->with('success', 'Data reservasi berhasil dihapus dari sistem.');
    }
}
