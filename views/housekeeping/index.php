<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-brush me-2"></i>Housekeeping</h4>
    <div class="d-flex gap-2">
        <a href="<?= base_url('housekeeping.php?action=maintenance') ?>" class="btn btn-outline-warning">
            <i class="bi bi-tools me-1"></i>Report Maintenance
        </a>
        <a href="<?= base_url('housekeeping.php?action=create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Task
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Cleaning Tasks</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 data-table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Priority</th>
                        <th>Scheduled</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><strong><?= e($task['room_number']) ?></strong></td>
                        <td><?= e(ucfirst(str_replace('_', ' ', $task['task_type']))) ?></td>
                        <td><?= status_badge($task['priority']) ?></td>
                        <td><?= format_date($task['scheduled_date']) ?></td>
                        <td>
                            <?php if ($task['staff_first']): ?>
                                <?= e($task['staff_first'] . ' ' . $task['staff_last']) ?>
                            <?php else: ?>
                                <span class="text-muted">Unassigned</span>
                            <?php endif; ?>
                        </td>
                        <td><?= status_badge($task['status']) ?></td>
                        <td>
                            <?php if ($task['status'] !== 'completed' && $task['status'] !== 'cancelled'): ?>
                            <div class="d-flex gap-1 flex-wrap">
                                <?php if (!$task['assigned_to']): ?>
                                <form method="POST" action="<?= base_url('housekeeping.php?action=assign&id=' . $task['id']) ?>" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <select name="assigned_to" class="form-select form-select-sm" style="width:auto" required>
                                        <option value="">Assign staff</option>
                                        <?php foreach ($staff as $member): ?>
                                        <option value="<?= $member['id'] ?>">
                                            <?= e($member['first_name'] . ' ' . $member['last_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Assign</button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" action="<?= base_url('housekeeping.php?action=complete&id=' . $task['id']) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark task as completed?')">
                                        <i class="bi bi-check-lg"></i> Complete
                                    </button>
                                </form>
                            </div>
                            <?php else: ?>
                            <small class="text-muted"><?= format_datetime($task['completed_at'], 'M d, H:i') ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tasks)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No tasks scheduled</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Maintenance Requests</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Room</th>
                        <th>Priority</th>
                        <th>Assigned To</th>
                        <th>Cost</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($maintenance as $item): ?>
                    <tr>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <?php if ($item['description']): ?>
                            <br><small class="text-muted"><?= e($item['description']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['room_number'] ?? 'General') ?></td>
                        <td><?= status_badge($item['priority']) ?></td>
                        <td>
                            <?php if ($item['staff_first']): ?>
                                <?= e($item['staff_first'] . ' ' . $item['staff_last']) ?>
                            <?php else: ?>
                                <span class="text-muted">Unassigned</span>
                            <?php endif; ?>
                        </td>
                        <td><?= format_currency((float) $item['cost']) ?></td>
                        <td><?= status_badge($item['status']) ?></td>
                        <td>
                            <?php if ($item['status'] !== 'completed' && $item['status'] !== 'cancelled'): ?>
                            <form method="POST" action="<?= base_url('housekeeping.php?action=complete-maintenance&id=' . $item['id']) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark maintenance as completed?')">
                                    <i class="bi bi-check-lg"></i> Complete
                                </button>
                            </form>
                            <?php else: ?>
                            <small class="text-muted"><?= format_datetime($item['completed_at'], 'M d, H:i') ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($maintenance)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No maintenance requests</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
