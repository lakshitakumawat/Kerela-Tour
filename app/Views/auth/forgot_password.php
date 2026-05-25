<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - Kerala Tours</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<div class="auth-page">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">

        <div class="text-center mb-4" style="position:relative;z-index:2">
          <a href="<?= base_url('/login') ?>" class="text-white text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i>Back to Login
          </a>
        </div>

        <div class="auth-card">
          <div class="auth-header">
            <div class="auth-icon">🔐</div>
            <h2>Forgot Password?</h2>
            <p>Enter your registered email and we'll send you a reset link</p>
          </div>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-kerala alert-danger alert-auto-dismiss">
              <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-kerala alert-success alert-auto-dismiss">
              <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            </div>
          <?php endif; ?>

          <form action="<?= base_url('/forgot-password') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-4">
              <label class="form-label-kerala">Email Address</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                  <i class="fas fa-envelope text-muted"></i>
                </span>
                <input type="email" name="email" class="form-control form-control-kerala"
                       style="border-radius:0 8px 8px 0;" placeholder="your@email.com" required>
              </div>
            </div>

            <button type="submit" class="btn-primary-kerala">
              <i class="fas fa-paper-plane me-2"></i>Send Reset Link
            </button>
          </form>

          <div class="auth-link">
            Remembered your password? <a href="<?= base_url('/login') ?>">Sign In</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
