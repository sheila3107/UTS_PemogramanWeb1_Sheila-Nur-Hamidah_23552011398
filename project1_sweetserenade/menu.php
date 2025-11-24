<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/connection.php';
include __DIR__ . '/includes/header.php';

// Pastikan koneksi tersedia
if (!isset($conn) || !$conn) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Koneksi database tidak ditemukan. Periksa file <code>connection.php</code>.</div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Query menu
$sql = "SELECT * FROM menu ORDER BY kategori ASC";
$menu = $conn->query($sql);

// Jika query error, tampilkan pesan error
if ($menu === false) {
    echo '<div class="container mt-4"><div class="alert alert-danger">';
    echo 'Query gagal: ' . htmlspecialchars($conn->error);
    echo '</div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4 fw-bold" style="color:#e91e63;">Menu Sweet Serenade Café</h2>

    <div class="row">

        <?php if ($menu->num_rows > 0): ?>
            <?php while ($row = $menu->fetch_assoc()): ?>

                <?php 
                // Jika kolom gambar kosong → gunakan placeholder
                $gambar = (!empty($row['gambar'])) 
                    ? "images/" . $row['gambar'] 
                    : "images/menu-placeholder.png";
                ?>

                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg border-0 rounded-4" style="overflow:hidden;">

                        <!-- GAMBAR MENU -->
                        <div style="height:220px; background:#f3f3f3;">
                            <img src="<?= $gambar ?>"
                                class="w-100 h-100"
                                style="object-fit:cover;"
                                alt="<?= $row['nama_menu'] ?>">
                        </div>

                        <div class="card-body">
                            <h5 class="fw-bold" style="color:#e91e63;">
                                <?= $row['nama_menu'] ?>
                            </h5>

                            <span class="badge px-3 py-2 mb-2"
                                style="background:#ffdde8; color:#ad1457;">
                                <?= $row['kategori'] ?>
                            </span>

                            <p class="text-muted small mb-2" style="min-height:55px;">
                                <?= $row['deskripsi'] ?>
                            </p>

                            <h5 class="fw-bold mb-3" style="color:#e91e63;">
                                Rp <?= number_format($row['harga']) ?>
                            </h5>

                            <a href="order.php?id_menu=<?= $row['id_menu'] ?>"
                                class="btn w-100 py-2 rounded-pill"
                                style="background:#e91e63; color:white;">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Menu belum tersedia. Tambahkan data ke tabel <code>menu</code>.
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
