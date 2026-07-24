<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kampus";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

$create_users_table = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'admin'
    )
";
mysqli_query($koneksi, $create_users_table);

$check_admin = mysqli_query($koneksi, "SELECT id FROM users WHERE username = 'admin' LIMIT 1");
if ($check_admin && mysqli_num_rows($check_admin) === 0) {
    mysqli_query($koneksi, "INSERT INTO users (username, password, role) VALUES ('admin', 'password', 'admin')");
}
?>