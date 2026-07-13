<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-basket me-2"></i>Laundry Orders</h4>
    <a href="<?= base_url('laundry.php?action=create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>New Order
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Total</th>
                        <th>Pickup</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= e($order['order_code']) ?></td>
                        <td><?= e($order['first_name'] . ' ' . $order['last_name']) ?></td>
                        <td><?= e($order['room_number'] ?? '-') ?></td>
                        <td><?= format_currency((float) $order['total_amount']) ?></td>
                        <td><?= format_datetime($order['pickup_date'], 'M d, H:i') ?></td>
                        <td><?= status_badge($order['status']) ?></td>
                        <td><?= format_datetime($order['created_at'], 'M d, H:i') ?></td>
                        <td>
                            <?php if ($order['status'] !== 'delivered' && $order['status'] !== 'cancelled'): ?>
                            <form method="POST" action="<?= base_url('laundry.php?action=update-status&id=' . $order['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="in_progress" <?= $order['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                    <option value="ready" <?= $order['status'] === 'ready' ? 'selected' : '' ?>>Ready</option>
                                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </form>
                            <?php else: ?>
                            <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No laundry orders yet</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
