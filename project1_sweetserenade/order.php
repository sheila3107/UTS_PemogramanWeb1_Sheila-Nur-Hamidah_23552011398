<?php
session_start();
require __DIR__ . '/connection.php';
include __DIR__ . '/includes/header.php';

// Ambil menu dari database
$menu = $conn->query("SELECT * FROM menu ORDER BY kategori, nama_menu ASC");

// Tanggal hari ini
$tanggal_hari_ini = date("Y-m-d");
?>

<style>
    .order-card {
        border-radius: 18px;
        padding: 25px;
        background: #ffffff;
        border: 2px solid #f8c2d8;
        box-shadow: 0 4px 10px rgba(233, 30, 99, 0.12);
    }
    .order-title {
        color: #e91e63;
        font-weight: 700;
    }
</style>

<div class="container my-5">

    <div class="order-card mx-auto" style="max-width: 600px;">
        <h2 class="order-title text-center mb-3">Form Pemesanan</h2>
        <p class="text-muted text-center mb-4">Silakan isi data pemesanan dengan lengkap.</p>

        <form action="order_process.php" method="post">

            <!-- Nama Pelanggan -->
            <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
            </div>

            <!-- Pilih Menu -->
            <div class="mb-3">
                <label class="form-label">Pilih Menu</label>
                <select name="id_menu" id="id_menu" class="form-control" required onchange="updateHarga()">
                    <option value="">-- Pilih Menu --</option>

                    <?php while ($row = $menu->fetch_assoc()): ?>
                        <option value="<?= $row['id_menu'] ?>" data-harga="<?= $row['harga'] ?>">
                            <?= $row['nama_menu'] ?> (<?= $row['kategori'] ?>) - Rp <?= number_format($row['harga']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <!-- Jumlah -->
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" value="1" required oninput="updateHarga()">
            </div>

            <!-- Total Harga -->
            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" id="total_harga_display" class="form-control" disabled>
                <input type="hidden" name="total_harga" id="total_harga">
            </div>

            <!-- TANGGAL -->
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $tanggal_hari_ini ?>" required>
            </div>

            <button class="btn btn-danger w-100">Buat Pesanan</button>
        </form>
    </div>

</div>

<script>
function updateHarga() {
    const menu = document.getElementById('id_menu');
    const jumlah = document.getElementById('jumlah').value;

    const harga = menu.options[menu.selectedIndex]?.getAttribute('data-harga') || 0;

    const total = harga * jumlah;

    document.getElementById('total_harga_display').value =
        "Rp " + new Intl.NumberFormat().format(total);

    document.getElementById('total_harga').value = total;
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
