<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduConfPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary-gradient: linear-gradient(135deg, #0072ff 0%, #00c6ff 100%); }
        .auth-container { min-height: 100vh; background: radial-gradient(circle at top right, #eef2f3, #8e9eab); display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 30px; width: 100%; max-width: 420px; padding: 40px; box-shadow: 0 25px 50px rgba(0,0,0,0.1); }
        .form-control-custom { background: #f8f9fa; border: 2px solid transparent; border-radius: 15px; padding: 12px 15px; transition: 0.3s; }
        .form-control-custom:focus { border-color: #0072ff; background: #fff; box-shadow: none; }
        .btn-login { background: var(--primary-gradient); border: none; border-radius: 15px; color: white; font-weight: 700; transition: 0.4s; }
        .btn-login:disabled { opacity: 0.6; cursor: not-allowed; }
        .role-selector { display: flex; gap: 10px; margin-bottom: 20px; }
        .role-option { flex: 1; }
        .role-check { display: none; }
        .role-label { display: block; padding: 10px; text-align: center; background: #f8f9fa; border: 2px solid #eee; border-radius: 12px; cursor: pointer; transition: 0.3s; font-weight: 600; font-size: 0.8rem; }
        .role-check:checked + .role-label { border-color: #0072ff; background: #eef6ff; color: #0072ff; }
        .register-link { color: #0072ff; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="login-glass-card">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Login <span style="color: #0072ff;">EduConfPro</span></h2>
            <p class="text-muted small">Elevating University Experiences</p>
        </div>

        <div id="flash-message">
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small rounded-3 mb-3"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success small rounded-3 mb-3"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
        </div>

        <?php $fixedRole = $_GET['role'] ?? old('role') ?? 'student'; ?>

        <form action="<?= base_url('auth/doLogin') ?>" method="POST" id="loginForm">
            <?= csrf_field() ?> 
            
            <label class="form-label small fw-bold">Login As:</label>
            <div class="role-selector">
                <div class="role-option">
                    <input type="radio" name="role" value="student" id="roleStudent" class="role-check" <?= ($fixedRole == 'student') ? 'checked' : '' ?>>
                    <label for="roleStudent" class="role-label"><i class="fas fa-user-graduate me-1"></i> Student</label>
                </div>
                <div class="role-option">
                    <input type="radio" name="role" value="faculty" id="roleFaculty" class="role-check" <?= ($fixedRole == 'faculty') ? 'checked' : '' ?>>
                    <label for="roleFaculty" class="role-label"><i class="fas fa-chalkboard-teacher me-1"></i> Faculty</label>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-bold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-envelope text-primary"></i></span>
                    <input type="email" name="email" id="user-field" class="form-control form-control-custom" placeholder="name@example.com" required value="<?= old('email') ?>">
                </div>
                <div id="user-error" class="text-danger mt-1 small" style="display:none;">Please enter a valid email.</div>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-lock text-primary"></i></span>
                    <input type="password" name="password" id="pass-field" class="form-control form-control-custom" placeholder="••••••••" required disabled>
                </div>
                <small class="text-muted" id="lock-msg" style="font-size: 10px;">Enter valid email to unlock password.</small>
            </div>

            <div class="text-end mb-4">
                <a href="<?= base_url('auth/forgot-password') ?>" class="text-decoration-none small text-muted">Forgot Password?</a>
            </div>

            <button type="submit" id="submit-btn" class="btn btn-login w-100 py-3 mt-2" disabled>
                LOGIN NOW <i class="fas fa-rocket ms-2"></i>
            </button>
            
            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Don't have an account? <a href="<?= base_url('auth/register') ?>" class="register-link">Register</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    const userField = document.getElementById('user-field'), 
          passField = document.getElementById('pass-field'),
          submitBtn = document.getElementById('submit-btn'), 
          userError = document.getElementById('user-error'),
          lockMsg = document.getElementById('lock-msg'),
          flashMsg = document.getElementById('flash-message');

    const validateEmail = (email) => {
        return String(email).toLowerCase().match(/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/);
    };

    function checkFields() {
        const isValidEmail = validateEmail(userField.value);
        if(isValidEmail) {
            userError.style.display = "none";
            passField.disabled = false;
            lockMsg.style.display = "none";
            submitBtn.disabled = passField.value.length < 6;
        } else {
            userError.style.display = userField.value.length > 5 ? "block" : "none";
            passField.disabled = true;
            lockMsg.style.display = "block";
            submitBtn.disabled = true;
        }
    }

    userField.addEventListener('input', checkFields);
    passField.addEventListener('input', checkFields);

    // Initial check for 'old' values
    window.onload = checkFields;

    setTimeout(() => {
        if(flashMsg) flashMsg.style.transition = '0.5s';
        if(flashMsg) flashMsg.style.opacity = '0';
        setTimeout(() => { if(flashMsg) flashMsg.style.display = 'none'; }, 500);
    }, 5000);
</script>
</body>
</html>