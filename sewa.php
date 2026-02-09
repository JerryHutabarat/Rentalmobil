<?php
$conn = mysqli_connect("localhost", "root", "", "rental_mobil");
if(!$conn) die("Koneksi gagal");

// Proses Sewa
if (isset($_POST['sewa'])) {
    $nama = $_POST['nama'];
    $id_mobil = $_POST['id_mobil'];
    $lama = $_POST['lama'];

    $mobil = mysqli_fetch_array(
        mysqli_query($conn, "SELECT * FROM mobil WHERE id_mobil='$id_mobil'")
    );

    $total = $mobil['harga_sewa'] * $lama;

    mysqli_query($conn, "
        INSERT INTO sewa (nama_penyewa, id_mobil, tanggal_sewa, lama_sewa, total_harga)
        VALUES ('$nama', '$id_mobil', CURDATE(), '$lama', '$total')
    ");

    mysqli_query($conn, "UPDATE mobil SET status='disewa' WHERE id_mobil='$id_mobil'");

    $pesan = "✅ Sewa berhasil! Total bayar: Rp $total";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sewa Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
// Navbar
echo "<div class='navbar'>
    <h1>🚗 Rental Mobil</h1>
    <div>
        <a href='index.php'>Home</a>
        <a href='tambah_mobil.php'>Tambah Mobil</a>
        <a href='sewa.php'>Sewa Mobil</a>
        <a href='daftar_sewa.php'>Data Sewa</a>
    </div>
</div>";

// Hero
echo "<div class='hero'><h2>Sewa Mobil Sekarang!</h2></div>";

// Form Card
echo "<div class='container'>";
echo "<div class='card'>";
echo "<h2>Form Sewa</h2>";

// Pesan sukses
if(isset($pesan)) {
    echo "<div class='badge aktif' style='display:block;margin-bottom:15px;text-align:center;'>$pesan</div>";
}

// Form
echo "<form method='post'>";
echo "<input type='text' name='nama' placeholder='Nama Penyewa' required>";

echo "<select name='id_mobil' required>";
echo "<option value=''>-- Pilih Mobil --</option>";

$q = mysqli_query($conn, "SELECT * FROM mobil WHERE status='tersedia'");
while ($m = mysqli_fetch_array($q)) {
    echo "<option value='$m[id_mobil]'>$m[nama_mobil] - Rp $m[harga_sewa]/hari</option>";
}

echo "</select>";

echo "<input type='number' name='lama' placeholder='Lama Sewa (hari)' required>";
echo "<button type='submit' class='btn' name='sewa'>Sewa Sekarang</button>";
echo "</form>";

echo "</div>"; // card
echo "</div>"; // container
?>

</body>
</html>
