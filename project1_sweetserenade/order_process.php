<?php
include 'connection.php';

// pastikan data lengkap
if (!isset($_POST['nama_pelanggan'], $_POST['id_menu'], $_POST['jumlah'], $_POST['total_harga'], $_POST['tanggal'])) {
    die("Data tidak lengkap!");
}

$nama = $_POST['nama_pelanggan'];
$id_menu = $_POST['id_menu'];
$jumlah = $_POST['jumlah'];
$total = $_POST['total_harga'];
$tanggal = $_POST['tanggal'];

// ambil data menu
$menu = $conn->query("SELECT * FROM menu WHERE id_menu='$id_menu'")->fetch_assoc();

// nomor order otomatis
$no_order = "SS-" . date("Ymd") . "-" . rand(100,999);

// simpan ke database
$stmt = $conn->prepare("INSERT INTO pesanan (id_menu, nama_pelanggan, jumlah, total_harga, tanggal) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isids", $id_menu, $nama, $jumlah, $total, $tanggal);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bill Pesanan</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5 mb-5" style="max-width: 600px;">
    <div class="card shadow p-4">

        <h3 class="text-center mb-3">Sweet Serenade Café</h3>
        <hr>

        <p><strong>No. Order:</strong> <?= $no_order ?></p>
        <p><strong>Tanggal:</strong> <?= $tanggal ?></p>
        <p><strong>Nama Pelanggan:</strong> <?= $nama ?></p>

        <hr>

        <p><strong>Menu:</strong> <?= $menu['nama_menu'] ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($menu['harga'], 0, ",", ".") ?></p>
        <p><strong>Jumlah:</strong> <?= $jumlah ?></p>

        <hr>

        <h4 class="text-end">
            TOTAL: Rp <?= number_format($total, 0, ",", ".") ?>
        </h4>

        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-success">
                Cetak Bill
            </button>
        </div>

    </div>
</div>

</body>
</html>
