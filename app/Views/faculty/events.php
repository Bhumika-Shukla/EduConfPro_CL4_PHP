<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage <?= isset($category_name) ? $category_name : 'Academic Events' ?> | EduConf Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --royal-blue: #002D80;
            --neon-blue: #00A3FF;
            --magical-hover: linear-gradient(135deg, #0061ff 0%, #60efff 100%);
            --sidebar-width: 260px;
        }
        
        body { background-color: #f8faff; font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; }
        .main-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); min-height: 100vh; transition: all 0.3s; }
        .hero-section { padding: 60px 40px 30px; background: linear-gradient(to bottom, #eef5ff, #f8faff); }
        .category-card { background: #ffffff; border-radius: 20px; padding: 30px; text-align: center; transition: all 0.4s ease; border: 2px solid transparent; box-shadow: 0 10px 30px rgba(0,0,0,0.03); height: 100%; }
        .category-card.active-cat { border-color: var(--neon-blue); background: #f0f7ff; }
        .category-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,70,255,0.08); }
        .add-event-btn { position: fixed; bottom: 40px; right: 40px; width: 65px; height: 65px; border-radius: 50%; background: var(--magical-hover); color: white; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 10px 25px rgba(0, 163, 255, 0.4); z-index: 1000; border: none; transition: 0.3s; }
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .pending { background: #fff4e5; color: #ff9800; }
        .event-link { text-decoration: none; color: inherit; transition: 0.2s; font-weight: bold; }
        .event-link:hover { color: var(--neon-blue) !important; }
        @media (max-width: 992px) { .main-wrapper { margin-left: 0; width: 100%; } }
    </style>
</head>
<body>

<?= view('layouts/faculty_sidebar') ?>

<div class="main-wrapper">
    
    <div class="container mt-3">
        <?php if(session()->getFlashdata('status')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('status') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <section class="hero-section text-center">
        <div class="container" data-aos="fade-down">
            <h1 class="fw-bold display-5" style="color: var(--royal-blue);">
                <?= (isset($is_filtered) && $is_filtered) ? esc($category_name) : 'Event <span style="color: var(--neon-blue);">Manager</span>' ?>
            </h1>
            <p class="text-muted lead">Manage your academic records seamlessly.</p>
            <?php if(isset($is_filtered) && $is_filtered): ?>
                <a href="<?= base_url('faculty/events') ?>" class="btn btn-sm btn-outline-primary rounded-pill mt-2">
                    <i class="fas fa-arrow-left me-1"></i> Back to All Categories
                </a>
            <?php endif; ?>
        </div>
    </section>

    <?php if(!isset($is_filtered) || !$is_filtered): ?>
    <div class="container py-4">
        <div class="row g-4 justify-content-center">
            <?php 
            $categories = [
                ['name' => 'Conference', 'slug' => 'conference', 'icon' => 'fa-users', 'color' => '#0046FF'],
                ['name' => 'Workshop', 'slug' => 'workshop', 'icon' => 'fa-tools', 'color' => '#00C8FF'],
                ['name' => 'Webinar', 'slug' => 'webinar', 'icon' => 'fa-laptop', 'color' => '#6f42c1'],
                ['name' => 'Seminar', 'slug' => 'seminar', 'icon' => 'fa-chalkboard-teacher', 'color' => '#fd7e14'],
                ['name' => 'Tech Summit', 'slug' => 'tech-summit', 'icon' => 'fa-microchip', 'color' => '#20c997'],
            ];
            foreach($categories as $cat): ?>
            <div class="col-lg-4 col-md-6" data-aos="zoom-in">
                <div class="category-card">
                    <div class="mb-3" style="color: <?= $cat['color'] ?>; font-size: 40px;"><i class="fas <?= $cat['icon'] ?>"></i></div>
                    <h4 class="fw-bold"><?= $cat['name'] ?></h4>
                    <a href="<?= base_url('faculty/category/'.$cat['slug']) ?>" class="btn w-100 mt-4 rounded-pill py-2 fw-bold text-white shadow-sm" style="background: <?= $cat['color'] ?>;">VIEW DASHBOARD</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if(isset($category_name) && $category_name != "All Events"): ?>
    <div class="container py-4" id="eventsTableSection">
        <div class="card border-0 shadow-sm p-4 rounded-4 animate__animated animate__fadeIn" style="border-top: 5px solid var(--neon-blue) !important;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0" style="color: var(--royal-blue);">Records: <?= esc($category_name) ?></h2>
                <span class="badge bg-light text-dark p-2 px-3 rounded-pill border">Total: <?= count($events) ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Event Name</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Banner</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($events)): foreach($events as $e): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url('faculty/event_details/'.$e->id) ?>" class="event-link" title="View Details">
                                    <?= esc($e->event_name) ?>
                                </a>
                                <br><small class="text-muted"><?= substr(strip_tags($e->details), 0, 30) ?>...</small>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><?= date('d M, Y', strtotime($e->event_date)) ?></div>
                                <div class="small text-muted"><?= esc($e->event_time) ?></div>
                            </td>
                            <td><span class="status-badge pending"><?= esc($e->admin_status) ?></span></td>
                            <td><img src="<?= base_url('uploads/events/'.$e->event_image) ?>" width="50" class="rounded shadow-sm"></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('faculty/edit_event/'.$e->id) ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm" title="Edit"><i class="fas fa-edit text-primary"></i></a>
                                    <a href="<?= base_url('faculty/delete_event/'.$e->id) ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm" onclick="return confirm('Delete?')" title="Delete"><i class="fas fa-trash text-danger"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No records found for <?= $category_name ?>.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<button class="add-event-btn shadow-lg" data-bs-toggle="modal" data-bs-target="#addEventModal"><i class="fas fa-plus"></i></button>

<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header p-4 border-0 bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold">Launch New Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('faculty/save_event') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">CATEGORY</label>
                            <select name="category" class="form-select border-0 bg-light p-3 rounded-3" required>
                                <option value="conference" <?= (isset($category_name) && $category_name == 'Conference') ? 'selected' : '' ?>>Conference</option>
                                <option value="workshop" <?= (isset($category_name) && $category_name == 'Workshop') ? 'selected' : '' ?>>Workshop</option>
                                <option value="webinar" <?= (isset($category_name) && $category_name == 'Webinar') ? 'selected' : '' ?>>Webinar</option>
                                <option value="seminar" <?= (isset($category_name) && $category_name == 'Seminar') ? 'selected' : '' ?>>Seminar</option>
                                <option value="tech-summit" <?= (isset($category_name) && $category_name == 'Tech Summit') ? 'selected' : '' ?>>Tech Summit</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">EVENT NAME</label>
                            <input type="text" name="event_name" class="form-control border-0 bg-light p-3 rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">DATE</label>
                            <input type="date" name="event_date" id="event_date" class="form-control border-0 bg-light p-3 rounded-3" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">TIME</label>
                            <input type="time" name="event_time" class="form-control border-0 bg-light p-3 rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">REGISTRATION TYPE</label>
                            <select name="payment_type" id="payment_type" class="form-select border-0 bg-light p-3 rounded-3">
                                <option value="free">Free</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 d-none" id="amount_div">
                            <label class="form-label fw-bold small">ENTER AMOUNT (INR)</label>
                            <input type="number" name="amount" class="form-control border-0 bg-light p-3 rounded-3" placeholder="Ex: 500" min="1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">EVENT BANNER</label>
                            <input type="file" name="event_image" class="form-control border-0 bg-light p-2" accept="image/*" required>
                        </div>

                        <div class="col-md-6 d-none" id="qr_div">
                            <label class="form-label fw-bold small text-danger">UPLOAD PAYMENT QR CODE</label>
                            <input type="file" name="qr_code" class="form-control border-0 bg-light p-2" accept="image/*">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small">DETAILS</label>
                            <textarea name="details" class="form-control border-0 bg-light p-3 rounded-3" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="submit" class="btn w-100 py-3 fw-bold text-white rounded-3 shadow" style="background: var(--magical-hover);">PUBLISH EVENT</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    // Payment Logic Toggle
    const paymentSelect = document.getElementById('payment_type');
    const amountDiv = document.getElementById('amount_div');
    const qrDiv = document.getElementById('qr_div');

    paymentSelect.addEventListener('change', function() {
        if(this.value === 'paid') {
            amountDiv.classList.remove('d-none');
            qrDiv.classList.remove('d-none');
        } else {
            amountDiv.classList.add('d-none');
            qrDiv.classList.add('d-none');
        }
    });

    // JavaScript to double check past dates are blocked
    var today = new Date().toISOString().split('T')[0];
    document.getElementById('event_date').setAttribute('min', today);
</script>
</body>
</html>