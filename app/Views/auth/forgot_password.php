<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - EduConfPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .card { background: #fff; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 40px; border: none; }
        .brand-title { color: #003366; font-weight: 800; margin-bottom: 20px; text-align: center; }
        /* Admin-style Blue-to-Cyan Gradient for general steps */
        .btn-admin { background: linear-gradient(to right, #003366, #007bff); border: none; padding: 12px; font-weight: bold; border-radius: 8px; color: white; transition: 0.3s; }
        .btn-admin:hover { opacity: 0.9; transform: translateY(-1px); }
        /* Admin-style Green Gradient for Final Step */
        .btn-success-admin { background: linear-gradient(to right, #28a745, #218838); border: none; padding: 12px; font-weight: bold; border-radius: 8px; color: white; }
    </style>
</head>
<body>

<div class="card">
    <h2 class="brand-title">EduConf <span style="color: #00c6ff;">Pro</span></h2>
    <p class="text-center text-muted small mb-4">Reset Your Password</p>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small text-center"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(!session()->has('reset_user_id')): ?>
        <form action="<?= base_url('auth/verify-security') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="text-start mb-3">
                <label class="small fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
            </div>
            <button type="submit" class="btn btn-admin w-100">CONTINUE</button>
        </form>

    <?php elseif(session()->has('setup_security')): ?>
        <form action="<?= base_url('auth/reset-password') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="setup_question" value="1">
            <div class="alert alert-info py-2 small text-center">First time reset? Set your security color.</div>
            <div class="text-start mb-3">
                <label class="small fw-bold text-primary">What is your favorite color?</label>
                <input type="text" name="answer" class="form-control mb-2" placeholder="Answer (e.g. Red)" required autofocus>
                <label class="small fw-bold">Confirm Color</label>
                <input type="text" name="confirm_answer" class="form-control" placeholder="Repeat answer" required>
            </div>
            <button type="submit" class="btn btn-admin w-100">SAVE & CONTINUE</button>
        </form>

    <?php elseif(session()->has('security_step')): ?>
        <form action="<?= base_url('auth/reset-password') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="verify_action" value="1">
            <div class="text-start mb-3">
                <label class="small fw-bold">What is your favorite color?</label>
                <input type="text" name="answer" class="form-control" placeholder="Enter your answer" required autofocus>
            </div>
            <button type="submit" class="btn btn-admin w-100">VERIFY COLOR</button>
        </form>

    <?php elseif(session()->has('allow_reset')): ?>
        <form action="<?= base_url('auth/reset-password') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="final_reset" value="1">
            <div class="text-start mb-3">
                <label class="small fw-bold">New Password</label>
                <input type="password" name="password" class="form-control" minlength="6" placeholder="••••••••" required>
            </div>
            <div class="text-start mb-3">
                <label class="small fw-bold">Confirm New Password</label>
                <input type="password" name="conf_password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-success-admin w-100">RESET & GO TO DASHBOARD</button>
        </form>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?= base_url('auth/login') ?>" class="text-decoration-none small text-muted">Back to Login</a>
    </div>
</div>

</body>
</html>