<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConfPro | University Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --royal-blue: #0046FF; 
            --neon-blue: #00C8FF; 
            --text-main: #001F72; 
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #fbfcfd; 
            color: var(--text-main);
        }
        /* Unified Modern Navbar */
        .navbar { 
            background: #ffffff !important; 
            padding: 16px 0;
            box-shadow: 0 10px 30px rgba(0, 70, 255, 0.05) !important; 
            border-bottom: 1px solid #f1f5f9 !important;
        }
        .navbar-brand { font-size: 1.5rem; letter-spacing: -1px; }
        .nav-link { 
            color: var(--text-main) !important; 
            font-weight: 700; 
            font-size: 0.85rem;
            text-transform: uppercase; 
            letter-spacing: 0.5px;
        }
        /* Modern Pill Button Shape */
        .btn-tech-pill { 
            background: linear-gradient(135deg, var(--royal-blue) 0%, var(--neon-blue) 100%); 
            color: white !important; 
            border-radius: 100px !important; 
            padding: 10px 28px !important; 
            font-weight: 800;
            transition: 0.3s;
            border: none;
            box-shadow: 0 8px 15px rgba(0, 70, 255, 0.2);
        }
        .btn-tech-pill:hover { transform: translateY(-2px); opacity: 0.9; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>" style="color: var(--royal-blue);">
            EduConf<span style="color: var(--neon-blue);">Pro</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?= site_url('user/event_list') ?>">Events</a></li>
                
                <li class="nav-item"><a class="nav-link px-3" href="<?= site_url('user/about') ?>">About</a></li>
                
                <li class="nav-item ms-lg-3">
                    <a class="btn-tech-pill" href="<?= site_url('auth/login') ?>">LOGIN</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="text-primary" href="<?= site_url('user/profile') ?>">
                        <i class="fas fa-user-circle fa-2xl"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>