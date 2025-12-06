<?php
include('../includes/koneksi.php');
include('../includes/proteksi.php');

// Ambil parameter filter dari URL
$tanggal_dari = isset($_GET['dari']) ? $_GET['dari'] : '';
$tanggal_sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : 'pembayaran'; // pembayaran atau tunggakan

// Set header untuk download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_' . $type . '_' . date('Y-m-d_His') . '.csv');

// Buat output stream
$output = fopen('php://output', 'w');

// Tambahkan BOM untuk Excel agar bisa baca UTF-8 dengan benar
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

if ($type == 'pembayaran') {
    // ===== EXPORT HISTORY PEMBAYARAN =====
    
    // Header CSV
    fputcsv($output, ['No', 'Tanggal Bayar', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Biaya', 'Bulan/Tahun', 'Jumlah Bayar', 'Admin', 'Status Valid']);
    
    // Build query dengan filter
    $where_clauses = ["1=1"];
    
    if (!empty($tanggal_dari) && !empty($tanggal_sampai)) {
        $where_clauses[] = "DATE(p.tanggal_bayar) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
    }
    
    $where_sql = implode(" AND ", $where_clauses);
    
    // Query data pembayaran
    $query = "SELECT 
                p.tanggal_bayar,
                s.nis,
                s.nama_siswa,
                k.nama_kelas,
                b.nama_biaya,
                p.bulan_bayar,
                p.tahun_bayar,
                p.jumlah_bayar,
                a.nama_lengkap as nama_admin,
                p.status_valid
              FROM tabel_pembayaran p
              JOIN tabel_siswa s ON p.nis = s.nis
              JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
              JOIN tabel_jenis_biaya b ON p.id_biaya = b.id_biaya
              LEFT JOIN tabel_admin a ON p.id_admin = a.id_admin
              WHERE $where_sql
              ORDER BY p.tanggal_bayar DESC";
    
    $result = mysqli_query($koneksi, $query);
    
    $no = 1;
    while ($data = mysqli_fetch_assoc($result)) {
        $tanggal_bayar = date('d/m/Y H:i', strtotime($data['tanggal_bayar']));
        $bulan_tahun = $data['bulan_bayar'] . ' ' . $data['tahun_bayar'];
        $jumlah = 'Rp ' . number_format($data['jumlah_bayar'], 0, ',', '.');
        $status_valid = ($data['status_valid'] == 1) ? 'Valid' : 'Belum Valid';
        
        fputcsv($output, [
            $no++,
            $tanggal_bayar,
            $data['nis'],
            $data['nama_siswa'],
            $data['nama_kelas'],
            $data['nama_biaya'],
            $bulan_tahun,
            $jumlah,
            $data['nama_admin'] ?? 'System',
            $status_valid
        ]);
    }
    
} else if ($type == 'tunggakan') {
    // ===== EXPORT DETAIL TUNGGAKAN =====
    
    // Ambil filter
    $kelas_filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';
    $tahun_ajaran_filter = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';
    
    // Header CSV dengan bulan-bulan
    $header = ['No', 'NIS', 'Nama Siswa', 'Kelas', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Total Tunggakan'];
    fputcsv($output, $header);
    
    // Tentukan tahun ajaran
    $bulan_saat_ini = date('n');
    $tahun_saat_ini = date('Y');
    
    if ($bulan_saat_ini >= 7) {
        $tahun_ajaran_mulai = $tahun_saat_ini;
        $tahun_ajaran_akhir = $tahun_saat_ini + 1;
    } else {
        $tahun_ajaran_mulai = $tahun_saat_ini - 1;
        $tahun_ajaran_akhir = $tahun_saat_ini;
    }
    
    if (!empty($tahun_ajaran_filter)) {
        list($tahun_ajaran_mulai, $tahun_ajaran_akhir) = explode('/', $tahun_ajaran_filter);
    }
    
    // Daftar bulan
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
    
    // Build WHERE clause
    $where_clauses = ["1=1"];
    if (!empty($kelas_filter)) {
        $where_clauses[] = "s.id_kelas = '$kelas_filter'";
    }
    if (!empty($tahun_ajaran_filter)) {
        $where_clauses[] = "s.tahun_ajaran = '$tahun_ajaran_filter'";
    }
    $where_sql = implode(" AND ", $where_clauses);
    
    // Query siswa
    $query_siswa = "SELECT s.nis, s.nama_siswa, k.nama_kelas
                    FROM tabel_siswa s
                    JOIN tabel_kelas k ON s.id_kelas = k.id_kelas
                    WHERE $where_sql
                    ORDER BY k.nama_kelas, s.nama_siswa";
    
    $result_siswa = mysqli_query($koneksi, $query_siswa);
    
    // Query pembayaran
    $query_pembayaran = "SELECT nis, bulan_bayar, tahun_bayar 
                         FROM tabel_pembayaran 
                         WHERE id_biaya = 1";
    $result_pembayaran = mysqli_query($koneksi, $query_pembayaran);
    
    $pembayaran_data = [];
    while ($p = mysqli_fetch_assoc($result_pembayaran)) {
        $key = $p['nis'] . '_' . $p['bulan_bayar'] . '_' . $p['tahun_bayar'];
        $pembayaran_data[$key] = true;
    }
    
    // Output data siswa
    $no = 1;
    while ($siswa = mysqli_fetch_assoc($result_siswa)) {
        $row = [
            $no++,
            $siswa['nis'],
            $siswa['nama_siswa'],
            $siswa['nama_kelas']
        ];
        
        $total_tunggakan = 0;
        
        // Cek setiap bulan
        foreach ($daftar_bulan as $bulan) {
            $key = $siswa['nis'] . '_' . $bulan['nama'] . '_' . $bulan['tahun'];
            $sudah_bayar = isset($pembayaran_data[$key]);
            
            $row[] = $sudah_bayar ? 'LUNAS' : 'BELUM';
            
            if (!$sudah_bayar) {
                $total_tunggakan++;
            }
        }
        
        $row[] = $total_tunggakan . ' bulan';
        
        fputcsv($output, $row);
    }
}

fclose($output);
exit;
?>
