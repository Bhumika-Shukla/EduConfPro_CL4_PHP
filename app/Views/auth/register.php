<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EduConfPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --royal-blue: #0052cc; --deep-blue: #071e3d; --neon-blue: #00d2ff; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #eef4ff, #f8fbff); }
        .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
        .register-card { background: #fff; width: 100%; max-width: 850px; border-radius: 25px; padding: 45px; box-shadow: 0 20px 50px rgba(0,0,0,.05); border: none; }
        .section-title { font-weight: 700; margin: 30px 0 20px; color: var(--royal-blue); border-left: 5px solid var(--royal-blue); padding-left: 15px; font-size: 1rem; text-transform: uppercase; }
        .form-control, .form-select { border-radius: 12px; background-color: #f9fbff; border: 1.5px solid #eef2f8; padding: 12px 18px; font-size: 0.9rem; }
        .form-control:focus { border-color: var(--neon-blue); box-shadow: none; background: #fff; }
        .btn-tech { background: linear-gradient(45deg, var(--royal-blue), var(--neon-blue)); color: white; border: none; padding: 16px; border-radius: 15px; font-weight: 700; width: 100%; transition: 0.4s; cursor: pointer; }
        .btn-tech:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 82, 204, 0.3); color: white; }
        .btn-tech:disabled { background: #ccc; cursor: not-allowed; }
        .role-box { border: 2px solid #eef2f8; border-radius: 15px; padding: 15px; cursor: pointer; text-align: center; transition: 0.3s; background: #f9fbff; }
        .role-check { display: none; }
        .role-check:checked + .role-box { border-color: var(--royal-blue); background: rgba(0, 82, 204, 0.05); color: var(--royal-blue); font-weight: bold; }
        .error-msg { color: #dc3545; font-size: 0.75rem; margin-top: 5px; display: none; }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="register-card" data-aos="zoom-in">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--deep-blue);">Join <span style="color: var(--royal-blue);">EduConfPro</span></h2>
            <p class="text-muted" id="role-text">Create your account to access the student portal</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4 mb-4"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('auth/doRegister') ?>" method="POST" id="regForm" novalidate>
            <?= csrf_field() ?>
            
            <div class="section-title">Select Your Role</div>
            <div class="row mb-4">
                <div class="col-6">
                    <label class="w-100">
                        <input type="radio" name="role" value="student" class="role-check" checked onclick="toggleRole('student')">
                        <div class="role-box"><i class="fas fa-user-graduate mb-2"></i><br>Student</div>
                    </label>
                </div>
                <div class="col-6">
                    <label class="w-100">
                        <input type="radio" name="role" value="faculty" class="role-check" onclick="toggleRole('faculty')">
                        <div class="role-box"><i class="fas fa-chalkboard-teacher mb-2"></i><br>Faculty</div>
                    </label>
                </div>
            </div>

            <div class="section-title">Personal Details</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter Name" required value="<?= old('full_name') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email Address *</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="email@university.edu" required value="<?= old('email') ?>">
                    <div id="email-error" class="error-msg">This email is already registered!</div>
                    <div id="email-loading" class="text-muted" style="font-size: 0.7rem; display:none;"><i class="fas fa-spinner fa-spin"></i> Checking...</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Mobile Number *</label>
                    <input type="text" name="mobile" id="mobile" class="form-control" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="10 Digit Number" required value="<?= old('mobile') ?>">
                    <div id="mobile-error" class="error-msg">Please enter a valid 10-digit number</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Gender *</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select</option>
                        <option value="Male" <?= old('gender') == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= old('gender') == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
            </div>

            <div class="section-title" id="academic-header">Academic Details</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label id="id-label">Student ID *</label>
                    <input type="text" name="id_number" class="form-control" placeholder="ID Number" required value="<?= old('id_number') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label>University / College *</label>
                    <input type="text" name="college" class="form-control" placeholder="College Name" required value="<?= old('college') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label id="dept-label">Current Course *</label>
                    <input type="text" name="course_dept" class="form-control" placeholder="Department" required value="<?= old('course_dept') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label id="exp-label">Year / Semester</label>
                    <input type="text" name="year_exp" class="form-control" placeholder="Year/Exp" value="<?= old('year_exp') ?>">
                </div>
            </div>

            <div class="section-title">Security</div>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label>Password *</label>
                    <input type="password" name="password" id="pass" class="form-control" minlength="8" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Confirm Password *</label>
                    <input type="password" id="cpass" class="form-control" required>
                    <div id="pass-error" class="error-msg">Passwords do not match!</div>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn-tech">REGISTER NOW <i class="fas fa-arrow-right ms-2"></i></button>
            <p class="text-center mt-4">Already have an account? <a href="<?= base_url('auth/login') ?>" class="text-decoration-none fw-bold">Log In</a></p>
        </form>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
    let isEmailValid = true;

    function toggleRole(role) {
        document.getElementById('role-text').innerText = "Create your account to access the " + role + " portal";
        document.getElementById('academic-header').innerText = (role === 'student') ? "Academic Details" : "Professional Details";
        document.getElementById('id-label').innerText = (role === 'student') ? "Student ID *" : "Faculty ID *";
        document.getElementById('dept-label').innerText = (role === 'student') ? "Current Course *" : "Department *";
        document.getElementById('exp-label').innerText = (role === 'student') ? "Year / Semester" : "Total Experience";
    }

    document.getElementById('email').addEventListener('blur', function() {
        let email = this.value;
        let emailError = document.getElementById('email-error');
        let emailLoading = document.getElementById('email-loading');
        if (email.length > 5 && email.includes('@')) {
            emailLoading.style.display = 'block';
            fetch('<?= base_url('auth/checkEmail') ?>?email=' + email)
                .then(response => response.json())
                .then(data => {
                    emailLoading.style.display = 'none';
                    if (data.exists) {
                        emailError.style.display = 'block';
                        isEmailValid = false;
                    } else {
                        emailError.style.display = 'none';
                        isEmailValid = true;
                    }
                });
        }
    });

    document.getElementById('regForm').onsubmit = function(e) {
        let pass = document.getElementById('pass').value;
        let cpass = document.getElementById('cpass').value;
        let mobile = document.getElementById('mobile').value;

        if(!isEmailValid) { alert("Email already exists!"); e.preventDefault(); return false; }
        if(pass !== cpass) { document.getElementById('pass-error').style.display = 'block'; e.preventDefault(); return false; }
        if(mobile.length !== 10) { document.getElementById('mobile-error').style.display = 'block'; e.preventDefault(); return false; }
        
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    };
</script>
</body>
</html>