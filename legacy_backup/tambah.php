<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

if (isset($_POST['submit'])) {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    // Menerima file gambar
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];

    if ($nama_file != "") {
        // Buat nama gambar unik agar tidak bentrok
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
    } else {
        $nama_gambar_baru = 'default.jpg';
    }

    $query = "INSERT INTO kegiatan (judul, kategori, tanggal, lokasi, deskripsi, gambar) 
              VALUES ('$judul', '$kategori', '$tanggal', '$lokasi', '$deskripsi', '$nama_gambar_baru')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 650px;">
    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Tambah Kegiatan Baru</h4>
        <!-- Tambahkan enctype="multipart/form-data" wajib untuk upload file -->
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Judul Kegiatan</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Seminar">Seminar</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Lomba">Lomba</option>
                    <option value="Pelatihan">Pelatihan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi/Ruangan</label>
                <input type="text" name="lokasi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Banner Kegiatan</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            <a href="admin.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
</body>
</html>