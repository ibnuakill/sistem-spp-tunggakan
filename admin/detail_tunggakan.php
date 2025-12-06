<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// Tentukan tahun ajaran aktif dan periode
$bulan_saat_ini = date('n'); // 1-12
$tahun_saat_ini = date('Y');

// Tentukan tahun ajaran berdasarkan bulan saat ini
if ($bulan_saat_ini >= 7) {
    // Juli - Desember: Tahun ajaran dimulai tahun ini
    $tahun_ajaran_mulai = $tahun_saat_ini;
    $tahun_ajaran_akhir = $tahun_saat_ini + 1;
} else {
    // Januari - Juni: Tahun ajaran dimulai tahun lalu
    $tahun_ajaran_mulai = $tahun_saat_ini - 1;
    $tahun_ajaran_akhir = $tahun_saat_ini;
}
$tahun_ajaran_aktif = $tahun_ajaran_mulai . '/' . $tahun_ajaran_akhir;

// Daftar bulan dalam tahun ajaran (Juli - Juni)
$daftar_bulan = [
    ['nama' => 'Juli', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'Agustus', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'September', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'Oktober', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'November', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'Desember', 'tahun' => $tahun_ajaran_mulai],
    ['nama' => 'Januari', 'tahun' => $tahun_ajaran_akhir],
    ['nama' => 'Februari', 'tahun' => $tahun_ajaran_akhir],
    ['nama' => 'Maret', 'tahun' => $tahun_ajaran_akhir],
    ['nama' => 'April', 'tahun' => $tahun_ajaran_akhir],
    ['nama' => 'Mei', 'tahun' => $tahun_ajaran_akhir],
    ['nama' => 'Juni', 'tahun' => $tahun_ajaran_akhir]
];

// Filter berdasarkan input user
$filter_kelas = isset($_GET['kelas']) ? mysqli_real_escape_string($koneksi, $_GET['kelas']) : '';
$filter_tahun_ajaran = isset($_GET['tahun_ajaran']) ? mysqli_real_escape_string($koneksi, $_GET['tahun_ajaran']) : $tahun_ajaran_aktif;

// Query untuk mengambil daftar kelas
$query_kelas = "SELECT * FROM tabel_kelas ORDER BY nama_kelas ASC";
$result_kelas = mysqli_query($koneksi, $query_kelas);

// Query untuk mengambil daftar tahun ajaran yang ada
$query_tahun_ajaran = "SELECT DISTINCT tahun_ajaran FROM tabel_siswa WHERE tahun_ajaran IS NOT NULL AND tahun_ajaran != '' ORDER BY tahun_ajaran DESC";
$result_tahun_ajaran = mysqli_query($koneksi, $query_tahun_ajaran);

// Query untuk mengambil data siswa dengan pembayaran
$query_siswa = "SELECT s.nis, s.nama_siswa, k.nama_kelas, s.tahun_ajaran, s.id_kelas
                FROM tabel_siswa s
                JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
                WHERE 1=1";

if (!empty($filter_kelas)) {
    $query_siswa .= " AND s.id_kelas = '$filter_kelas'";
}

if (!empty($filter_tahun_ajaran)) {
    $query_siswa .= " AND s.tahun_ajaran = '$filter_tahun_ajaran'";
}

$query_siswa .= " ORDER BY k.nama_kelas ASC, s.nama_siswa ASC";
$result_siswa = mysqli_query($koneksi, $query_siswa);

// Ambil semua data pembayaran untuk tahun ajaran yang dipilih
$tahun_parts = explode('/', $filter_tahun_ajaran);
$tahun_mulai = isset($tahun_parts[0]) ? $tahun_parts[0] : $tahun_ajaran_mulai;
$tahun_akhir = isset($tahun_parts[1]) ? $tahun_parts[1] : $tahun_ajaran_akhir;

$query_pembayaran = "SELECT nis, bulan_bayar, tahun_bayar, SUM(jumlah_bayar) as total_bayar
                     FROM tabel_pembayaran
                     WHERE (tahun_bayar = '$tahun_mulai' OR tahun_bayar = '$tahun_akhir')
                     GROUP BY nis, bulan_bayar, tahun_bayar";
$result_pembayaran = mysqli_query($koneksi, $query_pembayaran);

// Buat array untuk menyimpan status pembayaran per siswa
$pembayaran_data = [];
while ($row = mysqli_fetch_assoc($result_pembayaran)) {
    $key = $row['nis'] . '_' . $row['bulan_bayar'] . '_' . $row['tahun_bayar'];
    $pembayaran_data[$key] = $row['total_bayar'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tunggakan Per Siswa</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* Styling untuk tabel tunggakan */
        .table-tunggakan {
            font-size: 0.85rem;
        }

        .table-tunggakan th {
            background-color: #343a40;
            color: white;
            text-align: center;
            vertical-align: middle;
            padding: 8px 4px;
            font-size: 0.75rem;
        }

        .table-tunggakan td {
            text-align: center;
            vertical-align: middle;
            padding: 6px 4px;
        }

        .badge-bulan {
            font-size: 0.7rem;
            padding: 4px 6px;
            min-width: 50px;
            display: inline-block;
        }

        .sticky-col {
            position: sticky;
            left: 0;
            background-color: white;
            z-index: 10;
        }

        .sticky-col-2 {
            position: sticky;
            left: 50px;
            background-color: white;
            z-index: 10;
        }

        .sticky-col-3 {
            position: sticky;
            left: 200px;
            background-color: white;
            z-index: 10;
        }

        .table-responsive {
            overflow-x: auto;
        }

        /* Print styles */
        @media print {
            .no-print {
                display: none !important;
            }

            #sidebar,
            .navbar {
                display: none !important;
            }

            #content {
                margin-left: 0 !important;
                padding: 15px !important;
            }

            .table-tunggakan {
                font-size: 8pt;
            }

            .badge-bulan {
                font-size: 7pt;
                padding: 2px 4px;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>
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
                    <span class="me-3 d-none d-md-inline">Selamat Datang, <strong><?php echo $_SESSION['nama_admin']; ?></strong>!</span>
                    <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div id="sidebar" class="bg-dark text-white p-3">
        <h5 class="text-white mt-3 mb-4">Menu Utama</h5>
        <div class="list-group list-group-flush">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            $active_dashboard = ($current_page == 'index.php') ? 'active' : '';
            $active_siswa = (in_array($current_page, ['data_siswa.php', 'tambah_siswa.php', 'edit_siswa.php'])) ? 'active' : '';
            $active_status = ($current_page == 'status_pembayaran.php') ? 'active' : '';
            $active_biaya = ($current_page == 'data_biaya.php') ? 'active' : '';
            $active_transaksi = ($current_page == 'transaksi.php') ? 'active' : '';
            $active_tunggakan = ($current_page == 'detail_tunggakan.php') ? 'active' : '';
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
            <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap">
                <div>
                    <h2 class="mt-4 mb-2">
                        <i class="fas fa-exclamation-circle text-warning"></i> Detail Tunggakan Per Siswa
                    </h2>
                    <p class="lead">Daftar lengkap status pembayaran SPP setiap siswa per bulan</p>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-primary me-2">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                    <a href="export_csv.php?type=tunggakan&kelas=<?php echo $filter_kelas; ?>&tahun_ajaran=<?php echo $filter_tahun_ajaran; ?>" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export to Excel
                    </a>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card mb-4 no-print">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-filter"></i> Filter Data
                </div>
                <div class="card-body">
                    <form action="detail_tunggakan.php" method="get" class="row g-3">
                        <div class="col-md-4">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran:</label>
                            <select id="tahun_ajaran" name="tahun_ajaran" class="form-select">
                                <?php
                                mysqli_data_seek($result_tahun_ajaran, 0);
                                while ($ta = mysqli_fetch_assoc($result_tahun_ajaran)) {
                                    $selected = ($ta['tahun_ajaran'] == $filter_tahun_ajaran) ? 'selected' : '';
                                    echo "<option value='{$ta['tahun_ajaran']}' $selected>{$ta['tahun_ajaran']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="kelas" class="form-label">Kelas:</label>
                            <select id="kelas" name="kelas" class="form-select">
                                <option value="">-- Semua Kelas --</option>
                                <?php
                                while ($kelas = mysqli_fetch_assoc($result_kelas)) {
                                    $selected = ($kelas['id_kelas'] == $filter_kelas) ? 'selected' : '';
                                    echo "<option value='{$kelas['id_kelas']}' $selected>{$kelas['nama_kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Tunggakan -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-table"></i> Tabel Detail Tunggakan - Tahun Ajaran <?php echo htmlspecialchars($filter_tahun_ajaran); ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-tunggakan mb-0">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 50px;">No</th>
                                    <th rowspan="2" style="width: 150px;">NIS</th>
                                    <th rowspan="2" style="width: 200px;">Nama Siswa</th>
                                    <th rowspan="2" style="width: 100px;">Kelas</th>
                                    <th colspan="12">Status Pembayaran Per Bulan</th>
                                    <th rowspan="2" style="width: 80px;">Total<br>Tunggakan</th>
                                    <th rowspan="2" class="no-print" style="width: 100px;">Aksi</th>
                                </tr>
                                <tr>
                                    <?php foreach ($daftar_bulan as $bulan) { ?>
                                        <th style="width: 70px;"><?php echo substr($bulan['nama'], 0, 3); ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result_siswa) > 0) {
                                    while ($siswa = mysqli_fetch_assoc($result_siswa)) {
                                        $total_tunggakan = 0;
                                ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($siswa['nis']); ?></td>
                                            <td style="text-align: left;"><?php echo htmlspecialchars($siswa['nama_siswa']); ?></td>
                                            <td><?php echo htmlspecialchars($siswa['nama_kelas']); ?></td>
                                            
                                            <?php foreach ($daftar_bulan as $bulan) {
                                                $key = $siswa['nis'] . '_' . $bulan['nama'] . '_' . $bulan['tahun'];
                                                $sudah_bayar = isset($pembayaran_data[$key]);
                                                
                                                if (!$sudah_bayar) {
                                                    $total_tunggakan++;
                                                }
                                            ?>
                                                <td>
                                                    <?php if ($sudah_bayar) { ?>
                                                        <span class="badge bg-success badge-bulan">LUNAS</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-danger badge-bulan">BELUM</span>
                                                    <?php } ?>
                                                </td>
                                            <?php } ?>
                                            
                                            <td>
                                                <strong class="<?php echo ($total_tunggakan > 0) ? 'text-danger' : 'text-success'; ?>">
                                                    <?php echo $total_tunggakan; ?> bulan
                                                </strong>
                                            </td>
                                            <td class="no-print">
                                                <a href="transaksi.php?nis=<?php echo $siswa['nis']; ?>" 
                                                   class="btn btn-sm btn-primary" 
                                                   title="Input Pembayaran">
                                                    <i class="fas fa-money-bill-wave"></i> Bayar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="18" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Tidak ada data siswa untuk filter yang dipilih</p>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Print Footer -->
            <div class="mt-3 text-center" style="display: none;">
                <p><small>Dicetak pada: <?php echo date('d F Y, H:i'); ?> WIB | Dicetak oleh: <?php echo htmlspecialchars($_SESSION['nama_admin']); ?></small></p>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-responsive.js"></script>
</body>

</html>
