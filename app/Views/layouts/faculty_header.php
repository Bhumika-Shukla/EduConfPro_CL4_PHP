<header class="bg-white border-bottom sticky-top shadow-sm py-2 px-4" style="margin-left: 260px; z-index: 1050; position: sticky; top: 0;">
    <div class="d-flex justify-content-between align-items-center">
        <div class="header-title">
            <h6 class="mb-0 fw-bold text-dark">Faculty Dashboard</h6>
            <small class="text-muted">Welcome, <span class="text-primary"><?= session()->get('user_name') ?? 'Professor' ?></span></small>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <div class="d-flex align-items-center gap-2 border rounded-pill py-1 px-3 shadow-sm hover-bg" data-bs-toggle="dropdown" role="button">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">
                        <?= strtoupper(substr(session()->get('user_name') ?? 'F', 0, 1)) ?>
                    </div>
                    <div class="user-info d-none d-sm-block">
                        <p class="mb-0 fw-bold" style="font-size: 0.85rem; line-height: 1.2;"><?= session()->get('user_name') ?? 'Faculty' ?></p>
                        <small class="text-muted" style="font-size: 0.7rem;"><?= session()->get('user_email') ?? 'faculty@college.edu' ?></small>
                    </div>
                    <i class="fas fa-chevron-down text-muted ms-1" style="font-size: 0.7rem;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="<?= base_url('faculty/certificates') ?>"><i class="fas fa-award me-2 text-warning"></i> Certificates</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('faculty/profile') ?>"><i class="fas fa-user-circle me-2 text-primary"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

<style>
    .hover-bg:hover { background-color: #f8fafc; transition: 0.3s; }
    /* Mobile compatibility */
    @media (max-width: 991.98px) {
        header { margin-left: 0 !important; }
    }
</style>