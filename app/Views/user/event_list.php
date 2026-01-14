<?= $this->include('layouts/user_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    :root {
        --royal-blue: #002D80;
        --neon-blue: #00A3FF;
        --card-bg: #ffffff;
        --text-main: #002D80;
    }

    /* Hero Section Gradient and Pattern */
    .hero-glow {
        background: radial-gradient(circle at top right, rgba(0,200,255,0.1), transparent),
                    linear-gradient(135deg, rgba(0,70,255,0.05) 0%, rgba(0,200,255,0.05) 100%);
        position: relative;
        overflow: hidden;
    }

    /* Floating shapes for visual appeal */
    .shape {
        position: absolute;
        background: linear-gradient(45deg, var(--royal-blue), var(--neon-blue));
        filter: blur(80px);
        opacity: 0.1;
        z-index: 0;
        border-radius: 50%;
    }

    /* Category Card Enhancements */
    .category-card {
        background: var(--card-bg);
        border: 1px solid rgba(0,0,0,0.05) !important;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 0%;
        background: linear-gradient(180deg, rgba(0,163,255,0.03) 0%, transparent 100%);
        transition: 0.5s;
    }

    .category-card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 25px 50px rgba(0,70,255,0.15) !important;
        border-color: var(--neon-blue) !important;
    }

    .category-card:hover::before {
        height: 100%;
    }

    /* Icon Animation */
    .icon-box {
        transition: all 0.4s ease;
    }

    .category-card:hover .icon-box {
        transform: rotateY(360deg) scale(1.1);
        background: var(--neon-blue) !important;
        color: white !important;
    }

    /* View List Button Styling */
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

<section class="py-5 mt-5 hero-glow">
    <div class="shape" style="width: 300px; height: 300px; top: -100px; right: -50px;"></div>
    <div class="shape" style="width: 200px; height: 200px; bottom: -50px; left: -50px;"></div>
    
    <div class="container text-center py-5 position-relative">
        <h1 class="fw-bold display-4 animate__animated animate__fadeInDown">
            Explore <span style="background: linear-gradient(to right, var(--royal-blue), var(--neon-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Academic</span> Categories
        </h1>
        <p class="text-muted lead animate__animated animate__fadeInUp animate__delay-1s">
            Select a category to find the best global events tailored for you.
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
                $delay += 100; // Har card thodi der baad aayega (Staggered Effect)
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <a href="<?= site_url('user/'.$cat['slug'].'_list') ?>" class="text-decoration-none">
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
    AOS.init({ 
        duration: 1000, 
        once: true,
        easing: 'ease-out-back' 
    });
</script>

<?= $this->include('layouts/user_footer') ?>