<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sweet Serenade - Cafe</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/css/bootstrap.min.css">

  <!-- Custom Style -->
  <style>
    /* Navbar Styling */
    .navbar-custom {
      background: linear-gradient(135deg, #ffd6e6, #ffeff7);
      border-bottom: 3px solid #ffbad2;
      padding: 14px 0;
      box-shadow: 0 4px 15px rgba(255, 182, 193, 0.4);
    }

    .navbar-brand span {
      font-size: 1.45rem;
      letter-spacing: 1px;
      font-weight: 700;
      color: #e91e63 !important;
    }

    .nav-link {
      font-weight: 500;
      color: #e91e63 !important;
      padding-left: 16px !important;
      padding-right: 16px !important;
      transition: 0.25s;
      font-size: 1rem;
    }

    .nav-link:hover {
      color: #ad1047 !important;
      transform: translateY(-1px);
    }

    .navbar-nav .nav-item {
      margin-left: 6px;
      margin-right: 6px;
    }

    .navbar-brand img {
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(233, 30, 99, 0.4);
    }

    /* Navbar Toggler */
    .navbar-toggler {
      border: 2px solid #e91e63;
    }
    .navbar-toggler-icon {
      filter: brightness(0) saturate(100%) invert(23%) sepia(84%) saturate(2200%) hue-rotate(319deg) brightness(88%) contrast(89%);
    }

    /* Page Container */
    main.container {
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-md navbar-custom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/images/sweetserenade.jpg" 
           alt="logo" width="46" height="46" class="me-2">
      <span>Sweet Serenade</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Beranda</a>
        </li>

 <li class="nav-item">
   <a class="nav-link" href="index.php#informasi">Informasi</a>
</li>

        <?php if(isset($_SESSION['user'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="menu.php">Menu</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="logout.php">
              Logout (<?php echo htmlspecialchars($_SESSION['user']['username']); ?>)
            </a>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="register.php">Register</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
          