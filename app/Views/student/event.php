<?= view('layouts/student_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --royal-blue: #002D80;
        --neon-blue: #00A3FF;
        --card-bg: #ffffff;
        --text-main: #002D80;
    }

    /* Hero Section Glow */
    .hero-glow {
        background: radial-gradient(circle at top right, rgba(0,200,255,0.1), transparent),
                    linear-gradient(135deg, rgba(0,70,255,0.05) 0%, rgba(0,200,255,0.05) 100%);
        position: relative;
        overflow: hidden;
        border-radius: 0 0 50px 50px;
    }

    .shape {
        position: absolute;
        background: linear-gradient(45deg, var(--royal-blue), var(--neon-blue));
        filter: blur(80px);
        opacity: 0.1;
        z-index: 0;
        border-radius: 50%;
    }

    /* Category Card Styling */
    .category-card {
        background: var(--card-bg);
        border: 1px solid rgba(0,0,0,0.05) !important;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        z-index: 1;
        overflow: hidden;
        cursor: pointer;
    }

    .category-card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 25px 50px rgba(0,70,255,0.15) !important;
        border-color: var(--neon-blue) !important;
    }

    .icon-box {
        transition: all 0.4s ease;
    }

    .category-card:hover .icon-box {
        transform: rotateY(360deg) scale(1.1);
        background: var(--neon-blue) !important;
        color: white !important;
    }

    .btn-view {
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.75rem;
    }

    .category-card:hover .btn-view {
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>

<section class="hero-glow py-5">
    <div class="shape" style="width: 300px; height: 300px; top: -100px; right: -50px;"></div>
    <div class="shape" style="width: 200px; height: 200px; bottom: -50px; left: -50px;"></div>
    
    <div class="container text-center py-5 position-relative">
        <h1 class="fw-bold display-4 animate__animated animate__fadeInDown">
            Explore <span style="background: linear-gradient(to right, var(--royal-blue), var(--neon-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Academic</span> Categories
        </h1>
        <p class="text-muted lead animate__animated animate__fadeInUp">
            Discover and register for exciting global events tailored for your growth.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php 
            $categories = [
                ['name' => 'Conference', 'icon' => 'fa-users', 'color' => '#0046FF', 'desc' => 'International & National Conferences 2025', 'slug' => 'conference'],
                ['name' => 'Workshop', 'icon' => 'fa-tools', 'color' => '#00C8FF', 'desc' => 'Hands-on technical training sessions', 'slug' => 'workshop'],
                ['name' => 'Webinar', 'icon' => 'fa-laptop', 'color' => '#6f42c1', 'desc' => 'Online global learning from experts', 'slug' => 'webinar'],
                ['name' => 'Seminar', 'icon' => 'fa-chalkboard-teacher', 'color' => '#fd7e14', 'desc' => 'Interactive educational discussions', 'slug' => 'seminar'],
                ['name' => 'Tech Summit', 'icon' => 'fa-microchip', 'color' => '#20c997', 'desc' => 'Explore the future of technology', 'slug' => 'tech-summit'],
            ];

            $delay = 0;
            foreach($categories as $cat): 
                $delay += 100;
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <a href="<?= site_url('student/'.$cat['slug'].'_list') ?>" class="text-decoration-none">
                    <div class="category-card shadow-sm rounded-4 p-4 h-100 text-center border-0">
                        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center shadow-sm" 
                             style="width: 80px; height: 80px; border-radius: 20px; background: <?= $cat['color'] ?>10; color: <?= $cat['color'] ?>;">
                            <i class="fas <?= $cat['icon'] ?> fa-2x"></i>
                        </div>
                        
                        <h4 class="fw-bold mb-2" style="color: var(--text-main);"><?= $cat['name'] ?></h4>
                        <p class="text-muted small mb-4" style="height: 40px;"><?= $cat['desc'] ?></p>
                        
                        <span class="btn btn-view btn-sm rounded-pill px-4 py-2 fw-bold" 
                              style="background: <?= $cat['color'] ?>; color: #fff;">
                            View List <i class="fas fa-arrow-right ms-2"></i>
                        </span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ 
            duration: 1000, 
            once: true,
            easing: 'ease-out-back' 
        });
    });
</script>

<?= view('layouts/student_footer') ?>