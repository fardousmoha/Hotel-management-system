<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-door-open me-2"></i>Rooms</h4>
    <a href="<?= base_url('rooms.php?action=create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Room
    </a>
</div>

<?php if (empty($rooms)): ?>
<div class="card">
    <div class="card-body text-center text-muted py-5">
        <i class="bi bi-door-open fs-1 d-block mb-2"></i>
        No rooms found. <a href="<?= base_url('rooms.php?action=create') ?>">Add your first room</a>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($rooms as $room): ?>
    <div class="col-md-6 col-xl-4">
        <div class="card room-list-card h-100 <?= !$room['is_active'] ? 'opacity-75' : '' ?>">
            <div class="room-list-image">
                <?php if (!empty($room['primary_image'])): ?>
                    <img src="<?= upload_url($room['primary_image']) ?>" alt="Room <?= e($room['room_number']) ?>">
                <?php else: ?>
                    <div class="room-list-placeholder">
                        <i class="bi bi-image"></i>
                        <span>No image</span>
                    </div>
                <?php endif; ?>
                <span class="room-list-price"><?= format_currency((float) $room['price']) ?><small>/night</small></span>
                <span class="room-list-status"><?= status_badge($room['status']) ?></span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="mb-0">Room <?= e($room['room_number']) ?></h5>
                        <small class="text-muted"><?= e($room['type_name']) ?> · <?= e($room['category_name']) ?></small>
                    </div>
                    <span class="badge bg-light text-dark">Floor <?= (int) $room['floor'] ?></span>
                </div>
                <div class="d-flex gap-3 text-muted small mb-3">
                    <span><i class="bi bi-people me-1"></i><?= (int) $room['capacity'] ?> guests</span>
                    <?php if (!$room['is_active']): ?>
                        <span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Inactive</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('rooms.php?action=edit&id=' . $room['id']) ?>"
                       class="btn btn-sm btn-primary flex-fill">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form method="POST" action="<?= base_url('rooms.php?action=delete') ?>"
                          onsubmit="return confirm('Delete this room?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $room['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
