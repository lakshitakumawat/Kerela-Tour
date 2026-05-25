<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - Kerala Tours</title>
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
            <div class="auth-icon">🔓</div>
            <h2>Set New Password</h2>
            <p>Create a strong password for your account</p>
          </div>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-kerala alert-danger alert-auto-dismiss">
              <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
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

          <form action="<?= base_url('/reset-password/' . $token) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label class="form-label-kerala">New Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                  <i class="fas fa-lock text-muted"></i>
                </span>
                <input type="password" name="password" id="password" class="form-control form-control-kerala"
                       style="border-radius:0 8px 8px 0;" placeholder="Min 6 characters" required minlength="6">
                <button type="button" class="input-group-text bg-light border-0" style="border-radius:0 8px 8px 0;"
                        onclick="togglePwd('password', this)">
                  <i class="fas fa-eye text-muted"></i>
                </button>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label-kerala">Confirm New Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-light border-0" style="border-radius:8px 0 0 8px;">
                  <i class="fas fa-lock text-muted"></i>
                </span>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-kerala"
                       style="border-radius:0 8px 8px 0;" placeholder="Repeat new password" required>
                <button type="button" class="input-group-text bg-light border-0" style="border-radius:0 8px 8px 0;"
                        onclick="togglePwd('confirm_password', this)">
                  <i class="fas fa-eye text-muted"></i>
                </button>
              </div>
            </div>

            <!-- Password strength hints -->
            <div class="p-3 rounded-3 mb-4" style="background:#f8f9fa;font-size:0.8rem;color:#777;">
              <strong>Password tips:</strong>
              <ul class="mb-0 mt-1 ps-3">
                <li>At least 6 characters long</li>
                <li>Mix letters, numbers & symbols</li>
              </ul>
            </div>

            <button type="submit" class="btn-primary-kerala">
              <i class="fas fa-save me-2"></i>Save New Password
            </button>
          </form>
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
