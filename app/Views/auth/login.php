<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Kerala Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<div class="auth-page">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">

        <!-- Back to Home -->
        <div class="text-center mb-4 position-relative" style="z-index:2">
          <a href="<?= base_url('/') ?>" class="text-white text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Back to Home
          </a>
        </div>

        <div class="auth-card">
          <div class="auth-header">
            <div class="auth-icon">🌴</div>
            <h2>Welcome Back!</h2>
            <p>Sign in to your Kerala Tours account</p>
          </div>

          <!-- Alerts -->
          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-kerala alert-danger alert-dismissible fade show alert-auto-dismiss">
              <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
              <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-kerala alert-success alert-dismissible fade show alert-auto-dismiss">
              <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
              <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-kerala alert-danger">
              <ul class="mb-0 ps-3">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                  <li><?= esc($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="<?= base_url('/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label class="form-label-kerala">Email Address</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                  <i class="fas fa-envelope text-muted"></i>
                </span>
                <input type="email" name="email" class="form-control form-control-kerala"
                       style="border-radius:0 8px 8px 0;"
                       placeholder="your@email.com"
                       value="<?= old('email') ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label-kerala">Password</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                  <i class="fas fa-lock text-muted"></i>
                </span>
                <input type="password" name="password" id="password" class="form-control form-control-kerala"
                       style="border-radius:0 8px 8px 0;" placeholder="••••••••" required>
                <button type="button" class="input-group-text bg-light border-0" style="border-radius:0 8px 8px 0;"
                        onclick="togglePwd('password', this)">
                  <i class="fas fa-eye text-muted"></i>
                </button>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:0.85rem;">Remember me</label>
              </div>
              <a href="<?= base_url('/forgot-password') ?>" class="text-decoration-none" style="font-size:0.85rem;color:var(--primary);">
                Forgot Password?
              </a>
            </div>

            <button type="submit" class="btn-primary-kerala">
              <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>
          </form>

          <div class="auth-link">
            Don't have an account? <a href="<?= base_url('/register') ?>">Create one free</a>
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
