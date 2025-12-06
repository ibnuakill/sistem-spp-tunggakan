<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');


if (isset($_POST['simpan'])) {
    // 1. Ambil data dari form dengan sanitasi dasar
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $id_kelas = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
    $tahun_ajaran = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);

    // 2. Query untuk INSERT data ke tabel_siswa
    $query_insert = "INSERT INTO tabel_siswa (nis, nama_siswa, id_kelas, tahun_ajaran) 
                     VALUES ('$nis', '$nama_siswa', '$id_kelas', '$tahun_ajaran')";

    // 3. Jalankan Query
    if (mysqli_query($koneksi, $query_insert)) {
        // Berhasil disimpan
        echo "<script>alert('Data siswa berhasil disimpan!'); window.location='data_siswa.php';</script>";
    } else {
        // Gagal disimpan (misal: NIS duplikat)
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// Query untuk mengambil semua data kelas
$query_kelas = "SELECT * FROM tabel_kelas ORDER BY nama_kelas ASC";
$result_kelas = mysqli_query($koneksi, $query_kelas);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa - Sistem Pembayaran SPP</title>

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
                        <i class="fas fa-user-plus text-primary"></i> Tambah Data Siswa Baru
                    </h2>
                    <p class="lead text-muted">Isi form di bawah ini untuk menambahkan data siswa baru ke sistem.</p>
                </div>
                <a href="data_siswa.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <hr>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-edit"></i> Form Tambah Siswa
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="" method="post" id="formTambahSiswa">
                                <div class="mb-3">
                                    <label for="nis" class="form-label">
                                        <i class="fas fa-id-card text-primary"></i> NIS (Nomor Induk Siswa) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="nis"
                                        name="nis"
                                        required
                                        maxlength="15"
                                        placeholder="Masukkan NIS siswa">
                                    <small class="form-text text-muted">Maksimal 15 karakter</small>
                                </div>

                                <div class="mb-3">
                                    <label for="nama_siswa" class="form-label">
                                        <i class="fas fa-user text-primary"></i> Nama Siswa <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="nama_siswa"
                                        name="nama_siswa"
                                        required
                                        placeholder="Masukkan nama lengkap siswa">
                                </div>

                                <div class="mb-3">
                                    <label for="id_kelas" class="form-label">
                                        <i class="fas fa-chalkboard text-primary"></i> Kelas <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="id_kelas" name="id_kelas" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php
                                        // Reset pointer result untuk looping ulang
                                        mysqli_data_seek($result_kelas, 0);
                                        // Looping untuk menampilkan data kelas sebagai pilihan dropdown
                                        while ($data_kelas = mysqli_fetch_assoc($result_kelas)) {
                                            // Value yang disimpan adalah id_kelas, yang merupakan Foreign Key
                                            echo "<option value='{$data_kelas['id_kelas']}'>{$data_kelas['nama_kelas']}</option>";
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
                                        required
                                        maxlength="10"
                                        placeholder="Contoh: 2024/2025">
                                    <small class="form-text text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                    <a href="data_siswa.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                    <button type="submit" name="simpan" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Data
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
        document.getElementById('formTambahSiswa').addEventListener('submit', function(e) {
            const nis = document.getElementById('nis').value.trim();
            const namaSiswa = document.getElementById('nama_siswa').value.trim();
            const kelas = document.getElementById('id_kelas').value;
            const tahunAjaran = document.getElementById('tahun_ajaran').value.trim();

            if (!nis || !namaSiswa || !kelas || !tahunAjaran) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return false;
            }
        });
    </script>
</body>

</html>