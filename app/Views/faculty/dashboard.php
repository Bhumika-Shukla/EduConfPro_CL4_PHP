<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard | EduConf Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary-blue: #002D80; }
        body { background-color: #f8faff; font-family: 'Segoe UI', sans-serif; display: flex; }
        .main-content { margin-left: var(--sidebar-width); width: 100%; padding: 40px; }
        .stat-card { border: none; border-radius: 15px; padding: 25px; color: white; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .bg-conf { background: linear-gradient(135deg, #0061ff 0%, #60efff 100%); }
        .bg-web { background: linear-gradient(135deg, #6f42c1 0%, #a29bfe 100%); }
        .bg-work { background: linear-gradient(135deg, #20c997 0%, #00f2fe 100%); }
        @media (max-width: 992px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<?= view('layouts/faculty_sidebar') ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark">Welcome Back, Faculty!</h2>
            <p class="text-muted">Manage your events and track engagement here.</p>
        </div>
        <div class="text-end">
            <h5 id="current-date" class="mb-0 fw-bold"></h5>
            <span class="text-muted">Academic Session 2025-26</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card bg-conf">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h3>Conferences</h3>
                <p class="mb-0">Manage all your academic conferences</p>
                <a href="<?= base_url('faculty/category/conference') ?>" class="btn btn-light btn-sm mt-3 rounded-pill px-4">Enter</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-web">
                <i class="fas fa-laptop fa-2x mb-3"></i>
                <h3>Webinars</h3>
                <p class="mb-0">Track online webinars and attendees</p>
                <a href="<?= base_url('faculty/category/webinar') ?>" class="btn btn-light btn-sm mt-3 rounded-pill px-4">Enter</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-work">
                <i class="fas fa-tools fa-2x mb-3"></i>
                <h3>Workshops</h3>
                <p class="mb-0">Organize hands-on technical sessions</p>
                <a href="<?= base_url('faculty/category/workshop') ?>" class="btn btn-light btn-sm mt-3 rounded-pill px-4">Enter</a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4" style="min-height: 300px;">
                <h5 class="fw-bold mb-4">Recent Activity</h5>
                <p class="text-muted">You haven't posted any updates today.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                <h5 class="fw-bold mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-3"><a href="<?= base_url('faculty/profile') ?>" class="text-decoration-none text-dark"><i class="fas fa-user-circle me-2 text-primary"></i> Update Profile</a></li>
                    <li class="mb-3"><a href="<?= base_url('faculty/attendance') ?>" class="text-decoration-none text-dark"><i class="fas fa-clipboard-check me-2 text-success"></i> Mark Attendance</a></li>
                    <li><a href="<?= base_url('faculty/feedback') ?>" class="text-decoration-none text-dark"><i class="fas fa-comments me-2 text-info"></i> View Feedback</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('current-date').innerText = new Date().toLocaleDateString('en-GB', {
        day: 'numeric', month: 'short', year: 'numeric'
    });
</script>
</body>
</html>