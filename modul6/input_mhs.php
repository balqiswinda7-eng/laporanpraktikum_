<?php
require_once 'auth.php';
require_once 'fungsi.php';
$ubah = false;

$m = ['nim' => '', 'nama' => '', 'jurusan' => '', 'alamat' => ''];
require 'awal.php';
?>

<main class="container py-4">
    <h1 class="h3">Tambah mahasiswa</h1>
    <form class="card card-body" method="post" action="simpan_mhs.php">
        <?php require 'isian_mhs.php'; ?>
    </form>
</main>

<?php require 'akhir.php'; ?>