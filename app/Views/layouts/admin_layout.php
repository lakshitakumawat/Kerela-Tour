<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Admin Panel' ?> — Kerala Tours Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="admin-wrapper">

  <!-- SIDEBAR -->
  <aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= base_url('/admin/dashboard') ?>" class="sidebar-brand">
      <div class="sidebar-brand-icon">🌴</div>
      <div class="sidebar-brand-text">
        <span class="name">Kerala Tours</span>
        <span class="sub">Admin Panel</span>
      </div>
    </a>

    <nav class="sidebar-nav">
      <div class="nav-section-title">Main</div>
      <a href="<?= base_url('/admin/dashboard') ?>" class="nav-link <?= (uri_string() === 'admin/dashboard') ? 'active' : '' ?>">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>
      </a>

      <div class="nav-section-title mt-2">Management</div>
      <a href="<?= base_url('/admin/packages') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/packages') || str_starts_with(uri_string(), 'admin/add-package') || str_starts_with(uri_string(), 'admin/edit-package') ? 'active' : '' ?>">
        <i class="fas fa-map-marked-alt"></i>
        <span>Tour Packages</span>
      </a>

      <a href="<?= base_url('/admin/bookings') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/bookings') ? 'active' : '' ?>">
        <i class="fas fa-calendar-check"></i>
        <span>Bookings</span>
      </a>

      <a href="<?= base_url('/admin/users') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>">
        <i class="fas fa-users"></i>
        <span>Users</span>
      </a>

      <div class="nav-section-title mt-2">Insights</div>
      <a href="<?= base_url('/admin/analytics') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/analytics') ? 'active' : '' ?>">
        <i class="fas fa-chart-bar"></i>
        <span>Analytics</span>
      </a>

      <div class="nav-section-title mt-2">Account</div>
      <a href="<?= base_url('/') ?>" class="nav-link">
        <i class="fas fa-globe"></i>
        <span>View Website</span>
      </a>

      <a href="<?= base_url('/admin/logout') ?>" class="nav-link" style="color:#ff6b6b;">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-user-avatar"><?= strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1)) ?></div>
        <div class="sidebar-user-info">
          <span class="user-name"><?= esc(session()->get('user_name')) ?></span>
          <span class="user-role">Administrator</span>
        </div>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">

    <!-- TOPBAR -->
    <header class="admin-topbar">
      <div class="topbar-left">
        <button id="sidebar-toggle" class="topbar-btn d-lg-none">
          <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-title">
          <h4><?= $pageTitle ?? 'Dashboard' ?></h4>
          <p><?= $pageSubtitle ?? 'Kerala Tours Administration' ?></p>
        </div>
      </div>
      <div class="topbar-right">
        <a href="<?= base_url('/') ?>" class="topbar-btn" data-bs-toggle="tooltip" title="View Website">
          <i class="fas fa-globe"></i>
        </a>
        <a href="<?= base_url('/admin/logout') ?>" class="topbar-btn" style="color:#e74c3c;" data-bs-toggle="tooltip" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </a>
        <div class="topbar-admin-info">
          <div class="topbar-admin-avatar"><?= strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1)) ?></div>
          <span class="topbar-admin-name d-none d-md-block"><?= esc(session()->get('user_name')) ?></span>
        </div>
      </div>
    </header>

    <!-- CONTENT -->
    <div class="admin-content">

      <!-- Alerts -->
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 py-2 mb-3" style="font-size:0.875rem;">
          <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2 mb-3" style="font-size:0.875rem;">
          <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3">
          <ul class="mb-0 ps-3" style="font-size:0.875rem;">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?= $content ?? '' ?>

    </div><!-- /admin-content -->

    <!-- FOOTER -->
    <footer class="admin-footer">
      <p>&copy; <?= date('Y') ?> Kerala Tours — All rights reserved.</p>
      <p class="credit">Design and Developed by <span>Neha And Lakshita</span></p>
    </footer>

  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
