@extends('layouts.app')

@section('title', 'Tambah Kamar / Unit | KOS Sistem Laporan')
@section('judul_halaman', 'Tambah Kamar / Unit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Formulir Tambah Kamar Baru</span>
                <a href="{{ route('admin.kamar.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('admin.kamar.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nomor_kamar" class="form-label">
                                Nomor Kamar / Unit <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nomor_kamar" id="nomor_kamar" 
                                   class="form-control @error('nomor_kamar') is-invalid @enderror" 
                                   value="{{ old('nomor_kamar') }}" placeholder="Contoh: A-101" required maxlength="20">
                            @error('nomor_kamar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="gedung" class="form-label">
                                Gedung <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="gedung" id="gedung" 
                                   class="form-control @error('gedung') is-invalid @enderror" 
                                   value="{{ old('gedung') }}" placeholder="Contoh: A" required maxlength="10">
                            @error('gedung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="lantai" class="form-label">
                                Lantai <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="lantai" id="lantai" 
                                   class="form-control @error('lantai') is-invalid @enderror" 
                                   value="{{ old('lantai', 1) }}" min="1" max="50" required>
                            @error('lantai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tipe_kamar" class="form-label">
                                Tipe Kamar <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="tipe_kamar" id="tipe_kamar" 
                                   class="form-control @error('tipe_kamar') is-invalid @enderror" 
                                   value="{{ old('tipe_kamar') }}" placeholder="Contoh: Standard / Deluxe" required maxlength="30">
                            @error('tipe_kamar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status_kamar" class="form-label">
                            Status Kamar <span class="text-danger">*</span>
                        </label>
                        <select name="status_kamar" id="status_kamar" class="form-select @error('status_kamar') is-invalid @enderror" required>
                            <option value="Kosong" {{ old('status_kamar') === 'Kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="Huni" {{ old('status_kamar') === 'Huni' ? 'selected' : '' }}>Huni</option>
                            <option value="Maintenance" {{ old('status_kamar') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status_kamar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kamar.index') }}" class="btn btn-sekunder">Batal</a>
                        <button type="submit" class="btn btn-utama px-4">Simpan Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
