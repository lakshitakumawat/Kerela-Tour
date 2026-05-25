<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Update — Kerala Tours</title>
<style>
  @media only screen and (max-width:600px){
    .main-table { width:100% !important; }
    .header-td  { padding:28px 18px 0 18px !important; }
    .ref-td     { padding:0 18px 22px 18px !important; }
    .body-td    { padding:20px 18px !important; }
    .footer-td  { padding:18px !important; }
    .two-col td { display:block !important; width:100% !important; box-sizing:border-box !important; }
    .hide-mob   { display:none !important; }
    .price-big  { font-size:22px !important; }
    .ref-num    { font-size:20px !important; letter-spacing:2px !important; }
    .cta-btn    { padding:13px 22px !important; font-size:14px !important; }
  }
</style>
</head>
<body style="margin:0;padding:0;background:#e8f5e9;font-family:Arial,sans-serif;">
<?php
  $isConfirmed = $status === 'confirmed';
  $headerGrad  = $isConfirmed
    ? 'linear-gradient(135deg,#145a32 0%,#27ae60 100%)'
    : 'linear-gradient(135deg,#78281f 0%,#e74c3c 100%)';
  $accentColor = $isConfirmed ? '#145a32' : '#922b21';
  $icon        = $isConfirmed ? '✅' : '❌';
  $headline    = $isConfirmed ? 'Booking Confirmed!' : 'Booking Cancelled';
  $subline     = $isConfirmed ? 'Get ready for your Kerala adventure! 🎊' : 'Your booking has been cancelled.';
  $statusLabel = $isConfirmed ? 'Confirmed' : 'Cancelled';
  $statusBg    = $isConfirmed ? '#e8f5e9' : '#fdedec';
  $statusFg    = $isConfirmed ? '#145a32' : '#922b21';
  $borderColor = $isConfirmed ? '#c8e6c9' : '#fadbd8';
  $cardBg      = $isConfirmed ? '#e8f5e9' : '#fdedec';
  $bodyBg      = $isConfirmed ? '#e8f5e9' : '#fdedec';
  $persons     = isset($persons) ? (int)$persons : 1;
  $total       = isset($total_amount) && $total_amount > 0 ? (float)$total_amount : ($price * $persons);
?>

<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?= $bodyBg ?>;padding:24px 0;">
<tr><td align="center">

  <table class="main-table" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;">

    <!-- ══ HEADER ══ -->
    <tr>
      <td class="header-td" style="background:<?= $headerGrad ?>;padding:36px 40px 0;text-align:center;border-radius:16px 16px 0 0;">
        <div style="display:inline-block;background:rgba(255,255,255,0.18);border-radius:50%;width:64px;height:64px;line-height:64px;font-size:28px;margin-bottom:12px;"><?= $icon ?></div>
        <h1 style="color:#ffffff;font-size:22px;font-weight:700;margin:0 0 6px;font-family:Arial,sans-serif;"><?= $headline ?></h1>
        <p style="color:rgba(255,255,255,0.85);font-size:13px;margin:0 0 28px;"><?= $subline ?></p>
      </td>
    </tr>

    <!-- ══ BOOKING REFERENCE ══ -->
    <tr>
      <td class="ref-td" style="background:<?= $headerGrad ?>;padding:0 40px 28px;text-align:center;">
        <div style="background:rgba(0,0,0,0.18);border-radius:12px;padding:14px 20px;display:inline-block;width:80%;max-width:340px;">
          <p style="color:rgba(255,255,255,0.75);font-size:10px;margin:0 0 4px;text-transform:uppercase;letter-spacing:3px;">Booking Reference</p>
          <p class="ref-num" style="color:#ffffff;font-size:24px;font-weight:700;margin:0;letter-spacing:4px;font-family:'Courier New',monospace;">
            #KT-<?= str_pad($booking_id, 5, '0', STR_PAD_LEFT) ?>
          </p>
        </div>
      </td>
    </tr>

    <!-- ══ BODY ══ -->
    <tr>
      <td class="body-td" style="background:#ffffff;padding:28px 40px;">

        <p style="color:#333;font-size:15px;line-height:1.7;margin:0 0 5px;">
          Dear <strong style="color:<?= $accentColor ?>;"><?= esc($user_name) ?></strong>,
        </p>
        <?php if ($isConfirmed): ?>
        <p style="color:#555;font-size:14px;line-height:1.7;margin:0 0 24px;">
          🎉 Your booking has been <strong>officially confirmed</strong> by our team. Pack your bags — your Kerala trip is on!
        </p>
        <?php else: ?>
        <p style="color:#555;font-size:14px;line-height:1.7;margin:0 0 24px;">
          We regret that your booking has been <strong>cancelled</strong>. If this was a mistake or you'd like to re-book, feel free to visit our website.
        </p>
        <?php endif; ?>

        <!-- Package Card -->
        <table width="100%" cellpadding="0" cellspacing="0" border="0"
               style="border:1px solid <?= $borderColor ?>;border-radius:10px;overflow:hidden;margin-bottom:22px;">
          <tr>
            <td style="background:<?= $cardBg ?>;padding:12px 18px;border-bottom:1px solid <?= $borderColor ?>;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0" class="two-col">
                <tr>
                  <td style="padding:0;">
                    <span style="background:<?= $accentColor ?>;color:#fff;font-size:11px;font-weight:700;padding:4px 12px;border-radius:20px;"><?= esc($location) ?></span>
                  </td>
                  <td style="text-align:right;padding:0;">
                    <span style="background:#f39c12;color:#fff;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;">₹<?= number_format($price) ?>/person</span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="background:#fff;padding:16px 18px;">
              <h3 style="color:#1a1a1a;font-size:16px;font-weight:700;margin:0 0 6px;"><?= esc($package_title) ?></h3>
              <p style="color:#777;font-size:13px;line-height:1.6;margin:0;"><?= esc(substr($package_desc, 0, 120)) ?>...</p>
            </td>
          </tr>
        </table>

        <!-- Booking Summary -->
        <p style="color:#1a1a1a;font-size:14px;font-weight:700;margin:0 0 12px;">📋 Booking Summary</p>
        <table width="100%" cellpadding="0" cellspacing="0" border="0"
               style="border:1px solid #e0e0e0;border-radius:10px;overflow:hidden;margin-bottom:20px;font-size:13px;">
          <?php
            $rows = [
              ['📍','Destination', esc($location),             '#fff'],
              ['⏱️','Duration',    esc($duration),              '#f9f9f9'],
              ['📅','Travel Date', date('d F Y', strtotime($travel_date)), '#fff'],
              ['👥','Persons',     $persons.($persons==1?' Person':' Persons'), '#f9f9f9'],
              ['💳','Payment',     'Cash on Arrival',           '#fff'],
              ['📊','Status',      '__status__',                '#f9f9f9'],
            ];
            foreach ($rows as $r):
          ?>
          <tr style="background:<?= $r[3] ?>;">
            <td style="padding:11px 14px;font-size:17px;width:32px;vertical-align:middle;"><?= $r[0] ?></td>
            <td class="hide-mob" style="padding:11px 6px;color:#888;width:110px;vertical-align:middle;"><?= $r[1] ?></td>
            <td style="padding:11px 14px;color:#333;font-weight:600;vertical-align:middle;">
              <?php if ($r[2]==='__status__'): ?>
                <span style="background:<?= $statusBg ?>;color:<?= $statusFg ?>;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;border:1px solid <?= $borderColor ?>;"><?= $statusLabel ?></span>
              <?php else: ?>
                <?= $r[2] ?>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <!-- Total Row -->
          <tr style="background:<?= $cardBg ?>;">
            <td style="padding:14px;font-size:17px;width:32px;vertical-align:middle;">💰</td>
            <td class="hide-mob" style="padding:14px 6px;color:<?= $accentColor ?>;font-weight:700;width:110px;vertical-align:middle;">Total Amount</td>
            <td style="padding:14px;vertical-align:middle;">
              <span class="price-big" style="color:<?= $accentColor ?>;font-size:20px;font-weight:800;">₹<?= number_format($total) ?></span><br>
              <small style="color:#666;font-size:11px;"><?= $persons ?> <?= $persons==1?'person':'persons' ?> × ₹<?= number_format($price) ?></small>
            </td>
          </tr>
        </table>

        <?php if ($isConfirmed): ?>
        <!-- Payment Reminder -->
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
          <tr>
            <td style="background:#fff8e1;border:1px solid #f5cba7;border-left:4px solid #f39c12;border-radius:8px;padding:14px 16px;">
              <p style="color:#c0392b;font-size:12px;font-weight:700;margin:0 0 6px;text-transform:uppercase;letter-spacing:0.5px;">💵 Cash Payment Instructions</p>
              <p style="color:#6d4c41;font-size:13px;line-height:1.6;margin:0;">
                Please carry <strong style="color:#c0392b;">₹<?= number_format($total) ?></strong> in cash
                (<?= $persons ?> person<?= $persons>1?'s':'' ?> × ₹<?= number_format($price) ?>).
                Payment collected by tour guide at the starting point.
              </p>
            </td>
          </tr>
        </table>
        <?php else: ?>
        <!-- Re-book suggestion -->
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
          <tr>
            <td style="background:#fff8e1;border:1px solid #f5cba7;border-left:4px solid #f39c12;border-radius:8px;padding:14px 16px;">
              <p style="color:#c0392b;font-size:12px;font-weight:700;margin:0 0 6px;text-transform:uppercase;letter-spacing:0.5px;">🔄 Want to Re-Book?</p>
              <p style="color:#6d4c41;font-size:13px;line-height:1.6;margin:0;">
                Browse our packages and make a new booking anytime. We'd love to have you explore Kerala!
              </p>
            </td>
          </tr>
        </table>
        <?php endif; ?>

        <!-- CTA -->
        <div style="text-align:center;margin:20px 0 8px;">
          <a class="cta-btn" href="<?= $base_url ?>user/dashboard"
             style="display:inline-block;background:<?= $headerGrad ?>;color:#fff;font-size:15px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:50px;">
            📂 View My Bookings
          </a>
        </div>
        <p style="text-align:center;color:#aaa;font-size:12px;margin:10px 0 0;">
          Need help? <a href="mailto:info@keralatour.online" style="color:<?= $accentColor ?>;text-decoration:none;">info@keralatour.online</a>
        </p>

      </td>
    </tr>

    <!-- ══ FOOTER ══ -->
    <tr>
      <td class="footer-td" style="background:#1a1a2e;padding:22px 40px;text-align:center;border-radius:0 0 16px 16px;">
        <p style="color:#fff;font-size:14px;font-weight:700;margin:0 0 6px;">🌴 Kerala Tours</p>
        <p style="color:rgba(255,255,255,0.4);font-size:11px;margin:0 0 4px;">© <?= date('Y') ?> Kerala Tours — All rights reserved.</p>
        <p style="color:rgba(255,255,255,0.3);font-size:10px;margin:0 0 6px;">MG Road, Kochi, Kerala 682035 | info@keralatour.online</p>
        <p style="color:rgba(255,255,255,0.2);font-size:10px;margin:0;">Design and Developed by <strong style="color:#f39c12;">Neha And Lakshita</strong></p>
      </td>
    </tr>

  </table>

</td></tr>
</table>
</body>
</html>
