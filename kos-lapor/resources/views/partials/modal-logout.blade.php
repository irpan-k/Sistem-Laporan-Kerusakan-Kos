{{-- Modal Konfirmasi Logout (SPEC.md Bagian 10.4 Halaman 25) --}}
<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-logout-dialog">
        <div class="modal-content modal-logout-content">
            <h2 class="modal-logout-title" id="modalLogoutLabel">Keluar dari akun?</h2>
            <p class="modal-logout-text">Sesi login akan berakhir dan Anda kembali ke halaman Login.</p>
            <form action="{{ route('logout') }}" method="POST" class="modal-logout-actions">
                @csrf
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Logout</button>
            </form>
        </div>
    </div>
</div>
