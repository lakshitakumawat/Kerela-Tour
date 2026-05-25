<?php
$pageTitle = 'Tour Packages';
$pageSubtitle = 'Manage all tour packages';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <div class="page-title">Tour Packages</div>
    <div class="page-subtitle">Manage all available tour packages</div>
  </div>
  <a href="<?= base_url('/admin/add-package') ?>" class="btn-admin primary">
    <i class="fas fa-plus"></i> Add New Package
  </a>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="fas fa-list me-2"></i>All Packages (<?= count($packages) ?>)</h5>
    <div style="font-size:0.8rem;color:#888;">Total packages in the system</div>
  </div>
  <div class="admin-card-body p-0">
    <?php if (empty($packages)): ?>
      <div class="empty-state">
        <i class="fas fa-map-marked-alt"></i>
        <p>No packages found. <a href="<?= base_url('/admin/add-package') ?>">Add your first package</a></p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Package</th>
              <th>Location</th>
              <th>Price</th>
              <th>Duration</th>
              <th>Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($packages as $i => $pkg):
              $images = json_decode($pkg['images'] ?? '[]', true);
              $firstImg = !empty($images[0]) ? $images[0] : null;
              $locationIcons = ['Munnar'=>'🌿','Alleppey'=>'🚢','Wayanad'=>'🌲','Kochi'=>'⚓','Kovalam'=>'🏖️'];
              $icon = $locationIcons[$pkg['location']] ?? '📍';
            ?>
              <tr>
                <td><strong><?= $i + 1 ?></strong></td>
                <td>
                  <div style="max-width:220px;">
                    <div style="font-weight:600;font-size:0.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($pkg['title']) ?></div>
                    <div style="font-size:0.75rem;color:#888;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc(substr($pkg['description'], 0, 60)) ?>...</div>
                  </div>
                </td>
                <td>
                  <span class="admin-badge green"><?= $icon ?> <?= esc($pkg['location']) ?></span>
                </td>
                <td><strong>₹<?= number_format($pkg['price']) ?></strong></td>
                <td style="font-size:0.82rem;white-space:nowrap;"><?= esc($pkg['duration']) ?></td>
                <td>
                  <?php if ($firstImg): ?>
                    <img src="<?= esc($firstImg) ?>" alt="" style="width:55px;height:45px;object-fit:cover;border-radius:6px;"
                         onerror="this.style.display='none'">
                  <?php else: ?>
                    <div style="width:55px;height:45px;background:#f0f0f0;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">🏞️</div>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="d-flex gap-2">
                    <a href="<?= base_url('/admin/edit-package/'.$pkg['id']) ?>" class="btn-admin info" style="padding:6px 12px;font-size:0.78rem;" data-bs-toggle="tooltip" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?= base_url('/admin/delete-package/'.$pkg['id']) ?>" class="btn-admin danger confirm-delete" style="padding:6px 12px;font-size:0.78rem;" data-bs-toggle="tooltip" title="Delete">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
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
