<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Dashboard - Kerala Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body style="background:#f5f7fa;">

<!-- TOP NAV -->
<nav class="user-topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="<?= base_url('/') ?>" class="navbar-brand" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
      <div class="logo-icon" style="width:36px;height:36px;font-size:0.9rem;">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="white" width="18" height="18">
          <path d="M12 2C8 2 5 5 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-4-3-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        </svg>
      </div>
      <span style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--primary);">Kerala Tours</span>
    </a>

    <div class="d-flex align-items-center gap-2">
      <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-secondary rounded-pill me-2">
        <i class="fas fa-home me-1"></i>Home
      </a>
      <a href="<?= base_url('/user/profile') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
        <?php
          $uModel = new \App\Models\UserModel();
          $user = $uModel->find(session()->get('user_id'));
          $avatar = $user['profile_image'] ?? null;
        ?>
        <?php if ($avatar): ?>
          <img src="<?= base_url($avatar) ?>" alt="avatar" class="user-avatar" style="width:36px;height:36px;">
        <?php else: ?>
          <div style="width:36px;height:36px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.9rem;">
            <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
          </div>
        <?php endif; ?>
        <span style="font-size:0.9rem;font-weight:600;color:#333;"><?= esc(session()->get('user_name')) ?></span>
      </a>
      <a href="<?= base_url('/logout') ?>" class="btn btn-sm btn-danger rounded-pill">
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </div>
  </div>
</nav>

<div class="container py-4">

  <!-- Alerts -->
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-kerala alert-success alert-dismissible fade show alert-auto-dismiss mb-3">
      <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-kerala alert-danger alert-dismissible fade show alert-auto-dismiss mb-3">
      <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Dashboard Header -->
  <div class="dashboard-header mb-4">
    <h2>Welcome back, <?= esc(session()->get('user_name')) ?>! 👋</h2>
    <p>Manage your bookings, explore packages, and plan your next Kerala adventure.</p>
  </div>

  <!-- Stats Row -->
  <?php
    $totalBookings = count($bookings);
    $activeBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
    $pendingBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
    $cancelledBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'cancelled'));
  ?>
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-info">
          <h3><?= $totalBookings ?></h3>
          <p>Total Bookings</p>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
          <h3><?= $activeBookings ?></h3>
          <p>Confirmed</p>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
          <h3><?= $pendingBookings ?></h3>
          <p>Pending</p>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
          <h3><?= $cancelledBookings ?></h3>
          <p>Cancelled</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Bookings List -->
    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin:0;">My Bookings</h5>
        <a href="<?= base_url('/#packages') ?>" class="btn-book" style="width:auto;padding:8px 20px;font-size:0.85rem;">
          <i class="fas fa-plus"></i> Book New
        </a>
      </div>

      <?php if (empty($bookings)): ?>
        <div class="text-center py-5" style="background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.06);">
          <div style="font-size:4rem;margin-bottom:15px;">🗺️</div>
          <h5 style="color:#555;">No Bookings Yet</h5>
          <p class="text-muted">You haven't booked any tours. Let's explore Kerala!</p>
          <a href="<?= base_url('/') ?>" class="btn-book" style="width:auto;display:inline-flex;margin-top:10px;">
            <i class="fas fa-map-marked-alt"></i> Explore Packages
          </a>
        </div>
      <?php else: ?>
        <?php
          $packageModel = new \App\Models\PackageModel();
          foreach ($bookings as $booking):
            $pkg = $packageModel->find($booking['package_id']);
            if (!$pkg) continue;
            $images = json_decode($pkg['images'] ?? '[]', true);
            $img = !empty($images[0]) ? $images[0] : 'https://picsum.photos/seed/bk'.$booking['id'].'/200/200';
            $today = date('Y-m-d');
            $canCancel = $booking['status'] !== 'cancelled' && $booking['booking_date'] > $today;
        ?>
          <?php
            $totalAmt   = !empty($booking['total_amount']) ? $booking['total_amount'] : $pkg['price'];
            $persons    = !empty($booking['persons']) ? $booking['persons'] : 1;
            $specialReq = !empty($booking['special_req']) ? $booking['special_req'] : '—';
            $badgeClass = match($booking['status']) {
              'confirmed' => 'badge-confirmed',
              'cancelled' => 'badge-cancelled',
              default     => 'badge-pending',
            };
          ?>
          <div class="booking-card" style="cursor:pointer;"
               onclick="openBookingDetail({
                 title:    '<?= esc($pkg['title'], 'js') ?>',
                 location: '<?= esc($pkg['location'], 'js') ?>',
                 duration: '<?= esc($pkg['duration'], 'js') ?>',
                 date:     '<?= date('d M Y', strtotime($booking['booking_date'])) ?>',
                 persons:  <?= (int)$persons ?>,
                 perPerson:<?= (int)$pkg['price'] ?>,
                 total:    '<?= number_format($totalAmt) ?>',
                 status:   '<?= ucfirst($booking['status']) ?>',
                 statusClass: '<?= $badgeClass ?>',
                 special:  '<?= esc($specialReq, 'js') ?>',
                 img:      '<?= esc($img, 'js') ?>',
                 id:       <?= (int)$booking['id'] ?>
               })">
            <img src="<?= esc($img) ?>" alt="<?= esc($pkg['title']) ?>" class="booking-card-img"
                 onerror="this.src='https://picsum.photos/seed/bk<?= $booking['id'] ?>/200/200'">
            <div class="booking-card-info">
              <h5><?= esc($pkg['title']) ?></h5>
              <p class="mb-1">
                <i class="fas fa-map-marker-alt text-danger me-1"></i><?= esc($pkg['location']) ?>
                &nbsp;|&nbsp;
                <i class="fas fa-clock text-primary me-1"></i><?= esc($pkg['duration']) ?>
              </p>
              <p class="mb-1">
                <i class="fas fa-calendar me-1 text-muted"></i>
                <strong>Travel Date:</strong> <?= date('d M Y', strtotime($booking['booking_date'])) ?>
              </p>
              <p class="mb-0">
                <i class="fas fa-rupee-sign me-1 text-muted"></i>
                <strong>Amount:</strong> ₹<?= number_format($totalAmt) ?>
                <small class="text-muted">(<?= $persons ?> <?= $persons == 1 ? 'person' : 'persons' ?> × ₹<?= number_format($pkg['price']) ?>)</small>
              </p>
            </div>
            <div class="text-end flex-shrink-0" onclick="event.stopPropagation()">
              <span class="badge-status <?= $badgeClass ?>">
                <?= ucfirst($booking['status']) ?>
              </span>
              <br>
              <?php if ($canCancel): ?>
                <a href="<?= base_url('/user/cancel/'.$booking['id']) ?>"
                   class="btn btn-sm btn-outline-danger rounded-pill mt-2"
                   onclick="return confirm('Cancel this booking?')">
                  <i class="fas fa-times me-1"></i>Cancel
                </a>
              <?php elseif ($booking['status'] !== 'cancelled'): ?>
                <small class="text-muted d-block mt-2" style="font-size:0.75rem;">
                  <i class="fas fa-lock me-1"></i>Cannot cancel
                </small>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
      <div class="mb-3">
        <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:15px;">Quick Actions</h5>
        <div class="d-flex flex-column gap-2">
          <a href="<?= base_url('/user/profile') ?>" style="text-decoration:none;">
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-white shadow-sm" style="transition:all 0.3s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform=''">
              <div style="width:42px;height:42px;background:#e8f5e9;border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1rem;">
                <i class="fas fa-user-edit"></i>
              </div>
              <div>
                <div style="font-weight:600;font-size:0.9rem;color:#333;">Edit Profile</div>
                <div style="font-size:0.78rem;color:#888;">Update your info & photo</div>
              </div>
              <i class="fas fa-chevron-right ms-auto text-muted"></i>
            </div>
          </a>

          <a href="<?= base_url('/') ?>" style="text-decoration:none;">
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-white shadow-sm" style="transition:all 0.3s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform=''">
              <div style="width:42px;height:42px;background:#e3f2fd;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1565c0;font-size:1rem;">
                <i class="fas fa-map-marked-alt"></i>
              </div>
              <div>
                <div style="font-weight:600;font-size:0.9rem;color:#333;">Browse Packages</div>
                <div style="font-size:0.78rem;color:#888;">Find your next adventure</div>
              </div>
              <i class="fas fa-chevron-right ms-auto text-muted"></i>
            </div>
          </a>

          <a href="<?= base_url('/logout') ?>" style="text-decoration:none;">
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-white shadow-sm" style="transition:all 0.3s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform=''">
              <div style="width:42px;height:42px;background:#ffebee;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#c62828;font-size:1rem;">
                <i class="fas fa-sign-out-alt"></i>
              </div>
              <div>
                <div style="font-weight:600;font-size:0.9rem;color:#333;">Logout</div>
                <div style="font-size:0.78rem;color:#888;">Sign out of your account</div>
              </div>
              <i class="fas fa-chevron-right ms-auto text-muted"></i>
            </div>
          </a>
        </div>
      </div>

      <!-- Info Card -->
      <div style="background:linear-gradient(135deg,#1a6b3c,#2ecc71);border-radius:16px;padding:20px;color:white;margin-top:10px;">
        <h6 style="font-weight:700;margin-bottom:8px;">💡 Payment Info</h6>
        <p style="font-size:0.82rem;opacity:0.9;line-height:1.7;margin:0;">
          All bookings are paid via <strong>Cash on Arrival</strong>. Please carry the exact amount. Cancellations must be made before the tour start date.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Footer Credit -->
<div class="text-center py-3 mt-4" style="background:white;border-top:1px solid #f0f0f0;">
  <p class="mb-0" style="font-size:0.78rem;color:#999;">Design and Developed by <strong style="color:var(--primary)">Neha And Lakshita</strong></p>
</div>

<!-- Booking Detail Modal -->
<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="margin:12px auto;max-width:480px;">
    <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;box-shadow:0 20px 60px rgba(0,0,0,0.2);">

      <!-- Image Header -->
      <div style="position:relative;">
        <img id="bd-img" src="" alt="" style="width:100%;height:150px;object-fit:cover;display:block;">
        <div style="position:absolute;inset:0;background:linear-gradient(transparent 30%,rgba(0,0,0,0.65));"></div>
        <div style="position:absolute;bottom:12px;left:16px;right:44px;">
          <h5 id="bd-title" style="color:#fff;font-family:'Playfair Display',serif;font-weight:700;margin:0 0 4px;font-size:1rem;line-height:1.3;"></h5>
          <span id="bd-status-badge" class="badge-status"></span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                style="position:absolute;top:10px;right:12px;z-index:10;background-color:rgba(0,0,0,0.4);border-radius:50%;padding:6px;opacity:1;"></button>
      </div>

      <div class="modal-body" style="padding:18px 16px 20px;">

        <!-- 2x2 Info Grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
          <div class="bd-info-item">
            <span class="bd-label"><i class="fas fa-map-marker-alt text-danger me-1"></i>Location</span>
            <span id="bd-location" class="bd-value"></span>
          </div>
          <div class="bd-info-item">
            <span class="bd-label"><i class="fas fa-clock text-primary me-1"></i>Duration</span>
            <span id="bd-duration" class="bd-value"></span>
          </div>
          <div class="bd-info-item">
            <span class="bd-label"><i class="fas fa-calendar-alt text-success me-1"></i>Travel Date</span>
            <span id="bd-date" class="bd-value"></span>
          </div>
          <div class="bd-info-item">
            <span class="bd-label"><i class="fas fa-users text-info me-1"></i>Persons</span>
            <span id="bd-persons" class="bd-value"></span>
          </div>
        </div>

        <!-- Price Breakdown -->
        <div style="background:linear-gradient(135deg,#f0faf4,#e8f5e9);border-radius:12px;padding:14px;border:1px solid #c8e6c9;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:0.82rem;color:#555;"><i class="fas fa-user me-1 text-muted"></i>Per Person Rate</span>
            <span style="font-size:0.85rem;font-weight:700;color:#333;" id="bd-per-person"></span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="font-size:0.82rem;color:#555;"><i class="fas fa-times me-1 text-muted"></i>Persons</span>
            <span style="font-size:0.85rem;font-weight:700;color:#333;" id="bd-persons2"></span>
          </div>
          <div style="border-top:1px dashed #a5d6a7;padding-top:10px;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-weight:700;color:#1a6b3c;font-size:0.9rem;"><i class="fas fa-rupee-sign me-1"></i>Total Amount</span>
            <span style="font-size:1.3rem;font-weight:800;color:#1a6b3c;" id="bd-total"></span>
          </div>
          <div style="margin-top:6px;text-align:right;">
            <span style="font-size:0.72rem;color:#888;background:white;padding:2px 8px;border-radius:10px;border:1px solid #c8e6c9;">💵 Cash on Arrival</span>
          </div>
        </div>

        <!-- Special Requirements -->
        <div id="bd-special-wrap" class="mt-3" style="display:none;">
          <span style="font-size:0.8rem;color:#777;font-weight:600;display:block;margin-bottom:5px;">
            <i class="fas fa-comment-dots me-1 text-warning"></i>Special Requirements
          </span>
          <p id="bd-special" style="font-size:0.84rem;color:#555;background:#fffde7;border:1px solid #ffe082;padding:10px 12px;border-radius:8px;margin:0;line-height:1.6;"></p>
        </div>

      </div>
    </div>
  </div>
</div>

<style>
.bd-info-item { display:flex;flex-direction:column;gap:3px;background:#f8f8f8;border-radius:10px;padding:10px 12px; }
.bd-label { font-size:0.75rem;color:#888; }
.bd-value { font-size:0.88rem;font-weight:700;color:#2d2d2d; }
.booking-card { transition:all 0.2s; }
.booking-card:hover { box-shadow:0 6px 24px rgba(0,0,0,0.12);transform:translateY(-2px); }
</style>

<script>
function openBookingDetail(b) {
  document.getElementById('bd-img').src           = b.img;
  document.getElementById('bd-title').textContent = b.title;
  document.getElementById('bd-location').textContent = b.location;
  document.getElementById('bd-duration').textContent = b.duration;
  document.getElementById('bd-date').textContent   = b.date;
  document.getElementById('bd-persons').textContent = b.persons + (b.persons === 1 ? ' Person' : ' Persons');
  document.getElementById('bd-per-person').textContent = '₹' + b.perPerson.toLocaleString('en-IN');
  document.getElementById('bd-persons2').textContent = b.persons + (b.persons === 1 ? ' Person' : ' Persons');
  document.getElementById('bd-total').textContent  = '₹' + b.total;

  var badge = document.getElementById('bd-status-badge');
  badge.textContent = b.status;
  badge.className   = 'badge-status ' + b.statusClass;

  var specialWrap = document.getElementById('bd-special-wrap');
  if (b.special && b.special !== '—') {
    specialWrap.style.display = 'block';
    document.getElementById('bd-special').textContent = b.special;
  } else {
    specialWrap.style.display = 'none';
  }

  new bootstrap.Modal(document.getElementById('bookingDetailModal')).show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
