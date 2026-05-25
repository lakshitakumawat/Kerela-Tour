<?php
$pageTitle = 'Add Package';
$pageSubtitle = 'Create a new tour package';
ob_start();
?>

<div class="admin-breadcrumb">
  <a href="<?= base_url('/admin/packages') ?>">Packages</a>
  <span class="sep">/</span>
  <span>Add New Package</span>
</div>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="fas fa-plus-circle me-2 text-success"></i>Add New Tour Package</h5>
      </div>
      <div class="admin-card-body">
        <form action="<?= base_url('/admin/add-package') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <div class="row g-3">
            <div class="col-md-8">
              <div class="admin-form-group">
                <label class="admin-form-label">Package Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="admin-form-control"
                       placeholder="e.g. Munnar Tea Garden Escape"
                       value="<?= old('title') ?>" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Location / Destination <span class="text-danger">*</span></label>
                <select name="location" class="admin-form-control" required>
                  <option value="">-- Select Location --</option>
                  <?php
                    $locs = ['Munnar','Alleppey','Wayanad','Kochi','Kovalam'];
                    foreach ($locs as $l):
                  ?>
                    <option value="<?= $l ?>" <?= old('location') === $l ? 'selected' : '' ?>><?= $l ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="col-12">
              <div class="admin-form-group">
                <label class="admin-form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" class="admin-form-control" rows="4"
                          placeholder="Detailed description of the tour package..."
                          required><?= old('description') ?></textarea>
              </div>
            </div>

            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Price (₹) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text" style="background:#f5f7fa;border:2px solid #e8ecf0;border-right:0;border-radius:8px 0 0 8px;font-weight:600;">₹</span>
                  <input type="number" name="price" class="admin-form-control" style="border-radius:0 8px 8px 0;"
                         placeholder="9999" min="0" step="0.01"
                         value="<?= old('price') ?>" required>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Duration <span class="text-danger">*</span></label>
                <input type="text" name="duration" class="admin-form-control"
                       placeholder="e.g. 3 Days / 2 Nights"
                       value="<?= old('duration') ?>" required>
              </div>
            </div>

            <div class="col-md-4">
              <div class="admin-form-group">
                <label class="admin-form-label">Payment Method</label>
                <input type="text" class="admin-form-control" value="Cash on Arrival" readonly
                       style="background:#f5f7fa;cursor:not-allowed;">
              </div>
            </div>

            <div class="col-12">
              <div class="admin-form-group">
                <label class="admin-form-label">Package Images</label>
                <div style="border:2px dashed #d0d7de;border-radius:10px;padding:25px;text-align:center;cursor:pointer;transition:all 0.3s;background:#fafbfc;" onclick="document.getElementById('images').click()" onmouseover="this.style.borderColor='var(--admin-primary)'" onmouseout="this.style.borderColor='#d0d7de'">
                  <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:#aaa;margin-bottom:10px;"></i>
                  <p style="margin:0;color:#888;font-size:0.875rem;">Click to upload images <small>(JPG, PNG, up to 2MB each)</small></p>
                  <input type="file" name="images[]" id="images" multiple accept="image/*" style="display:none;" onchange="previewImages(this)">
                </div>
                <div id="img-preview-grid" class="img-preview-grid mt-2"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="d-flex gap-2">
                <button type="submit" class="btn-admin primary">
                  <i class="fas fa-save"></i> Save Package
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
