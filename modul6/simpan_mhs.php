<?php
require_once __DIR__ . '/auth.php';
// 1. Menghubungkan ke database
$conn = mysqli_connect("localhost", "root", "", "latihan")
    or die("Koneksi gagal");

// 2. Mengambil data dari formulir
$nim = $_POST["nim"] ?? "";
$nama = $_POST["nama"] ?? "";
$jurusan = $_POST["jurusan"] ?? "";
$alamat = $_POST["alamat"] ?? "";

// 3. Memeriksa NIM dan Nama
if (trim($nim) == "" || trim($nama) == "") {

    echo "NIM dan Nama harus diisi";

} else {

    // 4. Menyiapkan perintah SQL
    $sqlstr = "INSERT INTO mahasiswa
               (nim, nama, jurusan, alamat)
               VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sqlstr);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nim,
        $nama,
        $jurusan,
        $alamat
    );

    // 5. Menyimpan data
    if (mysqli_stmt_execute($stmt)) {
        echo "Data mahasiswa berhasil disimpan";
    } else {
        echo "Data mahasiswa gagal disimpan";
    }

    mysqli_stmt_close($stmt);
}

// 6. Menutup koneksi
mysqli_close($conn);

?>

<br><br>
<a href="input_mhs.php">Kembali ke Input</a> |
<a href="tampil_mhs.php">Lihat Daftar Mahasiswa</a>
