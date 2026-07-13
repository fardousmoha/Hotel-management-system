<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Reports</h4>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-currency-dollar text-success me-2"></i>Revenue</h5>
                <p class="card-text text-muted">Daily, monthly, and annual revenue from payments.</p>
                <a href="<?= base_url('reports.php?action=revenue&type=daily') ?>" class="btn btn-outline-success btn-sm">Daily</a>
                <a href="<?= base_url('reports.php?action=revenue&type=monthly') ?>" class="btn btn-outline-success btn-sm">Monthly</a>
                <a href="<?= base_url('reports.php?action=revenue&type=annual') ?>" class="btn btn-outline-success btn-sm">Annual</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-check text-primary me-2"></i>Bookings</h5>
                <p class="card-text text-muted">Booking summary by date range and status.</p>
                <a href="<?= base_url('reports.php?action=bookings') ?>" class="btn btn-outline-primary btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people text-info me-2"></i>Customers</h5>
                <p class="card-text text-muted">Customer activity and spending analysis.</p>
                <a href="<?= base_url('reports.php?action=customers') ?>" class="btn btn-outline-info btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-door-open text-warning me-2"></i>Room Occupancy</h5>
                <p class="card-text text-muted">Occupancy rates and room performance.</p>
                <a href="<?= base_url('reports.php?action=occupancy') ?>" class="btn btn-outline-warning btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-person-badge text-secondary me-2"></i>Employees</h5>
                <p class="card-text text-muted">Employee attendance and department summary.</p>
                <a href="<?= base_url('reports.php?action=employees') ?>" class="btn btn-outline-secondary btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-receipt text-danger me-2"></i>Expenses</h5>
                <p class="card-text text-muted">Expense breakdown by category and date.</p>
                <a href="<?= base_url('reports.php?action=expenses') ?>" class="btn btn-outline-danger btn-sm">View Report</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">Quick Date Filters</div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports.php') ?>" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="bookings">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="<?= date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Run Booking Report</button>
            </div>
        </form>
    </div>
</div>
