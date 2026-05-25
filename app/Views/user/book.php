<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Package - Kerala Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body style="background:#f5f7fa;">

<!-- TOP NAV -->
<nav class="user-topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="<?= base_url('/') ?>" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
      <div class="logo-icon" style="width:36px;height:36px;">
        <svg viewBox="0 0 24 24" fill="white" width="18" height="18">
          <path d="M12 2C8 2 5 5 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-4-3-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        </svg>
      </div>
      <span style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--primary);">Kerala Tours</span>
    </a>
    <div class="d-flex gap-2">
      <a href="<?= base_url('/user/dashboard') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
        <i class="fas fa-arrow-left me-1"></i>My Dashboard
      </a>
    </div>
  </div>
</nav>

<div class="container py-4">

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-kerala alert-danger alert-dismissible fade show">
      <ul class="mb-0 ps-3">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4 justify-content-center">

    <!-- Package Summary -->
    <div class="col-lg-4">
      <?php
        $images = json_decode($package['images'] ?? '[]', true);
        $firstImg = !empty($images[0]) ? $images[0] : 'https://picsum.photos/seed/pkg'.$package['id'].'/600/400';
        $locationIcons = ['Munnar'=>'🌿','Alleppey'=>'🚢','Wayanad'=>'🌲','Kochi'=>'⚓','Kovalam'=>'🏖️'];
        $icon = $locationIcons[$package['location']] ?? '📍';
      ?>
      <div class="booking-summary-card">
        <img src="<?= esc($firstImg) ?>" alt="<?= esc($package['title']) ?>" class="booking-summary-img"
             onerror="this.src='https://picsum.photos/seed/pkg<?= $package['id'] ?>/600/400'">
        <div class="booking-summary-body">
          <div class="mb-2">
            <span style="background:var(--primary);color:white;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">
              <?= $icon ?> <?= esc($package['location']) ?>
            </span>
          </div>
          <h4 style="font-family:'Playfair Display',serif;font-weight:700;margin:10px 0 8px;"><?= esc($package['title']) ?></h4>
          <p style="font-size:0.875rem;color:#777;line-height:1.7;margin-bottom:15px;"><?= esc($package['description']) ?></p>

          <hr>

          <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size:0.85rem;color:#888;"><i class="fas fa-clock me-2"></i>Duration</span>
            <strong style="font-size:0.9rem;"><?= esc($package['duration']) ?></strong>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size:0.85rem;color:#888;"><i class="fas fa-credit-card me-2"></i>Payment</span>
            <strong style="font-size:0.9rem;">Cash on Arrival</strong>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span style="font-size:0.85rem;color:#888;"><i class="fas fa-rupee-sign me-2"></i>Total Price</span>
            <span class="price-highlight">₹<span id="cardTotalPrice"><?= number_format($package['price']) ?></span></span>
          </div>

          <!-- Image gallery thumbnails -->
          <?php if (count($images) > 1): ?>
            <div class="d-flex gap-2 mt-3 flex-wrap">
              <?php foreach ($images as $i => $img): ?>
                <?php if ($i > 0 && $i < 4): ?>
                  <img src="<?= esc($img) ?>" alt="img" style="width:60px;height:60px;object-fit:cover;border-radius:8px;cursor:pointer;border:2px solid transparent;transition:border-color 0.2s;" onclick="document.querySelector('.booking-summary-img').src=this.src" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='transparent'">
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Booking Form -->
    <div class="col-lg-5">
      <div class="booking-form-card">
        <div class="d-flex align-items-center gap-2 mb-4">
          <div style="width:40px;height:40px;background:var(--light-green);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
            📅
          </div>
          <div>
            <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin:0;">Confirm Your Booking</h5>
            <p style="font-size:0.8rem;color:#888;margin:0;">Fill in your travel details below</p>
          </div>
        </div>

        <form action="<?= base_url('/user/book/'.$package['id']) ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label-kerala">Traveler Name</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-user text-muted"></i>
              </span>
              <input type="text" class="form-control form-control-kerala" style="border-radius:0 8px 8px 0;"
                     value="<?= esc(session()->get('user_name')) ?>" readonly>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label-kerala">Travel Date <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-calendar-alt text-muted"></i>
              </span>
              <input type="date" name="booking_date" id="booking_date" class="form-control form-control-kerala"
                     style="border-radius:0 8px 8px 0;"
                     min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                     value="<?= old('booking_date') ?>" required>
            </div>
            <small class="text-muted" style="font-size:0.78rem;"><i class="fas fa-info-circle me-1"></i>Past dates are not allowed.</small>
          </div>

          <div class="mb-3">
            <label class="form-label-kerala">Number of Persons</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-users text-muted"></i>
              </span>
              <select name="persons" id="personsSelect" class="form-control form-control-kerala" style="border-radius:0 8px 8px 0;">
                <?php for ($i = 1; $i <= 20; $i++): ?>
                  <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'Person' : 'Persons' ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>

          <!-- Price Breakdown Box -->
          <div class="mb-3 price-breakdown-box" id="priceBreakdown">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="price-bd-label"><i class="fas fa-user me-1"></i>Per Person Rate</span>
              <span class="price-bd-value">₹<span id="perPersonRate"><?= number_format($package['price']) ?></span></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="price-bd-label"><i class="fas fa-times me-1"></i>Persons</span>
              <span class="price-bd-value" id="personsCount">1 Person</span>
            </div>
            <hr style="margin:8px 0;border-color:#d4edda;">
            <div class="d-flex justify-content-between align-items-center">
              <span style="font-weight:700;color:#2d6a4f;font-size:0.95rem;"><i class="fas fa-rupee-sign me-1"></i>Total Amount</span>
              <span class="price-total-highlight">₹<span id="totalPrice"><?= number_format($package['price']) ?></span></span>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label-kerala">Special Requirements</label>
            <textarea name="special_req" class="form-control form-control-kerala" rows="3"
                      placeholder="Any dietary preferences, accessibility needs, or special requests..."></textarea>
          </div>

          <!-- Payment Notice -->
          <div class="p-3 rounded-3 mb-4" style="background:#fff8e1;border:1px solid #ffe082;">
            <div class="d-flex align-items-center gap-2 mb-1">
              <i class="fas fa-money-bill-wave text-warning"></i>
              <strong style="font-size:0.875rem;color:#e65100;">Cash Payment Only</strong>
            </div>
            <p style="font-size:0.8rem;color:#795548;margin:0;line-height:1.6;">
              Please carry <strong>₹<span id="cashAmount"><?= number_format($package['price']) ?></span></strong> in cash on your travel date. Payment is collected by the tour guide at the start of the tour.
            </p>
          </div>

          <button type="submit" class="btn-book" style="font-size:1rem;padding:13px;">
            <i class="fas fa-calendar-check me-2"></i>Confirm Booking — ₹<span id="btnPrice"><?= number_format($package['price']) ?></span>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="text-center py-3 mt-4" style="background:white;border-top:1px solid #f0f0f0;">
  <p class="mb-0" style="font-size:0.78rem;color:#999;">Design and Developed by <strong style="color:var(--primary)">Neha And Lakshita</strong></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<script>
  var perPerson = <?= (int)$package['price'] ?>;

  function formatINR(num) {
    return num.toLocaleString('en-IN');
  }

  function updatePrice() {
    var persons = parseInt(document.getElementById('personsSelect').value);
    var total   = perPerson * persons;
    var formatted = formatINR(total);

    document.getElementById('personsCount').textContent  = persons + (persons === 1 ? ' Person' : ' Persons');
    document.getElementById('totalPrice').textContent    = formatted;
    document.getElementById('cashAmount').textContent    = formatted;
    document.getElementById('btnPrice').textContent      = formatted;
    document.getElementById('cardTotalPrice').textContent = formatted;
  }

  document.getElementById('personsSelect').addEventListener('change', updatePrice);
</script>

<style>
  .price-breakdown-box {
    background: linear-gradient(135deg, #f0faf4, #e8f5e9);
    border: 1.5px solid #b7dfc5;
    border-radius: 12px;
    padding: 14px 16px;
  }
  .price-bd-label {
    font-size: 0.83rem;
    color: #555;
  }
  .price-bd-value {
    font-size: 0.88rem;
    font-weight: 600;
    color: #333;
  }
  .price-total-highlight {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1b6b3a;
  }
</style>
</body>
</html>
