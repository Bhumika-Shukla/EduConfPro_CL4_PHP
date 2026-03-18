<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Profile | EduConf Pro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; margin: 0; display: flex; overflow: hidden; } 
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 20px 30px; height: 100vh; display: flex; flex-direction: column; overflow-y: auto; }
        .profile-banner { background: linear-gradient(135deg, #0061ff, #60efff); border-radius: 20px; padding: 20px 30px; color: #fff; margin-bottom: 20px; box-shadow: 0 10px 30px rgba(0, 97, 255, 0.15); }
        .profile-avatar-xl { width: 80px; height: 80px; background: #fff; color: #0061ff; font-size: 30px; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 4px solid rgba(255,255,255,0.3); }
        .card-box { background: #fff; border-radius: 18px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); height: 100%; }
        .form-label { font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 4px; }
        .form-control { border-radius: 8px; padding: 8px 12px; font-size: 0.9rem; border: 1px solid #e2e8f0; }
        .form-control:read-only { background-color: #f8fafc; }
        .settings-list { list-style: none; padding: 0; margin: 0; }
        .settings-list li { padding: 10px 12px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; transition: 0.3s; cursor: pointer; }
        .settings-list li:hover { background: #f1f5f9; }
        .logout { color: #ef4444; font-weight: 600; }
        @media (max-width: 992px) { .main-content { margin-left: 0; width: 100%; } }
    </style>
</head>
<body>

    <?= view('layouts/faculty_sidebar') ?>

    <main class="main-content">
        <div class="profile-banner">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-avatar-xl">
                    <span><?= substr(esc($faculty['full_name'] ?? 'F'), 0, 1) ?></span>
                </div>
                <div>
                    <h4 class="fw-800 mb-0"><?= esc($faculty['full_name'] ?? 'Faculty Name') ?></h4>
                    <p class="mb-0 opacity-75 small"><i class="bi bi-patch-check-fill"></i> <?= esc($faculty['department'] ?? 'Department') ?></p>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase small">Personal Details</h6>
                        <button class="btn btn-primary btn-sm rounded-pill px-3" onclick="toggleEdit()" id="editBtn">Edit Profile</button>
                    </div>

                    <form id="profileForm" action="<?= base_url('faculty/update-profile') ?>" method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control editable" value="<?= esc($faculty['full_name'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id" class="form-control editable" value="<?= esc($faculty['employee_id'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Official Email</label>
                            <input type="email" class="form-control" value="<?= esc($faculty['email'] ?? '') ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control editable" value="<?= esc($faculty['phone'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <input type="text" name="department" class="form-control editable" value="<?= esc($faculty['department'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" class="form-control editable" value="<?= esc($faculty['designation'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Experience</label>
                            <input type="text" name="experience" class="form-control editable" value="<?= esc($faculty['experience'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Biography</label>
                            <textarea name="bio" class="form-control editable" rows="4" readonly><?= esc($faculty['bio'] ?? 'Update your bio here.') ?></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-box">
                    <h6 class="fw-bold mb-2 text-uppercase small text-muted">Security & Settings</h6>
                    <ul class="settings-list">
                        <li data-bs-toggle="modal" data-bs-target="#passwordModal">
                            <span><i class="bi bi-shield-lock me-2 text-primary"></i> Change Password</span> 
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </li>
                        <li class="logout mt-2" onclick="handleLogout()">
                            <span><i class="bi bi-box-arrow-right me-2"></i> Logout</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('faculty/update-password') ?>" method="POST" class="modal-content border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Update Security</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Enter at least 6 characters" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Change & Notify Me</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleEdit() {
            const btn = document.getElementById('editBtn');
            const form = document.getElementById('profileForm');
            const isEditing = btn.innerText === "Save Changes";
            
            if (!isEditing) {
                document.querySelectorAll('.editable').forEach(el => {
                    el.removeAttribute('readonly');
                    el.style.backgroundColor = "#fff";
                    el.style.border = "1px solid #0061ff";
                });
                btn.innerText = "Save Changes";
                btn.className = "btn btn-success btn-sm rounded-pill px-3";
            } else {
                form.submit();
            }
        }

        function handleLogout() {
            if(confirm("Are you sure you want to logout?")) {
                window.location.href = "<?= base_url('auth/logout') ?>";
            }
        }
    </script>
</body>
</html>