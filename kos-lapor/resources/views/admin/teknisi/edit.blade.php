@extends('layouts.app')

@section('title', 'Edit Data Teknisi | KOS Sistem Laporan')
@section('judul_halaman', 'Edit Data Teknisi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Edit Data Teknisi: {{ $teknisi->user->nama ?? '-' }}</span>
                <a href="{{ route('admin.teknisi.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('admin.teknisi.update', $teknisi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" 
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama', $teknisi->user->nama) }}" required maxlength="100">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Alamat Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $teknisi->user->email) }}" required maxlength="150">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">
                                Nomor HP / WhatsApp <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="no_hp" id="no_hp" 
                                   class="form-control @error('no_hp') is-invalid @enderror" 
                                   value="{{ old('no_hp', $teknisi->user->no_hp) }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="keahlian" class="form-label">
                                Bidang Keahlian <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="keahlian" id="keahlian" 
                                   class="form-control @error('keahlian') is-invalid @enderror" 
                                   value="{{ old('keahlian', $teknisi->keahlian) }}" required maxlength="100">
                            @error('keahlian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status_teknisi" class="form-label">
                            Status Keaktifan <span class="text-danger">*</span>
                        </label>
                        <select name="status_teknisi" id="status_teknisi" class="form-select @error('status_teknisi') is-invalid @enderror" required>
                            <option value="Aktif" {{ old('status_teknisi', $teknisi->status_teknisi) === 'Aktif' ? 'selected' : '' }}>Aktif (Dapat ditugaskan & login)</option>
                            <option value="Nonaktif" {{ old('status_teknisi', $teknisi->status_teknisi) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif (Tidak dapat ditugaskan & login)</option>
                        </select>
                        @error('status_teknisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="card p-3 bg-light border mb-4">
                        <div class="fw-semibold small text-muted mb-2">Ubah Password Akun (Kosongkan bila tidak diubah):</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label small">Password Baru</label>
                                <input type="password" name="password" id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Minimal 8 karakter">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                       class="form-control" placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.teknisi.index') }}" class="btn btn-sekunder">Batal</a>
                        <button type="submit" class="btn btn-utama px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
