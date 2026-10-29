@extends('layouts.app')

@section('title', 'Edit Data Penghuni | KOS Sistem Laporan')
@section('judul_halaman', 'Edit Data Penghuni')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Edit Data Penghuni: {{ $penghuni->user->nama ?? '-' }}</span>
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('admin.penghuni.update', $penghuni->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" 
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama', $penghuni->user->nama) }}" required maxlength="100">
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
                                   value="{{ old('email', $penghuni->user->email) }}" required maxlength="150">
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
                                   value="{{ old('no_hp', $penghuni->user->no_hp) }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="kamar_id" class="form-label">
                                Kamar / Unit Dihuni <span class="text-danger">*</span>
                            </label>
                            <select name="kamar_id" id="kamar_id" class="form-select @error('kamar_id') is-invalid @enderror" required>
                                @foreach ($kamarPilihan as $kmr)
                                    <option value="{{ $kmr->id }}" 
                                        {{ (old('kamar_id') ?? $penghuni->kamar_id) == $kmr->id ? 'selected' : '' }}>
                                        Kamar {{ $kmr->nomor_kamar }} (Gedung {{ $kmr->gedung }}, Lt. {{ $kmr->lantai }}) - {{ $kmr->tipe_kamar }}
                                        {{ $kmr->id == $penghuni->kamar_id ? '[Kamar Saat Ini]' : '[Kosong]' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                        <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sekunder">Batal</a>
                        <button type="submit" class="btn btn-utama px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
