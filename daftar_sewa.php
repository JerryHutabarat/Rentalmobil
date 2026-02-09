<?php
include 'koneksi.php';

// PENGEMBALIAN
if (isset($_GET['kembali'])) {
    $id = $_GET['kembali'];

    $q = mysqli_fetch_array(mysqli_query($conn,"
        SELECT * FROM sewa WHERE id_sewa='$id'
    "));

    mysqli_query($conn,"UPDATE mobil SET status='tersedia' WHERE id_mobil='$q[id_mobil]'");
    mysqli_query($conn,"UPDATE sewa SET status_sewa='selesai' WHERE id_sewa='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Sewa</title>
<style>
body{font-family:Segoe UI;background:#f8fafc}
table{width:90%;margin:40px auto;border-collapse:collapse;background:white}
th{background:#0f172a;color:white;padding:12px}
td{padding:12px;text-align:center}
a{padding:6px 10px;border-radius:6px;color:white;text-decoration:none}
.hapus{background:#dc2626}
.edit{background:#2563eb}
.kembali{background:#16a34a}
</style>
</head>
<body>

<?php
echo "<table>";
echo "<tr>
<th>Nama</th><th>Mobil</th><th>Lama</th><th>Total</th><th>Status</th><th>Aksi</th>
</tr>";

$q = mysqli_query($conn,"
    SELECT sewa.*, mobil.nama_mobil
    FROM sewa JOIN mobil ON sewa.id_mobil=mobil.id_mobil
");

while($d=mysqli_fetch_array($q)){
    echo "<tr>
    <td>$d[nama_penyewa]</td>
    <td>$d[nama_mobil]</td>
    <td>$d[lama_sewa] hari</td>
    <td>Rp $d[total_harga]</td>
    <td>$d[status_sewa]</td>
    <td>
        <a class='edit' href='edit_sewa.php?id=$d[id_sewa]'>Edit</a>
        <a class='hapus' href='hapus.php?id=$d[id_sewa]'>Hapus</a>";

    if($d['status_sewa']=="aktif"){
        echo " <a class='kembali' href='?kembali=$d[id_sewa]'>Kembalikan</a>";
    }

    echo "</td></tr>";
}
echo "</table>";
?>

</body>
</html>
