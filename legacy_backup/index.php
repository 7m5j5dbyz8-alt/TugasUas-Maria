<?php
session_start();
include 'config.php';

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'Semua';
$kategori_clean = mysqli_real_escape_string($koneksi, $kategori);

if ($kategori !== 'Semua') {
    $query = "SELECT * FROM kegiatan WHERE kategori = '$kategori_clean' ORDER BY tanggal DESC";
} else {
    $query = "SELECT * FROM kegiatan ORDER BY tanggal DESC";
}

$result = mysqli_query($koneksi, $query);
if (!$result) {
    $result = null;
    $query_error = mysqli_error($koneksi);
} else {
    $query_error = null;
}
$kategori_list = ['Semua', 'Seminar', 'Workshop', 'Lomba', 'Pelatihan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kegiatan & Agenda Kampus - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #0f4c81;
            --brand-dark: #0a355e;
            --brand-soft: #e9f2fb;
            --surface: #ffffff;
            --surface-soft: #f7f9fc;
            --text-primary: #11263c;
            --text-muted: #5f6f82;
            --border: #dfe7f0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(180deg, #f6f9fc 0%, #eef4f9 100%);
            color: var(--text-primary);
            font-family: "Inter", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background: transparent;
            padding: 1rem 0 0;
        }
        .navbar-inner {
            background-color: rgba(255, 255, 255, 0.96);
            border-radius: 1.3rem;
            border: 1px solid rgba(15, 76, 129, 0.1);
            box-shadow: 0 14px 40px rgba(15, 38, 60, 0.08);
            padding: 0.9rem 1.2rem;
            width: 100%;
            backdrop-filter: blur(10px);
        }
        .navbar-inner .navbar-brand {
            color: var(--text-primary);
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .navbar-inner .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            margin-right: 0.9rem;
        }
        .navbar-inner .nav-link.active,
        .navbar-inner .nav-link:hover {
            color: var(--brand) !important;
        }
        .btn-admin-primary {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
            border-radius: 999px;
            padding: 0.7rem 1.15rem;
            font-weight: 600;
            box-shadow: 0 10px 26px rgba(15, 76, 129, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-admin-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 30px rgba(15, 76, 129, 0.22);
        }
        .btn-admin-primary:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }
        .btn-admin-secondary {
            background-color: var(--surface-soft);
            color: var(--text-primary);
            border-color: #cbd5e1;
            border-radius: 999px;
            padding: 0.7rem 1.15rem;
            font-weight: 600;
        }
        .bg-surface {
            background-color: var(--surface);
        }
        .hero-banner {
            background: linear-gradient(180deg, rgba(7, 18, 41, 0.38), rgba(7, 18, 41, 0.15)), url('uploads/gedung.jpg') center/cover no-repeat;
            background-blend-mode: overlay;
            color: #ffffff;
            border-radius: 1.6rem;
            box-shadow: 0 22px 60px rgba(7, 26, 43, 0.18);
            min-height: 450px;
            overflow: hidden;
            position: relative;
        }
        .hero-banner::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.14), transparent 32%), linear-gradient(180deg, rgba(7, 18, 41, 0.08), rgba(7, 18, 41, 0.22));
            pointer-events: none;
        }
        .hero-banner .container {
            position: relative;
            z-index: 1;
        }
        .hero-banner h1 {
            font-size: clamp(2rem, 3.2vw, 3.4rem);
            letter-spacing: 0.03em;
            line-height: 1.05;
        }
        .hero-banner p {
            font-size: 1rem;
            max-width: 720px;
            opacity: 0.92;
        }
        .hero-panel {
            background: rgba(255, 255, 255, 0.92);
            color: var(--text-primary);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 1.25rem;
            box-shadow: 0 18px 42px rgba(7, 26, 43, 0.12);
            backdrop-filter: blur(12px);
        }
