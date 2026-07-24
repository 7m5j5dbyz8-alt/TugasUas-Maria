<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");
}

header("Location: admin.php");
exit;
?>