<?php
require_once __DIR__ . '/auth.php';
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Gunakan tombol konfirmasi pada daftar.');
}

$nim = trim($_POST['nim'] ?? '');

if ($nim === '') {
    http_response_code(422);
    exit('NIM wajib diisi.');
}

$stmt = mysqli_prepare($conn, 'DELETE FROM mahasiswa WHERE nim = ?');
mysqli_stmt_bind_param($stmt, 's', $nim);
mysqli_stmt_execute($stmt);

header('Location: tampil_mhs.php');
exit;
