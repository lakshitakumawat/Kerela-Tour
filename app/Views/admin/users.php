<?php
$pageTitle = 'Users';
$pageSubtitle = 'Manage registered users';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <div class="page-title">Registered Users</div>
    <div class="page-subtitle">All users who have signed up on Kerala Tours</div>
  </div>
  <span class="admin-badge green" style="padding:8px 16px;font-size:0.85rem;"><?= count($users) ?> Users</span>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="fas fa-users me-2"></i>User Accounts</h5>
  </div>
  <div class="admin-card-body p-0">
    <?php if (empty($users)): ?>
      <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <p>No registered users found.</p>
      </div>
    <?php else: ?>
      <?php $bookingModel = new \App\Models\BookingModel(); ?>
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>#</th>
              <th>User</th>
              <th>Email</th>
              <th>Mobile</th>
              <th>Address</th>
              <th>Bookings</th>
              <th>Joined</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $i => $user):
              $userBookings = $bookingModel->where('user_id', $user['id'])->countAllResults();
              $initial = strtoupper(substr($user['name'], 0, 1));
            ?>
              <tr>
                <td><strong><?= $i + 1 ?></strong></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <?php if (!empty($user['profile_image'])): ?>
                      <img src="<?= base_url($user['profile_image']) ?>" alt="avatar"
                           style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #e0e0e0;">
                    <?php else: ?>
                      <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#1a6b3c,#2ecc71);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.85rem;flex-shrink:0;">
                        <?= $initial ?>
                      </div>
                    <?php endif; ?>
                    <div>
                      <div style="font-weight:600;font-size:0.875rem;"><?= esc($user['name']) ?></div>
                    </div>
                  </div>
                </td>
                <td style="font-size:0.82rem;"><?= esc($user['email']) ?></td>
                <td style="font-size:0.82rem;"><?= $user['mobile'] ? esc($user['mobile']) : '<span class="text-muted">—</span>' ?></td>
                <td style="font-size:0.78rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                  <?= $user['address'] ? esc($user['address']) : '<span class="text-muted">—</span>' ?>
                </td>
                <td>
                  <span class="admin-badge <?= $userBookings > 0 ? 'green' : 'gray' ?>">
                    <?= $userBookings ?> booking<?= $userBookings !== 1 ? 's' : '' ?>
                  </span>
                </td>
                <td style="font-size:0.78rem;color:#888;white-space:nowrap;">
                  <?= $user['created_at'] ? date('d M Y', strtotime($user['created_at'])) : '—' ?>
                </td>
                <td><span class="admin-badge green">Active</span></td>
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
