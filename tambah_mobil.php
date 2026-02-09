<?php
$conn = mysqli_connect("localhost","root","","rental_mobil");

if (isset($_POST['simpan'])) {
    mysqli_query($conn,"
        INSERT INTO mobil (nama_mobil,plat_nomor,harga_sewa,status)
        VALUES ('$_POST[nama]','$_POST[plat]','$_POST[harga]','tersedia')
    ");
    $msg = "Mobil berhasil ditambahkan";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Mobil</title>
<style>
body{font-family:Segoe UI;background:linear-gradient(120deg,#2563eb,#0f172a);margin:0}
.card{background:white;width:400px;margin:80px auto;padding:30px;border-radius:15px}
input,button{width:100%;padding:10px;margin-bottom:10px}
button{background:#2563eb;color:white;border:none;border-radius:8px}
.alert{background:#dcfce7;padding:10px}
</style>
</head>
<body>

<?php
echo "<div class='card'>";
echo "<h2>🚗 Tambah Mobil</h2>";
if(isset($msg)) echo "<div class='alert'>$msg</div>";

echo "<form method='post'>";
echo "<input name='nama' placeholder='Nama Mobil' required>";
echo "<input name='plat' placeholder='Plat Nomor' required>";
echo "<input name='harga' type='number' placeholder='Harga / Hari' required>";
echo "<button name='simpan'>Simpan</button>";
echo "</form>";
echo "</div>";
?>

</body>
</html>
