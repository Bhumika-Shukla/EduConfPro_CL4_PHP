<?= view('layouts/student_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    :root {
        --brand-primary: #0056b3;
        --brand-secondary: #00d2ff;
        --glass-bg: rgba(255, 255, 255, 0.8);
        --glass-border: rgba(255, 255, 255, 0.3);
    }

    body {
        background: #f0f4f8;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* --- Profile Header Card --- */
    .profile-header-card {
        background: linear-gradient(135deg, #003399 0%, #6f42c1 100%);
        border-radius: 30px;
        padding: 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        background: white;
        color: var(--brand-primary);
        font-size: 50px;
        font-weight: 800;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        border: 5px solid rgba(255,255,255,0.2);
    }

    /* --- Glass Form Card --- */
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    .form-label {
        font-weight: 700;
        color: #475569;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        background: rgba(255,255,255,0.9);
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--brand-secondary);
        box-shadow: 0 0 0 4px rgba(0, 210, 255, 0.1);
    }

    .section-title {
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-update {
        background: linear-gradient(135deg, #0056b3, #00d2ff);
        color: white;
        border: none;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-update:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 86, 179, 0.3);
        color: white;
    }

    /* Floating Decoration */
    .float-shape {
        position: absolute;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        z-index: 1;
    }
</style>

<div class="container py-5 profile-container animate__animated animate__fadeIn">

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__backInDown" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> Profile updated successfully!
        </div>
    <?php endif; ?>

    <div class="profile-header-card shadow-lg">
        <div class="float-shape" style="width: 200px; height: 200px; top: -100px; right: -50px;"></div>
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-md-auto mb-3 mb-md-0">
                <?php
                    // Session keys check based on your app logic
                    $userName = session()->get('full_name') ?? session()->get('user_name') ?? 'Student';
                    $userEmail = session()->get('email') ?? session()->get('user_email') ?? 'student@college.edu';
                    $initials = strtoupper(substr($userName, 0, 1));
                ?>
                <div class="profile-avatar-large mx-auto">
                    <?= $initials ?>
                </div>
            </div>
            <div class="col-md">
                <h2 class="fw-bold mb-1"><?= esc($userName) ?></h2>
                <p class="mb-0 opacity-75"><i class="bi bi-mortarboard-fill me-2"></i> Student ID: #ECP-<?= rand(1000, 9999) ?></p>
                <p class="mb-0 opacity-75"><i class="bi bi-envelope-at-fill me-2"></i> <?= esc($userEmail) ?></p>
            </div>
            <div class="col-md-auto mt-3 mt-md-0">
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-bold">Verified Account</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="glass-card h-100">
                <h4 class="section-title"><i class="bi bi-person-gear text-primary"></i> Personal Information</h4>
                
                <form action="<?= base_url('student/update-profile') ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= esc($userName) ?>" placeholder="Enter name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= esc($userEmail) ?>" placeholder="Enter email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= esc(session()->get('phone')) ?>" placeholder="+91 00000 00000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?= esc(session()->get('dob')) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">College / University</label>
                            <input type="text" name="college" class="form-control" value="<?= esc(session()->get('college')) ?>" placeholder="Your College Name">
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-update">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="glass-card mb-4">
                <h4 class="section-title"><i class="bi bi-shield-lock text-primary"></i> Security</h4>
                <form action="<?= base_url('student/update-password') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100 rounded-pill fw-bold">Update Password</button>
                </form>
            </div>

            <div class="glass-card">
                <h4 class="section-title"><i class="bi bi-lightning-charge text-warning"></i> Activity</h4>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Profile Completion</span>
                    <span class="fw-bold small">80%</span>
                </div>
                <div class="progress mb-4" style="height: 8px;">
                    <div class="progress-bar bg-success rounded-pill" style="width: 80%"></div>
                </div>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-center mb-2 small">
                        <i class="bi bi-check2-circle text-success me-2"></i> Email Verified
                    </li>
                    <li class="d-flex align-items-center mb-0 small">
                        <i class="bi bi-clock-history text-muted me-2"></i> Joined Feb 2026
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/student_footer') ?>