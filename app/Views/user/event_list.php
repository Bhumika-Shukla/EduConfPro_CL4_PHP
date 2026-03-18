<?= $this->include('layouts/user_header') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --royal-blue: #0046FF;
        --neon-blue: #00C8FF;
        --soft-bg: #f1f7ff; /* Lite blue background */
        --card-white: #ffffff;
    }

    body { 
        background-color: var(--soft-bg); 
        background-image: linear-gradient(135deg, #f1f7ff 0%, #ffffff 100%);
        overflow-x: hidden; 
        min-height: 100vh;
    }

    /* --- Hero Section (Lighter Version) --- */
    .hero-glow {
        background: linear-gradient(135deg, #0046FF 0%, #00C8FF 100%);
        color: white;
        padding: 60px 0 90px 0;
        border-radius: 0 0 50px 50px;
        box-shadow: 0 10px 30px rgba(0, 70, 255, 0.1);
    }

    /* --- Category Pills (Filters) --- */
    .filter-container {
        margin-top: -50px;
        position: relative;
        z-index: 10;
    }
    
    .cat-pill {
        background: var(--card-white);
        border-radius: 20px;
        padding: 20px 15px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(0,0,0,0.05);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none !important;
        color: #444;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .cat-pill:hover, .cat-pill.active {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 70, 255, 0.15);
        border-color: var(--neon-blue);
        background: var(--card-white);
        color: var(--royal-blue) !important;
    }

    .cat-pill.active {
        border-width: 2px;
        border-color: var(--royal-blue);
    }

    /* --- Event Cards --- */
    .event-card-3d {
        background: var(--card-white);
        border-radius: 25px;
        border: none;
        transition: all 0.4s ease;
        height: 100%;
        box-shadow: 0 8px 25px rgba(0,0,0,0.04);
    }
    
    .event-card-3d:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .event-img-wrap {
        height: 180px;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 15px;
        background: #eee;
    }
    .event-img-wrap img { width: 100%; height: 100%; object-fit: cover; }

    .read-more-btn {
        color: var(--royal-blue);
        cursor: pointer;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
    }

    .btn-3d-glow {
        background: linear-gradient(135deg, var(--royal-blue), var(--neon-blue));
        color: white !important; 
        border-radius: 12px;
        padding: 12px; 
        font-weight: 700; 
        border: none;
        transition: 0.3s;
    }

    .btn-3d-glow:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0, 70, 255, 0.3);
    }
</style>

<section class="hero-glow text-center">
    <div class="container">
        <h1 class="fw-bold display-4 animate__animated animate__fadeInDown">Event <span style="color: #fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">Discovery</span></h1>
        <p class="lead opacity-100">Filter through the best academic opportunities below.</p>
    </div>
</section>

<div class="container filter-container">
    <div class="row g-3 justify-content-center">
        <div class="col-4 col-md-2" data-aos="zoom-in">
            <div class="cat-pill active" onclick="filterEvents('all', this)">
                <i class="bi bi-grid fs-3 mb-1 text-primary"></i>
                <span class="fw-bold small">ALL</span>
            </div>
        </div>
        <?php 
        $cats = [
            ['n' => 'Conferences', 'i' => 'bi-people', 'c' => '#0046FF', 'slug' => 'conference'],
            ['n' => 'Workshops', 'i' => 'bi-gear-wide-connected', 'c' => '#00C8FF', 'slug' => 'workshop'],
            ['n' => 'Webinars', 'i' => 'bi-display', 'c' => '#6f42c1', 'slug' => 'webinar'],
            ['n' => 'Seminars', 'i' => 'bi-book', 'c' => '#fd7e14', 'slug' => 'seminar'],
            ['n' => 'Summits', 'i' => 'bi-cpu', 'c' => '#20c997', 'slug' => 'summit']
        ];
        foreach($cats as $c): ?>
        <div class="col-4 col-md-2" data-aos="zoom-in">
            <div class="cat-pill" onclick="filterEvents('<?= $c['slug'] ?>', this)">
                <i class="<?= $c['i'] ?> fs-3 mb-1" style="color: <?= $c['c'] ?>;"></i>
                <span class="fw-bold small"><?= strtoupper($c['n']) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="py-5 mt-4">
    <div class="container">
        <div class="row g-4" id="event-grid">
            <?php 
            $events = [
                ['id'=>1, 'type'=>'conference', 't'=>'Quantum Computing 2026', 'd'=>'15 March', 'img'=>'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=800', 'p1'=>'Future of computation and hardware breakthroughs.', 'p2'=>'Meet MIT researchers and gain insights into qubit stability.'],
                ['id'=>2, 'type'=>'workshop', 't'=>'Cybersecurity Defense', 'd'=>'10 April', 'img'=>'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800', 'p1'=>'Hands-on training to secure your local networks.', 'p2'=>'Earn a practitioner badge. No prior coding required.'],
                ['id'=>3, 'type'=>'webinar', 't'=>'AI Ethics & Society', 'd'=>'05 May', 'img'=>'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800', 'p1'=>'Discuss the moral implications of Generative AI.', 'p2'=>'Interactive Q&A session with leading industry ethicists.'],
                ['id'=>4, 'type'=>'seminar', 't'=>'Financial Literacy 101', 'd'=>'12 June', 'img'=>'https://images.unsplash.com/photo-1454165833767-027eeef1593e?w=800', 'p1'=>'Manage your student loans and investments.', 'p2'=>'Expert tips from certified financial planners.'],
                ['id'=>5, 'type'=>'summit', 't'=>'Global Tech Summit', 'd'=>'20 July', 'img'=>'https://images.unsplash.com/photo-1540575861501-7c00117fb3c9?w=800', 'p1'=>'The biggest gathering for hardware and IoT.', 'p2'=>'Explore prototypes and the roadmap for 2030.'],
            ];
            foreach($events as $e): ?>
            <div class="col-lg-4 col-md-6 event-item" data-category="<?= $e['type'] ?>" data-aos="fade-up">
                <div class="card event-card-3d p-3">
                    <div class="event-img-wrap">
                        <img src="<?= $e['img'] ?>" alt="event" onerror="this.src='https://via.placeholder.com/600x400?text=Event+Image'">
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <span class="badge bg-light text-primary border mb-3 align-self-center"><?= strtoupper($e['type']) ?></span>
                        <h5 class="fw-bold mb-2"><?= $e['t'] ?></h5>
                        <div class="small text-muted mb-3"><i class="bi bi-calendar-event me-1"></i> <?= $e['d'] ?></div>
                        <p class="small text-muted"><?= $e['p1'] ?></p>
                        
                        <div class="more-text mt-auto" id="more-<?= $e['id'] ?>" style="display:none; opacity:0; transition: 0.3s;">
                             <p class="small text-muted border-top pt-2"><?= $e['p2'] ?></p>
                        </div>
                        <a href="javascript:void(0);" onclick="toggleReadMore(<?= $e['id'] ?>)" id="btn-<?= $e['id'] ?>" class="read-more-btn mb-3">Learn More...</a>
                        
                        <a href="<?= base_url('auth/register') ?>" class="btn btn-3d-glow w-100">VIEW DETAILS</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

<script>
    // Initialize Animations
    AOS.init({ duration: 800, once: true });

    // Initialize 3D Tilt Effect
    VanillaTilt.init(document.querySelectorAll(".event-card-3d"), {
        max: 5,
        speed: 400,
        glare: true,
        "max-glare": 0.1,
    });

    // Filter Logic
    function filterEvents(category, element) {
        document.querySelectorAll('.cat-pill').forEach(el => el.classList.remove('active'));
        element.classList.add('active');

        const items = document.querySelectorAll('.event-item');
        items.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
                item.classList.add('animate__animated', 'animate__fadeIn');
            } else {
                item.style.display = 'none';
                item.classList.remove('animate__animated', 'animate__fadeIn');
            }
        });
    }

    // Read More Logic
    function toggleReadMore(id) {
        const moreText = document.getElementById("more-" + id);
        const btnText = document.getElementById("btn-" + id);
        if (moreText.style.display === "block") {
            moreText.style.display = "none";
            moreText.style.opacity = "0";
            btnText.innerHTML = "Learn More...";
        } else {
            moreText.style.display = "block";
            setTimeout(() => { moreText.style.opacity = "1"; }, 10);
            btnText.innerHTML = "Show Less";
        }
    }
</script>

<?= $this->include('layouts/user_footer') ?>