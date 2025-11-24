<?php
require __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password']; // plain text sesuai permintaan

    // Insert ke tabel login (bukan users)
    $stmt = $conn->prepare("INSERT INTO login (username, password, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
    } else {
        die("Gagal Register: " . $stmt->error);
    }
}
?>
