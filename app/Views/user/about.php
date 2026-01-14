<?= $this->include('layouts/user_header') ?>

<style>
    .about-hero {
        background: radial-gradient(circle at top right, rgba(0, 70, 255, 0.05), transparent), #fff;
        padding: 100px 0;
    }
    .about-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 3.5rem;
        color: #0f172a;
    }
    .text-content {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #64748b;
        line-height: 1.8;
    }
</style>

<section class="about-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h6 class="text-primary fw-bold mb-3" style="letter-spacing: 2px;">WHO WE ARE</h6>
                <h1 class="about-title mb-4">About <span style="color: var(--royal-blue);">EduConfPro</span></h1>
                <p class="lead fw-bold text-dark mb-4">University events and seminars simplified for everyone.</p>
                <p class="text-content mb-5">
                    EduConfPro is a premium platform dedicated to connecting students, researchers, and faculty with world-class academic events. From international conferences to hands-on technical workshops, we ensure a seamless experience for every participant.
                </p>
                <div class="row g-4">
                    <div class="col-6">
                        <h3 class="fw-extrabold text-primary mb-0">500+</h3>
                        <small class="fw-bold text-muted">Events Hosted</small>
                    </div>
                    <div class="col-6">
                        <h3 class="fw-extrabold text-primary mb-0">10k+</h3>
                        <small class="fw-bold text-muted">Happy Students</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary rounded-5 translate-middle-x opacity-10" style="z-index:-1; margin-left: 40px; margin-top: 20px;"></div>
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('layouts/user_footer') ?>