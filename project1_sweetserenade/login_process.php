<?php
require __DIR__ . '/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    // TABEL BENAR = login (bukan users)
    $stmt = $conn->prepare("SELECT * FROM login WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $u = $res->fetch_assoc();

        // Karena password tidak dienkripsi → bandingkan langsung
        if ($password === $u['password']) {
            $_SESSION['user'] = [
                'id' => $u['id'],
                'username' => $u['username']
            ];
            header("Location: menu.php");
            exit;
        } else {
            die("Login gagal: password salah. <a href='login.php'>Kembali</a>");
        }
    } else {
        die("Login gagal: user tidak ditemukan. <a href='login.php'>Kembali</a>");
    }
} else {
    header("Location: login.php");
    exit;
}
?>
