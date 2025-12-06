<?php
// 1. Panggil koneksi dan proteksi
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// 2. Cek apakah NIS dikirim melalui URL (menggunakan metode GET)
if (isset($_GET['nis'])) {
    $nis_dihapus = mysqli_real_escape_string($koneksi, $_GET['nis']);

    // 3. Query SQL: Perintah DELETE
    $query_delete = "DELETE FROM tabel_siswa WHERE nis = '$nis_dihapus'";

    // 4. Jalankan Query
    if (mysqli_query($koneksi, $query_delete)) {
        // Berhasil dihapus
        echo "<script>alert('Data siswa berhasil dihapus!'); window.location='data_siswa.php';</script>";
    } else {
        // Gagal dihapus (misal: NIS tidak ditemukan atau ada relasi data)
        echo "<script>alert('Gagal menghapus data. Kemungkinan data ini masih terhubung dengan data pembayaran!'); window.location='data_siswa.php';</script>";
    }
} else {
    // Jika NIS tidak ada di URL, arahkan kembali
    header('location: data_siswa.php');
}
