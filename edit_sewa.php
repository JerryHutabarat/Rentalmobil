<?php
$conn = mysqli_connect("localhost","root","","rental_mobil");

$data = mysqli_fetch_array(
    mysqli_query($conn,"SELECT * FROM sewa WHERE id_sewa='$_GET[id]'")
);

if(isset($_POST['update'])){
    mysqli_query($conn,"
        UPDATE sewa SET nama_penyewa='$_POST[nama]', lama_sewa='$_POST[lama]'
        WHERE id_sewa='$_GET[id]'
    ");
    header("location:daftar_sewa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Sewa</title>
<style>
body{background:#e0f2fe;font-family:Segoe UI}
.card{background:white;width:400px;margin:80px auto;padding:30px;border-radius:15px}
input,button{width:100%;padding:10px;margin-bottom:10px}
button{background:#2563eb;color:white;border:none}
</style>
</head>
<body>

<?php
echo "<div class='card'>";
echo "<h2>✏ Edit Penyewa</h2>";
echo "<form method='post'>";
echo "<input name='nama' value='$data[nama_penyewa]'>";
echo "<input name='lama' type='number' value='$data[lama_sewa]'>";
echo "<button name='update'>Update</button>";
echo "</form>";
echo "</div>";
?>

</body>
</html>
