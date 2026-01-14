<?= view('layouts/student_header') ?>

<div class="container-fluid px-4">

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title fw-bold">My <span class="text-primary">Registrations</span> 📋</h1>
            <p class="page-subtitle text-muted">Manage and track all the events you have participated in.</p>
        </div>
        <div class="header-actions">
            <a href="<?= base_url('user/explore_events') ?>" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-search me-2"></i> Explore More Events
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-primary border-0 shadow-sm p-3 rounded-4 bg-white d-flex align-items-center">
                <div class="stat-icon bg-soft-primary p-3 rounded-circle me-3">
                    <i class="bi bi-calendar-event text-primary fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">12</h4>
                    <small class="text-muted">Total Joined</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-warning border-0 shadow-sm p-3 rounded-4 bg-white d-flex align-items-center">
                <div class="stat-icon bg-soft-warning p-3 rounded-circle me-3">
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">3</h4>
                    <small class="text-muted">Upcoming</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-success border-0 shadow-sm p-3 rounded-4 bg-white d-flex align-items-center">
                <div class="stat-icon bg-soft-success p-3 rounded-circle me-3">
                    <i class="bi bi-check2-circle text-success fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">9</h4>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
        <div class="card-header-custom p-4 border-bottom bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="card-title-custom mb-0 fw-bold">
                <i class="bi bi-list-stars text-primary me-2"></i> Registration History
            </h5>
            <div class="nav nav-pills" id="pills-tab" role="tablist">
                <button class="nav-link active py-1 px-3 me-2 small rounded-pill" data-bs-toggle="pill">All</button>
                <button class="nav-link py-1 px-3 me-2 small rounded-pill text-muted" data-bs-toggle="pill">Active</button>
                <button class="nav-link py-1 px-3 small rounded-pill text-muted" data-bs-toggle="pill">Past</button>
            </div>
        </div>

        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4 border-0 py-3">Event Name</th>
                            <th class="border-0 py-3">Date & Time</th>
                            <th class="border-0 py-3">Venue</th>
                            <th class="border-0 py-3">Status</th>
                            <th class="border-0 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Sample Static Array (Same as Dashboard style)
                        $my_events = [
                            ['name' => 'Legacy Systems Summit', 'date' => '2026-01-15', 'time' => '10:00 AM', 'venue' => 'Berlin Hall', 'status' => 'Upcoming'],
                            ['name' => 'AI & Future Workshop', 'date' => '2025-12-20', 'time' => '02:00 PM', 'venue' => 'Online', 'status' => 'Completed'],
                            ['name' => 'Tech Career Fair', 'date' => '2025-11-10', 'time' => '11:00 AM', 'venue' => 'College Ground', 'status' => 'Completed'],
                            ['name' => 'Cyber Security Seminar', 'date' => '2026-02-05', 'time' => '09:30 AM', 'venue' => 'Lab 3', 'status' => 'Pending']
                        ];

                        foreach ($my_events as $event): 
                            $statusClass = strtolower($event['status']);
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="event-icon-small bg-soft-primary p-2 rounded-3 me-3">
                                        <i class="bi bi-lightning-fill text-primary"></i>
                                    </div>
                                    <span class="fw-semibold text-dark"><?= esc($event['name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold mb-0"><?= date('D, d M Y', strtotime($event['date'])) ?></div>
                                <div class="text-muted small"><?= $event['time'] ?></div>
                            </td>
                            <td><span class="text-muted small"><i class="bi bi-geo-alt me-1"></i> <?= $event['venue'] ?></span></td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 status-badge-<?= $statusClass ?>">
                                    <?= $event['status'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($event['status'] == 'Completed'): ?>
                                    <a href="#" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                        <i class="bi bi-download me-1"></i> Certificate
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-light btn-sm rounded-pill px-3 text-muted">View Details</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling to match your Dashboard Theme */
    .bg-soft-primary { background: rgba(13, 110, 253, 0.1); }
    .bg-soft-success { background: rgba(25, 135, 84, 0.1); }
    .bg-soft-warning { background: rgba(255, 193, 7, 0.1); }
    
    .status-badge-upcoming { background: #e0f2ff; color: #007bff; }
    .status-badge-completed { background: #dcfce7; color: #15803d; }
    .status-badge-pending { background: #fef9c3; color: #854d0e; }
    
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .table tbody td { padding: 1.25rem 0.75rem; border-color: #f1f1f1; }
    
    .nav-pills .nav-link.active { background-color: #0d6efd; color: white !important; }
    .nav-pills .nav-link:not(.active):hover { background-color: #f8f9fa; }
</style>

<?= view('layouts/student_footer') ?>