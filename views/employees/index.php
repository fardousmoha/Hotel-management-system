<?php if (!empty($attendanceMode)): ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Attendance</h4>
    <div>
        <a href="<?= base_url('employees.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Employees
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('employees.php') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="attendance">
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> View</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $emp): ?>
                    <?php $record = $recordMap[$emp['id']] ?? null; ?>
                    <tr>
                        <td><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?> (<?= e($emp['employee_code']) ?>)</td>
                        <td><?= e($emp['department_name'] ?? '-') ?></td>
                        <td><?= e($record['check_in'] ?? '-') ?></td>
                        <td><?= e($record['check_out'] ?? '-') ?></td>
                        <td><?= $record ? status_badge($record['status']) : '<span class="badge bg-secondary">Not recorded</span>' ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal" data-bs-target="#attendanceModal<?= (int) $emp['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($employees as $emp): ?>
<?php $record = $recordMap[$emp['id']] ?? null; ?>
<div class="modal fade" id="attendanceModal<?= (int) $emp['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('employees.php?action=attendance&date=' . e($date)) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="employee_id" value="<?= (int) $emp['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Attendance — <?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Check In</label>
                        <input type="time" name="check_in" class="form-control" value="<?= e($record['check_in'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Check Out</label>
                        <input type="time" name="check_out" class="form-control" value="<?= e($record['check_out'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['present', 'absent', 'late', 'half_day', 'leave'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($record['status'] ?? 'present') === $s ? 'selected' : '' ?>>
                                <?= ucfirst(str_replace('_', ' ', $s)) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"><?= e($record['notes'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php else: ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i>Employees</h4>
    <div>
        <a href="<?= base_url('employees.php?action=attendance') ?>" class="btn btn-outline-info me-2">
            <i class="bi bi-calendar-check me-1"></i> Attendance
        </a>
        <a href="<?= base_url('employees.php?action=create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Employee
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('employees.php') ?>" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search by name, code, email, or phone..."
                       value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary me-2"><i class="bi bi-search"></i> Search</button>
                <?php if ($search): ?>
                    <a href="<?= base_url('employees.php') ?>" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="employeesTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Phone</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                        <th width="140">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td><?= e($employee['employee_code']) ?></td>
                        <td>
                            <a href="<?= base_url('employees.php?action=view&id=' . $employee['id']) ?>">
                                <?= e($employee['first_name'] . ' ' . $employee['last_name']) ?>
                            </a>
                        </td>
                        <td><?= e($employee['department_name'] ?? '-') ?></td>
                        <td><?= e($employee['position'] ?? '-') ?></td>
                        <td><?= e($employee['phone']) ?></td>
                        <td><?= format_date($employee['hire_date']) ?></td>
                        <td><?= status_badge($employee['status']) ?></td>
                        <td>
                            <a href="<?= base_url('employees.php?action=view&id=' . $employee['id']) ?>"
                               class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= base_url('employees.php?action=edit&id=' . $employee['id']) ?>"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= base_url('employees.php?action=delete') ?>"
                                  class="d-inline" onsubmit="return confirm('Terminate this employee?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $employee['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Terminate">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No employees found</td>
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
                    <a class="page-link" href="<?= base_url('employees.php?page=' . $i) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php $scripts = '<script>$("#employeesTable").DataTable({ paging: false, info: false, order: [[1, "asc"]] });</script>'; ?>
<?php endif; ?>
