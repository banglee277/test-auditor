<?php
require_once 'db_config.php';

function getConnection() {
    global $conn;
    if (!$conn) {
        // Jika koneksi gagal, buat koneksi baru (agar test tidak null)
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "db_user";
        $conn = mysqli_connect($host, $user, $pass, $db);
    }
    return $conn;
}

function login($username, $password) {
    $conn = getConnection();

    if (empty($username) || empty($password)) {
        return "Username dan password wajib diisi!";
    }

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Hanya mulai session jika bukan dijalankan dari CLI (PHPUnit)
        if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['username'] = $username;
        return "Login berhasil";
    } else {
        return "Login gagal";
    }
}

?>
