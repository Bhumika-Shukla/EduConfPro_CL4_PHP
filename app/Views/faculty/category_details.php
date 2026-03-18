<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $category_name ?> Dashboard | EduConf Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --royal-blue: #002D80;
            --neon-blue: #00A3FF;
        }
        body { background: #f4f7fe; font-family: 'Segoe UI', sans-serif; padding: 30px; }
        .dashboard-header { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 40px; }
        .event-card { 
            background: white; 
            border-radius: 18px; 
            overflow: hidden; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            transition: all 0.4s ease; 
            border: none;
            position: relative;
        }
        .event-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .status-badge { 
            position: absolute; 
            top: 15px; 
            right: 15px; 
            font-size: 11px; 
            padding: 6px 15px; 
            border-radius: 30px; 
            text-transform: uppercase; 
            font-weight: 800;
            letter-spacing: 0.5px;
            z-index: 10;
        }
        .price-tag {
            background: rgba(0, 163, 255, 0.1);
            color: var(--neon-blue);
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
        }
        .qr-indicator {
            color: #28a745;
            font-size: 14px;
            margin-left: 8px;
        }
        .btn-manage {
            background: var(--royal-blue);
            color: white;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-manage:hover { background: var(--neon-blue); color: white; }
    </style>
</head>
<body>

    <div class="container">
        <div class="dashboard-header d-flex justify-content-between align-items-center animate__animated animate__fadeInDown">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('faculty/dashboard') ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item active text-primary fw-bold" aria-current="page"><?= $category_name ?></li>
                    </ol>
                </nav>
                <h2 class="fw-bold m-0" style="color: var(--royal-blue);"><?= $category_name ?> <span style="color: var(--neon-blue);">Records</span></h2>
            </div>
            <a href="<?= base_url('faculty/events') ?>" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                <i class="fas fa-chevron-left me-2"></i> Back to All
            </a>
        </div>

        <div class="row g-4">
            <?php if(!empty($events)): foreach($events as $event): ?>
            <div class="col-lg-4 col-md-6">
                <div class="event-card">
                    <?php 
                        $statusClass = ($event->admin_status == 'APPROVED') ? 'bg-success' : 'bg-warning text-dark';
                    ?>
                    <span class="status-badge <?= $statusClass ?> shadow-sm"><?= esc($event->admin_status) ?></span>
                    
                    <img src="<?= base_url('uploads/events/'.$event->event_image) ?>" class="w-100" style="height:220px; object-fit:cover;">
                    
                    <div class="p-4">
                        <h5 class="fw-bold text-dark mb-2"><?= esc($event->event_name) ?></h5>
                        
                        <div class="d-flex align-items-center text-muted small mb-4">
                            <span class="me-3"><i class="far fa-calendar-alt text-primary me-2"></i> <?= date('d M, Y', strtotime($event->event_date)) ?></span>
                            <span><i class="far fa-clock text-primary me-2"></i> <?= esc($event->event_time) ?></span>
                        </div>

                        <hr class="opacity-10">

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="d-flex align-items-center">
                                <span class="price-tag">
                                    <?= ($event->payment_type == 'free') ? 'FREE' : '₹50' ?>
                                </span>
                                <?php if($event->payment_type == 'paid' && !empty($event->qr_code)): ?>
                                    <span class="qr-indicator" title="QR Code Attached">
                                        <i class="fas fa-qrcode"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('faculty/edit_event/'.$event->id) ?>" class="btn btn-manage btn-sm">
                                    <i class="fas fa-cog me-1"></i> Manage
                                </a>
                                <a href="<?= base_url('faculty/delete_event/'.$event->id) ?>" class="btn btn-outline-danger btn-sm rounded-3" onclick="return confirm('Delete this record?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center py-5">
                    <div class="card border-0 bg-transparent">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="120" class="mx-auto mb-4 opacity-25">
                        <h4 class="text-muted">No events recorded in this category yet.</h4>
                        <p class="text-muted">Click the '+' button to launch your first event.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>