<?= view('layouts/student_header') ?>

<div id="content">
    <div class="mb-5">
        <h2 class="fw-bold">Explore <span class="text-primary">Events</span></h2>
        <p class="text-muted">Discover future-ready opportunities curated for your career.</p>
    </div>

    <div class="d-flex justify-content-center mb-5">
        <div class="bg-white p-2 rounded-pill shadow-sm d-inline-flex border">
            <button class="btn btn-primary rounded-pill px-4 me-2">ONGOING</button>
            <button class="btn btn-light rounded-pill px-4 me-2 text-muted">UPCOMING</button>
            <button class="btn btn-light rounded-pill px-4 text-muted">ARCHIVES</button>
        </div>
    </div>

    <div class="row g-4">
        <?php 
        // Dynamic Array (Without Database)
        $events = [
            ['title' => 'Legacy Systems Review', 'type' => 'Workshop', 'loc' => 'Berlin', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=400'],
            ['title' => 'Global Tech Summit', 'type' => 'Conference', 'loc' => 'Online', 'img' => 'https://images.unsplash.com/photo-1540575861501-7ad05823c23d?auto=format&fit=crop&q=80&w=400'],
            ['title' => 'AI Ethics 2026', 'type' => 'Webinar', 'loc' => 'Zoom', 'img' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=400']
        ];
        
        foreach($events as $e): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="position-relative">
                    <img src="<?= $e['img'] ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 small fw-bold shadow-sm"><?= $e['type'] ?></span>
                </div>
                <div class="card-body p-4">
                    <p class="text-danger small fw-bold mb-1"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> LIVE NOW</p>
                    <h5 class="fw-bold mb-2"><?= $e['title'] ?></h5>
                    <p class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i> <?= $e['loc'] ?></p>
                    <a href="#" class="btn btn-primary w-100 rounded-pill mt-3 py-2 fw-bold">Secure Your Seat <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= view('layouts/student_footer') ?>