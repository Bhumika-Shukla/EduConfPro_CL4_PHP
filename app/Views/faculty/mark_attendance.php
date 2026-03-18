<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance | Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .content-wrapper { margin-left: 260px; padding: 40px; transition: all 0.3s; }
        .card { border-radius: 15px; border: none; }
        .form-select-sm { cursor: pointer; }
        @media (max-width: 991.98px) { .content-wrapper { margin-left: 0; } }
    </style>
</head>
<body>

<?= view('layouts/faculty_header') ?>

<div class="d-flex">
    <?= view('layouts/faculty_sidebar') ?>

    <main class="content-wrapper w-100">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Mark Student Attendance</h2>
                    <p class="text-muted small mb-0"><i class="far fa-calendar-alt me-1"></i> Date: <?= date('d M, Y') ?></p>
                </div>
                <a href="<?= base_url('faculty/attendance') ?>" class="btn btn-outline-secondary rounded-pill shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> Back to Report
                </a>
            </div>

            <div class="card shadow-sm p-4">
                <div class="mb-3 d-flex justify-content-end">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-success" onclick="markAll('Present')">All Present</button>
                        <button type="button" class="btn btn-outline-danger" onclick="markAll('Absent')">All Absent</button>
                    </div>
                </div>

                <form action="<?= base_url('faculty/attendance/save') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="table-light">
                                <tr>
                                    <th width="40%">Student Name</th>
                                    <th width="30%">Admission No</th>
                                    <th width="30%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($students)): ?>
                                    <?php foreach($students as $s): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3 bg-light rounded-circle p-2 text-center" style="width: 35px;">
                                                    <i class="fas fa-user text-secondary"></i>
                                                </div>
                                                <span class="fw-bold text-dark"><?= esc($s->username) ?></span>
                                            </div>
                                            <input type="hidden" name="student_ids[]" value="<?= $s->id ?>">
                                            <input type="hidden" name="name_<?= $s->id ?>" value="<?= $s->username ?>">
                                        </td>
                                        <td>
                                            <span class="badge bg-soft-primary text-primary border border-primary px-3 py-2 rounded-pill">
                                                ID: <?= esc($s->id) ?>
                                            </span>
                                            <input type="hidden" name="roll_<?= $s->id ?>" value="<?= esc($s->id) ?>">
                                        </td>
                                        <td>
                                            <select name="status[<?= $s->id ?>]" class="form-select form-select-sm shadow-sm w-auto attendance-select">
                                                <option value="Present" class="text-success">Present</option>
                                                <option value="Absent" class="text-danger">Absent</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">
                                            <i class="fas fa-user-slash fa-3x mb-3 opacity-25"></i>
                                            <p>No students found with 'student' role.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-4 text-end">
                        <button type="reset" class="btn btn-light rounded-pill px-4 me-2">
                            <i class="fas fa-undo me-1"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">
                            <i class="fas fa-check-circle me-2"></i> Confirm & Save Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
    function markAll(status) {
        const selects = document.querySelectorAll('.attendance-select');
        selects.forEach(select => {
            select.value = status;
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>