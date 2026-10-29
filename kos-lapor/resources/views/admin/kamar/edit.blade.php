@extends('layouts.app')

@section('title', 'Edit Kamar ' . $kamar->nomor_kamar . ' | KOS Sistem Laporan')
@section('judul_halaman', 'Edit Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Formulir Edit Kamar {{ $kamar->nomor_kamar }}</span>
                <a href="{{ route('admin.kamar.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nomor_kamar" class="form-label">
                                Nomor Kamar / Unit <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nomor_kamar" id="nomor_kamar" 
                                   class="form-control @error('nomor_kamar') is-invalid @enderror" 
                                   value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required maxlength="20">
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
                                   value="{{ old('gedung', $kamar->gedung) }}" required maxlength="10">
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
                                   value="{{ old('lantai', $kamar->lantai) }}" min="1" max="50" required>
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
                                   value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required maxlength="30">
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
                            <option value="Kosong" {{ old('status_kamar', $kamar->status_kamar) === 'Kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="Huni" {{ old('status_kamar', $kamar->status_kamar) === 'Huni' ? 'selected' : '' }}>Huni</option>
                            <option value="Maintenance" {{ old('status_kamar', $kamar->status_kamar) === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status_kamar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($kamar->penghuni && $kamar->penghuni->user)
                        <div class="alert alert-light border mb-4 p-3 small text-muted">
                            <strong>Info Penghuni:</strong> Kamar ini saat ini tercatat dihuni oleh <strong>{{ $kamar->penghuni->user->nama }}</strong>.
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kamar.index') }}" class="btn btn-sekunder">Batal</a>
                        <button type="submit" class="btn btn-utama px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
