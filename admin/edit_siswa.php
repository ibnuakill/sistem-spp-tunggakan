<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');

$nis_edit = mysqli_real_escape_string($koneksi, $_GET['nis']);

// 1. Query untuk mengambil data siswa lama yang akan di-edit
$query_lama = "SELECT * FROM tabel_siswa WHERE nis = '$nis_edit'";
$result_lama = mysqli_query($koneksi, $query_lama);
$data_lama = mysqli_fetch_assoc($result_lama);

// Jika data tidak ditemukan, redirect
if (!$data_lama) {
    echo "<script>alert('Data siswa tidak ditemukan!'); window.location='data_siswa.php';</script>";
    exit();
}

// Query untuk data dropdown kelas (Sama seperti Tambah Siswa)
$query_kelas = "SELECT * FROM tabel_kelas ORDER BY nama_kelas ASC";
$result_kelas = mysqli_query($koneksi, $query_kelas);

if (isset($_POST['update'])) {
    // 2. Ambil data baru dan data NIS lama (dari input hidden)
    $nis_lama = mysqli_real_escape_string($koneksi, $_POST['nis_lama']);
    $nama_siswa_baru = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $id_kelas_baru = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
    $tahun_ajaran_baru = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);

    // 3. Query SQL: Perintah UPDATE
    $query_update = "UPDATE tabel_siswa SET 
                     nama_siswa = '$nama_siswa_baru', 
                     id_kelas = '$id_kelas_baru',
                     tahun_ajaran = '$tahun_ajaran_baru'
                     WHERE nis = '$nis_lama'"; // Kunci di sini

    // 4. Jalankan Query
    if (mysqli_query($koneksi, $query_update)) {
        // Berhasil di-update
        echo "<script>alert('Data siswa berhasil diubah!'); window.location='data_siswa.php';</script>";
    } else {
        // Gagal di-update
        echo "<script>alert('Gagal mengubah data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - Sistem Pembayaran SPP</title>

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
            $active_laporan = ($current_page == 'laporan_aktif.php') ? 'active' : '';
            $active_gallery_upload = ($current_page == 'gallery_upload.php') ? 'active' : '';
            ?>
            <a href="index.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_dashboard; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="data_siswa.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_siswa; ?>"><i class="fas fa-user-graduate"></i> Kelola Data Siswa</a>
            <a href="status_pembayaran.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_status; ?>"><i class="fas fa-clipboard-check"></i> History Pembayaran</a>
            <a href="data_biaya.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_biaya; ?>"><i class="fas fa-tags"></i> Kelola Data Biaya</a>
            <a href="gallery_upload.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_gallery_upload; ?>"><i class="fas fa-images"></i> Upload Galeri</a>
            <a href="transaksi.php" class="list-group-item list-group-item-action bg-dark text-white <?php echo $active_transaksi; ?>"><i class="fas fa-receipt"></i> Input Transaksi Pembayaran</a>
        </div>
    </div>

    <div id="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mt-4 mb-2">
                        <i class="fas fa-user-edit text-primary"></i> Edit Data Siswa
                    </h2>
                    <p class="lead text-muted">Ubah data siswa: <strong><?php echo htmlspecialchars($data_lama['nama_siswa']); ?></strong></p>
                </div>
                <a href="data_siswa.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <hr>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-edit"></i> Form Edit Siswa
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="" method="post" id="formEditSiswa">
                                <div class="mb-3">
                                    <label for="nis" class="form-label">
                                        <i class="fas fa-id-card text-primary"></i> NIS (Nomor Induk Siswa)
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="nis"
                                        name="nis"
                                        value="<?php echo htmlspecialchars($data_lama['nis']); ?>"
                                        disabled
                                        style="background-color: #e9ecef;">
                                    <input type="hidden" name="nis_lama" value="<?php echo htmlspecialchars($data_lama['nis']); ?>">
                                    <small class="form-text text-muted">NIS tidak dapat diubah</small>
                                </div>

                                <div class="mb-3">
                                    <label for="nama_siswa" class="form-label">
                                        <i class="fas fa-user text-primary"></i> Nama Siswa <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="nama_siswa"
                                        name="nama_siswa"
                                        value="<?php echo htmlspecialchars($data_lama['nama_siswa']); ?>"
                                        required
                                        placeholder="Masukkan nama lengkap siswa">
                                </div>

                                <div class="mb-3">
                                    <label for="id_kelas" class="form-label">
                                        <i class="fas fa-chalkboard text-primary"></i> Kelas <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="id_kelas" name="id_kelas" required>
                                        <?php
                                        // Reset pointer result untuk looping ulang
                                        mysqli_data_seek($result_kelas, 0);
                                        while ($data_kelas = mysqli_fetch_assoc($result_kelas)) {
                                            // Membuat kelas lama terpilih secara otomatis (SELECTED)
                                            $selected = ($data_kelas['id_kelas'] == $data_lama['id_kelas']) ? 'selected' : '';
                                            echo "<option value='{$data_kelas['id_kelas']}' {$selected}>{$data_kelas['nama_kelas']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="tahun_ajaran" class="form-label">
                                        <i class="fas fa-calendar-alt text-primary"></i> Tahun Ajaran <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="tahun_ajaran"
                                        name="tahun_ajaran"
                                        value="<?php echo htmlspecialchars($data_lama['tahun_ajaran']); ?>"
                                        required
                                        maxlength="10"
                                        placeholder="Contoh: 2024/2025">
                                    <small class="form-text text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                    <a href="data_siswa.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-responsive.js"></script>
    <script>
        // Form validation
        document.getElementById('formEditSiswa').addEventListener('submit', function(e) {
            const namaSiswa = document.getElementById('nama_siswa').value.trim();
            const kelas = document.getElementById('id_kelas').value;
            const tahunAjaran = document.getElementById('tahun_ajaran').value.trim();

            if (!namaSiswa || !kelas || !tahunAjaran) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return false;
            }
        });
    </script>
</body>

</html>