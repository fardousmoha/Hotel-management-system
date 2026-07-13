<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= base_url('dashboard.php') ?>" class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-gem"></i></div>
            <div>
                <div class="sidebar-brand-text sidebar-text">Grand Hotel</div>
                <div class="sidebar-brand-sub sidebar-text">Management System</div>
            </div>
        </a>
    </div>
    <ul class="sidebar-nav">
        <li>
            <a href="<?= base_url('dashboard.php') ?>" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i><span class="sidebar-text">Dashboard</span>
            </a>
        </li>
        <li class="nav-section"><span class="sidebar-text">Operations</span></li>
        <li>
            <a href="<?= base_url('rooms.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'rooms') ? 'active' : '' ?>">
                <i class="bi bi-door-open-fill"></i><span class="sidebar-text">Rooms</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('bookings.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'bookings') ? 'active' : '' ?>">
                <i class="bi bi-calendar-check-fill"></i><span class="sidebar-text">Bookings</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('customers.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'customers') ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i><span class="sidebar-text">Customers</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('checkin.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'checkin') ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-in-right"></i><span class="sidebar-text">Check-In</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('checkout.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'checkout') ? 'active' : '' ?>">
                <i class="bi bi-box-arrow-right"></i><span class="sidebar-text">Check-Out</span>
            </a>
        </li>
        <li class="nav-section"><span class="sidebar-text">Services</span></li>
        <li>
            <a href="<?= base_url('billing.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'billing') ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i><span class="sidebar-text">Billing</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('restaurant.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'restaurant') ? 'active' : '' ?>">
                <i class="bi bi-cup-hot-fill"></i><span class="sidebar-text">Restaurant</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('laundry.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'laundry') ? 'active' : '' ?>">
                <i class="bi bi-basket-fill"></i><span class="sidebar-text">Laundry</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('housekeeping.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'housekeeping') ? 'active' : '' ?>">
                <i class="bi bi-stars"></i><span class="sidebar-text">Housekeeping</span>
            </a>
        </li>
        <li class="nav-section"><span class="sidebar-text">Management</span></li>
        <li>
            <a href="<?= base_url('employees.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'employees') ? 'active' : '' ?>">
                <i class="bi bi-person-badge-fill"></i><span class="sidebar-text">Employees</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('inventory.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'inventory') ? 'active' : '' ?>">
                <i class="bi bi-box-seam-fill"></i><span class="sidebar-text">Inventory</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('reports.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'reports') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-fill"></i><span class="sidebar-text">Reports</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('settings.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'settings') ? 'active' : '' ?>">
                <i class="bi bi-gear-fill"></i><span class="sidebar-text">Settings</span>
            </a>
        </li>
        <li class="nav-section"><span class="sidebar-text">Site</span></li>
        <li>
            <a href="<?= base_url() ?>" target="_blank">
                <i class="bi bi-globe"></i><span class="sidebar-text">View Website</span>
            </a>
        </li>
    </ul>
</nav>
