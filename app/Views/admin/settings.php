<?= view('layouts/admin_header') ?>

<div class="d-flex">
    <?= view('layouts/admin_sidebar') ?>

    <main class="content-wrapper" style="flex: 1; margin-left: 260px; background: #f8fafc; min-height: 100vh; padding: 40px;">
        <div class="container-fluid mt-4">
            
            <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div>
                    <h2 class="fw-bold mb-1">System Settings</h2>
                    <p class="text-muted">Configure your university portal preferences.</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8"> <div class="card border-0 shadow-sm rounded-4 p-4 animate__animated animate__fadeInLeft">
                        <form action="<?= base_url('admin/update-settings') ?>" method="POST" enctype="multipart/form-data">
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-muted">UNIVERSITY NAME</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-bank"></i></span>
                                        <input type="text" name="university_name" class="form-control bg-light border-0" value="<?= $settings['university_name'] ?? 'EduConf Pro University' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-muted">ADMIN EMAIL ADDRESS</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="admin_email" class="form-control bg-light border-0" value="<?= $settings['admin_email'] ?? 'admin@educonfpro.com' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-muted">CONTACT NUMBER</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-telephone"></i></span>
                                        <input type="text" name="contact_phone" class="form-control bg-light border-0" value="<?= $settings['contact_phone'] ?? '+91 9876543210' ?>">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-muted">UNIVERSITY LOGO</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-image"></i></span>
                                        <input type="file" name="university_logo" class="form-control bg-light border-0">
                                    </div>
                                    <?php if(!empty($settings['university_logo'])): ?>
                                        <div class="mt-2">
                                            <small class="text-muted">Current: <?= $settings['university_logo'] ?></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3 mt-2">
                                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-bold">
                                    Save System Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?= view('layouts/admin_footer') ?>