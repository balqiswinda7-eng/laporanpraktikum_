<?php
require_once 'auth.php';
require 'koneksi.php';
require_once 'fungsi.php';

$hasil = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY nim");

require 'awal.php';
?>

<main class="container py-4">
    <h1 class="h3 mb-3">Daftar mahasiswa</h1>

    <div class="row g-3">
        <aside class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Ringkasan</h2>
                    <p>Jumlah data: <?= mysqli_num_rows($hasil) ?></p>
                    <a class="btn btn-primary" href="input_mhs.php">Tambah data</a>
                </div>
            </div>
        </aside>

        <section class="col-12 col-md-8" aria-label="Data mahasiswa">
            <div class="card">
                <div class="card-body">
                    <?php require 'tabel_mhs.php'; ?>
                </div>
            </div>
        </section>
    </div>
</main>

<?php
require 'modal_hapus.php';
require 'akhir.php';
?>