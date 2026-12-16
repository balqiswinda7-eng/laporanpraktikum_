<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="nim" class="form-label">NIM</label>
        <input id="nim" name="nim" class="form-control" maxlength="10"
            value="<?= e($m['nim']) ?>" <?= $ubah ? 'readonly' : '' ?> required>
    </div>

    <div class="col-12 col-md-8">
        <label for="nama" class="form-label">Nama</label>
        <input id="nama" name="nama" class="form-control" maxlength="30"
            value="<?= e($m['nama']) ?>" required>
    </div>

    <div class="col-12">
        <label for="jurusan" class="form-label">Jurusan</label>
        <select id="jurusan" name="jurusan" class="form-select">
            <?php foreach ($daftarJurusan as $j): ?>
                <option value="<?= e($j) ?>"
                    <?= $m['jurusan'] === $j ? 'selected' : '' ?>>
                    <?= e($j) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" class="form-control"
            rows="3" maxlength="50"><?= e($m['alamat']) ?></textarea>
    </div>
</div>

<button type="submit" class="btn btn-primary mt-3">Simpan</button>
<a class="btn btn-outline-secondary mt-3" href="tampil_mhs.php">Batal</a>