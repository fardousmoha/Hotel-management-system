<nav class="navbar-top">
    <div class="d-flex align-items-center">
        <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h5 class="mb-0 ms-1 page-heading"><?= e($pageTitle ?? 'Dashboard') ?></h5>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="nav-action-btn" id="darkModeToggle" title="Toggle Dark Mode">
            <i class="bi bi-moon-stars"></i>
        </button>
        <div class="dropdown">
            <button class="user-menu-btn dropdown-toggle" data-bs-toggle="dropdown">
                <div class="avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </div>
                <span class="d-none d-md-inline"><?= e($user['name'] ?? 'User') ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; min-width: 200px;">
                <li class="px-3 py-2">
                    <div class="fw-bold small"><?= e($user['name'] ?? 'User') ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= e(ucfirst(str_replace('_', ' ', $user['role'] ?? ''))) ?></div>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item rounded-2 mx-1" href="<?= base_url('change-password.php') ?>"><i class="bi bi-key me-2 text-muted"></i>Change Password</a></li>
                <li><a class="dropdown-item rounded-2 mx-1 text-danger" href="<?= base_url('logout.php') ?>"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
