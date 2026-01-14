<?= $this->include('layouts/user_header') ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    body { background-color: #fbfcfd; color: #1a202c; font-family: 'Plus Jakarta Sans', sans-serif; }
    .content-wrapper { margin-top: 10px; }
    .page-header { background: transparent; padding: 30px 0; margin-bottom: 20px; }
    .page-header h1 { font-weight: 800; color: #0f172a; letter-spacing: -1.5px; font-size: 2.5rem; }
    
    .nav-pills { background: #eef2f6; padding: 4px; border-radius: 100px; display: inline-flex; border: 1px solid #e2e8f0; }
    .nav-pills .nav-link { color: #64748b; font-weight: 600; border-radius: 100px; padding: 8px 24px; transition: 0.3s; border: none; font-size: 0.9rem; }
    .nav-pills .nav-link.active { background: #fff !important; color: #3b82f6 !important; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }

    .event-card { background: #fff; border: 1px solid #f1f5f9; border-radius: 24px; padding: 12px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; }
    .event-card:hover { transform: translateY(-10px); box-shadow: 0 30px 60px -12px rgba(50,50,93,0.1), 0 18px 36px -18px rgba(0,0,0,0.15); }
    
    .card-img-wrapper { position: relative; height: 220px; overflow: hidden; border-radius: 20px; }
    .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
    .event-card:hover .card-img-wrapper img { scale: 1.1; filter: brightness(0.9); }

    .floating-tag { position: absolute; top: 12px; left: 12px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(8px); padding: 5px 12px; border-radius: 100px; font-size: 11px; font-weight: 800; color: #3b82f6; z-index: 2; }

    .status-indicator { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 12px; }
    .dot-live { height: 8px; width: 8px; background: #ef4444; border-radius: 50%; animation: blink 1.5s infinite; }

    /* New Description Styles */
    .event-desc { font-size: 0.85rem; color: #64748b; line-height: 1.5; margin-bottom: 8px; }
    .read-more-btn { color: #3b82f6; text-decoration: underline; font-weight: 600; font-size: 0.85rem; cursor: pointer; border: none; background: none; padding: 0; margin-bottom: 15px; display: block; }
    .extra-text { display: none; margin-top: 5px; }

    .btn-modern { border-radius: 100px; padding: 14px 28px; font-weight: 700; font-size: 0.95rem; border: none; width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px; transition: all 0.4s; position: relative; overflow: hidden; color: #fff !important; text-decoration: none !important; }
    .btn-blue-liquid { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4); }
    .btn-ai-liquid { background: linear-gradient(45deg, #6366f1, #a855f7, #ec4899, #6366f1); background-size: 300% 300%; animation: liquidBg 4s ease infinite; box-shadow: 0 10px 20px -5px rgba(168, 85, 247, 0.4); }
    .btn-modern:hover { transform: scale(1.02) translateY(-2px); box-shadow: 0 15px 30px -5px rgba(0,0,0,0.2); }

    @keyframes liquidBg { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
    @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
</style>

<div class="page-header text-center">
    <div class="container animate__animated animate__fadeIn">
        <h1><?= $title ?> <span style="color: #3b82f6;">Arena</span></h1>
        <p class="text-muted mb-4">Discover future-ready opportunities curated for your career.</p>
        <ul class="nav nav-pills" id="pills-tab">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#ongoing">Ongoing</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#upcoming">Upcoming</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#past">Archives</button></li>
        </ul>
    </div>
</div>

<div class="container content-wrapper pb-5">
    <div class="tab-content">
        <div class="tab-pane fade show active" id="ongoing"><?= renderModernCards($ongoing, 'ongoing') ?></div>
        <div class="tab-pane fade" id="upcoming"><?= renderModernCards($upcoming, 'upcoming') ?></div>
        <div class="tab-pane fade" id="past"><?= renderModernCards($past, 'past') ?></div>
    </div>
</div>

<?php 
function renderModernCards($data, $status) {
    if(empty($data)) return '<div class="text-center py-5"><h5 class="text-muted">No data detected in this stream.</h5></div>';
    
    $html = '<div class="row g-4">';
    foreach($data as $row) {
        $isPast = ($status == 'past');
        $eventDate = (isset($row['date'])) ? date('M d, Y', strtotime($row['date'])) : 'TBA';
        $indicator = ($status == 'ongoing') 
            ? '<div class="status-indicator"><span class="dot-live"></span> LIVE NOW</div>' 
            : '<div class="status-indicator"><i class="far fa-calendar-alt"></i> '.$eventDate.'</div>';
        
        if ($isPast) {
            $btnLabel = 'Watch Recording'; $btnClass = 'btn-ai-liquid'; $btnIcon = 'fa-play-circle';
            $redirectUrl = base_url('user/watch_recording/'.$row['id']);
        } else {
            $btnLabel = 'Secure Your Seat'; $btnClass = 'btn-blue-liquid'; $btnIcon = 'fa-arrow-right';
            $redirectUrl = base_url('user/event_register/'.$row['id']);
        }
        
        // Description Logic
        $shortDesc = "Join us for an immersive experience in " . ($row['title'] ?? 'this event') . ".";
        $longDesc = "This session covers deep insights, hands-on learning, and networking opportunities with industry experts. Don't miss out on this chance to enhance your professional skills.";

        $html .= '
        <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
            <div class="event-card">
                <div class="card-img-wrapper">
                    <div class="floating-tag">'.strtoupper($row['type'] ?? 'EVENT').'</div>
                    <img src="'.($row['img'] ?? '').'">
                </div>
                <div class="p-3">
                    '.$indicator.'
                    <h5 class="fw-bold mb-2">'.($row['title'] ?? 'Untitled Event').'</h5>
                    <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                        <i class="fas fa-map-marker-alt text-primary"></i> '.($row['loc'] ?? 'Global').'
                    </div>
                    
                    <p class="event-desc">
                        '.$shortDesc.'
                        <span class="extra-text">'.$longDesc.'</span>
                    </p>
                    <button class="read-more-btn" onclick="toggleReadMore(this)">Read More</button>
                    
                    <a href="'.$redirectUrl.'" class="btn-modern '.$btnClass.'">
                        '.$btnLabel.' <i class="fas '.$btnIcon.'"></i>
                    </a>
                </div>
            </div>
        </div>';
    }
    $html .= '</div>'; return $html;
}
?>

<script>
function toggleReadMore(btn) {
    const extraText = btn.previousElementSibling.querySelector('.extra-text');
    if (extraText.style.display === "inline") {
        extraText.style.display = "none";
        btn.innerText = "Read More";
    } else {
        extraText.style.display = "inline";
        btn.innerText = "Read Less";
    }
}
</script>

<?= $this->include('layouts/user_footer') ?>