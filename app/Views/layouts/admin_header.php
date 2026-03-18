<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConf Pro | Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-width: 260px; --primary-color: #0061ff; }
        body { background-color: #f8fafc; margin: 0; font-family: 'Segoe UI', sans-serif; }
        
        .top-navbar {
            height: 70px; background: #fff; padding: 0 30px;
            position: fixed; top: 0; right: 0; left: var(--sidebar-width);
            z-index: 1050; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex; align-items: center; justify-content: space-between;
        }

        /* Direct Link Hover Effect */
        .profile-direct-link {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 15px;
            border-radius: 50px;
            transition: 0.3s;
            background: transparent;
        }

        .profile-direct-link:hover {
            background-color: #f0f7ff;
        }

        .avatar-circle {
            width: 40px; height: 40px; 
            border: 2px solid #fff; 
            box-shadow: 0 0 0 2px var(--primary-color);
            display: flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body>

    <header class="top-navbar">
        <div class="d-flex align-items-center">
            <h5 class="mb-0 fw-bold text-dark d-none d-md-block">Admin Control Center</h5>
        </div>
        
        <a href="<?= base_url('admin/profile') ?>" class="profile-direct-link">
            <div class="text-end d-none d-sm-block">
                <p class="mb-0 fw-bold lh-1 text-primary">
                    <?= session()->get('user_name') ?? 'Super Admin' ?>
                </p>
                <small class="text-muted" style="font-size: 11px;">Edit Profile</small>
            </div>

            <div class="bg-primary text-white rounded-circle fw-bold avatar-circle">
                <?php 
                    $name = session()->get('user_name') ?? 'SA';
                    echo strtoupper(substr($name, 0, 1)); 
                ?>
            </div>
        </a>
    </header>

    <div class="content-wrapper" style="margin-top: 70px;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>