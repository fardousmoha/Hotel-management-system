<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cup-hot me-2"></i>Restaurant Orders</h4>
    <div class="d-flex gap-2">
        <a href="<?= base_url('restaurant.php?action=menu') ?>" class="btn btn-outline-primary">
            <i class="bi bi-list-ul me-1"></i>Menu
        </a>
        <a href="<?= base_url('restaurant.php?action=create-order') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Order
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Guest</th>
                        <th>Room/Table</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Kitchen</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= e($order['order_code']) ?></td>
                        <td>
                            <?php if ($order['first_name']): ?>
                                <?= e($order['first_name'] . ' ' . $order['last_name']) ?>
                            <?php else: ?>
                                <span class="text-muted">Walk-in</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($order['room_number']): ?>
                                Room <?= e($order['room_number']) ?>
                            <?php elseif ($order['table_number']): ?>
                                Table <?= e($order['table_number']) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= format_currency((float) $order['total_amount']) ?></td>
                        <td><?= status_badge($order['status']) ?></td>
                        <td><?= status_badge($order['kitchen_status']) ?></td>
                        <td><?= format_datetime($order['created_at'], 'M d, H:i') ?></td>
                        <td>
                            <?php if (!in_array($order['kitchen_status'], ['served'], true)): ?>
                            <form method="POST" action="<?= base_url('restaurant.php?action=update-kitchen&id=' . $order['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <select name="kitchen_status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="queued" <?= $order['kitchen_status'] === 'queued' ? 'selected' : '' ?>>Queued</option>
                                    <option value="cooking" <?= $order['kitchen_status'] === 'cooking' ? 'selected' : '' ?>>Cooking</option>
                                    <option value="ready" <?= $order['kitchen_status'] === 'ready' ? 'selected' : '' ?>>Ready</option>
                                    <option value="served" <?= $order['kitchen_status'] === 'served' ? 'selected' : '' ?>>Served</option>
                                </select>
                            </form>
                            <?php else: ?>
                            <span class="text-muted small">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No orders yet</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
