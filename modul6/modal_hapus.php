
<div class="modal fade" id="konfirmHapus" tabindex="-1"
    aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulHapus">Hapus mahasiswa</h2>
            </div>
            <form method="post" action="hapus_mhs.php">
                <div class="modal-body">
                    <p>Hapus data <strong id="sasaranHapus"></strong>?</p>
                    <input type="hidden" name="nim" id="nimHapus">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const dialog = document.getElementById('konfirmHapus');

dialog.addEventListener('show.bs.modal', function (event) {
    const tombol = event.relatedTarget;
    const nim = tombol.dataset.nim;

    document.getElementById('nimHapus').value = nim;
    document.getElementById('sasaranHapus').textContent =
        tombol.dataset.nama + ' (' + nim + ')';
});
</script>
