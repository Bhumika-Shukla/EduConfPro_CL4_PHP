<?= $this->include('layouts/user_header') ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    
    /* Hero Section */
    .hero-gradient {
        background: radial-gradient(circle at 0% 0%, #e0eaff 0%, #ffffff 100%);
        padding: 100px 0 60px 0;
        margin-bottom: 30px;
    }

    /* Event Card UI */
    .event-card { 
        border: none;
        border-radius: 28px; 
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        background: #ffffff; 
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
    }
    
    .event-card:hover { 
        transform: translateY(-15px); 
        box-shadow: 0 40px 80px rgba(0, 97, 255, 0.1); 
    }

    .card-img-container { 
        position: relative; 
        overflow: hidden; 
        height: 230px; 
        border-radius: 28px 28px 0 0;
    }

    /* YouTube Icon Overlay for Past Events */
    .video-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.3s;
        z-index: 5;
    }
    .event-card:hover .video-overlay { opacity: 1; }
    .play-icon { color: #ff0000; font-size: 60px; filter: drop-shadow(0 0 15px rgba(255,255,255,0.4)); }

    .badge-category { 
        position: absolute; top: 20px; left: 20px; 
        background: rgba(255, 255, 255, 0.95); 
        backdrop-filter: blur(10px);
        color: #0061ff; padding: 8px 18px; 
        border-radius: 14px; font-weight: 800; font-size: 10px; 
        letter-spacing: 1.2px; text-transform: uppercase;
        z-index: 6;
    }

    /* Tabs Styling */
    .nav-pills { 
        background: #fff; padding: 10px; border-radius: 50px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }
    .nav-pills .nav-link { 
        border-radius: 40px; color: #64748b; font-weight: 700; padding: 14px 35px;
    }
    .nav-pills .nav-link.active { 
        background: linear-gradient(135deg, #0061ff 0%, #60efff 100%) !important; 
        color: white !important;
        box-shadow: 0 10px 25px rgba(0,97,255,0.3);
    }

    /* Dynamic Buttons */
    .btn-action {
        border-radius: 18px; font-weight: 700; padding: 15px 0;
        text-transform: uppercase; letter-spacing: 1px; transition: 0.4s;
        text-decoration: none; display: block; text-align: center;
    }
    .btn-reg { 
        background: linear-gradient(135deg, #0061ff 0%, #60efff 100%); 
        color: #fff !important; border: none;
    }
    .btn-video { 
        border: 2px solid #ff0000; color: #ff0000 !important; background: transparent;
    }
    .btn-video:hover { background: #ff0000; color: #fff !important; }

    .location-box { background: #f1f5f9; border-radius: 16px; padding: 12px; }
</style>

<div class="hero-gradient">
    <div class="container text-center">
        <h1 class="fw-extrabold display-4 mb-3 animate__animated animate__fadeInDown">Conference <span style="color: #0061ff;">Portal</span></h1>
        <p class="text-muted mb-5 lead animate__animated animate__fadeInUp">Watch past recordings or join live elite academic conferences.</p>
        
        <div class="d-flex justify-content-center">
            <ul class="nav nav-pills mb-5" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#ongoing">Ongoing</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#upcoming">Upcoming</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#past">Past Events</button></li>
            </ul>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="tab-content">
        <div class="tab-pane fade show active" id="ongoing">
            <?php echo renderEventCards($ongoing, 'registration'); ?>
        </div>
        
        <div class="tab-pane fade" id="upcoming">
            <?php echo renderEventCards($upcoming, 'registration'); ?>
        </div>
        
        <div class="tab-pane fade" id="past">
            <?php echo renderEventCards($past, 'youtube'); ?>
        </div>
    </div>
</div>

<?php 
function renderEventCards($events, $type) {
    if(empty($events)) {
        return '
        <div class="text-center py-5 animate__animated animate__fadeIn">
            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-4">
            <h5 class="text-muted fw-bold">No conferences found in this category.</h5>
            <p class="small text-muted">Please check back later for updates!</p>
        </div>';
    }

    $output = '<div class="row g-4">';
    foreach($events as $event) {
        $isPast = ($type === 'youtube');
        $targetUrl = $isPast ? $event['video_url'] : site_url('user/conference_register/'.$event['id']);
        $buttonText = $isPast ? '<i class="fab fa-youtube me-2"></i> Watch Recording' : 'Secure Your Seat <i class="fas fa-arrow-right ms-2"></i>';
        $buttonClass = $isPast ? 'btn-video' : 'btn-reg';

        $output .= '
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="card event-card h-100">
                <div class="card-img-container">
                    <span class="badge-category">'.$event['type'].'</span>';
                    
                    if($isPast) {
                        $output .= '
                        <div class="video-overlay">
                            <i class="fab fa-youtube play-icon animate__animated animate__pulse animate__infinite"></i>
                        </div>';
                    }

        $output .= '
                    <img src="'.$event['image'].'" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <span class="badge px-3 py-2 rounded-pill small fw-bold" style="background: #e0eaff; color: #0061ff;">
                            <i class="far fa-calendar-alt me-2"></i>'.date('M d, Y', strtotime($event['date'])).'
                        </span>
                    </div>
                    <h4 class="fw-bold mb-3" style="color: #1e293b; min-height: 56px;">'.$event['title'].'</h4>
                    <p class="text-muted small mb-4 flex-grow-1">'.$event['desc'].'</p>
                    
                    <div class="location-box mb-4 d-flex justify-content-between align-items-center">
                        <small class="fw-bold text-dark"><i class="fas fa-map-marker-alt text-danger me-2"></i>'.$event['location'].'</small>
                        <small class="text-primary fw-bold"><i class="fas fa-user-tie me-2"></i>Expert Faculty</small>
                    </div>
                    
                    <a href="'.$targetUrl.'" '.($isPast ? 'target="_blank"' : '').' class="btn-action '.$buttonClass.'">
                        '.$buttonText.'
                    </a>
                </div>
            </div>
        </div>';
    }
    $output .= '</div>';
    return $output;
}
?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<?= $this->include('layouts/user_footer') ?>