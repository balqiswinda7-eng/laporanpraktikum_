
<?php
session_start();
require_once 'akun.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['username'] ?? '');
    $sandi = $_POST['password'] ?? '';

    if ($nama === $namaPetugas && password_verify($sandi, $hashPetugas)) {
        session_regenerate_id(true);
        $_SESSION['petugas'] = $namaPetugas;
        header('Location: tampil_mhs.php');
        exit;
    }

    $pesan = 'Nama pengguna atau kata sandi salah.';
}

require 'awal.php';
?>

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="h4 mb-3">Masuk Petugas</h1>

                    <?php if ($pesan !== ''): ?>
                        <div class="alert alert-danger">
                            <?= e($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="login.php">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require 'akhir.php'; ?>
