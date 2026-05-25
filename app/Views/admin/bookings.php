<?php
$pageTitle = 'Bookings';
$pageSubtitle = 'Manage all tour bookings';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <div class="page-title">All Bookings</div>
    <div class="page-subtitle">Track and manage all tour bookings</div>
  </div>
</div>

<!-- Summary Stats -->
<?php
  $totalB = count($bookings);
  $pendingB = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
  $confirmedB = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
  $cancelledB = count(array_filter($bookings, fn($b) => $b['status'] === 'cancelled'));
?>
<div class="row g-3 mb-4">
  <div class="col-sm-3">
    <div style="background:white;border-radius:10px;padding:16px;box-shadow:0 2px 10px rgba(0,0,0,0.05);text-align:center;">
      <div style="font-size:1.6rem;font-weight:700;color:#333;"><?= $totalB ?></div>
      <div style="font-size:0.75rem;color:#888;">Total</div>
    </div>
  </div>
  <div class="col-sm-3">
    <div style="background:#fff8e1;border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:1.6rem;font-weight:700;color:#f57c00;"><?= $pendingB ?></div>
      <div style="font-size:0.75rem;color:#f57c00;">Pending</div>
    </div>
  </div>
  <div class="col-sm-3">
    <div style="background:#e8f5e9;border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:1.6rem;font-weight:700;color:#2e7d32;"><?= $confirmedB ?></div>
      <div style="font-size:0.75rem;color:#2e7d32;">Confirmed</div>
    </div>
  </div>
  <div class="col-sm-3">
    <div style="background:#ffebee;border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:1.6rem;font-weight:700;color:#c62828;"><?= $cancelledB ?></div>
      <div style="font-size:0.75rem;color:#c62828;">Cancelled</div>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="fas fa-calendar-alt me-2"></i>Booking Records</h5>
    <div style="font-size:0.8rem;color:#888;"><?= $totalB ?> total bookings</div>
  </div>
  <div class="admin-card-body p-0">
    <?php if (empty($bookings)): ?>
      <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <p>No bookings found.</p>
      </div>
    <?php else: ?>
      <?php
        $packageModel = new \App\Models\PackageModel();
        $userModel = new \App\Models\UserModel();
      ?>
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>#ID</th>
              <th>Traveler</th>
              <th>Package</th>
              <th>Location</th>
              <th>Travel Date</th>
              <th>Amount</th>
              <th>Booked On</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b):
              $pkg = $packageModel->find($b['package_id']);
              $usr = $userModel->find($b['user_id']);
              $statusCls = match($b['status']) {
                'confirmed' => 'green',
                'cancelled' => 'red',
                default => 'yellow'
              };
            ?>
              <tr>
                <td><strong>#<?= $b['id'] ?></strong></td>
                <td>
                  <div style="font-weight:600;font-size:0.875rem;"><?= esc($usr['name'] ?? 'Unknown') ?></div>
                  <div style="font-size:0.75rem;color:#888;"><?= esc($usr['email'] ?? '') ?></div>
                </td>
                <td>
                  <div style="max-width:160px;font-size:0.82rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <?= esc($pkg['title'] ?? 'N/A') ?>
                  </div>
                </td>
                <td>
                  <span class="admin-badge gray" style="font-size:0.72rem;"><?= esc($pkg['location'] ?? '—') ?></span>
                </td>
                <td style="white-space:nowrap;font-size:0.82rem;">
                  <?= date('d M Y', strtotime($b['booking_date'])) ?>
                </td>
                <td style="font-weight:700;white-space:nowrap;">
                  ₹<?= $pkg ? number_format($pkg['price']) : '—' ?>
                </td>
                <td style="font-size:0.78rem;color:#888;white-space:nowrap;">
                  <?= $b['created_at'] ? date('d M Y', strtotime($b['created_at'])) : '—' ?>
                </td>
                <td>
                  <span class="admin-badge <?= $statusCls ?>"><?= ucfirst($b['status']) ?></span>
                </td>
                <td>
                  <form action="<?= base_url('/admin/update-status/'.$b['id']) ?>" method="POST" class="d-flex gap-1 align-items-center">
                    <?= csrf_field() ?>
                    <select name="status" class="admin-form-control" style="width:auto;padding:5px 8px;font-size:0.78rem;border-radius:6px;">
                      <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                      <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                      <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn-admin primary" style="padding:5px 10px;font-size:0.75rem;">
                      <i class="fas fa-check"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php
$content = ob_get_clean();
echo view('layouts/admin_layout', compact('content', 'pageTitle', 'pageSubtitle'));
?>
