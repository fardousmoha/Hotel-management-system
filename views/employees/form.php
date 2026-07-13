<?php
$isEdit = $employee !== null;
$val = function (string $key, string $default = '') use ($employee): string {
    if (isset($_SESSION['old_input'][$key])) {
        return e($_SESSION['old_input'][$key]);
    }
    return e($employee[$key] ?? $default);
};
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus' ?> me-2"></i>
        <?= $isEdit ? 'Edit Employee' : 'Add Employee' ?>
    </h4>
    <a href="<?= base_url('employees.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Employee Code</label>
                    <input type="text" name="employee_code" class="form-control"
                           value="<?= $val('employee_code') ?>" placeholder="Auto-generated if empty">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">— Select —</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?= (int) $dept['id'] ?>"
                            <?= (string) $val('department_id') === (string) $dept['id'] ? 'selected' : '' ?>>
                            <?= e($dept['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" class="form-control" value="<?= $val('position') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" class="form-control" required value="<?= $val('first_name') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" class="form-control" required value="<?= $val('last_name') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <?php foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $g => $label): ?>
                        <option value="<?= $g ?>" <?= $val('gender', 'male') === $g ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $val('email') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" required value="<?= $val('phone') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="<?= $val('date_of_birth') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hire Date <span class="text-danger">*</span></label>
                    <input type="date" name="hire_date" class="form-control" required value="<?= $val('hire_date', date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Salary</label>
                    <input type="number" step="0.01" name="salary" class="form-control" value="<?= $val('salary', '0') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= $val('address') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Emergency Contact</label>
                    <input type="text" name="emergency_contact" class="form-control" value="<?= $val('emergency_contact') ?>">
                </div>
                <?php if ($isEdit): ?>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['active', 'inactive', 'terminated'] as $s): ?>
                        <option value="<?= $s ?>" <?= $val('status', 'active') === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Update Employee' : 'Save Employee' ?>
                </button>
                <a href="<?= base_url('employees.php') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
