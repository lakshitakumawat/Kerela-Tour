<?php
$pageTitle = 'Edit Package';
$pageSubtitle = 'Update tour package details';
ob_start();
$images = json_decode($package['images'] ?? '[]', true);
?>

<div class="admin-breadcrumb">
  <a href="<?= base_url('/admin/packages') ?>">Packages</a>
  <span class="sep">/</span>
  <span>Edit: <?= esc($package['title']) ?></span>
</div>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="fas fa-edit me-2 text-primary"></i>Edit Tour Package</h5>
        <span class="admin-badge gray">ID #<?= $package['id'] ?></span>
      </div>
      <div class="admin-card-body">
        <form action="<?= base_url('/admin/edit-package/'.$package['id']) ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <div class="row g-3">
            <div class="col-md-8">
              <div class="admin-form-group">
                <label class="admin-form-label">Package Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="admin-form-control"
                       value="<?= esc(old('title', $package['title'])) ?>" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Location <span class="text-danger">*</span></label>
                <select name="location" class="admin-form-control" required>
                  <?php
                    $locs = ['Munnar','Alleppey','Wayanad','Kochi','Kovalam'];
                    foreach ($locs as $l):
                      $sel = (old('location', $package['location']) === $l) ? 'selected' : '';
                  ?>
                    <option value="<?= $l ?>" <?= $sel ?>><?= $l ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="col-12">
              <div class="admin-form-group">
                <label class="admin-form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" class="admin-form-control" rows="4" required><?= esc(old('description', $package['description'])) ?></textarea>
              </div>
            </div>

            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Price (₹) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:#f5f7fa;border:2px solid #e8ecf0;border-right:0;border-radius:8px 0 0 8px;font-weight:600;">₹</span>
                  <input type="number" name="price" class="admin-form-control" style="border-radius:0 8px 8px 0;"
                         value="<?= esc(old('price', $package['price'])) ?>" min="0" step="0.01" required>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Duration <span class="text-danger">*</span></label>
                <input type="text" name="duration" class="admin-form-control"
                       value="<?= esc(old('duration', $package['duration'])) ?>" required>
              </div>
            </div>

            <!-- Current Images -->
            <?php if (!empty($images)): ?>
              <div class="col-12">
                <div class="admin-form-group">
                  <label class="admin-form-label">Current Images</label>
                  <div class="img-preview-grid">
                    <?php foreach ($images as $img): ?>
                      <div class="img-preview-item">
                        <img src="<?= esc($img) ?>" alt="package image"
                             onerror="this.src='https://picsum.photos/seed/pkg/200/200'">
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="col-12">
              <div class="admin-form-group">
                <label class="admin-form-label">Upload New Images <small class="text-muted">(will replace existing)</small></label>
                <div style="border:2px dashed #d0d7de;border-radius:10px;padding:20px;text-align:center;cursor:pointer;background:#fafbfc;" onclick="document.getElementById('images').click()">
                  <i class="fas fa-cloud-upload-alt" style="font-size:1.8rem;color:#aaa;margin-bottom:8px;"></i>
                  <p style="margin:0;color:#888;font-size:0.85rem;">Click to upload replacement images</p>
                  <input type="file" name="images[]" id="images" multiple accept="image/*" style="display:none;" onchange="previewImages(this)">
                </div>
                <div id="img-preview-grid" class="img-preview-grid mt-2"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="d-flex gap-2">
                <button type="submit" class="btn-admin primary">
                  <i class="fas fa-save"></i> Update Package
                </button>
                <a href="<?= base_url('/admin/packages') ?>" class="btn-admin" style="background:#f5f5f5;color:#555;">
                  <i class="fas fa-times"></i> Cancel
                </a>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function previewImages(input) {
  const grid = document.getElementById('img-preview-grid');
  grid.innerHTML = '';
  Array.from(input.files).forEach(file => {
    const reader = new FileReader();
    reader.onload = e => {
      const div = document.createElement('div');
      div.className = 'img-preview-item';
      div.innerHTML = `<img src="${e.target.result}" alt="preview">`;
      grid.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
}
</script>

<?php
$content = ob_get_clean();
echo view('layouts/admin_layout', compact('content', 'pageTitle', 'pageSubtitle'));
?>
