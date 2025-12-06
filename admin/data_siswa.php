<?php
// A. Panggil file koneksi dan proteksi
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// Query untuk mengambil data siswa dan menghubungkannya dengan data kelas
$query_siswa = "SELECT s.*, k.nama_kelas 
                FROM tabel_siswa s 
                JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
                ORDER BY s.nis ASC";

$result_siswa = mysqli_query($koneksi, $query_siswa);

// Tentukan bulan dan tahun saat ini
// Konversi bulan dari format numerik ke bahasa Indonesia
$bulan_numerik = date('n'); // 1-12
$bulan_indonesia = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
$bulan_sekarang = $bulan_indonesia[$bulan_numerik]; // Contoh: November
$tahun_sekarang = date('Y'); // Contoh: 2025

$query_siswa = "SELECT s.*, k.nama_kelas, p.id_pembayaran
                FROM tabel_siswa s 
                JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
                -- PENTING: Gunakan LEFT JOIN untuk melihat apakah ada pembayaran bulan ini
                LEFT JOIN tabel_pembayaran p ON 
                    s.nis = p.nis AND 
                    p.bulan_bayar = '$bulan_sekarang' AND 
                    p.tahun_bayar = '$tahun_sekarang'
                ORDER BY s.nis ASC";

$result_siswa = mysqli_query($koneksi, $query_siswa);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Siswa</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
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
            <h2 class="mt-4">Kelola Data Master Siswa</h2>
            <p class="lead">Tambah, ubah, dan hapus data siswa di sini.</p>

            <a href="tambah_siswa.php" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Tambah Data Siswa Baru
            </a>

            <div class="table-responsive">
                <table class="table table-striped table-hover border">
                    <thead class="table-dark **text-white**">
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Status SPP (<?php echo $bulan_sekarang; ?>)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($result_siswa)) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['nis']; ?></td>
                                <td><?php echo $data['nama_siswa']; ?></td>
                                <td><?php echo $data['nama_kelas']; ?></td>
                                <td><?php echo $data['tahun_ajaran']; ?></td>

                                <td>
                                    <?php if ($data['id_pembayaran'] != null) { ?>
                                        <span class="badge bg-success">LUNAS</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">BELUM BAYAR</span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <a href="edit_siswa.php?nis=<?php echo $data['nis']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="hapus_siswa.php?nis=<?php echo $data['nis']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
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

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-responsive.js"></script>
</body>

</html>