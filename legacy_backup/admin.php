<?php
session_start();
include 'config.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];

    if ($nama_file != "") {
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
    } else {
        $nama_gambar_baru = 'default.jpg';
    }

    $query_insert = "INSERT INTO kegiatan (judul, kategori, tanggal, lokasi, deskripsi, gambar) VALUES ('$judul', '$kategori', '$tanggal', '$lokasi', '$deskripsi', '$nama_gambar_baru')";
    if (mysqli_query($koneksi, $query_insert)) {
        header("Location: admin.php");
        exit;
    }
}

if (isset($_POST['update'])) {
    $id        = mysqli_real_escape_string($koneksi, $_POST['id']);
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori  = $_POST['kategori'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar_edit']['name'];
    $tmp_name  = $_FILES['gambar_edit']['tmp_name'];
    $gambar_sql = '';

    if ($nama_file != "") {
        $nama_gambar_baru = time() . '_' . $nama_file;
        move_uploaded_file($tmp_name, 'uploads/' . $nama_gambar_baru);
        $gambar_sql = ", gambar = '$nama_gambar_baru'";
    }

    $query_update = "UPDATE kegiatan SET judul = '$judul', kategori = '$kategori', tanggal = '$tanggal', lokasi = '$lokasi', deskripsi = '$deskripsi' $gambar_sql WHERE id = '$id'";
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: admin.php");
        exit;
    }
}

$kegiatan = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY id DESC");
$kegiatan_error = '';
if (!$kegiatan) {
    $kegiatan_error = mysqli_error($koneksi);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0f4c81;
            --brand-dark: #0a355e;
            --surface: #ffffff;
            --surface-2: #f7f9fc;
            --text-primary: #10263c;
            --text-muted: #64748b;
            --border: #dfe7f0;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(180deg, #f7f9fc 0%, #eef4f8 100%);
            color: var(--text-primary);
            font-family: "Inter", "Segoe UI", sans-serif;
        }
        .navbar-admin {
            background: transparent;
            padding: 1rem 0 0;
        }
        .navbar-admin .navbar-inner {
            background: rgba(255,255,255,0.96);
            border-radius: 1.3rem;
            border: 1px solid rgba(15, 76, 129, 0.12);
            box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
            padding: 1rem 1.2rem;
            backdrop-filter: blur(8px);
        }
        .navbar-brand-logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
            border-radius: 0.8rem;
            margin-right: 0.8rem;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        }
        .sidebar {
            min-height: calc(100vh - 104px);
            background: linear-gradient(180deg, #ffffff 0%, #f9fbfd 100%);
            border-radius: 1.3rem;
            padding: 1.25rem;
            box-shadow: 0 18px 46px rgba(15, 23, 42, 0.07);
            border: 1px solid var(--border);
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.2rem;
            padding: 1rem;
            background: var(--surface-2);
            border-radius: 1.1rem;
            border: 1px solid var(--border);
        }
        .sidebar-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(15, 76, 129, 0.1);
            color: var(--brand);
            font-size: 1.25rem;
        }
        .sidebar-title {
            margin-bottom: 0.25rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .sidebar-text {
            color: var(--text-muted);
            font-size: 0.94rem;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-primary);
            border-radius: 0.95rem;
            padding: 0.85rem 1rem;
            font-weight: 500;
            transition: all 0.17s ease;
            text-decoration: none;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(15, 76, 129, 0.1);
            color: var(--brand);
            text-decoration: none;
        }
        .sidebar-nav .nav-link.text-danger:hover {
            background: rgba(248, 113, 113, 0.12);
            color: #b91c1c;
        }
        .sidebar-nav .nav-link .bi {
            font-size: 1rem;
        }
        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.2rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        }
        .page-title {
            font-weight: 700;
            color: var(--brand-dark);
        }
        .table thead {
            background: linear-gradient(135deg, #0f4c81, #1d6fb8);
            color: #fff;
        }
        .table > :not(caption) > * > * {
            border-color: #e8eef5;
        }
        .badge {
            border-radius: 999px;
            padding: 0.45rem 0.7rem;
        }
        .btn-success {
            border-radius: 999px;
            padding: 0.7rem 1rem;
            font-weight: 600;
        }
        .btn-preview {
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
            font-size: 0.8rem;
        }
        .img-preview-thumb {
            width: 54px;
            height: 54px;
            object-fit: cover;
            border-radius: 0.7rem;
            border: 1px solid var(--border);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }
        .footer-dashboard {
            background: linear-gradient(135deg, #0d2032 0%, #142b42 100%);
            color: #e2e8f0;
            padding: 1.25rem 0;
            border-radius: 1rem;
        }
        .footer-dashboard small {
            color: #94a3b8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-admin">
  <div class="container-fluid navbar-inner">
    <a class="navbar-brand d-flex align-items-center" href="admin.php">
      <img src="logo_kampus.png" alt="Logo Kampus" class="navbar-brand-logo">
      <span class="d-flex flex-column">
        <span class="fw-semibold">Admin Panel</span>
        <small class="text-muted">Universitas Potensi Utama</small>
      </span>
    </a>
    <div class="d-flex align-items-center gap-2">
      <span class="text-muted small">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-12 col-md-3 col-lg-2 sidebar p-4">
            <div class="sidebar-brand">
                <div class="sidebar-avatar"><i class="bi bi-person-circle"></i></div>
                <div>
                    <p class="sidebar-title mb-1">Administrator</p>
                    <p class="sidebar-text mb-0"><?= htmlspecialchars($_SESSION['username']); ?></p>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </aside>

        <main class="col-12 col-md-9 col-lg-10 py-4">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 page-title">Kelola Kegiatan Kampus</h4>
                        <p class="text-muted mb-0">Gunakan panel ini untuk menambahkan, mengedit, atau menghapus kegiatan.</p>
                    </div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Kegiatan</button>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="panel-card p-3">
                            <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                <i class="bi bi-calendar2-week"></i>
                                <span class="small fw-semibold">Total Kegiatan</span>
                            </div>
                            <h3 class="mb-0 fw-bold">10</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel-card p-3">
                            <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                <i class="bi bi-tags"></i>
                                <span class="small fw-semibold">Kategori Aktif</span>
                            </div>
                            <h3 class="mb-0 fw-bold">5</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="panel-card p-3">
                            <div class="d-flex align-items-center gap-2 text-muted mb-2">
                                <i class="bi bi-people"></i>
                                <span class="small fw-semibold">Admin Terhubung</span>
                            </div>
                            <h3 class="mb-0 fw-bold">1</h3>
                        </div>
                    </div>
                </div>

                <div class="panel-card p-3 mb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Judul Kegiatan</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($kegiatan && mysqli_num_rows($kegiatan) > 0): ?>
                                    <?php $no = 1; while($row = mysqli_fetch_assoc($kegiatan)): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <?php $img = !empty($row['gambar']) ? 'uploads/' . htmlspecialchars($row['gambar']) : 'uploads/default.jfif'; ?>
                                            <img src="<?= $img; ?>" class="img-preview-thumb" alt="Preview Foto" onerror="this.src='uploads/default.jfif'">
                                        </td>
                                        <td><b><?= htmlspecialchars($row['judul']); ?></b></td>
                                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['kategori']); ?></span></td>
                                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                        <td><?= htmlspecialchars($row['lokasi']); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-primary btn-preview btn-sm me-1" data-bs-toggle="modal" data-bs-target="#previewModal" data-title="<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>" data-image="<?= $img; ?>">Preview</button>
                                            <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= $row['id']; ?>" data-judul="<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>" data-kategori="<?= htmlspecialchars($row['kategori'], ENT_QUOTES); ?>" data-tanggal="<?= htmlspecialchars($row['tanggal'], ENT_QUOTES); ?>" data-lokasi="<?= htmlspecialchars($row['lokasi'], ENT_QUOTES); ?>" data-deskripsi="<?= htmlspecialchars(str_replace(["\r", "\n"], [' ', ' '], $row['deskripsi']), ENT_QUOTES); ?>">Edit</button>
                                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <?php if (!empty($kegiatan_error)): ?>
                                                Gagal memuat data kegiatan: <strong><?= htmlspecialchars($kegiatan_error); ?></strong>
                                            <?php else: ?>
                                                Belum ada data kegiatan. Silakan tambahkan kegiatan pertama Anda.
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Tambah Kegiatan -->
                <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="tambahModalLabel">Tambah Kegiatan Baru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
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
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tanggal Pelaksanaan</label>
                                            <input type="date" name="tanggal" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Lokasi/Ruangan</label>
                                            <input type="text" name="lokasi" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gambar Banner Kegiatan</label>
                                        <input type="file" name="gambar" id="gambar-add" class="form-control" accept="image/*">
                                        <img id="preview-image" class="img-fluid rounded mt-3 d-none" style="max-height: 220px;" alt="Preview Gambar">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="submit" class="btn btn-primary btn-sm">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


