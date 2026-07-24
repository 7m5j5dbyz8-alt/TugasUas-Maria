<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];

    // Jika admin mengunggah gambar baru
    if ($nama_file != "") {
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
        
        $query = "UPDATE kegiatan SET judul='$judul', kategori='$kategori', tanggal='$tanggal', 
                  lokasi='$lokasi', deskripsi='$deskripsi', gambar='$nama_gambar_baru' WHERE id='$id'";
    } else {
        // Jika tidak upload gambar baru, pakai gambar lama
        $query = "UPDATE kegiatan SET judul='$judul', kategori='$kategori', tanggal='$tanggal', 
                  lokasi='$lokasi', deskripsi='$deskripsi' WHERE id='$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        header("Location: admin.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 650px;">
    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Edit Kegiatan</h4>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Judul Kegiatan</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <?php 
                    $opts = ['Seminar', 'Workshop', 'Lomba', 'Pelatihan'];
                    foreach($opts as $opt) {
                        $sel = ($row['kategori'] == $opt) ? 'selected' : '';
                        echo "<option value='$opt' $sel>$opt</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal" value="<?= $row['tanggal']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi/Ruangan</label>
                <input type="text" name="lokasi" value="<?= htmlspecialchars($row['lokasi']); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ganti Gambar (Kosongkan jika tidak ingin diubah)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <div class="mt-2">
                    <small class="text-muted">Gambar saat ini:</small><br>
                    <img src="uploads/<?= $row['gambar']; ?>" height="80" class="rounded border mt-1">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="admin.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
</body>
</html>