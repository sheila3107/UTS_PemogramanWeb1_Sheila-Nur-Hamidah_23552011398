<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Serenade</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body style="background:#ffe6ef;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg" style="background-color:#FFB6C9;">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/images/sweetserenade.jpg" alt="Logo" height="50" class="me-2">
            <span class="fw-bold" style="color:#D14F72;">Sweet Serenade</span>
        </a>

        <!-- Toggle button mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="bi bi-list" style="font-size: 1.5rem;"></span>
        </button>

        <!-- Navbar List -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link fw-bold" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-bold" href="menu.php">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-bold" href="cart.php">Keranjang</a>
                </li>

                <!-- AUTH SECTION -->
                <?php if (!isset($_SESSION['user_id'])): ?>

                    <!-- BELUM LOGIN -->
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="register.php">Sign Up</a>
                    </li>

                <?php else: ?>

                    <!-- SUDAH LOGIN -->
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="profile.php">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars($_SESSION['username']); ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="logout.php">Logout</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>

    </div>
</nav>
