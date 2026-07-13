<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person-badge me-2"></i>
        <?= e($employee['first_name'] . ' ' . $employee['last_name']) ?>
    </h4>
    <div>
        <a href="<?= base_url('employees.php?action=edit&id=' . $employee['id']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="<?= base_url('employees.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Employee Details</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Code</dt>
                    <dd class="col-sm-7"><?= e($employee['employee_code']) ?></dd>
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($employee['status']) ?></dd>
                    <dt class="col-sm-5">Department</dt>
                    <dd class="col-sm-7"><?= e($department['name'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Position</dt>
                    <dd class="col-sm-7"><?= e($employee['position'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7"><?= e($employee['email'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Phone</dt>
                    <dd class="col-sm-7"><?= e($employee['phone']) ?></dd>
                    <dt class="col-sm-5">Gender</dt>
                    <dd class="col-sm-7"><?= e(ucfirst($employee['gender'])) ?></dd>
                    <dt class="col-sm-5">Date of Birth</dt>
                    <dd class="col-sm-7"><?= format_date($employee['date_of_birth']) ?></dd>
                    <dt class="col-sm-5">Hire Date</dt>
                    <dd class="col-sm-7"><?= format_date($employee['hire_date']) ?></dd>
                    <dt class="col-sm-5">Salary</dt>
                    <dd class="col-sm-7"><?= format_currency((float) $employee['salary']) ?></dd>
                    <dt class="col-sm-5">Emergency</dt>
                    <dd class="col-sm-7"><?= e($employee['emergency_contact'] ?? '-') ?></dd>
                    <dt class="col-sm-5">Address</dt>
                    <dd class="col-sm-7"><?= e($employee['address'] ?? '-') ?></dd>
                </dl>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Attendance Summary (<?= e($month) ?>)</div>
            <div class="card-body">
                <div class="row text-center g-2">
                    <?php foreach ($attendanceSummary as $status => $count): ?>
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <div class="fw-bold"><?= (int) $count ?></div>
                            <small class="text-muted"><?= ucfirst(str_replace('_', ' ', $status)) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Attendance Records</span>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="action" value="view">
                    <input type="hidden" name="id" value="<?= (int) $employee['id'] ?>">
                    <input type="month" name="month" class="form-control form-control-sm" value="<?= e($month) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance as $record): ?>
                            <tr>
                                <td><?= format_date($record['date']) ?></td>
                                <td><?= e($record['check_in'] ?? '-') ?></td>
                                <td><?= e($record['check_out'] ?? '-') ?></td>
                                <td><?= status_badge($record['status']) ?></td>
                                <td><?= e($record['notes'] ?? '-') ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($attendance)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No attendance records for this month</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
