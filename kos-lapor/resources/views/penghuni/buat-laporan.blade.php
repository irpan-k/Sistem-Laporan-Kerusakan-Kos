@extends('layouts.app')

@section('title', 'Buat Laporan Kerusakan | KOS Sistem Laporan')
@section('judul_halaman', 'Buat Laporan Kerusakan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card kos-card">
            <div class="card-header kos-card-header d-flex justify-content-between align-items-center">
                <span>Formulir Laporan Kerusakan Fasilitas</span>
                <a href="{{ route('penghuni.laporan.index') }}" class="btn btn-sm btn-sekunder">
                    &larr; Kembali ke Laporan Saya
                </a>
            </div>
            <div class="card-body kos-card-body p-4">
                <form action="{{ route('penghuni.laporan.simpan') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Kategori Kerusakan --}}
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">
                            Kategori Kerusakan <span class="text-danger">*</span>
                        </label>
                        <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori Kerusakan --</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Lokasi Kamar (Otomatis dari Kamar Penghuni, Readonly sesuai Bagian 10.4 Poin 5) --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Nomor Kamar/Unit</label>
                            <input type="text" class="form-control" value="{{ $penghuni->kamar->nomor_kamar ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gedung</label>
                            <input type="text" class="form-control" value="{{ $penghuni->kamar->gedung ?? '-' }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lantai</label>
                            <input type="text" class="form-control" value="{{ $penghuni->kamar->lantai ?? '-' }}" readonly>
                        </div>
                    </div>

                    {{-- Area Fasilitas --}}
                    <div class="mb-3">
                        <label for="area_fasilitas" class="form-label">
                            Area Fasilitas <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <input type="text" name="area_fasilitas" id="area_fasilitas" 
                               class="form-control @error('area_fasilitas') is-invalid @enderror"
                               value="{{ old('area_fasilitas') }}"
                               placeholder="Contoh: Kamar mandi, balkon, atau lorong kamar">
                        @error('area_fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Judul Laporan --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            Judul Laporan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="judul" id="judul" 
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: AC kamar tidak dingin / Kran air bocor" required maxlength="150">
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi Kerusakan --}}
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            Deskripsi Kerusakan <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" 
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Jelaskan secara rinci permasalahan fasilitas yang Anda alami (minimal 10 karakter)..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Foto Kerusakan (Opsional, Kotak Putus-putus dengan Pratinjau sesuai Bagian 10.4 Poin 5) --}}
                    <div class="mb-4">
                        <label class="form-label">
                            Foto Kerusakan <span class="text-muted fw-normal">(Opsional, Maks. 2 MB - JPG/PNG)</span>
                        </label>
                        <label for="foto" class="upload-box w-100 d-block text-center p-4">
                            <input type="file" name="foto" id="foto" class="d-none" accept="image/jpeg,image/png,image/jpg" onchange="previewImage(event)">
                            <div id="previewContainer" class="d-none mb-3">
                                <img id="previewImg" src="#" alt="Pratinjau Foto" class="img-fluid rounded border shadow-sm" style="max-height: 220px;">
                            </div>
                            <div id="uploadPrompt">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-muted mb-2">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <div class="fw-semibold" style="color: var(--teks-judul);">+ Unggah Foto Kerusakan (opsional)</div>
                                <div class="small text-muted">Klik di sini untuk memilih foto kerusakan fasilitas</div>
                            </div>
                        </label>
                        @error('foto')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-utama w-100 py-2 fs-6">
                        Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const input = event.target;
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    const uploadPrompt = document.getElementById('uploadPrompt');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.classList.remove('d-none');
            uploadPrompt.querySelector('.fw-semibold').innerText = 'Ganti Foto Kerusakan';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
