<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'College Event Management System') ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/student.css') ?>">
</head>

<body>

    <!-- ================= TOP BAR ================= -->
    <div class="top-bar">
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="contact-info">
                    <a href="mailto:info@college.edu" class="text-decoration-none">
                        <i class="bi bi-envelope-fill"></i> info@college.edu
                    </a>
                    <a href="tel:+911234567890" class="ms-3 text-decoration-none">
                        <i class="bi bi-telephone-fill"></i> +91 12345 67890
                    </a>
                </div>

                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= HEADER ================= -->
    <header class="dashboard-header">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between">

                <!-- Logo -->
                <a href="<?= base_url('/') ?>" class="logo-section text-decoration-none">
                    <div class="logo-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div class="logo-text">
                        EventHub
                        <span>College Events</span>
                    </div>
                </a>

                <!-- Mobile Menu Toggle -->
                <button class="d-lg-none mobile-toggle" onclick="toggleMenu()">
                    <i class="bi bi-list" id="menuIcon"></i>
                </button>

                <!-- Navigation -->
                <nav class="nav-menu" id="navMenu">
                    <a href="<?= base_url('user/dashboard') ?>"
                        class="nav-link <?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>

                    <a href="<?= base_url('user/explore_events') ?>"
                        class="nav-link <?= ($active_page ?? '') === 'explore_events' ? 'active' : '' ?>">
                        <i class="bi bi-calendar3"></i> Events
                    </a>

                    <a href="<?= base_url('user/my_events') ?>"
                        class="nav-link <?= ($active_page ?? '') === 'my_events' ? 'active' : '' ?>">
                        <i class="bi bi-clipboard-check"></i> My Registrations
                    </a>

                    <a href="<?= base_url('user/certificates') ?>"
                        class="nav-link <?= ($active_page ?? '') === 'certificates' ? 'active' : '' ?>">
                        <i class="bi bi-award-fill"></i> Certificates
                    </a>
                </nav>
                <!-- User Section -->
                <?php
                $userName = session()->get('user_name') ?? 'Student';
                $userRole = session()->get('user_role') ?? 'Student';
                $userEmail = session()->get('user_email') ?? 'student@college.edu';

                $initials = '';
                foreach (explode(' ', $userName) as $p) {
                    $initials .= strtoupper($p[0]);
                }
                ?>

                <div class="user-section">
                    <button class="action-btn d-none d-md-flex"><i class="bi bi-search"></i></button>
                    <button class="action-btn d-none d-sm-flex">
                        <i class="bi bi-bell"></i>
                        <span class="notification-badge"></span>
                    </button>

                    <div class="dropdown">
                        <button class="user-profile dropdown-toggle" data-bs-toggle="dropdown">
                            <div class="user-avatar"><?= substr($initials, 0, 2) ?></div>

                            <div class="user-info d-none d-md-block">
                                <div class="user-name"><?= esc($userName) ?></div>
                                <div class="user-role"><?= esc($userRole) ?></div>
                            </div>

                            <i class="bi bi-chevron-down d-none d-md-block"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header text-center">
                                <strong><?= esc($userName) ?></strong><br>
                                <small><?= esc($userEmail) ?></small>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="bi bi-person"></i>
                                    My Profile</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('settings') ?>"><i class="bi bi-gear"></i>
                                    Settings</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('help') ?>"><i
                                        class="bi bi-question-circle"></i> Help</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT START ================= -->
    <main class="main-content">