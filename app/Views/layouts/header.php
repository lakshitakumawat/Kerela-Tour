<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Kerala Tours - God\'s Own Country' ?></title>
  <meta name="description" content="Explore the beautiful landscapes of Kerala with our curated tour packages. Book your dream trip to Munnar, Alleppey, Wayanad, Kochi, and Kovalam.">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌴</text></svg>">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-kerala navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('/') ?>">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
          <path d="M12 2C8 2 5 5 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-4-3-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        </svg>
      </div>
      <div class="logo-text">
        <span class="line1">Kerala Tours</span>
        <span class="line2">God's Own Country</span>
      </div>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            style="color:white;background:rgba(255,255,255,0.15);border-radius:8px;padding:8px 12px;">
      <i class="fas fa-bars"></i>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/#packages') ?>"><i class="fas fa-map-marked-alt me-1"></i>Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/#destinations') ?>"><i class="fas fa-compass me-1"></i>Destinations</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/#contact') ?>"><i class="fas fa-envelope me-1"></i>Contact</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0">
        <?php if (session()->get('user_id')): ?>
          <a href="<?= base_url('/user/dashboard') ?>" class="nav-link btn-nav-login">
            <i class="fas fa-user me-1"></i><?= esc(session()->get('user_name')) ?>
          </a>
          <a href="<?= base_url('/logout') ?>" class="nav-link btn-nav-register">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
          </a>
        <?php else: ?>
          <a href="<?= base_url('/login') ?>" class="nav-link btn-nav-login">
            <i class="fas fa-sign-in-alt me-1"></i>Login
          </a>
          <a href="<?= base_url('/register') ?>" class="nav-link btn-nav-register">
            <i class="fas fa-user-plus me-1"></i>Register
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
