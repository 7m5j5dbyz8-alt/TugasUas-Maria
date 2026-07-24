<?php
session_start();
include 'config.php';

$error = '';
$demo_username = 'admin';
$demo_password = 'password';
$login_username = isset($_POST['username']) ? $_POST['username'] : $demo_username;
$login_password = isset($_POST['password']) ? $_POST['password'] : $demo_password;

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cek user berdasarkan username & password langsung
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];

        if ($row['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(7, 17, 32, 0.72), rgba(15, 76, 129, 0.55)), url('uploads/aula-upu-2.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .login-card {
            width: 410px;
            border: none;
            border-radius: 1.6rem;
            background: linear-gradient(145deg, rgba(255,255,255,0.98), rgba(244,248,252,0.95));
            color: #102a43;
            box-shadow: 0 24px 80px rgba(7, 17, 32, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.75);
            position: relative;
            overflow: hidden;
        }
