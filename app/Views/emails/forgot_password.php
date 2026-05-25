<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Your Password — Kerala Tours</title>
<style>
  @media only screen and (max-width:600px){
    .outer-wrap{padding:10px 0 !important;}
    .main-table{width:100% !important;border-radius:0 !important;}
    .header-pad{padding:28px 20px 22px !important;}
    .body-pad{padding:16px 16px 28px !important;}
    .footer-pad{padding:18px 16px !important;}
    .cta-btn{padding:13px 22px !important;font-size:14px !important;}
  }
</style>
</head>
<body style="margin:0;padding:0;background:#f0f4f0;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" class="outer-wrap" style="background:#f0f4f0;padding:30px 0;">
  <tr>
    <td align="center">
      <table class="main-table" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.10);">

        <!-- HEADER -->
        <tr>
          <td class="header-pad" style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);padding:40px 40px 30px;text-align:center;">
            <div style="margin-bottom:16px;">
              <div style="display:inline-block;background:rgba(255,255,255,0.1);border-radius:16px;width:70px;height:70px;line-height:70px;font-size:32px;text-align:center;">🔐</div>
            </div>
            <h1 style="color:#ffffff;font-size:22px;font-weight:700;margin:0 0 6px;">Kerala Tours</h1>
            <p style="color:rgba(255,255,255,0.5);font-size:13px;margin:0;letter-spacing:2px;text-transform:uppercase;">Password Reset Request</p>
            <div style="margin-top:25px;overflow:hidden;line-height:0;">
              <svg viewBox="0 0 600 40" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;">
                <path d="M0,20 C150,40 450,0 600,20 L600,40 L0,40 Z" fill="#ffffff"/>
              </svg>
            </div>
          </td>
        </tr>

        <!-- BODY -->
        <tr>
          <td class="body-pad" style="padding:10px 40px 35px;">

            <div style="text-align:center;margin-bottom:28px;">
              <div style="font-size:48px;margin-bottom:12px;">🔑</div>
              <h2 style="color:#1a1a2e;font-size:22px;font-weight:700;margin:0 0 8px;">Reset Your Password</h2>
              <p style="color:#888;font-size:14px;margin:0;">We received a request to reset your account password</p>
            </div>

            <p style="color:#444;font-size:15px;line-height:1.8;margin:0 0 8px;">
              Hi <strong style="color:#1a6b3c;"><?= esc($name) ?></strong>,
            </p>
            <p style="color:#555;font-size:14px;line-height:1.8;margin:0 0 24px;">
              We received a request to reset the password for your Kerala Tours account associated with <strong><?= esc($email) ?></strong>. Click the button below to set a new password.
            </p>

            <!-- Alert box -->
            <div style="background:#fff8e1;border:1px solid #ffe082;border-radius:10px;padding:14px 18px;margin-bottom:24px;">
              <p style="color:#e65100;font-size:13px;margin:0;line-height:1.7;">
                ⏰ <strong>This reset link will expire in 30 minutes.</strong> If you didn't request this, you can safely ignore this email — your password will remain unchanged.
              </p>
            </div>

            <!-- CTA Button -->
            <div style="text-align:center;margin:28px 0;">
              <a href="<?= $reset_url ?>"
                 style="display:inline-block;background:linear-gradient(135deg,#1a6b3c,#2ecc71);color:#ffffff;font-size:16px;font-weight:700;text-decoration:none;padding:15px 45px;border-radius:50px;box-shadow:0 6px 20px rgba(26,107,60,0.35);">
                🔓 Reset My Password
              </a>
            </div>

            <!-- Manual link fallback -->
            <div style="background:#f8f9fa;border-radius:10px;padding:16px 18px;margin-bottom:24px;">
              <p style="color:#888;font-size:12px;margin:0 0 8px;text-transform:uppercase;letter-spacing:1px;font-weight:600;">Or copy this link into your browser:</p>
              <p style="color:#1a6b3c;font-size:12px;margin:0;word-break:break-all;font-family:monospace;"><?= $reset_url ?></p>
            </div>

            <!-- Token expiry info -->
            <p style="color:#aaa;font-size:12px;line-height:1.7;margin:0;">
              This link expires at <strong style="color:#555;"><?= $expires_at ?></strong>. After that, you'll need to request a new reset link.
            </p>

            <hr style="border:none;border-top:2px solid #f0f0f0;margin:24px 0 20px;">

            <p style="color:#aaa;font-size:12px;line-height:1.7;margin:0;">
              🛡️ For your security, never share this link with anyone. Kerala Tours will never ask for your password via email.
            </p>
          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td class="footer-pad" style="background:#1a1a2e;padding:24px 40px;text-align:center;">
            <p style="color:rgba(255,255,255,0.5);font-size:12px;margin:0 0 6px;">
              © <?= date('Y') ?> Kerala Tours — All rights reserved.
            </p>
            <p style="color:rgba(255,255,255,0.3);font-size:11px;margin:0;">
              MG Road, Kochi, Kerala 682035 | info@keralatour.online
            </p>
            <p style="color:rgba(255,255,255,0.25);font-size:10px;margin:10px 0 0;">
              Design and Developed by <strong style="color:#f4a61d;">Neha And Lakshita</strong>
            </p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
