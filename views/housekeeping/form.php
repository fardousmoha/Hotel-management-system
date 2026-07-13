<?php $isMaintenance = $isMaintenance ?? false; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-<?= $isMaintenance ? 'tools' : 'plus-circle' ?> me-2"></i>
        <?= $isMaintenance ? 'Report Maintenance' : 'New Housekeeping Task' ?>
    </h4>
    <a href="<?= base_url('housekeeping.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <?php if ($isMaintenance): ?>
                <form method="POST" action="<?= base_url('housekeeping.php?action=maintenance') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Brief issue description">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <select name="room_id" class="form-select">
                            <option value="">General / Common area</option>
                            <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id'] ?>">Room <?= e($room['room_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Detailed description of the issue"></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estimated Cost</label>
                            <input type="number" step="0.01" min="0" name="cost" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Unassigned</option>
                            <?php foreach ($staff as $member): ?>
                            <option value="<?= $member['id'] ?>">
                                <?= e($member['first_name'] . ' ' . $member['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-tools me-1"></i>Submit Maintenance Request
                    </button>
                </form>

                <?php else: ?>
                <form method="POST" action="<?= base_url('housekeeping.php?action=create') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Room <span class="text-danger">*</span></label>
                        <select name="room_id" class="form-select" required>
                            <option value="">Select room</option>
                            <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id'] ?>">
                                Room <?= e($room['room_number']) ?> (<?= e($room['type_name']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Task Type</label>
                            <select name="task_type" class="form-select">
                                <option value="cleaning">Cleaning</option>
                                <option value="inspection">Inspection</option>
                                <option value="turndown">Turndown</option>
                                <option value="deep_clean">Deep Clean</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Scheduled Date <span class="text-danger">*</span></label>
                        <input type="date" name="scheduled_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Assign later</option>
                            <?php foreach ($staff as $member): ?>
                            <option value="<?= $member['id'] ?>">
                                <?= e($member['first_name'] . ' ' . $member['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Special instructions"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-1"></i>Create Task
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
