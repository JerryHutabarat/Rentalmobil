<?php
$conn = mysqli_connect("localhost","root","","rental_mobil");
if (!$conn) die("Koneksi gagal");

// Ambil data mobil dan data sewa aktif
$total_mobil = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as jml FROM mobil"))['jml'];
$total_tersedia = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as jml FROM mobil WHERE status='tersedia'"))['jml'];
$total_disewa = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as jml FROM mobil WHERE status='disewa'"))['jml'];
$total_sewa = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as jml FROM sewa WHERE status_sewa='aktif'"))['jml'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
// NAVBAR
echo "<div class='navbar'>";
echo "<h1>🚗 Rental Mobil</h1>";
echo "<div>";
echo "<a href='index.php'>Home</a>";
echo "<a href='tambah_mobil.php'>Tambah Mobil</a>";
echo "<a href='sewa.php'>Sewa Mobil</a>";
echo "<a href='daftar_sewa.php'>Data Sewa</a>";
echo "</div>";
echo "</div>";

// HERO IMAGE
echo "<div class='hero'><h2>Selamat Datang di Rental Mobil</h2></div>";

// STATISTIC CARDS
echo "<div class='container'>";
echo "<div class='card'>";
echo "<h2>Statistik</h2>";
echo "<p>Total Mobil: <b>$total_mobil</b></p>";
echo "<p>Mobil Tersedia: <b>$total_tersedia</b></p>";
echo "<p>Mobil Disewa: <b>$total_disewa</b></p>";
echo "<p>Total Sewa Aktif: <b>$total_sewa</b></p>";
echo "</div>";

// LIST MOBIL TERSEDIA
echo "<div class='card'>";
echo "<h2>Mobil</h2>";
echo "<table>";
echo "<tr>
        <th>Nama Mobil</th>
        <th>Plat Nomor</th>
        <th>Harga/Hari</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>";

$q = mysqli_query($conn,"SELECT * FROM mobil");
while($m=mysqli_fetch_array($q)){
    $badge = ($m['status']=='tersedia') 
             ? "<span class='badge aktif'>Tersedia</span>" 
             : "<span class='badge selesai'>Disewa</span>";

    // Tambahkan tombol Edit hanya untuk mobil tersedia
    $aksi = ($m['status']=='tersedia') 
            ? "<a class='action edit' href='edit_mobil.php?id=$m[id_mobil]'>Edit</a>" 
            : "-";

    echo "<tr>
        <td>$m[nama_mobil]</td>
        <td>$m[plat_nomor]</td>
        <td>Rp $m[harga_sewa]</td>
        <td>$badge</td>
        <td>$aksi</td>
    </tr>";
}

echo "</table>";
echo "</div>"; // end card

echo "</div>"; // end container

// FOOTER
echo "<footer>© ".date('Y')." Rental Mobil | PHP Native</footer>";
?>

</body>
</html>
