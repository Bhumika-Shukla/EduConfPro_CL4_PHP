<?= view('layouts/student_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --brand-primary: #0056b3;
        --brand-secondary: #00d2ff;
        --ai-purple: #6f42c1;
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.2);
    }

    body {
        background: #f0f4f8;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dashboard-wrapper {
        background: radial-gradient(circle at top right, rgba(0, 210, 255, 0.08), transparent),
                    radial-gradient(circle at bottom left, rgba(111, 66, 193, 0.08), transparent);
        min-height: 100vh;
    }

    .ai-welcome-banner {
        background: linear-gradient(135deg, #003399 0%, #6f42c1 100%);
        border-radius: 30px;
        padding: 60px;
        color: white;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--glass-border);
    }

    /* Logo Animations */
    .ecp-logo-ai-container { position: relative; width: 160px; height: 160px; margin: 0 auto; display: flex; align-items: center; justify-content: center; animation: logoFloat 4s ease-in-out infinite; }
    .ecp-logo-core { width: 100px; height: 100px; background: radial-gradient(circle at 35% 35%, #00d2ff, #0056b3); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 40px rgba(0, 210, 255, 0.5), inset -4px -4px 12px rgba(0,0,0,0.4); z-index: 10; border: 2px solid rgba(255,255,255,0.2); }
    .ecp-logo-text { font-family: 'Arial Black', sans-serif; font-weight: 900; font-size: 28px; letter-spacing: 1px; color: white; text-shadow: 0 4px 8px rgba(0,0,0,0.3); }
    .ecp-logo-ring { position: absolute; width: 140px; height: 140px; border: 2px dashed rgba(0, 210, 255, 0.4); border-radius: 50%; animation: logoSpin 10s linear infinite; }
    .ecp-logo-orbit { position: absolute; width: 100%; height: 100%; animation: logoSpin 3s linear infinite; }
    .ecp-logo-orbit::after { content: ''; position: absolute; top: 0; left: 50%; width: 12px; height: 12px; background: #fff; border-radius: 50%; box-shadow: 0 0 15px #fff, 0 0 25px #00d2ff; }

    @keyframes logoSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    @keyframes logoFloat { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }

    .stat-card { background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); border-radius: 24px; padding: 30px; transition: 0.4s; cursor: pointer; text-decoration: none; display: block; color: inherit; }
    .stat-card:hover { transform: translateY(-10px); background: #ffffff; box-shadow: 0 20px 40px rgba(0, 86, 179, 0.1); color: inherit; }
    .stat-icon { width: 60px; height: 60px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 20px; color: white; }
    .stat-primary .stat-icon { background: linear-gradient(135deg, #0056b3, #00d2ff); }
    .stat-success .stat-icon { background: linear-gradient(135deg, #22c55e, #10b981); }
    .stat-warning .stat-icon { background: linear-gradient(135deg, #f59e0b, #ea580c); }
    .stat-info .stat-icon { background: linear-gradient(135deg, #6f42c1, #a855f7); }

    .btn-ai { background: white; color: var(--brand-primary); padding: 12px 30px; font-weight: 700; border-radius: 50px; border: none; transition: 0.3s; text-decoration: none; display: inline-block; }
    .btn-ai:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
</style>

<div class="dashboard-wrapper container-fluid px-lg-5 py-4">

    <div class="ai-welcome-banner shadow-lg animate__animated animate__fadeIn mb-5">
        <div class="row align-items-center">
            <div class="col-md-8 position-relative" style="z-index: 2;">
                <h1 class="display-5 fw-bold mb-2">Welcome Back, <?= esc(session()->get('username') ?? 'Student') ?>! 🚀</h1>
                <p class="lead opacity-90 mb-4">You're doing great! Check out the latest events and track your progress here.</p>
                <div class="d-flex gap-3">
                    <a href="<?= site_url('student/event') ?>" class="btn-ai shadow-sm">
                        <i class="bi bi-compass-fill me-2"></i>Discover Events
                    </a>
                </div>
            </div>
            
            <div class="col-md-4 text-center d-none d-md-block position-relative" style="z-index: 2;">
                <div class="ecp-logo-ai-container">
                    <div class="ecp-logo-ring"></div>
                    <div class="ecp-logo-orbit"></div>
                    <div class="ecp-logo-core"><span class="ecp-logo-text">ECP</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                <h2 class="fw-bold mb-1"><?= $total_registrations ?? 0 ?></h2>
                <p class="text-muted fw-medium mb-0">Total Registrations</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="bi bi-award"></i></div>
                <h2 class="fw-bold mb-1">0</h2>
                <p class="text-muted fw-medium mb-0">Certificates Issued</p>
            </div>
        </div>
        </div>

    <div class="bg-white p-5 rounded-5 shadow-sm border border-light" data-aos="fade-up">
        <h3 class="fw-bold mb-4">Your Event History</h3>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($history)): ?>
                        <?php foreach($history as $row): ?>
                        <tr>
                            <td class="fw-bold"><?= esc($row['event_name']) ?></td>
                            <td><?= date('d M, Y', strtotime($row['event_date'])) ?></td>
                            <td>₹<?= esc($row['amount']) ?></td>
                            <td>
                                <span class="badge rounded-pill bg-<?= ($row['status'] == 'approved') ? 'success' : 'warning' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No events found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    VanillaTilt.init(document.querySelectorAll(".stat-card"), { max: 8, speed: 400, glare: true, "max-glare": 0.1 });
</script>

<?= view('layouts/student_footer') ?>