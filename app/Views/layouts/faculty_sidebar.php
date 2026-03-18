<aside class="faculty-sidebar" style="background: #ffffff; border-right: 1px solid #e2e8f0; height: 100vh; position: fixed; width: 260px; z-index: 1000; top: 0; left: 0; display: flex; flex-direction: column;">
    <div class="px-3 py-4" style="width: 100%;">
        <div style="display: flex; justify-content: center; margin-bottom: 15px; width: 100%;">
            <div class="logo-wrapper" style="width: 80px; height: 80px; overflow: hidden; position: relative; border-radius: 50%; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="ECP Logo" style="width: 100%; height: 100%; object-fit: cover; transform: scale(2.2); position: absolute;">
            </div>
        </div>
        <div style="border-bottom: 1px solid #f1f5f9; margin-top: 10px;"></div>
    </div>
    <nav>
        <ul style="list-style: none; padding: 10px 15px; margin: 0;">
            <?php 
                $menuItems = [
                    ['url' => 'faculty/dashboard', 'icon' => '📊', 'label' => 'Dashboard'],
                    ['url' => 'faculty/attendance', 'icon' => '📝', 'label' => 'Attendance'],
                    ['url' => 'faculty/events', 'icon' => '📅', 'label' => 'Events'],
                    ['url' => 'faculty/certificates', 'icon' => '🎓', 'label' => 'Certificates'],
                    ['url' => 'faculty/feedback', 'icon' => '💬', 'label' => 'Feedback'],
                    ['url' => 'faculty/profile', 'icon' => '👤', 'label' => 'Profile'],
                ];
                $current_uri = uri_string();
                foreach ($menuItems as $item):
                    $isActive = ($current_uri == $item['url']);
            ?>
            <li style="margin-bottom: 10px; perspective: 1000px;">
                <a href="<?= base_url($item['url']) ?>" class="sidebar-link <?= $isActive ? 'active-page' : '' ?>" style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; border-radius: 16px; font-weight: 600; color: #1e293b; transition: all 0.4s; position: relative; background: <?= $isActive ? 'rgba(241, 245, 249, 0.8)' : 'transparent' ?>;">
                    <span class="nav-icon" style="margin-right: 15px; font-size: 1.3rem;"><?= $item['icon'] ?></span>
                    <span class="nav-text"><?= $item['label'] ?></span>
                    <?php if($isActive): ?><div class="active-pulse-dot"></div><?php endif; ?>
                </a>
            </li>
            <?php endforeach; ?>
            <li style="margin-top: 10px;"><a href="<?= base_url('auth/logout') ?>" class="sidebar-link logout-btn" style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; border-radius: 16px; font-weight: 600; color: #ef4444;"><span style="margin-right: 15px; font-size: 1.3rem;">🚪</span>Logout</a></li>
        </ul>
    </nav>
</aside>

<style>
    /* Aapka existing CSS yahan rahega */
    .sidebar-link:hover {
        background: linear-gradient(90deg, #1e90ff 0%, #00bfff 50%, #87cefa 100%) !important;
        color: #ffffff !important;
        transform: translateX(12px) scale(1.02);
        box-shadow: 0 8px 20px rgba(30, 144, 255, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .logout-btn:hover {
        background: #fee2e2 !important;
        color: #ef4444 !important;
        transform: translateX(12px) scale(1.02) !important;
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.15) !important;
        border: 1px solid #fecaca !important;
    }

    .sidebar-link:hover .nav-icon {
        transform: scale(1.35) rotate(-5deg);
    }

    .active-pulse-dot {
        position: absolute;
        right: 18px;
        width: 7px;
        height: 7px;
        background: #0061ff;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0, 97, 255, 0.5);
        animation: sidePulse 2s infinite;
        z-index: 2;
    }

    @keyframes sidePulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 97, 255, 0.7); }
        70% { transform: scale(1.3); box-shadow: 0 0 0 8px rgba(0, 97, 255, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 97, 255, 0); }
    }
</style>