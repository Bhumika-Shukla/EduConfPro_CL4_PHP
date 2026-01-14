<?= view('layouts/panel_header') ?>
<?= view('layouts/panel_sidebar') ?>

<div class="container-fluid py-4">
    <div class="mb-5">
        <h2 class="fw-bold">My <span class="text-primary">Certificates</span> 🏆</h2>
        <p class="text-muted">Download and verify your earned academic recognitions.</p>
    </div>

    <div class="row g-4">
        <?php 
        // Attractive UI Content (Dynamic Array)
        $certs = [
            ['name' => 'Legacy Systems Summit 2026', 'date' => 'Jan 05, 2026', 'id' => 'ECP-9921'],
            ['name' => 'Advanced AI Workshop', 'date' => 'Dec 20, 2025', 'id' => 'ECP-4410'],
            ['name' => 'Cloud Computing Seminar', 'date' => 'Nov 12, 2025', 'id' => 'ECP-1102']
        ];

        foreach($certs as $c): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100 bg-white shadow-hover">
                <div class="mb-3">
                    <span class="badge bg-soft-success p-3 rounded-circle">
                        <i class="fas fa-certificate fa-3x text-success"></i>
                    </span>
                </div>
                <h5 class="fw-bold mb-1"><?= $c['name'] ?></h5>
                <p class="text-muted small mb-3">Issued on: <?= $c['date'] ?></p>
                <div class="bg-light p-2 rounded-3 mb-4 small fw-bold text-secondary">
                    Verify ID: <?= $c['id'] ?>
                </div>
                <div class="d-grid">
                    <a href="#" class="btn btn-primary rounded-pill py-2">
                        <i class="fas fa-download me-2"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
    .shadow-hover:hover { transform: translateY(-5px); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

<?= view('layouts/panel_footer') ?>