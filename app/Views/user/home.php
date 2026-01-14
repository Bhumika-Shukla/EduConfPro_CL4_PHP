<?= $this->include('layouts/user_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    :root {
        /* Images se liye gaye khaas branding colors */
        --royal-blue: #002D80;    /* Gehra neela rang */
        --neon-blue: #00A3FF;     /* Chamakdar cyan/neela */
        
        /* Text ke colors */
        --text-main: #002D80;     /* Mukhya headings ke liye */
        --text-muted: #6c757d;    /* Subtitles ke liye */
        
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
    }

    html { scroll-behavior: smooth; }

    /* Headings par colors apply karna */
    h1, h2, h3, .fw-bold { color: var(--text-main); }

    .shadow-hover {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .shadow-hover:hover { 
        transform: translateY(-15px) scale(1.02) !important; 
        box-shadow: 0 30px 60px rgba(0, 70, 255, 0.2) !important; 
    }

    .btn-tech {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        z-index: 1;
        border: none;
        background: linear-gradient(90deg, var(--royal-blue), var(--neon-blue));
        color: white !important;
    }
    .btn-tech:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 70, 255, 0.3);
    }

    .ad-float-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        padding: 20px 30px;
        border-radius: 20px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        display: inline-block;
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
    }

    .event-alert-bar {
        background: linear-gradient(90deg, var(--royal-blue), var(--neon-blue));
        color: white;
        padding: 12px 0;
        font-weight: 600;
        overflow: hidden;
    }

    .faq-item {
        border: 1px solid #eef2f7 !important;
        margin-bottom: 12px;
        border-radius: 12px !important;
        transition: all 0.3s ease;
        background: white;
    }
    .hidden-faq { display: none; }
</style>

<div class="event-alert-bar">
    <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
        <i class="fas fa-bolt text-warning"></i> Registration for "Global Tech Summit 2026" is now open! &nbsp;&nbsp;&nbsp;&nbsp; 
        <i class="fas fa-video text-light"></i> Next Webinar on AI Ethics starts in 2 hours.
    </marquee>
</div>

<section class="hero-wrapper d-flex align-items-center position-relative" style="min-height: 85vh; background: #fff;">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h6 class="fw-bold mb-3" style="color: var(--neon-blue); letter-spacing: 3px;">BUILD YOUR FUTURE</h6>
                <h1 class="display-3 fw-bolder mb-4">
                    Empowering <span style="background: linear-gradient(to right, var(--royal-blue), var(--neon-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Education</span> <br> Through Events
                </h1>
                <p class="lead mb-5 text-muted">Join global workshops and research conferences designed for the next generation of academic leaders.</p>
                <div class="d-flex gap-3">
                    <a href="#featured" class="btn btn-tech px-5 py-3 rounded-pill text-decoration-none">EXPLORE NOW</a>
                    <a href="<?= site_url('about') ?>" class="btn btn-outline-primary px-5 py-3 rounded-pill fw-bold text-decoration-none" style="border: 2px solid var(--royal-blue); color: var(--royal-blue);">LEARN MORE</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0 position-relative" data-aos="zoom-in">
                <div class="position-relative d-inline-block">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg border-bottom" style="border-bottom: 8px solid var(--royal-blue);">
                    <div class="ad-float-card position-absolute" style="bottom: -10px; left: -40px;">
                        <h3 class="fw-bold mb-0" style="color: var(--royal-blue);">50+</h3>
                        <p class="text-muted mb-0 small fw-bold">Daily Events</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="featured" class="py-5" style="background-color: #f8fbff;">
    <div class="container py-5 text-center">
        <h2 class="fw-bold mb-5" data-aos="fade-up">Featured <span style="color: var(--royal-blue);">Events</span></h2>
        <div class="row g-4 mb-5 text-start">
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden shadow-hover">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Event">
                    <div class="card-body p-4">
                        <span class="badge mb-2 p-2 px-3" style="background: var(--royal-blue); border-radius: 50px;">SEMINAR</span>
                        <h5 class="fw-bold">Global Tech Summit 2026</h5>
                        <p class="small text-muted">AI and Future Technologies workshop with global experts.</p>
                        <a href="<?= site_url('user/event_list') ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold py-2">View Details</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5" data-aos="fade-up">
            <a href="<?= site_url('user/event_list') ?>" class="btn btn-tech px-5 py-3 rounded-pill shadow-lg text-decoration-none fw-bold">
                VIEW ALL EVENTS <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<section id="faqSection" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Have <span style="color: var(--neon-blue);">Questions?</span></h2>
            <p class="text-muted">Find answers to common queries below</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="mainFaq">
                    <?php 
                    $faqs = ["How to join?" => "Register as a student using your university email.", "Is it free?" => "Most seminars are free.", "Certificates?" => "Yes, provided after completion."];
                    $i = 1; 
                    foreach($faqs as $q => $a): 
                    ?>
                    <div class="accordion-item faq-item shadow-sm <?= ($i > 1) ? 'hidden-faq' : '' ?>" id="faq-<?= $i ?>">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-3 text-dark bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#f<?= $i ?>">
                                <span class="text-primary me-2"><?= $i ?>.</span> <?= $q ?>
                            </button>
                        </h2>
                        <div id="f<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#mainFaq">
                            <div class="accordion-body text-muted border-top"><?= $a ?></div>
                        </div>
                    </div>
                    <?php $i++; endforeach; ?>
                </div>
                <div class="text-center mt-4">
                    <button id="btnShowMore" class="btn btn-tech px-5 py-3 rounded-pill fw-bold" onclick="toggleFaqs(true)">
                        SHOW MORE QUESTIONS <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <button id="btnShowLess" class="btn btn-outline-secondary px-5 py-3 rounded-pill fw-bold d-none" onclick="toggleFaqs(false)">
                        SHOW LESS <i class="fas fa-chevron-up ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function toggleFaqs(showAll) {
        const hiddenItems = document.querySelectorAll('.hidden-faq');
        const showMoreBtn = document.getElementById('btnShowMore');
        const showLessBtn = document.getElementById('btnShowLess');
        if (showAll) {
            hiddenItems.forEach(item => { item.style.display = 'block'; });
            showMoreBtn.classList.add('d-none');
            showLessBtn.classList.remove('d-none');
        } else {
            hiddenItems.forEach(item => { item.style.display = 'none'; });
            showMoreBtn.classList.remove('d-none');
            showLessBtn.classList.add('d-none');
        }
    }
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>

<?= $this->include('layouts/user_footer') ?>