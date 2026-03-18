<?= view('layouts/admin_header') ?>

<div class="d-flex">
    <?= view('layouts/admin_sidebar') ?>

    <main class="content-wrapper" style="flex: 1; margin-left: 260px; background: #f8fafc; min-height: 100vh; padding: 40px; padding-top: 100px;">
        <div class="container-fluid">
            
            <div class="mb-5">
                <h2 class="fw-bold mb-1">Dashboard Overview</h2>
                <p class="text-muted">Welcome back, Super Admin!</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 rounded-4 stat-card" data-bs-toggle="modal" data-bs-target="#facultyModal">
                        <i class="bi bi-people text-primary fs-1 mb-3"></i>
                        <h6 class="text-muted small fw-bold">Total Faculty</h6>
                        <h3 class="fw-bold"><?= $total_faculty ?></h3>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 rounded-4 stat-card" data-bs-toggle="modal" data-bs-target="#approvedModal">
                        <i class="bi bi-calendar-check text-success fs-1 mb-3"></i>
                        <h6 class="text-muted small fw-bold">Approved Events</h6>
                        <h3 class="fw-bold"><?= $approved_events ?></h3>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 rounded-4 stat-card" data-bs-toggle="modal" data-bs-target="#pendingModal">
                        <i class="bi bi-hourglass-split text-warning fs-1 mb-3"></i>
                        <h6 class="text-muted small fw-bold">Pending Approvals</h6>
                        <h3 class="fw-bold"><?= $pending_approvals ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 rounded-4 stat-card" data-bs-toggle="modal" data-bs-target="#studentModal">
                        <i class="bi bi-mortarboard text-info fs-1 mb-3"></i>
                        <h6 class="text-muted small fw-bold">Active Students</h6>
                        <h3 class="fw-bold"><?= $active_students ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="facultyModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold">Faculty Members List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Mobile</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($faculty_list)): ?>
                                <?php foreach($faculty_list as $faculty): ?>
                                    <tr>
                                        <td class="fw-bold"><?= esc($faculty['username']) ?></td>
                                        <td><?= esc($faculty['email']) ?></td>
                                        <td><span class="badge bg-soft-primary text-primary"><?= esc($faculty['department']) ?></span></td>
                                        <td><?= esc($faculty['mobile']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No faculty found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="approvedModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-success">Approved Events</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Category</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($approved_list)): ?>
                                <?php foreach($approved_list as $event): ?>
                                    <tr>
                                        <td class="fw-bold"><?= esc($event['event_name']) ?></td>
                                        <td><?= esc($event['category']) ?></td>
                                        <td><span class="text-muted"><?= esc($event['event_date']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">No approved events found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pendingModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-warning">Pending Approvals</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Faculty</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pending_list)): ?>
                                <?php foreach($pending_list as $event): ?>
                                    <tr>
                                        <td class="fw-bold"><?= esc($event['event_name']) ?></td>
                                        <td><?= esc($event['faculty_name'] ?? 'Faculty') ?></td>
                                        <td><span class="text-muted"><?= esc($event['event_date']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">No pending approvals found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold">Active Students</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush">
                    <?php if(!empty($student_list)): ?>
                        <?php foreach($student_list as $student): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= esc($student['name'] ?? $student['username'] ?? $student['email']) ?></span>
                                <small class="text-muted"><?= esc($student['email']) ?></small>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-muted">No students found.</p>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card { cursor: pointer; transition: 0.3s; }
    .stat-card:hover { transform: translateY(-5px); background-color: #f1f8ff; }
    .bg-soft-primary { background-color: #e7f1ff; }
</style>

<?= view('layouts/admin_footer') ?>