<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Kerala Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<div class="auth-page">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">

        <div class="text-center mb-4 position-relative" style="z-index:2">
          <a href="<?= base_url('/') ?>" class="text-white text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Back to Home
          </a>
        </div>

        <div class="auth-card">
          <div class="auth-header">
            <div class="auth-icon">✨</div>
            <h2>Create Account</h2>
            <p>Join Kerala Tours for an unforgettable experience</p>
          </div>

          <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-kerala alert-danger">
              <ul class="mb-0 ps-3">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                  <li><?= esc($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="<?= base_url('/register') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label-kerala">Full Name <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                    <i class="fas fa-user text-muted"></i>
                  </span>
                  <input type="text" name="name" class="form-control form-control-kerala"
                         style="border-radius:0 8px 8px 0;" placeholder="Your full name"
                         value="<?= old('name') ?>" required>
                </div>
              </div>

              <div class="col-12">
                <label class="form-label-kerala">Email Address <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                    <i class="fas fa-envelope text-muted"></i>
                  </span>
                  <input type="email" name="email" class="form-control form-control-kerala"
                         style="border-radius:0 8px 8px 0;" placeholder="your@email.com"
                         value="<?= old('email') ?>" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label-kerala">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                    <i class="fas fa-lock text-muted"></i>
                  </span>
                  <input type="password" name="password" id="password" class="form-control form-control-kerala"
                         style="border-radius:0 8px 8px 0;" placeholder="Min 6 chars" required>
                  <button type="button" class="input-group-text bg-light border-0" style="border-radius:0 8px 8px 0;"
                          onclick="togglePwd('password', this)">
                    <i class="fas fa-eye text-muted"></i>
                  </button>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label-kerala">Confirm Password <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                    <i class="fas fa-lock text-muted"></i>
                  </span>
                  <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-kerala"
                         style="border-radius:0 8px 8px 0;" placeholder="Repeat password" required>
                  <button type="button" class="input-group-text bg-light border-0" style="border-radius:0 8px 8px 0;"
                          onclick="togglePwd('confirm_password', this)">
                    <i class="fas fa-eye text-muted"></i>
                  </button>
                </div>
              </div>

              <div class="col-12">
                <label class="form-label-kerala">Mobile Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                    <i class="fas fa-phone text-muted"></i>
                  </span>
                  <input type="tel" name="mobile" class="form-control form-control-kerala"
                         style="border-radius:0 8px 8px 0;" placeholder="10-digit mobile number"
                         pattern="[0-9]{10}" value="<?= old('mobile') ?>">
                </div>
              </div>

              <div class="col-12">
                <label class="form-label-kerala">Address</label>
                <textarea name="address" class="form-control form-control-kerala" rows="2"
                          placeholder="Your address (optional)"><?= old('address') ?></textarea>
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="terms" required>
                  <label class="form-check-label text-muted" for="terms" style="font-size:0.85rem;">
                    I agree to the <a href="#" style="color:var(--primary)">Terms of Service</a> and <a href="#" style="color:var(--primary)">Privacy Policy</a>
                  </label>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn-primary-kerala">
                  <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
              </div>
            </div>
          </form>

          <div class="auth-link">
            Already have an account? <a href="<?= base_url('/login') ?>">Sign In</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
function togglePwd(id, btn) {
  const input = document.getElementById(id);
  const icon = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}
</script>
</body>
</html>
