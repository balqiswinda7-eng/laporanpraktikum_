
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/fungsi.php';

$kolom = $_GET['kolom'] ?? 'nama';

if (!in_array($kolom, ['nim', 'nama', 'jurusan'], true)) {
    $kolom = 'nama';
}

$kata = trim($_GET['cari'] ?? '');
$pola = '%' . $kata . '%';

$sql = "SELECT * FROM mahasiswa WHERE $kolom LIKE ? ORDER BY nim";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $pola);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

require 'awal.php';
?>

<main class="container py-4">
    <h1 class="h3 mb-3">Pencarian Mahasiswa</h1>

    <form class="row g-3" method="get" action="cari_mhs.php">
        <div class="col-12 col-md-4">
            <label for="kolom" class="form-label">Cari berdasarkan</label>
            <select id="kolom" name="kolom" class="form-select">
                <option value="nim" <?= $kolom === 'nim' ? 'selected' : '' ?>>NIM</option>
                <option value="nama" <?= $kolom === 'nama' ? 'selected' : '' ?>>Nama</option>
                <option value="jurusan" <?= $kolom === 'jurusan' ? 'selected' : '' ?>>Jurusan</option>
            </select>
        </div>

        <div class="col-12 col-md-4">
            <label for="cari" class="form-label">Kata kunci</label>
            <input type="text" id="cari" name="cari"
                class="form-control" value="<?= e($kata) ?>"
                placeholder="Masukkan kata kunci">
        </div>

        <div class="col-12 col-md-4">
            <label class="form-label d-block">&nbsp;</label>
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <p class="mt-3">Ditemukan: <?= mysqli_num_rows($hasil) ?> data</p>

    <?php require 'tabel_mhs.php'; ?>
</main>

<?php
require 'modal_hapus.php';
require 'akhir.php';
?>
