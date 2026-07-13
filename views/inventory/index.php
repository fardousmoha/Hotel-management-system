<?php if (!empty($purchaseMode)): ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cart me-2"></i>Purchase Orders</h4>
    <a href="<?= base_url('inventory.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">New Purchase Order</div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('inventory.php?action=purchases') ?>" id="purchaseForm">
            <?= csrf_field() ?>
            <input type="hidden" name="purchase_action" value="create">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">— Select —</option>
                        <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Order Date</label>
                    <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table" id="purchaseItemsTable">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th width="120">Quantity</th>
                            <th width="140">Unit Cost</th>
                            <th width="60"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="inventory_id[]" class="form-select" required>
                                    <option value="">— Select item —</option>
                                    <?php foreach ($items as $item): ?>
                                    <option value="<?= (int) $item['id'] ?>"><?= e($item['name']) ?> (<?= e($item['sku'] ?? 'N/A') ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="quantity[]" class="form-control" min="1" value="1" required></td>
                            <td><input type="number" step="0.01" name="unit_cost[]" class="form-control" min="0" value="0" required></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary mb-3" id="addPurchaseRow">
                <i class="bi bi-plus"></i> Add Item
            </button>
            <div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Create Purchase</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Purchase History</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Supplier</th>
                        <th>Order Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($purchases as $purchase): ?>
                    <tr>
                        <td><?= e($purchase['purchase_code']) ?></td>
                        <td><?= e($purchase['supplier_name']) ?></td>
                        <td><?= format_date($purchase['order_date']) ?></td>
                        <td><?= format_currency((float) $purchase['total_amount']) ?></td>
                        <td><?= status_badge($purchase['status']) ?></td>
                        <td>
                            <?php if ($purchase['status'] !== 'received'): ?>
                            <form method="POST" action="<?= base_url('inventory.php?action=purchases') ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="purchase_action" value="receive">
                                <input type="hidden" name="purchase_id" value="<?= (int) $purchase['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">Receive</button>
                            </form>
                            <?php else: ?>
                            <span class="text-muted small">Received <?= format_date($purchase['received_date']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($purchases)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No purchases yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$itemOptions = '';
foreach ($items as $item) {
    $itemOptions .= '<option value="' . (int) $item['id'] . '">' . e($item['name']) . ' (' . e($item['sku'] ?? 'N/A') . ')</option>';
}
$scripts = <<<JS
<script>
$("#addPurchaseRow").on("click", function() {
    $("#purchaseItemsTable tbody").append(
        '<tr><td><select name="inventory_id[]" class="form-select" required><option value="">— Select item —</option>{$itemOptions}</select></td>' +
        '<td><input type="number" name="quantity[]" class="form-control" min="1" value="1" required></td>' +
        '<td><input type="number" step="0.01" name="unit_cost[]" class="form-control" min="0" value="0" required></td>' +
        '<td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x"></i></button></td></tr>'
    );
});
$(document).on("click", ".remove-row", function() { $(this).closest("tr").remove(); });
</script>
JS;
?>

<?php else: ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>Inventory</h4>
    <div>
        <?php if ($lowStockCount > 0): ?>
        <span class="badge bg-danger me-2"><?= (int) $lowStockCount ?> low stock</span>
        <?php endif; ?>
        <a href="<?= base_url('inventory.php?action=suppliers') ?>" class="btn btn-outline-secondary me-2">
            <i class="bi bi-truck me-1"></i> Suppliers
        </a>
        <a href="<?= base_url('inventory.php?action=purchases') ?>" class="btn btn-outline-info me-2">
            <i class="bi bi-cart me-1"></i> Purchases
        </a>
        <a href="<?= base_url('inventory.php?action=create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Item
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('inventory.php') ?>" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by name or SKU..."
                       value="<?= e($search) ?>">
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-outline-primary me-2"><i class="bi bi-search"></i> Search</button>
                <a href="<?= base_url('inventory.php?low_stock=1') ?>" class="btn btn-outline-warning me-2">Low Stock</a>
                <?php if ($search || $lowStock): ?>
                <a href="<?= base_url('inventory.php') ?>" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="inventoryTable">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th>Reorder Level</th>
                        <th>Unit Cost</th>
                        <th>Status</th>
                        <th width="100">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr class="<?= (int) $item['quantity'] <= (int) $item['reorder_level'] ? 'table-warning' : '' ?>">
                        <td><?= e($item['sku'] ?? '-') ?></td>
                        <td><?= e($item['name']) ?></td>
                        <td><?= e($item['category_name']) ?></td>
                        <td>
                            <?= (int) $item['quantity'] ?>
                            <?php if ((int) $item['quantity'] <= (int) $item['reorder_level']): ?>
                            <i class="bi bi-exclamation-triangle text-warning" title="Low stock"></i>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['unit']) ?></td>
                        <td><?= (int) $item['reorder_level'] ?></td>
                        <td><?= format_currency((float) $item['unit_cost']) ?></td>
                        <td><?= status_badge($item['status']) ?></td>
                        <td>
                            <a href="<?= base_url('inventory.php?action=edit&id=' . $item['id']) ?>"
                               class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($items)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No inventory items found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $scripts = '<script>$("#inventoryTable").DataTable({ paging: false, info: false, order: [[1, "asc"]] });</script>'; ?>
<?php endif; ?>
