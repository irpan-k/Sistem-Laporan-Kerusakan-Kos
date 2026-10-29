@extends('layouts.app')

@section('title', 'Tambah Penghuni | KOS Sistem Laporan')
@section('judul_halaman', 'Tambah Penghuni')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Formulir Pendaftaran Penghuni Baru</span>
                <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('admin.penghuni.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" 
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama') }}" placeholder="Contoh: Jian Santoso" required maxlength="100">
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
                                   value="{{ old('email') }}" placeholder="Contoh: jian@kos.test" required maxlength="150">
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
                                   value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="kamar_id" class="form-label">
                                Pilih Kamar / Unit (Status: Kosong) <span class="text-danger">*</span>
                            </label>
                            <select name="kamar_id" id="kamar_id" class="form-select @error('kamar_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kamar Tersedia --</option>
                                @foreach ($kamarTersedia as $kmr)
                                    <option value="{{ $kmr->id }}" {{ old('kamar_id') == $kmr->id ? 'selected' : '' }}>
                                        Kamar {{ $kmr->nomor_kamar }} (Gedung {{ $kmr->gedung }}, Lt. {{ $kmr->lantai }}) - {{ $kmr->tipe_kamar }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kamar_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                Password Akun <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password" id="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 8 karakter" required minlength="8">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="form-control" placeholder="Ulangi password" required minlength="8">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.penghuni.index') }}" class="btn btn-sekunder">Batal</a>
                        <button type="submit" class="btn btn-utama px-4">Daftarkan Penghuni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
