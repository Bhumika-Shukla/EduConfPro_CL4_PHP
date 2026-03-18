<?= view('layouts/admin_header') ?>

<div class="d-flex">
    <?= view('layouts/admin_sidebar') ?>

    <main class="content-wrapper" style="flex: 1; margin-left: 260px; background: #f8fafc; min-height: 100vh; padding: 40px; padding-top: 100px;">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-12">
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4 animate__animated animate__fadeInDown">
                            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4 animate__animated animate__fadeInDown">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-5 animate__animated animate__fadeIn">
                <h2 class="fw-bold mb-1">Admin Profile</h2>
                <p class="text-muted">Manage your account settings and security preferences.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                        <div class="position-relative d-inline-block mx-auto mb-3">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <?= strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1)) ?>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-1"><?= session()->get('user_name') ?? 'Super Admin' ?></h4>
                        <p class="text-muted small mb-4">System Administrator</p>
                        
                        <hr class="my-4 opacity-50">
                        
                        <div class="text-start">
                            <div class="mb-3">
                                <label class="text-muted small d-block">Email Address</label>
                                <span class="fw-semibold text-break"><?= session()->get('user_email') ?? 'admin@educonfpro.com' ?></span>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Account Status</label>
                                <span class="badge bg-soft-success text-success border border-success px-3 rounded-pill">Active</span>
                            </div>
                            <div>
                                <label class="text-muted small d-block">Member Since</label>
                                <span class="fw-semibold">January 2024</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-person me-2"></i>Personal Details</h5>
                        <form action="<?= base_url('admin/update-profile') ?>" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-3" value="<?= session()->get('user_name') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Email ID</label>
                                    <input type="email" name="email" class="form-control rounded-3" value="<?= session()->get('user_email') ?>" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                                        <i class="bi bi-save me-2"></i>Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-4 text-danger"><i class="bi bi-shield-lock me-2"></i>Security & Password</h5>
                        <form action="<?= base_url('admin/change-password') ?>" method="POST">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="alert alert-light border-0 small text-muted mb-0">
                                        <i class="bi bi-info-circle me-1"></i> Leave blank if you don't want to change the password.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">New Password</label>
                                    <input type="password" name="new_password" class="form-control rounded-3" placeholder="••••••••">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control rounded-3" placeholder="••••••••">
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm">
                                        <i class="bi bi-key me-2"></i>Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    .bg-soft-success { background-color: #e6f7ef; }
    .form-control:focus {
        border-color: #0061ff;
        box-shadow: 0 0 0 0.25rem rgba(0, 97, 255, 0.1);
    }
    .alert { 
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>

<?= view('layouts/admin_footer') ?>