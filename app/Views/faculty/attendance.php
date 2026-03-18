<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report | Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .content-wrapper { margin-left: 260px; transition: all 0.3s; min-height: 100vh; padding-bottom: 50px; }
        .stat-card { border: none; border-radius: 16px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .badge-present { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-absent { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        @media (max-width: 991.98px) { .content-wrapper { margin-left: 0; } }
    </style>
</head>
<body>

<?= view('layouts/faculty_header') ?>

<div class="d-flex">
    <?= view('layouts/faculty_sidebar') ?>

    <main class="content-wrapper w-100 p-4">
        <div class="container-fluid mt-4">
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Attendance Report</h2>
                    <p class="text-muted small">Monitor and track student presence records</p>
                </div>
                <a href="<?= base_url('faculty/attendance/mark') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Mark New Attendance
                </a>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #0061ff 0%, #60efff 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="opacity-75 mb-1">Total Records</h6>
                                <h3 class="fw-bold mb-0"><?= number_format($total ?? 0) ?></h3>
                            </div>
                            <i class="fas fa-users fa-2x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="opacity-75 mb-1">Present Today</h6>
                                <h3 class="fw-bold mb-0"><?= number_format($present ?? 0) ?></h3>
                            </div>
                            <i class="fas fa-user-check fa-2x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="opacity-75 mb-1">Absent Today</h6>
                                <h3 class="fw-bold mb-0"><?= number_format($absent ?? 0) ?></h3>
                            </div>
                            <i class="fas fa-user-times fa-2x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4">
                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Admission No</th>
                                <th>Course/Class</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><span class="fw-bold text-dark"><?= esc($row->student_name) ?></span></td>
                                    <td><code class="text-primary bg-light px-2 py-1 rounded"><?= esc($row->admission_no ?? 'N/A') ?></code></td>
                                    <td><?= esc($row->class_name) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= ($row->status == 'Present') ? 'badge-present text-success' : 'badge-absent text-danger' ?>">
                                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i> <?= $row->status ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M, Y', strtotime($row->attendance_date)) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 edit-btn" 
                                                data-id="<?= $row->id ?>" 
                                                data-name="<?= esc($row->student_name) ?>" 
                                                data-status="<?= $row->status ?>">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form action="<?= base_url('faculty/attendance/update') ?>" method="POST">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light border-0">
                    <h6 class="modal-title fw-bold">Update Status</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <input type="hidden" name="attendance_id" id="modal_id">
                    <div class="mb-3">
                        <p class="text-muted small mb-1">Editing attendance for</p>
                        <h6 id="modal_name" class="fw-bold text-dark"></h6>
                    </div>
                    <div class="form-group">
                        <select name="status" id="modal_status" class="form-select form-select-lg rounded-3">
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-light w-100 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#attendanceTable').DataTable({
            "responsive": true,
            "pageLength": 10,
            "autoWidth": false,
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search records..."
            },
            "columnDefs": [{ "targets": 6, "orderable": false }]
        });

        // Edit Button Click Logic
        $(document).on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const status = $(this).data('status');

            $('#modal_id').val(id);
            $('#modal_name').text(name);
            $('#modal_status').val(status);
            
            $('#editModal').modal('show');
        });
    });
</script>
</body>
</html>