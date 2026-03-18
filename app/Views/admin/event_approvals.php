<?= view('layouts/admin_header') ?>

<div class="d-flex">
    <?= view('layouts/admin_sidebar') ?>

    <main class="content-wrapper" style="flex: 1; margin-left: 260px; background: #f8fafc; min-height: 100vh; padding: 40px; padding-top: 100px;">
        <div class="container-fluid">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div>
                    <h2 class="fw-bold mb-1">Event Approvals</h2>
                    <p class="text-muted">Review and manage faculty event requests.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-hourglass-split text-primary fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Pending Requests</h5>
                    </div>
                </div>
                
                <div class="table-responsive px-4 pb-4">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 border-0">Faculty Name</th>
                                <th class="py-3 border-0">Event Name</th>
                                <th class="py-3 border-0">Category</th> <th class="py-3 border-0">Status</th>
                                <th class="py-3 border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pending_requests)): ?>
                                <?php foreach($pending_requests as $event): ?>
                                <tr>
                                    <td class="fw-semibold text-dark">
                                        <?= esc($event['faculty_name']) ?><br>
                                        <small class="text-muted fw-normal"><?= esc($event['faculty_email']) ?></small>
                                    </td>
                                    <td><?= esc($event['event_name']) ?></td>
                                    <td>
                                        <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">
                                            <?= esc($event['category']) ?> </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 rounded-pill">
                                            <i class="bi bi-dot"></i> <?= esc($event['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                            <a href="<?= base_url('admin/approve-event/'.$event['id']) ?>" 
                                               class="btn btn-success btn-sm px-3" 
                                               onclick="return confirm('Are you sure you want to approve this event?')">
                                                 <i class="bi bi-check-lg"></i>
                                            </a>
                                            <a href="<?= base_url('admin/reject-event/'.$event['id']) ?>" 
                                               class="btn btn-danger btn-sm px-3"
                                               onclick="return confirm('Reject this event?')">
                                                 <i class="bi bi-x-lg"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                            <p class="mb-0 fw-medium">No pending requests found</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    .table-hover tbody tr:hover { background-color: #fcfdfe; transition: all 0.2s ease; }
    .btn-group .btn { border: none; padding-top: 8px; padding-bottom: 8px; }
    .badge { font-weight: 500; letter-spacing: 0.3px; }
</style>

<?= view('layouts/admin_footer') ?>