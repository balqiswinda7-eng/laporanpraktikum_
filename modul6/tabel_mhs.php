<div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
        <caption class="visually-hidden">Daftar data mahasiswa</caption>
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">NIM</th>
                <th scope="col">Nama</th>
                <th scope="col">Jurusan</th>
                <th scope="col">Alamat</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($m['nim']) ?></td>
                    <td><?= e($m['nama']) ?></td>
                    <td><?= e($m['jurusan']) ?></td>
                    <td><?= e($m['alamat']) ?></td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-sm btn-outline-primary"
                               href="edit_mhs.php?nim=<?= urlencode($m['nim']) ?>">Ubah</a>
                            <button class="btn btn-sm btn-outline-danger" type="button"
                                data-bs-toggle="modal" data-bs-target="#konfirmHapus"
                                data-nim="<?= e($m['nim']) ?>"
                                data-nama="<?= e($m['nama']) ?>">Hapus</button>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($no === 1): ?>
                <tr>
                    <td colspan="6">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>