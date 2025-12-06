<?php
// partials/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

/** adjust if your project is in a different subfolder */
$root = '/sanskardham';

$cssPath    = $_SERVER['DOCUMENT_ROOT'] . "$root/assets/css/styles.css";
$cssVersion = file_exists($cssPath) ? filemtime($cssPath) : time();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sanskardham School</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="<?= $root ?>/assets/css/styles.css?v=<?= $cssVersion ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= $root ?>/index.php">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" width="32" class="me-2" alt="Logo">
      <span>Sanskardham</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/academics.php">Academics</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/staff.php">Staff</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/admissions.php">Admissions</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/gallery.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $root ?>/contact.php">Contact</a></li>
      </ul>

      <div class="d-flex">
        <?php if (isset($_SESSION['user_id'])): ?>
          <a class="btn btn-outline-primary me-2" href="<?= $root ?>/dashboard.php">Dashboard</a>
          <a class="btn btn-primary" href="<?= $root ?>/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-warning fw-semibold" href="<?= $root ?>/login.php">Apply / Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
