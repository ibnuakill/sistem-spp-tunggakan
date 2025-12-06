<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// Ambil ID pembayaran dari URL
$id_pembayaran = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if (empty($id_pembayaran)) {
    header('location: transaksi.php');
    exit;
}

// Query untuk mengambil data pembayaran lengkap
$query = "SELECT 
            p.id_pembayaran,
            p.tanggal_bayar,
            p.bulan_bayar,
            p.tahun_bayar,
            p.jumlah_bayar,
            s.nis,
            s.nama_siswa,
            k.nama_kelas,
            b.nama_biaya,
            a.nama_lengkap as nama_admin
          FROM tabel_pembayaran p
          JOIN tabel_siswa s ON p.nis = s.nis
          JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
          JOIN tabel_jenis_biaya b ON p.id_biaya = b.id_biaya
          LEFT JOIN tabel_admin a ON p.id_admin = a.id_admin
          WHERE p.id_pembayaran = '$id_pembayaran'";

$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data pembayaran tidak ditemukan!'); window.location='transaksi.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Format data untuk tampilan
$tanggal_bayar_format = date('d F Y', strtotime($data['tanggal_bayar']));
$waktu_bayar = date('H:i', strtotime($data['tanggal_bayar']));
$jumlah_format = number_format($data['jumlah_bayar'], 0, ',', '.');

// Fungsi untuk mengkonversi angka ke terbilang
function terbilang($angka) {
    $angka = abs($angka);
    $baca = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    $terbilang = "";
    
    if ($angka < 12) {
        $terbilang = " " . $baca[$angka];
    } else if ($angka < 20) {
        $terbilang = terbilang($angka - 10) . " Belas";
    } else if ($angka < 100) {
        $terbilang = terbilang($angka / 10) . " Puluh" . terbilang($angka % 10);
    } else if ($angka < 200) {
        $terbilang = " Seratus" . terbilang($angka - 100);
    } else if ($angka < 1000) {
        $terbilang = terbilang($angka / 100) . " Ratus" . terbilang($angka % 100);
    } else if ($angka < 2000) {
        $terbilang = " Seribu" . terbilang($angka - 1000);
    } else if ($angka < 1000000) {
        $terbilang = terbilang($angka / 1000) . " Ribu" . terbilang($angka % 1000);
    } else if ($angka < 1000000000) {
        $terbilang = terbilang($angka / 1000000) . " Juta" . terbilang($angka % 1000000);
    }
    
    return $terbilang;
}

$terbilang = terbilang($data['jumlah_bayar']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran - <?php echo $data['nis']; ?></title>
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Arial', sans-serif;
        }
        
        .kwitansi-container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border: 2px solid #333;
        }
        
        .kwitansi-header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .kwitansi-header h2 {
            margin: 0;
            font-weight: bold;
            font-size: 24px;
        }
        
        .kwitansi-header h3 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
        }
        
        .kwitansi-header p {
            margin: 5px 0;
            font-size: 12px;
            color: #888;
        }
        
        .kwitansi-body {
            margin: 30px 0;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .info-label {
            width: 180px;
            font-weight: bold;
        }
        
        .info-separator {
            width: 20px;
        }
        
        .info-value {
            flex: 1;
        }
        
        .amount-box {
            background: #f8f9fa;
            border: 2px solid #333;
            padding: 20px;
            margin: 30px 0;
            text-align: center;
        }
        
        .amount-box h3 {
            margin: 0 0 10px 0;
            font-size: 28px;
            color: #28a745;
            font-weight: bold;
        }
        
        .amount-box p {
            margin: 0;
            font-style: italic;
            color: #666;
        }
        
        .kwitansi-footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            margin-top: 80px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
        
        .no-print {
            text-align: center;
            margin: 20px 0;
        }
        
        @media print {
            body {
                background: white;
            }
            
            .kwitansi-container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }
            
            .no-print {
                display: none !important;
            }
            
            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="transaksi.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Transaksi
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Cetak Kwitansi
                </button>
            </div>
        </div>
    </div>

    <div class="kwitansi-container">
        <!-- Header Kwitansi -->
        <div class="kwitansi-header">
            <h2>TADIKA MESRA</h2>
            <h3>KWITANSI PEMBAYARAN SPP</h3>
            <p>Jl. Alamat Sekolah, Kota, Provinsi</p>
            <p>Telp: (021) 12345678 | Email: info@tadikamesra.sch.id</p>
        </div>
        
        <!-- Body Kwitansi -->
        <div class="kwitansi-body">
            <div class="info-row">
                <div class="info-label">No. Kwitansi</div>
                <div class="info-separator">:</div>
                <div class="info-value"><strong><?php echo str_pad($data['id_pembayaran'], 6, '0', STR_PAD_LEFT); ?></strong></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Tanggal</div>
                <div class="info-separator">:</div>
                <div class="info-value"><?php echo $tanggal_bayar_format; ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">NIS</div>
                <div class="info-separator">:</div>
                <div class="info-value"><?php echo $data['nis']; ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Nama Siswa</div>
                <div class="info-separator">:</div>
                <div class="info-value"><strong><?php echo htmlspecialchars($data['nama_siswa']); ?></strong></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Kelas</div>
                <div class="info-separator">:</div>
                <div class="info-value"><?php echo $data['nama_kelas']; ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Jenis Pembayaran</div>
                <div class="info-separator">:</div>
                <div class="info-value"><?php echo htmlspecialchars($data['nama_biaya']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Untuk Bulan</div>
                <div class="info-separator">:</div>
                <div class="info-value"><?php echo $data['bulan_bayar'] . ' ' . $data['tahun_bayar']; ?></div>
            </div>
        </div>
        
        <!-- Jumlah Pembayaran -->
        <div class="amount-box">
            <h3>Rp <?php echo $jumlah_format; ?></h3>
            <p><em><?php echo trim($terbilang); ?> Rupiah</em></p>
        </div>
        
        <!-- Footer dengan Tanda Tangan -->
        <div class="kwitansi-footer">
            <div class="signature-box">
                <p>Yang Menyetor,</p>
                <div class="signature-line">
                    <strong>Orang Tua/Wali</strong>
                </div>
            </div>
            
            <div class="signature-box">
                <p><?php echo $tanggal_bayar_format; ?></p>
                <p>Penerima,</p>
                <div class="signature-line">
                    <strong><?php echo htmlspecialchars($data['nama_admin'] ?? 'Admin'); ?></strong>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px; text-align: center; font-size: 11px; color: #888;">
            <p><em>Kwitansi ini sah sebagai bukti pembayaran. Harap disimpan dengan baik.</em></p>
            <p>Dicetak pada: <?php echo date('d F Y, H:i'); ?> WIB</p>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
