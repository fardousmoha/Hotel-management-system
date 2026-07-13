<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>Customers</h4>
    <a href="<?= base_url('customers.php?action=create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Customer
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('customers.php') ?>" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..."
                       value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2"><i class="bi bi-search"></i> Search</button>
                <?php if ($search): ?>
                    <a href="<?= base_url('customers.php') ?>" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="customersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th width="140">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= (int) $customer['id'] ?></td>
                        <td>
                            <a href="<?= base_url('customers.php?action=view&id=' . $customer['id']) ?>">
                                <?= e($customer['first_name'] . ' ' . $customer['last_name']) ?>
                            </a>
                        </td>
                        <td><?= e($customer['email'] ?? '-') ?></td>
                        <td><?= e($customer['phone']) ?></td>
                        <td><?= e($customer['city'] ?? '-') ?></td>
                        <td><?= e($customer['country'] ?? '-') ?></td>
                        <td><?= status_badge($customer['status']) ?></td>
                        <td>
                            <a href="<?= base_url('customers.php?action=view&id=' . $customer['id']) ?>"
                               class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= base_url('customers.php?action=edit&id=' . $customer['id']) ?>"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= base_url('customers.php?action=delete') ?>"
                                  class="d-inline" onsubmit="return confirm('Delete this customer?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $customer['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No customers found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pagination && $pagination['last_page'] > 1): ?>
    <div class="card-footer">
        <nav>
            <ul class="pagination mb-0 justify-content-center">
                <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= base_url('customers.php?page=' . $i) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php $scripts = '<script>$("#customersTable").DataTable({ paging: false, info: false, order: [[1, "asc"]] });</script>'; ?>
