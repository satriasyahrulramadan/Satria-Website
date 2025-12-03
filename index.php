<?php
// Bagian 1: Konfigurasi Koneksi Database
$servername = "localhost"; // Nama server database (di hosting: bisa beda)
$username = "root";        // Nama pengguna default XAMPP
$password = "";            // Kata sandi default XAMPP (kosong)
$dbname = "tabel_mahassswa"; // Nama Database yang kita buat
// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);
// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
echo "<h1>Koneksi Database Berhasil! (Server Status OK)</h1>";
echo "<hr>";
// Bagian 2: Mengambil Data dari Tabel
$sql = "SELECT id, nama, nim FROM tabel_pengguna";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<h2>Daftar Pengguna dari Database:</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>ID</th><th>NAMA</th><th>NIM</th></tr>";
    // Menampilkan setiap baris data
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"]. "</td>";
        echo "<td>" . $row["nama"]. "</td>";
        echo "<td>" . $row["nim"]. "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tabel kosong atau tidak ada data.";
}
// Menutup koneksi
$conn->close();
?>