<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome to Kerala Tours</title>
<style>
  @media only screen and (max-width:600px){
    .outer-wrap{padding:10px 0 !important;}
    .main-table{width:100% !important;border-radius:0 !important;}
    .header-pad{padding:28px 20px 22px !important;}
    .body-pad{padding:16px 16px 28px !important;}
    .footer-pad{padding:18px 16px !important;}
    .dest-td{display:block !important;width:100% !important;padding:4px 0 !important;}
  }
</style>
</head>
<body style="margin:0;padding:0;background:#f0f4f0;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" class="outer-wrap" style="background:#f0f4f0;padding:30px 0;">
  <tr>
    <td align="center">
      <table class="main-table" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.10);">

        <!-- HEADER BANNER -->
        <tr>
          <td class="header-pad" style="background:linear-gradient(135deg,#1a6b3c 0%,#2ecc71 100%);padding:40px 40px 30px;text-align:center;">
            <!-- Logo -->
            <div style="margin-bottom:16px;">
              <div style="display:inline-block;background:rgba(255,255,255,0.2);border-radius:50%;width:70px;height:70px;line-height:70px;font-size:34px;text-align:center;">🌴</div>
            </div>
            <h1 style="color:#ffffff;font-size:28px;font-weight:700;margin:0 0 6px;letter-spacing:-0.5px;">Kerala Tours</h1>
            <p style="color:rgba(255,255,255,0.85);font-size:13px;margin:0;letter-spacing:2px;text-transform:uppercase;">God's Own Country</p>

            <!-- Wave divider -->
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

            <!-- Welcome emoji & heading -->
            <div style="text-align:center;margin-bottom:28px;">
              <div style="font-size:50px;margin-bottom:12px;">🎉</div>
              <h2 style="color:#1a1a2e;font-size:24px;font-weight:700;margin:0 0 8px;">Welcome Aboard, <?= esc($name) ?>!</h2>
              <p style="color:#888;font-size:15px;margin:0;">Your Kerala adventure begins today</p>
            </div>

            <!-- Greeting text -->
            <p style="color:#444;font-size:15px;line-height:1.8;margin:0 0 20px;">
              Namaskaram! 🙏 We're absolutely thrilled to have you join the <strong style="color:#1a6b3c;">Kerala Tours</strong> family. Get ready to explore the breathtaking beauty of God's Own Country.
            </p>

            <!-- Divider -->
            <hr style="border:none;border-top:2px solid #f0f0f0;margin:20px 0;">

            <!-- Account info box -->
            <div style="background:#f8fff9;border:1px solid #c8e6c9;border-radius:12px;padding:20px 24px;margin-bottom:24px;">
              <h3 style="color:#1a6b3c;font-size:14px;font-weight:700;margin:0 0 14px;text-transform:uppercase;letter-spacing:1px;">
                📋 Your Account Details
              </h3>
              <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td style="padding:6px 0;">
                    <span style="color:#888;font-size:13px;">Full Name</span>
                  </td>
                  <td style="padding:6px 0;text-align:right;">
                    <strong style="color:#333;font-size:14px;"><?= esc($name) ?></strong>
                  </td>
                </tr>
                <tr>
                  <td colspan="2"><div style="border-top:1px solid #e8f5e9;margin:2px 0;"></div></td>
                </tr>
                <tr>
                  <td style="padding:6px 0;">
                    <span style="color:#888;font-size:13px;">Email Address</span>
                  </td>
                  <td style="padding:6px 0;text-align:right;">
                    <strong style="color:#333;font-size:14px;"><?= esc($email) ?></strong>
                  </td>
                </tr>
                <tr>
                  <td colspan="2"><div style="border-top:1px solid #e8f5e9;margin:2px 0;"></div></td>
                </tr>
                <tr>
                  <td style="padding:6px 0;">
                    <span style="color:#888;font-size:13px;">Member Since</span>
                  </td>
                  <td style="padding:6px 0;text-align:right;">
                    <strong style="color:#333;font-size:14px;"><?= date('d F Y') ?></strong>
                  </td>
                </tr>
              </table>
            </div>

            <!-- What you can do -->
            <h3 style="color:#1a1a2e;font-size:16px;font-weight:700;margin:0 0 16px;">✨ What You Can Do Now:</h3>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
              <?php
                $features = [
                  ['🏝️', 'Explore 15+ curated tour packages', 'From hill stations to beaches'],
                  ['📅', 'Book your dream Kerala tour', 'Cash payment on arrival — super easy'],
                  ['🗂️', 'Track all your bookings', 'Manage from your personal dashboard'],
                  ['👤', 'Customize your profile', 'Add photo, mobile & address'],
                ];
                foreach ($features as $f):
              ?>
              <tr>
                <td style="padding:8px 0;vertical-align:top;width:36px;">
                  <div style="background:#e8f5e9;border-radius:8px;width:36px;height:36px;text-align:center;line-height:36px;font-size:18px;"><?= $f[0] ?></div>
                </td>
                <td style="padding:8px 0 8px 12px;vertical-align:top;">
                  <strong style="color:#333;font-size:14px;display:block;"><?= $f[1] ?></strong>
                  <span style="color:#888;font-size:12px;"><?= $f[2] ?></span>
                </td>
              </tr>
              <?php endforeach; ?>
            </table>

            <!-- CTA Button -->
            <div style="text-align:center;margin:28px 0;">
              <a href="<?= $base_url ?>"
                 style="display:inline-block;background:linear-gradient(135deg,#1a6b3c,#2ecc71);color:#ffffff;font-size:16px;font-weight:700;text-decoration:none;padding:14px 40px;border-radius:50px;box-shadow:0 6px 20px rgba(26,107,60,0.35);">
                🌴 Start Exploring Kerala
              </a>
            </div>

            <!-- Popular destinations preview -->
            <div style="text-align:center;margin-bottom:10px;">
              <p style="color:#888;font-size:13px;margin:0 0 14px;font-weight:600;text-transform:uppercase;letter-spacing:1px;">🗺️ Our Top Destinations</p>
              <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <?php
                    $destinations = ['🌿 Munnar','🚢 Alleppey','🌲 Wayanad','⚓ Kochi','🏖️ Kovalam'];
                    foreach ($destinations as $d):
                  ?>
                  <td style="padding:4px;text-align:center;">
                    <div style="background:#f0f9f3;border:1px solid #c8e6c9;border-radius:20px;padding:6px 8px;font-size:11px;color:#1a6b3c;font-weight:600;white-space:nowrap;">
                      <?= $d ?>
                    </div>
                  </td>
                  <?php endforeach; ?>
                </tr>
              </table>
            </div>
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
