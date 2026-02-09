<?php
$conn = mysqli_connect("localhost", "root", "", "rental_mobil");
if(!$conn) die("Koneksi gagal");

// Ambil data mobil berdasarkan id
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $mobil = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM mobil WHERE id_mobil='$id'"));
} else {
    die("ID mobil tidak ditemukan!");
}

// Proses update
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $plat = $_POST['plat'];
    $harga = $_POST['harga'];

    mysqli_query($conn,"UPDATE mobil SET 
        nama_mobil='$nama',
        plat_nomor='$plat',
        harga_sewa='$harga'
        WHERE id_mobil='$id'
    ");

    $msg = "✅ Mobil berhasil diupdate!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mobil</title>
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
echo "<div class='hero'><h2>Edit Mobil</h2></div>";

// Card Form
echo "<div class='container'>";
echo "<div class='card'>";
echo "<h2>Edit Detail Mobil</h2>";

// Pesan sukses
if(isset($msg)){
    echo "<div class='badge aktif' style='display:block;margin-bottom:15px;text-align:center;'>$msg</div>";
}

// Form
echo "<form method='post'>";
echo "<input type='text' name='nama' placeholder='Nama Mobil' value='$mobil[nama_mobil]' required>";
echo "<input type='text' name='plat' placeholder='Plat Nomor' value='$mobil[plat_nomor]' required>";
echo "<input type='number' name='harga' placeholder='Harga / Hari' value='$mobil[harga_sewa]' required>";
echo "<button type='submit' class='btn' name='update'>Update Mobil</button>";
echo "</form>";

echo "</div>"; // card
echo "</div>"; // container
?>

</body>
</html>