<?php
include 'includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$informasi = [
    1 => [
        "judul" => "About Us",
        "gambar" => "images/info1.jpg",
        "isi" => "Sweet Serenade adalah sebuah cafe modern yang berdiri sejak tahun 2020. 
                  Kami mengusung konsep tempat yang nyaman, elegan, dan cocok untuk segala suasana—baik untuk kerja, bersantai,
                  maupun kumpul bersama teman. Dengan berbagai menu minuman dan makanan berkualitas, kami siap memberi pengalaman terbaik."
    ],
    2 => [
        "judul" => "Visi & Misi",
        "gambar" => "images/info2.jpg",
        "info2" => "",
        "isi" => "Visi: Menjadi rumah kedua yang paling manis bagi pelanggan untuk merayakan momen kecil dan berbagi kebahagiaan melalui hidangan istimewa.<br><br>
          Misi:<br> • Mengkreasikan varian menu baru yang unik secara konsisten.<br>
                    • Membangun suasana kafe yang nyaman layaknya rumah kedua.<br>
                    • Mengutamakan bahan baku premium demi kualitas terbaik.<br>
                    • Memberikan pengalaman kuliner mewah dengan harga bersahabat."
    ],
    3 => [
        "judul" => "Best Seller Menu",
        "gambar" => "images/info3.jpg",
        "info2" => "",
        "isi" => "Sweet Serenade awalnya hanyalah sebuah cafe kecil dengan hanya 6 meja. 
                  Berkat dukungan pelanggan dan konsistensi kualitas, kami berkembang menjadi brand cafe ternama. 
                  Kini Sweet Serenade dikenal sebagai tempat favorit untuk menikmati kopi, dessert, dan makanan premium."
    ]
];

// Jika ID tidak ada
if (!isset($informasi[$id])) {
    echo "<div class='alert alert-danger mt-5 container'>Informasi tidak ditemukan.</div>";
    include 'includes/footer.php';
    exit;
}

$data = $informasi[$id];
?>

<div class="container mt-5 mb-5">

    <h2 class="text-center mb-4 fw-bold"><?= $data['judul'] ?></h2>

    <div class="row justify-content-center">

        <!-- Gambar Utama -->
        <div class="col-md-6 mb-3">
            <img src="<?= $data['gambar'] ?>" class="img-fluid rounded shadow" alt="gambar utama">
        </div>

        <!-- Gambar kedua (opsional) -->
        <?php if (!empty($data['info2'])) : ?>
        <div class="col-md-6 mb-3">
            <img src="<?= $data['info2'] ?>" class="img-fluid rounded shadow" alt="gambar kedua">
        </div>
        <?php endif; ?>

    </div>

    <p class="mt-4 fs-5 text-center">
        <?= nl2br($data['isi']) ?>
    </p>

</div>

<?php include 'includes/footer.php'; ?>
