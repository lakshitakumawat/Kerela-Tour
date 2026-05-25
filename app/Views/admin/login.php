<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal — Kerala Tours</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --green: #1a6b3c;
      --green-light: #22874d;
      --green-dark: #124d2b;
      --gold: #f4a61d;
      --bg: #f7f8fc;
      --white: #ffffff;
      --text: #1e2533;
      --muted: #6b7280;
      --border: #e5e7eb;
      --error: #ef4444;
      --shadow: 0 20px 60px rgba(0,0,0,0.12);
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: stretch;
    }

    /* ===== LEFT PANEL ===== */
    .left-panel {
      width: 48%;
      background: linear-gradient(145deg, #0d4a28 0%, #1a6b3c 40%, #22874d 70%, #1f7a45 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 60px 50px;
      position: relative;
      overflow: hidden;
    }

    .left-panel::before {
      content: '';
      position: absolute;
      top: -100px; right: -100px;
      width: 400px; height: 400px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
    }

    .left-panel::after {
      content: '';
      position: absolute;
      bottom: -80px; left: -80px;
      width: 300px; height: 300px;
      background: rgba(255,255,255,0.04);
      border-radius: 50%;
    }

    .left-dots {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
      background-size: 30px 30px;
    }

    .brand-area {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .brand-logo {
      width: 80px; height: 80px;
      background: rgba(255,255,255,0.15);
      border-radius: 20px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 28px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.2);
      font-size: 2rem;
    }

    .brand-area h1 {
      font-size: 2.2rem;
      font-weight: 800;
      color: white;
      line-height: 1.2;
      margin-bottom: 12px;
    }

    .brand-area h1 span {
      color: var(--gold);
    }

    .brand-area p {
      color: rgba(255,255,255,0.7);
      font-size: 1rem;
      line-height: 1.6;
      max-width: 320px;
    }

    .left-stats {
      display: flex;
      gap: 30px;
      margin-top: 50px;
      position: relative;
      z-index: 2;
    }

    .stat-item {
      text-align: center;
      padding: 18px 24px;
      background: rgba(255,255,255,0.1);
      border-radius: 14px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.15);
    }

    .stat-item .num {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--gold);
      display: block;
    }

    .stat-item .label {
      font-size: 0.72rem;
      color: rgba(255,255,255,0.6);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-top: 2px;
    }

    .left-features {
      margin-top: 40px;
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 340px;
    }

    .feature-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .feature-item:last-child { border-bottom: none; }

    .feature-icon {
      width: 32px; height: 32px;
      background: rgba(244,166,29,0.2);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      font-size: 0.85rem;
      color: var(--gold);
    }

    .feature-text {
      font-size: 0.85rem;
      color: rgba(255,255,255,0.75);
      font-weight: 400;
    }

    /* ===== RIGHT PANEL ===== */
    .right-panel {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px 50px;
      background: var(--white);
    }

    .login-box {
      width: 100%;
      max-width: 420px;
    }

    .login-header {
      margin-bottom: 36px;
    }

    .login-header .welcome-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(26,107,60,0.08);
      color: var(--green);
      font-size: 0.75rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 16px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .login-header h2 {
      font-size: 1.9rem;
      font-weight: 800;
      color: var(--text);
      line-height: 1.2;
      margin-bottom: 8px;
    }

    .login-header p {
      color: var(--muted);
      font-size: 0.9rem;
    }

    /* Alert */
    .alert-box {
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 24px;
      font-size: 0.85rem;
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .alert-box.error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    .alert-box i { margin-top: 1px; flex-shrink: 0; }

    /* Form */
    .form-group {
      margin-bottom: 22px;
    }

    .form-label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 8px;
    }

    .input-wrap {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 0.9rem;
      pointer-events: none;
    }

    .form-input {
      width: 100%;
      height: 48px;
      padding: 0 16px 0 42px;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-size: 0.9rem;
      font-family: 'Inter', sans-serif;
      color: var(--text);
      background: #fafafa;
      transition: all 0.2s;
      outline: none;
    }

    .form-input:focus {
      border-color: var(--green);
      background: white;
      box-shadow: 0 0 0 3px rgba(26,107,60,0.1);
    }

    .form-input::placeholder { color: #b0b7c3; }

    .eye-btn {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--muted);
      padding: 0;
      font-size: 0.9rem;
      transition: color 0.2s;
    }

    .eye-btn:hover { color: var(--green); }

    .form-hint {
      font-size: 0.75rem;
      color: var(--muted);
      margin-top: 6px;
    }

    /* Submit */
    .btn-login {
      width: 100%;
      height: 50px;
      background: linear-gradient(135deg, var(--green), var(--green-light));
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 0.95rem;
      font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s;
      margin-top: 8px;
      box-shadow: 0 4px 15px rgba(26,107,60,0.3);
    }

    .btn-login:hover {
      background: linear-gradient(135deg, var(--green-dark), var(--green));
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(26,107,60,0.4);
    }

    .btn-login:active { transform: translateY(0); }

    /* Back link */
    .back-link {
      text-align: center;
      margin-top: 28px;
    }

    .back-link a {
      font-size: 0.82rem;
      color: var(--muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color 0.2s;
    }

    .back-link a:hover { color: var(--green); }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 28px 0 20px;
    }

    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .divider span {
      font-size: 0.75rem;
      color: var(--muted);
    }

    .footer-credit {
      text-align: center;
      font-size: 0.72rem;
      color: #c4c9d4;
    }

    .footer-credit strong { color: var(--green); }

    /* Responsive */
    @media (max-width: 900px) {
      .left-panel { display: none; }
      .right-panel { padding: 40px 24px; }
      body { display: block; }
      .right-panel { min-height: 100vh; }
    }
  </style>
</head>
<body>

<!-- LEFT BRANDING PANEL -->
<div class="left-panel">
  <div class="left-dots"></div>

  <div class="brand-area">
    <div class="brand-logo">🌿</div>
    <h1>Kerala <span>Tours</span></h1>
    <p>Admin portal to manage packages, bookings, and guests — all in one place.</p>
  </div>

  <div class="left-stats">
    <div class="stat-item">
      <span class="num">50+</span>
      <span class="label">Packages</span>
    </div>
    <div class="stat-item">
      <span class="num">2K+</span>
      <span class="label">Bookings</span>
    </div>
    <div class="stat-item">
      <span class="num">98%</span>
      <span class="label">Satisfied</span>
    </div>
  </div>

  <div class="left-features">
    <div class="feature-item">
      <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
      <span class="feature-text">Real-time analytics & reports</span>
    </div>
    <div class="feature-item">
      <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
      <span class="feature-text">Manage bookings & confirmations</span>
    </div>
    <div class="feature-item">
      <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
      <span class="feature-text">Add & edit tour packages</span>
    </div>
    <div class="feature-item">
      <div class="feature-icon"><i class="fas fa-users"></i></div>
      <span class="feature-text">View & manage registered users</span>
    </div>
  </div>
</div>

<!-- RIGHT LOGIN PANEL -->
<div class="right-panel">
  <div class="login-box">
    <div class="login-header">
      <div class="welcome-tag"><i class="fas fa-shield-halved"></i> Admin Access</div>
      <h2>Welcome back</h2>
      <p>Sign in to your admin dashboard</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert-box error">
        <i class="fas fa-circle-exclamation"></i>
        <span><?= esc(session()->getFlashdata('error')) ?></span>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert-box error">
        <i class="fas fa-circle-exclamation"></i>
        <ul style="list-style:none;padding:0;margin:0;">
          <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('/admin/login') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <div class="input-wrap">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" name="email" class="form-input"
                 placeholder="Enter your admin email"
                 value="<?= old('email') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" id="admin_password" class="form-input"
                 placeholder="Enter your password" required>
          <button type="button" class="eye-btn" onclick="togglePwd()" title="Toggle visibility">
            <i class="fas fa-eye" id="pwd-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login">
        <i class="fas fa-right-to-bracket"></i>
        Sign In to Dashboard
      </button>
    </form>

    <div class="back-link">
      <a href="<?= base_url('/') ?>">
        <i class="fas fa-arrow-left"></i> Back to Website
      </a>
    </div>

    <div class="divider"><span>Kerala Tours Admin</span></div>

    <p class="footer-credit">Design &amp; Developed by <strong>Neha And Lakshita</strong></p>
  </div>
</div>

<script>
function togglePwd() {
  const input = document.getElementById('admin_password');
  const icon = document.getElementById('pwd-eye');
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
