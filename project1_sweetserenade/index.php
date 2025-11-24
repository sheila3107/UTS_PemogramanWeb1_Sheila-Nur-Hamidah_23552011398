<?php
session_start();
include 'includes/header.php';
?>

<div class="container py-5">

    <!-- HERO SECTION -->
    <div class="p-5 mb-5 rounded-4 shadow"
         style="background: linear-gradient(135deg, #ffe3ef, #ffd6e6); border-left: 8px solid #e91e63;">
        <div class="container-fluid py-3">
            <img src="images/tampilan.jpg" class="card-img-top rounded-top-4" style="height: 300px; object-fit:cover;">
            <h1 class="display-5 fw-bold" style="color:#e91e63;">Sweet Serenade Cafe</h1>
            <p class="col-md-10 fs-5 text-dark">
               "Your New Go-To Spot. Paduan suasana cozy, menu kurasi spesial, dan pelayanan hangat. Rasakan nikmatnya comfort food yang bikin harimu lebih manis."
            </p>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn btn-danger btn-lg px-4 py-2 rounded-pill shadow-sm">
                    Start
                </a>
            <?php else: ?>
                <a href="menu.php" class="btn btn-danger btn-lg px-4 py-2 rounded-pill shadow-sm">
                    Pergi ke Menu
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- INFORMASI PERUSAHAAN -->
    <h2 class="fw-bold mb-4 text-center" style="color:#e91e63;">Informasi Perusahaan</h2>

    <div class="row g-4">

        <!-- KARTU INFORMASI 1 -->
        <div class="col-md-4">
            <a href="detail.php?id=1" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 rounded-4 info-card">
                    <img src="images/Sweetserenade.jpg" class="card-img-top rounded-top-4" style="height:220px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold" style="color:#e91e63;">About Us</h5>
                        <p class="card-text small">"Di Balik Setiap Sajian, Ada Kisah. 💖 Klik Di Sini untuk Mengenal Sweetserenade ☕ Lebih Dekat."</p>
                        <button class="btn btn-outline-danger rounded-pill px-4">Selengkapnya</button>
                    </div>
                </div>
            </a>
        </div>

        <!-- KARTU INFORMASI 2 -->
        <div class="col-md-4">
            <a href="detail.php?id=2" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 rounded-4 info-card">
                    <img src="images/visi.jpg" class="card-img-top rounded-top-4" style="height:220px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold" style="color:#e91e63;">Visi & Misi</h5>
                        <p class="card-text small">"Lebih dari Sekadar Sajian ✨ Intip Visi Jangka Panjang dan Misi Kami untuk Pengalaman Terbaik Anda! Klik Di Sini.".</p>
                        <button class="btn btn-outline-danger rounded-pill px-4">Selengkapnya</button>
                    </div>
                </div>
            </a>
        </div>

        <!-- KARTU INFORMASI 3 -->
        <div class="col-md-4">
            <a href="detail.php?id=3" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 rounded-4 info-card">
                    <img src="images/menu.jpg" class="card-img-top rounded-top-4" style="height:220px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold" style="color:#e91e63;">Menu Best Seller</h5>
                        <p class="card-text small">"Pilihan Jutaan Lidah! 🏆 Lihat Menu Best Seller Sweetserenade yang Wajib Anda Coba. Klik Untuk Mulai Petualangan Rasa! 👇"</p>
                        <button class="btn btn-outline-danger rounded-pill px-4">Selengkapnya</button>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<style>
/* Efek hover untuk card informasi */
.info-card {
    transition: 0.3s ease;
}
.info-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 30px rgba(233, 30, 99, 0.25) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
