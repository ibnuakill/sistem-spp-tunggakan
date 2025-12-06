<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// Tentukan Bulan dan Tahun Saat Ini
$bulan_saat_ini = date('n'); // n = bulan tanpa leading zero (1 sampai 12)
$tahun_saat_ini = date('Y');

// 1. Logika Penentuan Semester
if ($bulan_saat_ini >= 7 && $bulan_saat_ini <= 12) {
    // Semester Ganjil (Juli - Desember)
    $tgl_mulai_semester = $tahun_saat_ini . '-07-01';
    $judul_semester = "Semester Ganjil " . $tahun_saat_ini;
} else {
    // Semester Genap (Januari - Juni)
    $tgl_mulai_semester = $tahun_saat_ini . '-01-01';
    $judul_semester = "Semester Genap " . $tahun_saat_ini;
}


// 2. Query untuk Total Siswa
$query_siswa = "SELECT COUNT(nis) AS total_siswa FROM tabel_siswa";
$result_siswa = mysqli_query($koneksi, $query_siswa);
$data_siswa = mysqli_fetch_assoc($result_siswa);
$total_siswa = number_format($data_siswa['total_siswa']);


// 3. Query untuk Penerimaan Semester Ini
$query_penerimaan = "SELECT SUM(jumlah_bayar) AS total_penerimaan 
                     FROM tabel_pembayaran 
                     WHERE tanggal_bayar >= '$tgl_mulai_semester' AND tanggal_bayar <= NOW()";
$result_penerimaan = mysqli_query($koneksi, $query_penerimaan);
$data_penerimaan = mysqli_fetch_assoc($result_penerimaan);
$total_penerimaan_semester = $data_penerimaan['total_penerimaan'] ?? 0; // Set 0 jika NULL
$penerimaan_format = 'Rp ' . number_format($total_penerimaan_semester, 0, ',', '.');


// 4. Query untuk Siswa Belum Bayar Bulan Ini
// Logika: Siswa yang belum membayar SPP bulan ini
$bulan_ini = date('Y-m'); // Format: 2025-12
$bulan_indonesia_map = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
$bulan_ini_nama = $bulan_indonesia_map[date('m')];

$query_belum_bayar = "SELECT COUNT(DISTINCT s.nis) AS total_belum_bayar
                      FROM tabel_siswa s
                      LEFT JOIN tabel_pembayaran p ON s.nis = p.nis 
                          AND DATE_FORMAT(p.tanggal_bayar, '%Y-%m') = '$bulan_ini'
                      WHERE p.id_pembayaran IS NULL";
$result_belum_bayar = mysqli_query($koneksi, $query_belum_bayar);
$data_belum_bayar = mysqli_fetch_assoc($result_belum_bayar);
$total_belum_bayar = number_format($data_belum_bayar['total_belum_bayar']);

// 4b. Query untuk Siswa dengan Tunggakan Akumulatif (2+ bulan belum bayar)
// Hitung siswa yang punya tunggakan lebih dari 1 bulan dalam tahun ajaran ini
$tahun_ajaran_saat_ini = ($bulan_saat_ini >= 7) ? $tahun_saat_ini : ($tahun_saat_ini - 1);
$bulan_mulai_tahun_ajaran = $tahun_ajaran_saat_ini . '-07-01';

// Hitung berapa bulan yang sudah lewat sejak awal tahun ajaran
$datetime_mulai = new DateTime($bulan_mulai_tahun_ajaran);
$datetime_sekarang = new DateTime();
$interval = $datetime_mulai->diff($datetime_sekarang);
$bulan_lewat = ($interval->y * 12) + $interval->m + 1; // +1 untuk bulan saat ini

// Query untuk menghitung siswa yang pembayarannya kurang dari (bulan_lewat - 1)
// Artinya ada minimal 2 bulan yang belum dibayar
$query_tunggakan = "SELECT COUNT(*) as total_tunggakan
                    FROM (
                        SELECT s.nis, COUNT(DISTINCT p.id_pembayaran) as jumlah_bayar
                        FROM tabel_siswa s
                        LEFT JOIN tabel_pembayaran p ON s.nis = p.nis 
                            AND p.tanggal_bayar >= '$bulan_mulai_tahun_ajaran'
                        GROUP BY s.nis
                        HAVING jumlah_bayar < " . max(1, $bulan_lewat - 1) . "
                    ) as siswa_tunggakan";
$result_tunggakan = mysqli_query($koneksi, $query_tunggakan);
$data_tunggakan = mysqli_fetch_assoc($result_tunggakan);
$total_tunggakan = number_format($data_tunggakan['total_tunggakan'] ?? 0);


// 5. Query untuk Pembayaran Hari Ini
$tanggal_hari_ini = date('Y-m-d');
$query_hari_ini = "SELECT SUM(jumlah_bayar) AS total_hari_ini 
                   FROM tabel_pembayaran 
                   WHERE DATE(tanggal_bayar) = '$tanggal_hari_ini'";
$result_hari_ini = mysqli_query($koneksi, $query_hari_ini);
$data_hari_ini = mysqli_fetch_assoc($result_hari_ini);
$total_hari_ini = $data_hari_ini['total_hari_ini'] ?? 0;
$hari_ini_format = 'Rp ' . number_format($total_hari_ini, 0, ',', '.');


// 6. Query untuk Siswa Lunas Bulan Ini
$query_lunas = "SELECT COUNT(DISTINCT p.nis) AS total_lunas
                FROM tabel_pembayaran p
                WHERE DATE_FORMAT(p.tanggal_bayar, '%Y-%m') = '$bulan_ini'";
$result_lunas = mysqli_query($koneksi, $query_lunas);
$data_lunas = mysqli_fetch_assoc($result_lunas);
$total_lunas = number_format($data_lunas['total_lunas']);


// 7. Data untuk Grafik - Penerimaan Per Bulan (6 bulan terakhir)
$data_grafik_bulan = [];
$data_grafik_jumlah = [];

for ($i = 5; $i >= 0; $i--) {
    $bulan_grafik = date('Y-m', strtotime("-$i months"));
    $nama_bulan = date('M Y', strtotime("-$i months"));
    
    $query_grafik = "SELECT SUM(jumlah_bayar) as total
                     FROM tabel_pembayaran
                     WHERE DATE_FORMAT(tanggal_bayar, '%Y-%m') = '$bulan_grafik'";
    $result_grafik = mysqli_query($koneksi, $query_grafik);
    $data_grafik_row = mysqli_fetch_assoc($result_grafik);
    
    $data_grafik_bulan[] = $nama_bulan;
    $data_grafik_jumlah[] = $data_grafik_row['total'] ?? 0;
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin SPP</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light me-3 d-lg-none" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="#">Sistem Pembayaran SPP</a>

            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="ms-auto text-white d-flex align-items-center flex-wrap">
                    <span class="me-3 d-none d-md-inline">Selamat Datang, <strong><?php echo isset($_SESSION['nama_admin']) ? $_SESSION['nama_admin'] : 'Admin'; ?></strong>!</span>
                    <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>


    <div id="sidebar" class="bg-dark text-white p-3">
        <h5 class="text-white mt-3 mb-4">Menu Utama</h5>
        <div class="list-group list-group-flush">
            <?php
            // Tentukan halaman aktif berdasarkan nama file
            $current_page = basename($_SERVER['PHP_SELF']);
            $active_dashboard = ($current_page == 'index.php') ? 'active' : '';
            $active_siswa = (in_array($current_page, ['data_siswa.php', 'tambah_siswa.php', 'edit_siswa.php'])) ? 'active' : '';
            $active_status = ($current_page == 'status_pembayaran.php') ? 'active' : '';
            $active_biaya = ($current_page == 'data_biaya.php') ? 'active' : '';
            $active_transaksi = ($current_page == 'transaksi.php') ? 'active' : '';
            $active_tunggakan = ($current_page == 'detail_tunggakan.php') ? 'active' : '';
            $active_laporan = ($current_page == 'laporan_aktif.php') ? 'active' : '';
            $active_gallery_upload = ($current_page == 'gallery_upload.php') ? 'active' : '';
            ?>
            <a href="index.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_dashboard; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="data_siswa.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_siswa; ?>"><i class="fas fa-user-graduate"></i> Kelola Data Siswa</a>
            <a href="status_pembayaran.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_status; ?>"><i class="fas fa-clipboard-check"></i> History Pembayaran</a>
            <a href="detail_tunggakan.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_tunggakan; ?>"><i class="fas fa-exclamation-circle"></i> Detail Tunggakan</a>
            <a href="data_biaya.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_biaya; ?>"><i class="fas fa-tags"></i> Kelola Data Biaya</a>
            <a href="gallery_upload.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_gallery_upload; ?>"><i class="fas fa-images"></i> Upload Galeri</a>
            <a href="transaksi.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_transaksi; ?>"><i class="fas fa-receipt"></i> Input Transaksi Pembayaran</a>
        </div>
    </div>

    <div id="content">
        <div class="container-fluid">
            <h2 class="mt-4">Dashboard Administrator</h2>
            <p class="lead">Ringkasan transaksi dan data master Sistem Pembayaran SPP.</p>

            <hr>

            <div class="row mt-3">

                <div class="col-12 col-sm-6 col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body p-3">
                            <i class="fas fa-users" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1">Total Siswa</h6>
                            <h2 class="card-text mb-1"><?php echo $total_siswa; ?></h2>
                            <a href="data_siswa.php" class="text-white small">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body p-3">
                            <i class="fas fa-hand-holding-usd" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1" style="font-size: 0.85rem;">Penerimaan <?php echo $judul_semester; ?></h6>
                            <h4 class="card-text mb-1" style="font-size: 1.3rem;"><?php echo $penerimaan_format; ?></h4>
                            <a href="status_pembayaran.php" class="text-white small">Lihat History &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body p-3">
                            <i class="fas fa-clock" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1">Belum Bayar <?php echo $bulan_ini_nama; ?></h6>
                            <h2 class="card-text mb-1"><?php echo $total_belum_bayar; ?></h2>
                            <a href="detail_tunggakan.php" class="text-white small">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3 mb-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body p-3">
                            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1">Tunggakan Akumulatif</h6>
                            <h2 class="card-text mb-1"><?php echo $total_tunggakan; ?></h2>
                            <small class="text-white-50" style="font-size: 0.75rem;">Siswa 2+ bulan</small>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <div class="card text-white bg-info">
                        <div class="card-body p-3">
                            <i class="fas fa-calendar-day" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1">Pembayaran Hari Ini</h6>
                            <h4 class="card-text mb-1" style="font-size: 1.3rem;"><?php echo $hari_ini_format; ?></h4>
                            <a href="status_pembayaran.php" class="text-white small">Lihat History &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <div class="card text-white bg-secondary">
                        <div class="card-body p-3">
                            <i class="fas fa-check-circle" style="font-size: 2rem; opacity: 0.3; position: absolute; right: 15px; top: 15px;"></i>
                            <h6 class="card-title mb-1">Siswa Lunas Bulan Ini</h6>
                            <h2 class="card-text mb-1"><?php echo $total_lunas; ?></h2>
                            <a href="status_pembayaran.php" class="text-white small">Lihat Detail &rarr;</a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Grafik Section -->
            <div class="row mt-2">
                <div class="col-md-8 mb-3">
                    <div class="card">
                        <div class="card-header bg-primary text-white py-2">
                            <i class="fas fa-chart-bar"></i> Penerimaan Pembayaran (6 Bulan Terakhir)
                        </div>
                        <div class="card-body p-2">
                            <canvas id="chartPenerimaan" height="50"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-header bg-success text-white py-2">
                            <i class="fas fa-chart-pie"></i> Status Pembayaran Bulan Ini
                        </div>
                        <div class="card-body p-2">
                            <canvas id="chartStatus" height="50"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-responsive.js"></script>
    
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Chart 1: Bar Chart - Penerimaan Per Bulan
        const ctxBar = document.getElementById('chartPenerimaan').getContext('2d');
        const chartPenerimaan = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($data_grafik_bulan); ?>,
                datasets: [{
                    label: 'Penerimaan (Rp)',
                    data: <?php echo json_encode($data_grafik_jumlah); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Chart 2: Pie Chart - Status Pembayaran
        const ctxPie = document.getElementById('chartStatus').getContext('2d');
        
        // Parse data dari PHP
        const totalSiswa = <?php echo str_replace(',', '', $total_siswa); ?>;
        const totalLunas = <?php echo str_replace(',', '', $total_lunas); ?>;
        const totalBelumBayar = <?php echo str_replace(',', '', $total_belum_bayar); ?>;
        
        const chartStatus = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['Lunas', 'Belum Bayar'],
                datasets: [{
                    data: [totalLunas, totalBelumBayar],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 206, 86, 0.8)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' siswa (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>