<?php
ob_start(); // Start output buffering untuk mencegah error "headers already sent"
include('../includes/koneksi.php');
include('../includes/proteksi.php');

if (isset($_POST['simpan_pembayaran'])) {

    // 1. Ambil dan sanitasi data dari form
    $nis          = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $id_biaya     = mysqli_real_escape_string($koneksi, $_POST['id_biaya']);
    $bulan_bayar  = mysqli_real_escape_string($koneksi, $_POST['bulan_bayar']);
    $tahun_bayar  = mysqli_real_escape_string($koneksi, $_POST['tahun_bayar']);
    $jumlah_bayar = mysqli_real_escape_string($koneksi, $_POST['jumlah_bayar']);

    // Ambil data penting dari session dan sistem
    $id_admin     = $_SESSION['id_admin']; // Admin yang mencatat
    $tanggal_bayar = date('Y-m-d');      // Tanggal hari ini
    
    // Validasi tahun pembayaran
    if (empty($tahun_bayar) || $tahun_bayar < 2020 || $tahun_bayar > 2099) {
        echo "<script>alert('Tahun pembayaran tidak valid!'); window.location='transaksi.php?nis=" . $nis . "';</script>";
        exit;
    }

    // 2. Query SQL: Perintah INSERT ke tabel_pembayaran
    $query_insert = "INSERT INTO tabel_pembayaran 
                     (nis, id_biaya, tanggal_bayar, bulan_bayar, tahun_bayar, jumlah_bayar, id_admin) 
                     VALUES ('$nis', '$id_biaya', '$tanggal_bayar', '$bulan_bayar', '$tahun_bayar', '$jumlah_bayar', '$id_admin')";

    // 3. Jalankan Query
    if (mysqli_query($koneksi, $query_insert)) {
        // Transaksi berhasil disimpan
        // Ambil ID pembayaran yang baru saja di-insert
        $id_pembayaran_baru = mysqli_insert_id($koneksi);
        
        // Redirect ke halaman cetak kwitansi
        header("location: cetak_kwitansi.php?id=$id_pembayaran_baru");
        exit;

    } else {
        // Gagal menyimpan
        echo "<script>alert('Gagal menyimpan transaksi: " . mysqli_error($koneksi) . "'); window.location='transaksi.php';</script>";
    }
} else {
    // Jika diakses tanpa submit form, kembalikan ke halaman transaksi
    header('location: transaksi.php');
}
