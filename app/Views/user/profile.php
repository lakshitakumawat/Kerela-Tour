<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - Kerala Tours</title>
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
    <a href="<?= base_url('/user/dashboard') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
      <i class="fas fa-arrow-left me-1"></i>Dashboard
    </a>
  </div>
</nav>

<div class="container py-4">

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-kerala alert-success alert-dismissible fade show alert-auto-dismiss mb-3">
      <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-kerala alert-danger alert-dismissible fade show mb-3">
      <ul class="mb-0 ps-3">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4 justify-content-center">
    <div class="col-lg-4">
      <div class="profile-card">
        <div class="profile-header">
          <div class="profile-avatar-wrap">
            <?php if (!empty($user['profile_image'])): ?>
              <img src="<?= base_url($user['profile_image']) ?>" alt="Profile" class="profile-avatar" id="profile_preview">
            <?php else: ?>
              <div id="profile_preview"
                   style="width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;font-size:2.5rem;font-weight:700;color:white;border:4px solid white;margin:0 auto;">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
              </div>
            <?php endif; ?>
            <label class="profile-avatar-edit" for="profile_image">
              <i class="fas fa-camera"></i>
            </label>
          </div>
          <h3><?= esc($user['name']) ?></h3>
          <span><?= esc($user['email']) ?></span>
        </div>
        <div class="profile-body">
          <div class="mb-3">
            <div class="d-flex align-items-center gap-2 mb-1">
              <i class="fas fa-envelope text-muted"></i>
              <small class="text-muted">Email (Cannot change)</small>
            </div>
            <p class="mb-0 fw-600" style="font-size:0.9rem;color:#555;"><?= esc($user['email']) ?></p>
          </div>
          <div class="mb-3">
            <div class="d-flex align-items-center gap-2 mb-1">
              <i class="fas fa-phone text-muted"></i>
              <small class="text-muted">Mobile</small>
            </div>
            <p class="mb-0" style="font-size:0.9rem;color:#555;"><?= !empty($user['mobile']) ? esc($user['mobile']) : '<span class="text-muted fst-italic">Not set</span>' ?></p>
          </div>
          <div>
            <div class="d-flex align-items-center gap-2 mb-1">
              <i class="fas fa-map-marker-alt text-muted"></i>
              <small class="text-muted">Address</small>
            </div>
            <p class="mb-0" style="font-size:0.9rem;color:#555;"><?= !empty($user['address']) ? esc($user['address']) : '<span class="text-muted fst-italic">Not set</span>' ?></p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="booking-form-card">
        <h5 style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:25px;">
          <i class="fas fa-user-edit me-2 text-primary"></i>Edit Profile
        </h5>

        <form action="<?= base_url('/user/profile') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label-kerala">Full Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-user text-muted"></i>
              </span>
              <input type="text" name="name" class="form-control form-control-kerala"
                     style="border-radius:0 8px 8px 0;"
                     value="<?= esc(old('name', $user['name'])) ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label-kerala">Email Address</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-envelope text-muted"></i>
              </span>
              <input type="email" class="form-control form-control-kerala"
                     style="border-radius:0 8px 8px 0;background:#f9f9f9;cursor:not-allowed;"
                     value="<?= esc($user['email']) ?>" readonly disabled>
            </div>
            <small class="text-muted" style="font-size:0.78rem;"><i class="fas fa-lock me-1"></i>Email cannot be changed</small>
          </div>

          <div class="mb-3">
            <label class="form-label-kerala">Mobile Number</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                <i class="fas fa-phone text-muted"></i>
              </span>
              <input type="tel" name="mobile" class="form-control form-control-kerala"
                     style="border-radius:0 8px 8px 0;" placeholder="10-digit mobile number"
                     pattern="[0-9]{10}" value="<?= esc(old('mobile', $user['mobile'] ?? '')) ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label-kerala">Address</label>
            <textarea name="address" class="form-control form-control-kerala" rows="3"
                      placeholder="Your full address"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label-kerala">Profile Photo</label>
            <div class="d-flex align-items-center gap-3">
              <?php if (!empty($user['profile_image'])): ?>
                <img src="<?= base_url($user['profile_image']) ?>" alt="current" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:3px solid var(--primary);">
              <?php else: ?>
                <div style="width:60px;height:60px;border-radius:50%;background:var(--light-green);display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;color:var(--primary);">
                  <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
              <?php endif; ?>
              <div>
                <label for="profile_image" class="btn btn-sm btn-outline-secondary rounded-pill" style="cursor:pointer;">
                  <i class="fas fa-upload me-1"></i>Upload Photo
                </label>
                <input type="file" name="profile_image" id="profile_image" accept="image/*" class="d-none"
                       onchange="previewImage(this)">
                <small class="d-block text-muted mt-1" style="font-size:0.75rem;">JPG, PNG, GIF up to 1MB</small>
              </div>
            </div>
          </div>

          <button type="submit" class="btn-primary-kerala">
            <i class="fas fa-save me-2"></i>Save Changes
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
function previewImage(input) {
  const preview = document.getElementById('profile_preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      if (preview.tagName === 'IMG') {
        preview.src = e.target.result;
      } else {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'profile-avatar';
        img.id = 'profile_preview';
        preview.replaceWith(img);
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</body>
</html>
