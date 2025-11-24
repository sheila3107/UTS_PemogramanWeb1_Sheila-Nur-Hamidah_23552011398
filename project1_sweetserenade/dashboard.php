<?php 
include_once 'header.php';

// E. Halaman Menu Utama (Setelah berhasil Login)
// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Data Dummy Menu (Sesuai skema uts_sweetserenade.menu: id_menu, Nama_menu, harga, kategori, deskripsi)
// Dalam proyek nyata, ini diambil dari SELECT * FROM uts_sweetserenade.menu
$menu_items = [
    ['id_menu' => 101, 'Nama_menu' => 'Red Velvet Bliss', 'harga' => 45000, 'kategori' => 'Cake', 'deskripsi' => 'Kue beludru merah dengan krim keju yang lembut dan kaya rasa.'],
    ['id_menu' => 205, 'Nama_menu' => 'Rose Latte', 'harga' => 35000, 'kategori' => 'Minuman', 'deskripsi' => 'Espresso dengan susu dan sirup mawar, aroma yang menenangkan.'],
    ['id_menu' => 310, 'Nama_menu' => 'Chocolate Fondant', 'harga' => 55000, 'kategori' => 'Dessert', 'deskripsi' => 'Cokelat leleh hangat di dalamnya, disajikan dengan es krim vanilla.'],
    ['id_menu' => 402, 'Nama_menu' => 'Croissant Almond', 'harga' => 25000, 'kategori' => 'Roti', 'deskripsi' => 'Croissant renyah dengan isian dan taburan almond panggang.'],
    // Slot kosong untuk foto/menu tambahan yang akan Anda isi
    // ['id_menu' => 500, 'Nama_menu' => 'Menu Kosong', 'harga' => 0, 'kategori' => 'New', 'deskripsi' => 'Tambahkan menu baru Anda di sini!'],
];
?>

<div class="row">
    <div class="col-12 mb-4">
        <h2 class="text-pink-custom fw-bold">Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h2>
        <p class="lead">Saatnya menikmati menu pilihan terbaik dari Sweet Serenade.</p>
    </div>
</div>

<div class="row">
    <!-- Kolom Menu Makanan -->
    <div class="col-md-8">
        <div class="card p-4 mb-4">
            <h3 class="text-pink-medium mb-4 border-bottom pb-2">Menu Spesial Hari Ini</h3>
            <div class="row g-4">
                
                <?php foreach ($menu_items as $menu): ?>
                <!-- 3. Menggunakan col-md dan col-lg untuk tampilan responsive -->
                <div class="col-lg-6 col-xl-4 col-md-12">
                    <div class="card h-100 shadow-sm">
                        <!-- Placeholder Foto Menu -->
                        <img src="https://placehold.co/400x300/<?php echo ($menu['id_menu'] % 2 == 0) ? 'c84e89' : 'e967a1'; ?>/fbe6f0?text=<?php echo urlencode($menu['Nama_menu']); ?>" 
                             class="card-img-top rounded-top" alt="Foto <?php echo htmlspecialchars($menu['Nama_menu']); ?>">
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($menu['Nama_menu']); ?> (#<?php echo $menu['id_menu']; ?>)</h5>
                            <span class="badge bg-pink-medium mb-2"><?php echo htmlspecialchars($menu['kategori']); ?></span>
                            <p class="card-text small text-muted"><?php echo htmlspecialchars($menu['deskripsi']); ?></p>
                            <p class="h6 fw-bold text-pink-dark">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></p>
                            
                            <!-- Form Pemesanan Cepat -->
                            <form action="pesan_process.php" method="POST">
                                <input type="hidden" name="id_menu" value="<?php echo $menu['id_menu']; ?>">
                                <input type="hidden" name="harga_satuan" value="<?php echo $menu['harga']; ?>">
                                <div class="input-group mt-2">
                                    <input type="number" name="jumlah" class="form-control form-control-sm" value="1" min="1" required>
                                    <button type="submit" class="btn btn-sm btn-pink-custom">Pesan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>

    <!-- Kolom Riwayat Pemesanan (Sesuai skema uts_sweetserenade.pesanan) -->
    <div class="col-md-4">
        <div class="card p-4">
            <h3 class="text-pink-medium mb-4 border-bottom pb-2">Riwayat Pesanan Anda</h3>
            
            <?php
            // --- SIMULASI MENAMPILKAN RIWAYAT PESANAN DARI DB ---
            // Dalam proyek nyata, ini diambil dari SELECT * FROM uts_sweetserenade.pesanan WHERE nama_pelanggan = ? ORDER BY tanggal DESC
            $riwayat_pesanan = [
                ['menu' => 'Rose Latte', 'jumlah' => 1, 'total' => 35000, 'tanggal' => '2023-11-20'],
                ['menu' => 'Red Velvet Bliss', 'jumlah' => 2, 'total' => 90000, 'tanggal' => '2023-11-15'],
            ];

            if (!empty($riwayat_pesanan)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($riwayat_pesanan as $pesan): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0"><?php echo htmlspecialchars($pesan['menu']); ?> (x<?php echo $pesan['jumlah']; ?>)</h6>
                                <small class="text-muted"><?php echo htmlspecialchars($pesan['tanggal']); ?></small>
                            </div>
                            <span class="fw-bold text-pink-dark">Rp <?php echo number_format($pesan['total'], 0, ',', '.'); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="alert alert-info text-center small">
                    Belum ada riwayat pesanan. Ayo pesan sekarang!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>