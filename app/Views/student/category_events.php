<?= view('layouts/student_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0056b3 0%, #00d2ff 100%);
        --glass-card: rgba(255, 255, 255, 0.85);
    }

    .page-header {
        background: var(--primary-gradient);
        border-radius: 0 0 40px 40px;
        padding: 60px 0;
        color: white;
        margin-bottom: 40px;
    }

    .event-card {
        background: var(--glass-card);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 25px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
    }

    .event-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: #00d2ff;
    }

    .category-badge {
        background: rgba(0, 210, 255, 0.1);
        color: #0056b3;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .date-box {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 10px;
        text-align: center;
        min-width: 80px;
    }

    .btn-register {
        background: var(--primary-gradient);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 25px;
        transition: 0.3s;
    }

    .btn-register:hover {
        box-shadow: 0 5px 15px rgba(0, 86, 179, 0.3);
        transform: scale(1.05);
        color: white;
    }
</style>

<div class="page-header shadow-lg animate__animated animate__fadeIn">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-2"><?= esc($category_name) ?>s</h1>
        <p class="lead opacity-90">Explore and elevate your skills with our curated <?= strtolower(esc($category_name)) ?> sessions.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <?php if (!empty($events)): ?>
            <?php foreach ($events as $event): ?>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in-up">
                    <div class="event-card h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="<?= base_url('uploads/events/' . ($event['event_image'] ?? 'default.jpg')) ?>" 
                                 class="card-img-top p-3 rounded-5" style="height: 200px; object-fit: cover;" alt="Event">
                            <span class="position-absolute top-4 start-4 ms-4 mt-4 category-badge shadow-sm">
                                <?= esc($event['category']) ?>
                            </span>
                        </div>
                        
                        <div class="card-body px-4 pb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="date-box me-3 shadow-sm border">
                                    <span class="d-block fw-bold text-primary"><?= date('d', strtotime($event['event_date'])) ?></span>
                                    <span class="small text-muted"><?= date('M', strtotime($event['event_date'])) ?></span>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0 text-dark"><?= esc($event['event_name']) ?></h5>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= date('h:i A', strtotime($event['event_time'] ?? '10:00:00')) ?></small>
                                </div>
                            </div>
                            
                            <p class="text-muted small mb-4">
                                <?= substr(esc($event['details']), 0, 100) ?>...
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="fw-bold text-primary">₹<?= number_format($event['amount'], 2) ?></span>
                                <a href="<?= site_url('student/event_register/' . $event['id']) ?>" class="btn btn-register btn-sm">
                                    Register <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 animate__animated animate__fadeInUp">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="120" class="mb-4 opacity-50" alt="No Events">
                <h3 class="text-muted">No active <?= strtolower(esc($category_name)) ?>s found.</h3>
                <p>Please check back later or explore other categories.</p>
                <a href="<?= site_url('student/event') ?>" class="btn btn-outline-primary rounded-pill px-4 mt-3">Go Back</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
</script>

<?= view('layouts/student_footer') ?>