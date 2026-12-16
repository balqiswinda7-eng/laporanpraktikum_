
<?php
require_once __DIR__ . '/fungsi.php';
?>

<nav class="navbar navbar-expand-md bg-dark" data-bs-theme="dark"
     aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand" href="tampil_mhs.php">Data Mahasiswa</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menuMhs"
            aria-controls="menuMhs" aria-expanded="false"
            aria-label="Buka atau tutup menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuMhs">
            <div class="navbar-nav">
                <a class="nav-link" href="tampil_mhs.php">Daftar</a>
                <a class="nav-link" href="input_mhs.php">Input</a>
                <a class="nav-link" href="cari_mhs.php">Cari</a>
            </div>

            <?php if (isset($_SESSION['petugas'])): ?>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="navbar-text">
                        Petugas: <?= e($_SESSION['petugas']) ?>
                    </span>

                    <form method="post" action="logout.php">
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Keluar
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
