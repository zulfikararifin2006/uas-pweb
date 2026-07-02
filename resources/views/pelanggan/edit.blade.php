@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-light text-secondary mb-3 fw-medium">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-warning py-3">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-user-pen d-inline-block me-2 text-dark"></i> Edit Informasi Pelanggan</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib menggunakan method PUT/PATCH di Laravel untuk update data --}}

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pelanggan->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Alamat Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pelanggan->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $pelanggan->telepon) }}" required>
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success grow fw-bold py-2">
                            <i class="fa-solid fa-circle-check me-1"></i> Perbarui Data
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-light border py-2 text-muted">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
