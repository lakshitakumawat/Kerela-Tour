<?php
$pageTitle = 'Dashboard';
$pageSubtitle = 'Overview of Kerala Tours';
ob_start();
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card green">
      <div class="admin-stat-icon green"><i class="fas fa-calendar-check"></i></div>
      <div class="admin-stat-info">
        <div class="count" data-count="<?= $total_bookings ?>"><?= $total_bookings ?></div>
        <div class="label">Total Bookings</div>
        <div class="trend"><i class="fas fa-arrow-up me-1"></i>All time</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card blue">
      <div class="admin-stat-icon blue"><i class="fas fa-check-double"></i></div>
      <div class="admin-stat-info">
        <div class="count" data-count="<?= $active_bookings ?>"><?= $active_bookings ?></div>
        <div class="label">Confirmed Bookings</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card red">
      <div class="admin-stat-icon red"><i class="fas fa-times-circle"></i></div>
      <div class="admin-stat-info">
        <div class="count" data-count="<?= $cancelled_bookings ?>"><?= $cancelled_bookings ?></div>
        <div class="label">Cancelled Bookings</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card yellow">
      <div class="admin-stat-icon yellow"><i class="fas fa-users"></i></div>
      <div class="admin-stat-info">
        <div class="count" data-count="<?= $users ?>"><?= $users ?></div>
        <div class="label">Registered Users</div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
      </div>
      <div class="admin-card-body">
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= base_url('/admin/add-package') ?>" class="btn-admin primary">
            <i class="fas fa-plus"></i> Add Package
          </a>
          <a href="<?= base_url('/admin/packages') ?>" class="btn-admin outline">
            <i class="fas fa-map-marked-alt"></i> View Packages
          </a>
          <a href="<?= base_url('/admin/bookings') ?>" class="btn-admin info">
            <i class="fas fa-list-alt"></i> All Bookings
          </a>
          <a href="<?= base_url('/admin/users') ?>" class="btn-admin" style="background:#f3e5f5;color:#6a1b9a;">
            <i class="fas fa-users"></i> View Users
          </a>
          <a href="<?= base_url('/') ?>" class="btn-admin" style="background:#e0f7fa;color:#00695c;" target="_blank">
            <i class="fas fa-globe"></i> Visit Website
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Activity -->
<div class="row g-3">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="fas fa-calendar-alt me-2 text-primary"></i>Recent Bookings</h5>
        <a href="<?= base_url('/admin/bookings') ?>" class="btn-admin outline" style="padding:5px 14px;font-size:0.78rem;">View All</a>
      </div>
      <div class="admin-card-body p-0">
        <?php
          $bookingModel = new \App\Models\BookingModel();
          $packageModel = new \App\Models\PackageModel();
          $userModel = new \App\Models\UserModel();
          $recentBookings = $bookingModel->orderBy('created_at', 'DESC')->limit(8)->findAll();
        ?>
        <?php if (empty($recentBookings)): ?>
          <div class="empty-state p-4">
            <i class="fas fa-calendar-times"></i>
            <p>No bookings yet.</p>
          </div>
        <?php else: ?>
          <table class="admin-table">
            <thead>
              <tr>
                <th>#ID</th>
                <th>Traveler</th>
                <th>Package</th>
                <th>Travel Date</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentBookings as $b):
                $pkg = $packageModel->find($b['package_id']);
                $usr = $userModel->find($b['user_id']);
              ?>
                <tr>
                  <td><strong>#<?= $b['id'] ?></strong></td>
                  <td><?= esc($usr['name'] ?? 'N/A') ?></td>
                  <td>
                    <span style="max-width:180px;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                      <?= esc($pkg['title'] ?? 'N/A') ?>
                    </span>
                  </td>
                  <td><?= date('d M Y', strtotime($b['booking_date'])) ?></td>
                  <td>₹<?= $pkg ? number_format($pkg['price']) : '—' ?></td>
                  <td>
                    <?php
                      $cls = match($b['status']) {
                        'confirmed' => 'green',
                        'cancelled' => 'red',
                        default => 'yellow'
                      };
                    ?>
                    <span class="admin-badge <?= $cls ?>"><?= ucfirst($b['status']) ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="admin-card mb-3">
      <div class="admin-card-header">
        <h5><i class="fas fa-map-pin me-2 text-success"></i>Destinations</h5>
      </div>
      <div class="admin-card-body">
        <?php
          $locations = ['Munnar'=>'🌿','Alleppey'=>'🚢','Wayanad'=>'🌲','Kochi'=>'⚓','Kovalam'=>'🏖️'];
          foreach ($locations as $loc => $icon):
            $count = $packageModel->where('location', $loc)->countAllResults();
        ?>
          <div class="d-flex align-items-center justify-content-between mb-2 pb-2" style="border-bottom:1px solid #f5f5f5;">
            <div class="d-flex align-items-center gap-2">
              <span style="font-size:1.2rem;"><?= $icon ?></span>
              <span style="font-size:0.875rem;font-weight:500;"><?= $loc ?></span>
            </div>
            <span class="admin-badge green"><?= $count ?> pkg</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="fas fa-info-circle me-2 text-info"></i>System Info</h5>
      </div>
      <div class="admin-card-body">
        <div class="d-flex justify-content-between mb-2" style="font-size:0.82rem;">
          <span class="text-muted">Total Packages</span>
          <strong><?= $packageModel->countAll() ?></strong>
        </div>
        <div class="d-flex justify-content-between mb-2" style="font-size:0.82rem;">
          <span class="text-muted">Pending Bookings</span>
          <strong><?= $bookingModel->where('status','pending')->countAllResults() ?></strong>
        </div>
        <div class="d-flex justify-content-between mb-2" style="font-size:0.82rem;">
          <span class="text-muted">Today's Date</span>
          <strong><?= date('d M Y') ?></strong>
        </div>
        <div class="d-flex justify-content-between" style="font-size:0.82rem;">
          <span class="text-muted">Framework</span>
          <strong>CodeIgniter 4</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
echo view('layouts/admin_layout', compact('content', 'pageTitle', 'pageSubtitle'));
?>
