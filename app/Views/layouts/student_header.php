<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'EduConfPro | Student Dashboard') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --brand-primary: #0056b3; --brand-dark: #003399; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .nav-link { color: #64748b !important; font-weight: 600; border-bottom: 2px solid transparent; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--brand-primary) !important; border-bottom: 2px solid var(--brand-primary); }
        .logo-container { width: 65px; height: 65px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .logo-img { width: 100%; height: 100%; object-fit: contain; transform: scale(1.9); }
        .user-avatar { background: var(--brand-primary); width: 38px; height: 38px; box-shadow: 0 4px 10px rgba(0, 86, 179, 0.2); }
    </style>
</head>
<body>
    <div class="top-bar py-2" style="background-color: var(--brand-dark);"> 
        <div class="container-fluid px-4 d-flex justify-content-between text-white">
            <small class="opacity-75"><i class="bi bi-envelope-fill me-1"></i> info@college.edu</small>
            <div class="social-links d-none d-sm-block"><i class="bi bi-facebook ms-3 opacity-75"></i><i class="bi bi-instagram ms-3 opacity-75"></i></div>
        </div>
    </div>
    <header class="bg-white shadow-sm sticky-top">
        <div class="container-fluid px-4 py-1 d-flex align-items-center justify-content-between">
            <a href="<?= site_url('student/dashboard') ?>" class="logo-container">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" class="logo-img">
            </a>
            <nav class="d-none d-lg-flex gap-2">
                <a href="<?= site_url('student/dashboard') ?>" class="nav-link <?= (url_is('student/dashboard')) ? 'active' : '' ?>">Dashboard</a>
                <a href="<?= site_url('student/event') ?>" class="nav-link <?= (url_is('student/event')) ? 'active' : '' ?>">Events</a>
                <a href="<?= site_url('student/event_register') ?>" class="nav-link <?= (url_is('student/event_register')) ? 'active' : '' ?>">My Registrations</a>
                <a href="<?= site_url('student/certificates') ?>" class="nav-link <?= (url_is('student/certificates')) ? 'active' : '' ?>">Certificates</a>
            </nav>
            <?php
                $userName = session()->get('username') ?? 'Student';
                $userEmail = session()->get('email') ?? 'student@college.edu';
                $initials = strtoupper(substr($userName, 0, 1));
            ?>
            <div class="dropdown">
                <button class="btn border-0 d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="user-avatar text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"><?= $initials ?></div>
                    <span class="fw-semibold d-none d-md-inline text-dark"><?= esc($userName) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                    <li class="px-3 py-2 border-bottom">
                        <p class="mb-0 fw-bold"><?= esc($userName) ?></p>
                        <small class="text-muted"><?= esc($userEmail) ?></small>
                    </li>
                    <li><a class="dropdown-item mt-2" href="<?= site_url('student/profile') ?>"><i class="bi bi-person me-2"></i> Profile</a></li>
                    <li><a class="dropdown-item text-danger" href="<?= site_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main class="py-4">