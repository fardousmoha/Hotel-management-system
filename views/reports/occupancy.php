<?php
$exportParams = $_GET;
$exportParams['export'] = 'csv';
$exportUrl = base_url('reports.php?' . http_build_query($exportParams));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-door-open me-2"></i>Room Occupancy Report</h4>
    <div>
        <a href="<?= e($exportUrl) ?>" class="btn btn-outline-success me-2">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <a href="<?= base_url('reports.php') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('reports.php') ?>" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="occupancy">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="<?= e($from) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="<?= e($to) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-primary"><?= (int) $totalRooms ?></h3>
                <small class="text-muted">Total Rooms</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-success"><?= (int) $occupiedNights ?></h3>
                <small class="text-muted">Nights Booked</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-info"><?= (int) $availableRoomNights ?></h3>
                <small class="text-muted">Available Room-Nights</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="text-warning"><?= e((string) $occupancyRate) ?>%</h3>
                <small class="text-muted">Occupancy Rate</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Bookings</th>
                        <th>Nights Booked</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= e($room['room_number']) ?></td>
                        <td><?= e($room['room_type']) ?></td>
                        <td><?= (int) $room['bookings'] ?></td>
                        <td><?= (int) ($room['nights_booked'] ?? 0) ?></td>
                        <td><?= format_currency((float) ($room['revenue'] ?? 0)) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rooms)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No room data found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
