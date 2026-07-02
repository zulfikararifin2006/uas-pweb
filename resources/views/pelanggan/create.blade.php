@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-light text-secondary mb-3 fw-medium">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-user-plus me-2 text-warning"></i> Form Tambah Pelanggan</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Alamat Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="contoh@email.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon') }}" required placeholder="08XXXXXXXXXX">
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary grow fw-bold py-2">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-light border py-2 text-muted">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
