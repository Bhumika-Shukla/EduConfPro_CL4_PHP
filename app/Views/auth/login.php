<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    :root { --primary-gradient: linear-gradient(135deg, #0072ff 0%, #00c6ff 100%); }
    .auth-container { 
        min-height: 100vh; background: radial-gradient(circle at top right, #eef2f3, #8e9eab);
        display: flex; align-items: center; justify-content: center; padding: 20px;
    }
    .login-glass-card { 
        background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 30px;
        width: 100%; max-width: 420px; padding: 40px; box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        animation: slideUp 0.8s ease-out;
    }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .form-control-custom { background: #f8f9fa; border: 2px solid transparent; border-radius: 15px; padding: 12px 15px; transition: 0.3s; }
    .form-control-custom:focus { border-color: #0072ff; background: #fff; box-shadow: none; }
    .btn-login { background: var(--primary-gradient); border: none; border-radius: 15px; color: white; font-weight: 700; transition: 0.4s; }
    .btn-login:hover:not(:disabled) { transform: scale(1.03); box-shadow: 0 10px 20px rgba(0,114,255,0.3); }
    .dynamic-star { color: #ff4757; opacity: 0; transition: 0.3s; font-weight: bold; }
    
    .register-link { color: #0072ff; text-decoration: none; font-weight: 700; transition: 0.3s; }
    .register-link:hover { text-decoration: underline; color: #001F72; }
</style>

<div class="auth-container">
    <div class="login-glass-card shadow-lg">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #2d3436;">Login <span style="color: #0072ff;">EduConfPro</span></h2>
            <p class="text-muted small">Elevating University Experiences</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small text-center mb-3"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= site_url('user/dashboard') ?>" method="GET">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label class="form-label small fw-bold">Username <span id="star-user" class="dynamic-star">*</span></label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-user text-primary"></i></span>
                    <input type="text" id="user-field" name="username" class="form-control form-control-custom" placeholder="Enter your username" required autocomplete="off">
                </div>
                <div id="user-error" class="text-danger mt-1 small" style="display:none;">Username must be at least 3 characters long</div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold">Password <span id="star-pass" class="dynamic-star">*</span></label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-lock text-primary"></i></span>
                    <input type="password" id="pass-field" name="password" class="form-control form-control-custom" placeholder="••••••••" required disabled>
                </div>
                <small class="text-muted" id="lock-msg" style="font-size: 10px;">Enter a valid username to unlock.</small>
            </div>

            <button type="submit" id="submit-btn" class="btn btn-login w-100 py-3 mt-2" disabled>
                LOGIN NOW <i class="fas fa-rocket ms-2"></i>
            </button>
            
            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Don't have an account?</p>
                <a href="<?= site_url('auth/register') ?>" class="register-link">Create New Account</a>
            </div>
        </form>
    </div>
</div>

<script>
    const userField = document.getElementById('user-field'), 
          passField = document.getElementById('pass-field'),
          submitBtn = document.getElementById('submit-btn'), 
          userError = document.getElementById('user-error');

    userField.addEventListener('input', function() {
        // Simple validation: username must be at least 3 chars
        const isValid = this.value.length >= 3;
        document.getElementById('star-user').style.opacity = this.value.length > 0 ? "1" : "0";

        if (this.value.length === 0) {
            userError.style.display = "none";
        } else {
            userError.style.display = isValid ? "none" : "block";
        }
        
        passField.disabled = !isValid;
        if(!isValid) {
            submitBtn.disabled = true;
            passField.value = "";
            document.getElementById('star-pass').style.opacity = "0";
        }
    });

    passField.addEventListener('input', function() {
        document.getElementById('star-pass').style.opacity = this.value.length > 0 ? "1" : "0";
        submitBtn.disabled = this.value.length < 1;
    });
</script>