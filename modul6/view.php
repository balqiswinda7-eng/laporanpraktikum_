
<?php
    // 1. Menghubungkan PHP dengan MySQL
    $conn = mysqli_connect("localhost", "root", "")
        or die("Koneksi gagal");

    // 2. Memilih database latihan
    mysqli_select_db($conn, "latihan");

    // 3. Mengambil seluruh data dari tabel bukutamu
    $hasil = mysqli_query($conn, "SELECT * FROM bukutamu");

    // 4. Menghitung jumlah pengunjung
    $jumlah = mysqli_num_rows($hasil);

    echo "<center>Daftar Pengunjung</center>";
    echo "Jumlah pengunjung : $jumlah";

    // 5. Memberikan nomor urut pengunjung
    $a = 1;

    // 6. Mengambil data satu per satu
    while ($baris = mysqli_fetch_array($hasil))
    {
        echo "<br>";
        echo $a;
        echo "<br>";

        echo "Nama : ";
        echo htmlspecialchars($baris[0]);
        echo "<br>";

        echo "Email : ";
        echo htmlspecialchars($baris[1]);
        echo "<br>";

        echo "Komentar : ";
        echo htmlspecialchars($baris[2]);

        $a++;
    }

    // 7. Menutup koneksi
    mysqli_close($conn);
?>
