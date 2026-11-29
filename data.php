<?php
require 'koneksi.php';

$cari   = $_GET['cari'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM laporan WHERE 1=1";

if (!empty($cari)) {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $sql .= " AND (nama_fasilitas LIKE '%$cari_aman%' OR lokasi LIKE '%$cari_aman%' OR id_laporan LIKE '%$cari_aman%')";
}

if (!empty($status)) {
    $status_aman = mysqli_real_escape_string($koneksi, $status);
    $sql .= " AND status = '$status_aman'";
}

$sql .= " ORDER BY id_laporan DESC";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - LaporKampus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">
            <h2>LaporKampus</h2>
        </div>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="form.php">Buat Laporan</a></li>
            <li><a href="data.php">Data Laporan</a></li>

            <li class="dropdown">
                <details>
                    <summary>Kategori</summary>
                    <ul class="dropdown-content">
                        <li><a href="kategori.php?kategori=elektronik">Elektronik</a></li>
                        <li><a href="kategori.php?kategori=perabot">Perabot</a></li>
                        <li><a href="kategori.php?kategori=kelistrikan">Kelistrikan</a></li>
                        <li><a href="kategori.php?kategori=bangunan">Bangunan</a></li>
                        <li><a href="kategori.php?kategori=sanitasi">Sanitasi</a></li>
                        <li><a href="kategori.php?kategori=komputer-jaringan">Komputer dan Jaringan</a></li>
                    </ul>
                </details>
            </li>
        </ul>
    </div>

    <!-- KONTEN RIWAYAT LAPORAN -->
    <div class="riwayat-container">
        <div class="riwayat-header">
            <h1>Riwayat Laporan</h1>
            <p>Lihat dan pantau riwayat laporan kerusakan fasilitas di lingkungan kampus.</p>
        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form method="GET" action="data.php" class="filter-container">
            <div class="pencarian">
                <input type="text" name="cari" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari berdasarkan fasilitas, lokasi, atau nomor laporan...">
                <button type="submit">Cari</button>
            </div>

            <div class="filter-status">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?= $status === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="Diproses" <?= $status === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="Selesai" <?= $status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Ditolak" <?= $status === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
        </form>

        <!-- TABEL RIWAYAT LAPORAN -->
        <div class="tabel-container">
            <div class="tabel-header">
                <h3>Daftar Riwayat Laporan</h3>
            </div>

            <table class="tabel-riwayat">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Laporan</th>
                        <th>Fasilitas & Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) : ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong>#LAP-<?= str_pad($row['id_laporan'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($row['nama_fasilitas']) ?><br>
                                    <small style="color:#777;"><?= htmlspecialchars($row['kategori']) ?> (<?= htmlspecialchars($row['urgensi']) ?>)</small>
                                </td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td>
                                    <?php if (!empty($row['foto'])) : ?>
                                        <a href="uploads/<?= htmlspecialchars($row['foto']) ?>" target="_blank" style="color:#550000; font-weight:bold;">Lihat Foto</a>
                                    <?php else : ?>
                                        <span style="color:#999;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="data-kosong">
                                <div class="kosong-icon">&#128196;</div>
                                <p>Belum ada laporan</p>
                                <span>Data laporan akan ditampilkan di sini.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>&copy; 2026 LaporKampus. Sistem Pelaporan Kerusakan Fasilitas Kampus.</p>
    </div>

</body>
</html>
