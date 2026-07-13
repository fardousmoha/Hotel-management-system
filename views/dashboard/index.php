<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['today_bookings'] ?></div>
                    <div class="stat-label">Today's Bookings</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-box-arrow-in-right"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['check_ins'] ?></div>
                    <div class="stat-label">Check-Ins</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-box-arrow-right"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['check_outs'] ?></div>
                    <div class="stat-label">Check-Outs</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-door-open"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['available_rooms'] ?></div>
                    <div class="stat-label">Available</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-door-closed"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['occupied_rooms'] ?></div>
                    <div class="stat-label">Occupied</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-value"><?= format_currency($revenue['today']) ?></div>
                    <div class="stat-label">Today's Revenue</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Monthly Revenue</span>
                <span class="badge bg-primary"><?= format_currency($revenue['monthly']) ?> this month</span>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- Room Status -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Room Status</div>
            <div class="card-body">
                <canvas id="roomStatusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Bookings -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Bookings</span>
                <a href="<?= base_url('bookings.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Code</th><th>Guest</th><th>Room</th><th>Status</th><th>Amount</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td><a href="<?= base_url('bookings.php?action=view&id=' . $booking['id']) ?>"><?= e($booking['booking_code']) ?></a></td>
                                <td><?= e($booking['first_name'] . ' ' . $booking['last_name']) ?></td>
                                <td><?= e($booking['room_number'] ?? 'TBD') ?></td>
                                <td><?= status_badge($booking['status']) ?></td>
                                <td><?= format_currency((float)$booking['total_amount']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentBookings)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No bookings yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Recent Activities -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Recent Activities</div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentActivities as $activity): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong class="small"><?= e(ucfirst($activity['action'])) ?> - <?= e($activity['module']) ?></strong>
                            <small class="text-muted"><?= format_datetime($activity['created_at'], 'M d, H:i') ?></small>
                        </div>
                        <small class="text-muted"><?= e($activity['description'] ?? '') ?></small>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($recentActivities)): ?>
                    <div class="list-group-item text-center text-muted py-4">No activities yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$chartLabels = json_encode(array_column($monthlyRevenue, 'month'));
$chartData = json_encode(array_map('floatval', array_column($monthlyRevenue, 'revenue')));
$roomLabels = json_encode(array_keys($roomStatus));
$roomData = json_encode(array_values($roomStatus));
$scripts = <<<HTML
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: { labels: {$chartLabels}, datasets: [{ label: 'Revenue', data: {$chartData}, backgroundColor: 'rgba(78,115,223,0.7)', borderRadius: 6 }] },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
new Chart(document.getElementById('roomStatusChart'), {
    type: 'doughnut',
    data: { labels: {$roomLabels}, datasets: [{ data: {$roomData}, backgroundColor: ['#28a745','#007bff','#17a2b8','#ffc107','#6c757d'] }] },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
HTML;
?>
