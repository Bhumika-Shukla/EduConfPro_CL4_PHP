<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - EduConfPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .login-card { background: #fff; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 40px; border: none; }
        .brand-title { color: #003366; font-weight: 800; }
        .btn-admin { background: linear-gradient(to right, #003366, #007bff); border: none; padding: 12px; font-weight: bold; border-radius: 8px; color: white; }
    </style>
</head>
<body>

<div class="login-card text-center">
    <h2 class="brand-title">EduConf <span style="color: #00c6ff;">Pro</span></h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger small py-2"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(!session()->has('admin_reset_id')): ?>
        <p class="text-muted small mb-4">Admin Control Panel</p>
        <form action="<?= base_url('admin/authenticate') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="text-start mb-3">
                <label class="small fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@educonfpro.com" required>
            </div>
            <div class="text-start mb-3">
                <label class="small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-admin w-100">LOGIN TO DASHBOARD</button>
            <div class="mt-3">
                <a href="<?= base_url('admin/forgot-init') ?>" class="text-decoration-none small">Forgot Password?</a>
            </div>
        </form>

    <?php elseif(session()->get('admin_step') == 'email'): ?>
        <form action="<?= base_url('admin/verify-reset-email') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="text-start mb-3">
                <label class="small fw-bold">Enter Admin Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>
            <button type="submit" class="btn btn-admin w-100">Next</button>
        </form>

    <?php elseif(session()->get('admin_step') == 'setup'): ?>
        <form action="<?= base_url('admin/process-reset') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="setup">
            <div class="alert alert-info small">Pehli baar reset? Apna color set karein.</div>
            <div class="text-start mb-3">
                <label class="small fw-bold text-primary">What is your favorite color?</label>
                <input type="text" name="ans1" class="form-control mb-2" placeholder="Answer (e.g. Red)" required>
                <label class="small fw-bold">Confirm Color</label>
                <input type="text" name="ans2" class="form-control" placeholder="Repeat answer" required>
            </div>
            <button type="submit" class="btn btn-admin w-100">Save & Continue</button>
        </form>

    <?php elseif(session()->get('admin_step') == 'verify'): ?>
        <form action="<?= base_url('admin/process-reset') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="verify">
            <div class="text-start mb-3">
                <label class="small fw-bold">What is your favorite color?</label>
                <input type="text" name="ans1" class="form-control" required autofocus>
            </div>
            <button type="submit" class="btn btn-admin w-100">Verify Color</button>
        </form>

    <?php elseif(session()->get('admin_step') == 'final'): ?>
        <form action="<?= base_url('admin/process-reset') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="final">
            <div class="text-start mb-3">
                <label class="small fw-bold">New Password</label>
                <input type="password" name="password" class="form-control" required>
                <label class="small fw-bold">Confirm Password</label>
                <input type="password" name="conf_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold border-0">Reset & Go to Dashboard</button>
        </form>
    <?php endif; ?>

    <div class="mt-4">
        <a href="<?= base_url('/') ?>" class="text-decoration-none small text-muted">Back to Homepage</a>
    </div>
</div>

</body>
</html>