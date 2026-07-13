<?php
$isEdit = $room !== null;
$oldAmenities = $_SESSION['old_input']['amenities'] ?? $selectedAmenities;
$images = $images ?? [];

$val = function (string $key, string $default = '') use ($room): string {
    if (isset($_SESSION['old_input'][$key])) {
        return e((string) $_SESSION['old_input'][$key]);
    }
    return e((string) ($room[$key] ?? $default));
};
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-door-<?= $isEdit ? 'closed' : 'open' ?> me-2"></i>
        <?= $isEdit ? 'Edit Room' : 'Add Room' ?>
    </h4>
    <a href="<?= base_url('rooms.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Room Number <span class="text-danger">*</span></label>
                    <input type="text" name="room_number" class="form-control" required maxlength="20"
                           value="<?= $val('room_number') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Room Type <span class="text-danger">*</span></label>
                    <select name="room_type_id" class="form-select" required>
                        <option value="">Select type...</option>
                        <?php foreach ($roomTypes as $type): ?>
                        <option value="<?= (int) $type['id'] ?>"
                            <?= $val('room_type_id') === (string) $type['id'] ? 'selected' : '' ?>>
                            <?= e($type['name']) ?> (<?= format_currency((float) $type['base_price']) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Floor</label>
                    <input type="number" name="floor" class="form-control" min="0"
                           value="<?= $val('floor', '1') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" required min="0" step="0.01"
                           value="<?= $val('price') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Capacity <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" class="form-control" required min="1"
                           value="<?= $val('capacity', '1') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <?php foreach ($statuses as $status): ?>
                        <option value="<?= e($status) ?>"
                            <?= $val('status', 'available') === $status ? 'selected' : '' ?>>
                            <?= e(ucfirst(str_replace('_', ' ', $status))) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= $val('description') ?></textarea>
                </div>

                <!-- Room Images -->
                <div class="col-12">
                    <label class="form-label">Room Images</label>
                    <?php if (!empty($images)): ?>
                    <div class="row g-3 mb-3">
                        <?php foreach ($images as $image): ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="room-image-card <?= $image['is_primary'] ? 'is-primary' : '' ?>">
                                <img src="<?= upload_url($image['image_path']) ?>" alt="Room image">
                                <?php if ($image['is_primary']): ?>
                                    <span class="primary-badge">Primary</span>
                                <?php endif; ?>
                                <div class="image-actions">
                                    <?php if (!$image['is_primary']): ?>
                                    <form method="POST" action="<?= base_url('rooms.php?action=set-primary') ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="image_id" value="<?= (int) $image['id'] ?>">
                                        <input type="hidden" name="room_id" value="<?= (int) $room['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-light" title="Set as primary">
                                            <i class="bi bi-star"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= base_url('rooms.php?action=delete-image') ?>" class="d-inline"
                                          onsubmit="return confirm('Delete this image?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="image_id" value="<?= (int) $image['id'] ?>">
                                        <input type="hidden" name="room_id" value="<?= (int) $room['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="image-dropzone" id="imageDropzone">
                        <input type="file" name="images[]" id="roomImages" multiple accept="image/jpeg,image/png,image/gif,image/webp" hidden>
                        <div class="dropzone-content">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <p class="mb-1 fw-semibold">Drag & drop images here</p>
                            <p class="text-muted small mb-2">or click to browse (JPG, PNG, GIF, WebP — max 5MB each)</p>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="browseImages">Choose Images</button>
                        </div>
                    </div>
                    <div id="imagePreview" class="row g-2 mt-2"></div>
                </div>

                <div class="col-12">
                    <label class="form-label">Amenities</label>
                    <div class="row g-2">
                        <?php foreach ($amenities as $amenity): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="amenities[]"
                                       value="<?= (int) $amenity['id'] ?>" id="amenity_<?= (int) $amenity['id'] ?>"
                                    <?= in_array($amenity['id'], $oldAmenities, false) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="amenity_<?= (int) $amenity['id'] ?>">
                                    <?php if (!empty($amenity['icon'])): ?>
                                        <i class="bi bi-<?= e($amenity['icon']) ?> me-1"></i>
                                    <?php endif; ?>
                                    <?= e($amenity['name']) ?>
                                </label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($amenities)): ?>
                        <div class="col-12 text-muted">No amenities available.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Update Room' : 'Save Room' ?>
                </button>
                <a href="<?= base_url('rooms.php') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
$scripts = '<script src="' . asset_url('js/rooms.js') . '"></script>';
?>
