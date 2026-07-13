<?php
$isEdit = $customer !== null;
$val = function (string $key, string $default = '') use ($customer): string {
    if (isset($_SESSION['old_input'][$key])) {
        return e($_SESSION['old_input'][$key]);
    }
    return e($customer[$key] ?? $default);
};
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus' ?> me-2"></i>
        <?= $isEdit ? 'Edit Customer' : 'Add Customer' ?>
    </h4>
    <a href="<?= base_url('customers.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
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
                <div class="col-md-6">
                    <label class="form-label">National ID</label>
                    <input type="text" name="national_id" class="form-control" value="<?= $val('national_id') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Passport Number</label>
                    <input type="text" name="passport_number" class="form-control" value="<?= $val('passport_number') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= $val('address') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="<?= $val('city') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="<?= $val('country') ?>">
                </div>

                <div class="col-12"><hr><h6 class="text-muted">Emergency Contact</h6></div>
                <div class="col-md-6">
                    <label class="form-label">Contact Name</label>
                    <input type="text" name="emergency_contact_name" class="form-control" value="<?= $val('emergency_contact_name') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Phone</label>
                    <input type="text" name="emergency_contact_phone" class="form-control" value="<?= $val('emergency_contact_phone') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?= $val('notes') ?></textarea>
                </div>
                <?php if ($isEdit): ?>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $val('status', 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $val('status') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Update Customer' : 'Save Customer' ?>
                </button>
                <a href="<?= base_url('customers.php') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
