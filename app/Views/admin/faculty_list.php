<?= view('layouts/admin_header') ?>

<div class="d-flex">
    <?= view('layouts/admin_sidebar') ?>

    <main class="content-main" style="flex: 1; margin-left: 260px; padding: 40px; background: #f8fafc; min-height: 100vh; position: relative; z-index: 1;">
        <div class="container-fluid">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeIn">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="mb-4 pt-2">
                <h2 class="fw-bold text-dark" style="letter-spacing: -0.5px;">Faculty Management</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active">Faculties</li>
                    </ol>
                </nav>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small fw-bold text-uppercase">ID</th>
                                    <th class="py-3 text-muted small fw-bold text-uppercase">Name</th>
                                    <th class="py-3 text-muted small fw-bold text-uppercase">Department</th>
                                    <th class="py-3 text-muted small fw-bold text-uppercase">Email / Mobile</th>
                                    <th class="pe-4 py-3 text-center text-muted small fw-bold text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($faculties)): ?>
                                    <?php foreach($faculties as $f): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-muted">#<?= $f['faculty_id'] ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc($f['username']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-soft-primary text-primary px-3 rounded-pill border border-primary-subtle">
                                                <?= esc($f['department'] ?? 'N/A') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small text-dark fw-medium"><?= esc($f['email']) ?></div>
                                            <div class="small text-muted"><?= esc($f['mobile'] ?? 'No Mobile') ?></div>
                                        </td>
                                        <td class="pe-4 text-center">
                                            <a href="<?= base_url('admin/delete-faculty/'.$f['faculty_id']) ?>" 
                                               class="btn btn-sm btn-light text-danger border rounded-3 px-2"
                                               onclick="return confirm('Are you sure you want to remove this faculty member?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-people fs-1 opacity-25 d-block mb-2"></i>
                                                No faculty records found.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    .content-main { transition: margin-left 0.3s ease; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.08); }
    .table-hover tbody tr:hover { background-color: #fcfdfe; }
    .breadcrumb-item.active { color: #6c757d; font-weight: 500; }
</style>

<?= view('layouts/admin_footer') ?>