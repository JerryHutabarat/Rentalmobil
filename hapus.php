<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_sewa = $_GET['id'];

    // Ambil data sewa untuk mendapatkan id_mobil
    $q = mysqli_query($conn, "SELECT * FROM sewa WHERE id_sewa='$id_sewa'");
    if (mysqli_num_rows($q) > 0) {
        $sewa = mysqli_fetch_array($q);
        $id_mobil = $sewa['id_mobil'];

        // Update status mobil kembali ke tersedia
        mysqli_query($conn, "UPDATE mobil SET status='tersedia' WHERE id_mobil='$id_mobil'");

        // Hapus data sewa
        mysqli_query($conn, "DELETE FROM sewa WHERE id_sewa='$id_sewa'");

        // Redirect kembali ke daftar sewa
        header("Location: daftar_sewa.php");
        exit();
    } else {
        echo "Data sewa tidak ditemukan.";
    }
} else {
    echo "ID sewa tidak valid.";
}
?>
