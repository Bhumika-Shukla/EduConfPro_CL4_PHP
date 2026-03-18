<?php 
/**
 * home.php - Main Landing Page
 * Error handling for layouts and forced session directory check.
 */

// --- FORCED DIRECTORY CHECK START ---
$sessionPath = WRITEPATH . 'session';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
    @touch($sessionPath . '/index.html');
}
// --- FORCED DIRECTORY CHECK END ---

// Header loading with fallback
try {
    echo view('layouts/user_header'); 
} catch (\Exception $e) {
    echo '<div style="padding:15px; background:#ffcccc; color:red; text-align:center; font-family:sans-serif; margin:10px; border-radius:10px;">
            <strong>System Note:</strong> Layout "layouts/user_header.php" not found. Please check your Views/layouts folder.
          </div>';
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --royal-blue: #002D80;
        --neon-blue: #00A3FF; 
        --text-main: #002D80;
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
    }

    html { scroll-behavior: smooth; overflow-x: hidden; }
    body { overflow-x: hidden; font-family: 'Inter', sans-serif; background-color: #ffffff; }
    h1, h2, h3, .fw-bold { color: var(--text-main); }

    .shadow-hover { transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
    .shadow-hover:hover { 
        transform: translateY(-12px) scale(1.01) !important; 
        box-shadow: 0 25px 50px rgba(0, 70, 255, 0.15) !important; 
    }

    .btn-tech {
        background: linear-gradient(90deg, var(--royal-blue), var(--neon-blue));
        color: white !important;
        border: none;
        transition: 0.3s ease;
    }
    .btn-tech:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 70, 255, 0.3); }

    .ad-float-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        padding: 15px 25px;
        border-radius: 20px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        display: inline-block;
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    /* --- FIXED MARQUEE ANIMATION --- */
    .event-alert-bar {
        background: linear-gradient(90deg, var(--royal-blue), var(--neon-blue));
        color: white; 
        padding: 12px 0; 
        font-weight: 600; 
        font-size: 0.9rem;
        overflow: hidden;
        white-space: nowrap;
        position: relative;
    }

    .marquee-content {
        display: inline-block;
        padding-left: 100%;
        animation: marquee-scroll 25s linear infinite;
    }

    .marquee-content:hover {
        animation-play-state: paused;
    }

    @keyframes marquee-scroll {
        0% { transform: translate(0, 0); }
        100% { transform: translate(-100%, 0); }
    }

    .faq-item {
        border: 1px solid #eef2f7 !important;
        margin-bottom: 12px;
        border-radius: 12px !important;
        background: white;
        overflow: hidden;
    }
    .faq-hidden { display: none !important; }
</style>

<div class="event-alert-bar">
    <div class="marquee-content">
        <i class="fas fa-bolt text-warning"></i> Registration for "Global Tech Summit 2026" is now open! &nbsp;&nbsp;&nbsp;&nbsp; 
        <i class="fas fa-video text-light"></i> Next Webinar on AI Ethics starts in 2 hours. &nbsp;&nbsp;&nbsp;&nbsp;

    </div>
</div>

<section class="hero-wrapper d-flex align-items-center position-relative py-5" style="min-height: 80vh;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h6 class="fw-bold mb-3" style="color: var(--neon-blue); letter-spacing: 3px;">BUILD YOUR FUTURE</h6>
                <h1 class="display-4 fw-bolder mb-4">
                    Empowering <span style="background: linear-gradient(to right, var(--royal-blue), var(--neon-blue)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Education</span> <br> Through Events
                </h1>
                <p class="lead mb-4 text-muted">Join global workshops and research conferences designed for the next generation of academic leaders.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= base_url('user/event_list') ?>" class="btn btn-tech px-4 py-3 rounded-pill fw-bold text-decoration-none">EXPLORE NOW</a>
                    <a href="<?= base_url('user/about') ?>" class="btn btn-outline-primary px-4 py-3 rounded-pill fw-bold text-decoration-none" style="border: 2px solid var(--royal-blue); color: var(--royal-blue);">LEARN MORE</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0" data-aos="zoom-in">
                <div class="position-relative d-inline-block">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg" style="border-bottom: 8px solid var(--royal-blue);" alt="Hero Image">
                    <div class="ad-float-card position-absolute" style="bottom: 10px; left: -20px;">
                        <h3 class="fw-bold mb-0">50+</h3>
                        <p class="text-muted mb-0 small fw-bold">Daily Events</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="featured" class="py-5" style="background-color: #f8fbff;">
    <div class="container text-center">
        <div class="mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Featured <span style="color: var(--royal-blue);">Events</span></h2>
            <p class="text-muted">Handpicked academic and technical excellence sessions</p>
        </div>
        
        <div class="row g-4 mb-5 text-start justify-content-center">
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden shadow-hover">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Event">
                    <div class="card-body p-4">
                        <span class="badge mb-2 p-2 px-3" style="background: var(--royal-blue); border-radius: 50px; color:white;">SEMINAR</span>
                        <h5 class="fw-bold">Global Tech Summit 2026</h5>
                        <p class="small text-muted">AI and Future Technologies workshop with global experts.</p>
                        <a href="<?= base_url('user/event_list') ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold py-2">View Details</a>
                    </div>
                </div>
            </div>
        </div>

        <div data-aos="fade-up">
            <a href="<?= base_url('user/event_list') ?>" class="btn btn-tech px-5 py-3 rounded-pill shadow-lg text-decoration-none fw-bold">
                VIEW ALL EVENTS <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<section id="faqSection" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Have <span style="color: var(--neon-blue);">Questions?</span></h2>
            <p class="text-muted">Find answers to common queries below</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="mainFaq">
                    <?php 
                    $faqs = [
                        "How to join as a student?" => "Simply click on the Login button, then select 'Register' to create your student account using your university email.",
                        "Are the workshops free?" => "Most of our webinars and seminars are free for students. Some specialized certified workshops may have a nominal fee.",
                        "Will I get a certificate?" => "Yes, E-Certificates are provided to all participants who attend the full session and complete the feedback form.",
                        "Can I host an event?" => "Only registered Faculty members and Admins can create and host events on the platform.",
                        "How to reset my password?" => "Go to the Login page and click on 'Forgot Password' to receive a reset link on your registered email.",
                        "Is there a mobile app?" => "EduConfPro is currently a web-based platform, but it is fully responsive and works perfectly on mobile browsers."
                    ];
                    $counter = 1; 
                    foreach($faqs as $question => $answer): 
                        $hiddenClass = ($counter > 3) ? 'faq-hidden' : '';
                    ?>
                    <div class="accordion-item faq-item shadow-sm <?= $hiddenClass ?>" id="faq-<?= $counter ?>">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#f<?= $counter ?>">
                                <span class="text-primary me-2"><?= $counter ?>.</span> <?= htmlspecialchars($question) ?>
                            </button>
                        </h2>
                        <div id="f<?= $counter ?>" class="accordion-collapse collapse" data-bs-parent="#mainFaq">
                            <div class="accordion-body text-muted border-top"><?= htmlspecialchars($answer) ?></div>
                        </div>
                    </div>
                    <?php $counter++; endforeach; ?>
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

<?php 
try {
    echo view('layouts/user_footer'); 
} catch (\Exception $e) {
    echo '<footer style="padding:40px 0; background:#002D80; color:white; text-align:center;">
            <p>&copy; ' . date('Y') . ' EduConfPro. All rights reserved.</p>
          </footer>';
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    function toggleFaqs(showAll) {
        const allItems = document.querySelectorAll('.faq-item');
        const showMoreBtn = document.getElementById('btnShowMore');
        const showLessBtn = document.getElementById('btnShowLess');
        
        if (showAll) {
            allItems.forEach(item => { 
                item.classList.remove('faq-hidden'); 
                item.classList.add('animate__animated', 'animate__fadeInUp');
            });
            showMoreBtn.classList.add('d-none');
            showLessBtn.classList.remove('d-none');
        } else {
            allItems.forEach((item, index) => {
                if (index >= 3) {
                    item.classList.add('faq-hidden');
                    item.classList.remove('animate__animated', 'animate__fadeInUp');
                }
            });
            showMoreBtn.classList.remove('d-none');
            showLessBtn.classList.add('d-none');
            document.getElementById('faqSection').scrollIntoView({ behavior: 'smooth' });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 1000, once: true });
        }
    });
</script>