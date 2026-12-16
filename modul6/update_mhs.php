<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Gunakan form ubah.');
}

$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jurusan = $_POST['jurusan'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

if ($nim === '' || $nama === '' || mb_strlen($nim) > 10 ||
    mb_strlen($nama) > 30 || mb_strlen($alamat) > 50 ||
    !in_array($jurusan, $daftarJurusan, true)) {
    http_response_code(422);
    exit('Periksa kembali NIM, nama, jurusan, dan alamat.');
}

$stmt = mysqli_prepare($conn,
    'UPDATE mahasiswa SET nama = ?, jurusan = ?, alamat = ? WHERE nim = ?');
mysqli_stmt_bind_param($stmt, 'ssss', $nama, $jurusan, $alamat, $nim);
mysqli_stmt_execute($stmt);

header('Location: tampil_mhs.php');
exit;
