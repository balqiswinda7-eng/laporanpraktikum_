<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/fungsi.php';

$nim = $_GET['nim'] ?? '';

$stmt = mysqli_prepare($conn,
    'SELECT nim, nama, jurusan, alamat FROM mahasiswa WHERE nim = ?');

mysqli_stmt_bind_param($stmt, 's', $nim);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result($stmt, $nimDb, $nama, $jurusan, $alamat);

if (!mysqli_stmt_fetch($stmt)) {
    http_response_code(404);
    exit('Data mahasiswa tidak ditemukan.');
}

mysqli_stmt_close($stmt);

$m = [
    'nim' => $nimDb,
    'nama' => $nama,
    'jurusan' => $jurusan,
    'alamat' => $alamat
];

$ubah = true;

require 'awal.php';
?>

<main class="container py-4">
    <h1 class="h3">Ubah mahasiswa</h1>

    <form class="card card-body" method="post" action="update_mhs.php">
        <?php require 'isian_mhs.php'; ?>
    </form>
</main>

<?php require 'akhir.php'; ?>