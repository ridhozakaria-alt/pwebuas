<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelapor    = mysqli_real_escape_string($koneksi, $_POST['nama_pelapor']);
    $nim             = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $mahasiswa_aktif = isset($_POST['mahasiswa_aktif']) ? 'Ya' : 'Tidak';
    $lokasi          = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $nama_fasilitas  = mysqli_real_escape_string($koneksi, $_POST['nama_fasilitas']);
    $kategori        = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $urgensi         = mysqli_real_escape_string($koneksi, $_POST['urgensi']);
    $tanggal         = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $deskripsi       = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    // Otomatis buat folder uploads jika belum ada
    $folder_upload = __DIR__ . '/uploads/';
    if (!is_dir($folder_upload)) {
        mkdir($folder_upload, 0777, true);
    }

    $nama_foto = NULL;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ekstensi_diperbolehkan = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'heic'];
            $nama_asli = $_FILES['foto']['name'];
            $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
            $tmp_file  = $_FILES['foto']['tmp_name'];

            if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
                $nama_foto = time() . '_' . uniqid() . '.' . $ekstensi;
                if (!move_uploaded_file($tmp_file, $folder_upload . $nama_foto)) {
                    echo "<script>alert('Gagal memindahkan file ke folder uploads!'); window.history.back();</script>";
                    exit;
                }
            } else {
                echo "<script>alert('Format foto tidak didukung! Gunakan JPG, JPEG, PNG, atau WEBP.'); window.history.back();</script>";
                exit;
            }
        } else {
            echo "<script>alert('Upload foto gagal! Kode error: " . $_FILES['foto']['error'] . " (Ukuran file terlalu besar).'); window.history.back();</script>";
            exit;
        }
    }

    $nilai_foto = $nama_foto ? "'$nama_foto'" : "NULL";

    $query = "INSERT INTO laporan (nama_pelapor, nim, mahasiswa_aktif, lokasi, nama_fasilitas, kategori, urgensi, tanggal, deskripsi, foto) 
              VALUES ('$nama_pelapor', '$nim', '$mahasiswa_aktif', '$lokasi', '$nama_fasilitas', '$kategori', '$urgensi', '$tanggal', '$deskripsi', $nilai_foto)";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Laporan berhasil dikirim!'); window.location.href='data.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengirim laporan: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Laporan - LaporKampus</title>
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

    <!-- JUDUL HALAMAN -->
    <div class="judul-halaman">
        <h1>Formulir Laporan Kerusakan</h1>
        <p>Silakan isi informasi kerusakan fasilitas kampus dengan lengkap.</p>
    </div>

    <!-- FORM LAPORAN -->
    <div class="form-container">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Pelapor</label>
                <input type="text" name="nama_pelapor" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" placeholder="Masukkan NIM" required>
            </div>
            
            <div class="form-group">
                <label>Status Mahasiswa</label>
                <div class="pilihan">
                    <input type="checkbox" name="mahasiswa_aktif" value="Ya">
                    <span>Saya merupakan mahasiswa aktif</span>
                </div>
            </div>

            <div class="form-group">
                <label>Lokasi Kerusakan</label>
                <input type="text" name="lokasi" placeholder="Contoh: Gedung, lantai, atau ruang" required>
            </div>

            <div class="form-group">
                <label>Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" placeholder="Masukkan nama fasilitas" required>
            </div>

            <div class="form-group">
                <label>Kategori Fasilitas</label>
                <select name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Komputer dan Jaringan">Komputer dan Jaringan</option>
                    <option value="Perabot">Perabot</option>
                    <option value="Sanitasi">Sanitasi</option>
                    <option value="Kelistrikan">Kelistrikan</option>
                    <option value="Bangunan">Bangunan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tingkat Urgensi</label>
                <div class="pilihan">
                    <input type="radio" name="urgensi" value="Rendah" required>
                    <span>Rendah</span>

                    <input type="radio" name="urgensi" value="Sedang">
                    <span>Sedang</span>

                    <input type="radio" name="urgensi" value="Tinggi">
                    <span>Tinggi</span>
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Kejadian</label>
                <input type="date" name="tanggal" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Kerusakan</label>
                <textarea name="deskripsi" rows="5" placeholder="Jelaskan kerusakan yang ditemukan..." required></textarea>
            </div>

            <div class="form-group">
                <label>Foto Kerusakan (Opsional)</label>
                <input type="file" name="foto" accept="image/*">
            </div>

            <div class="form-button">
                <button type="submit" class="btn-submit">Kirim Laporan</button>
            </div>
        </form>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>&copy; 2026 LaporKampus - Universitas Negeri Gorontalo</p>
    </div>

</body>
</html>
