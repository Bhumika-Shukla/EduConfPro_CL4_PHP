<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Panel | Student Feedback</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --bg-gradient: linear-gradient(90deg, #007bff 0%, #00a3ff 40%, #54d1ff 70%, #a5f3ff 100%);
            --main-blue: #002D80; 
            --soft-white: #f4f7fa;
            --sidebar-width: 260px;
        }

        body { background-color: var(--soft-white); font-family: 'Montserrat', sans-serif; margin: 0; }
        .wrapper { display: flex; min-height: 100vh; }

        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width); 
            display: flex;
            flex-direction: column; 
            min-width: 0;
            transition: all 0.3s;
        }

        .content-area { flex: 1; padding: 1.5rem 2rem; }

        .feedback-banner {
            background: var(--bg-gradient);
            padding: 40px 30px;
            color: white;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
        }

        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 30px;
        }

        .search-wrapper { position: relative; max-width: 350px; }
        .search-wrapper input { padding-left: 45px; border-radius: 10px; border: 1.5px solid #dce4ec; }
        .search-wrapper i { position: absolute; left: 18px; top: 12px; color: var(--main-blue); }

        .table thead th {
            background-color: #f8f9fa;
            color: var(--main-blue);
            padding: 15px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
        }

        .student-avatar {
            width: 40px; height: 40px;
            background: var(--bg-gradient);
            color: white;
            display: flex; align-items: center; justify-content: center;
            border-radius: 10px; font-weight: bold;
        }

        .rating-stars { color: #FFC107; font-size: 14px; }

        .action-btn { border: none; background: none; padding: 8px; border-radius: 8px; transition: 0.3s; }
        .btn-v { color: #007bff; background: #eef6ff; }
        .btn-d { color: #ef4444; background: #fef2f2; }
        .action-btn:hover { transform: translateY(-2px); }

        .badge-event {
            background: #eef2f7; color: var(--main-blue);
            font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 11px;
        }

        @media (max-width: 992px) { .main-wrapper { margin-left: 0; } }
    </style>
</head>
<body>

<div class="wrapper">
    <?= view('layouts/faculty_sidebar') ?>

    <div class="main-wrapper">
        <div class="content-area">
            
            <div class="feedback-banner animate__animated animate__fadeIn">
                <h2 class="fw-bold mb-1">Student Feedback Center</h2>
                <p class="mb-0 opacity-75">Monitor academic excellence through student reviews and ratings.</p>
            </div>

            <div class="content-card animate__animated animate__fadeInUp">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                    <h4 class="fw-bold m-0" style="color: var(--main-blue);">Feedback Overview</h4>
                    
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" class="form-control" placeholder="Search students or events...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle" id="feedbackTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Event Name</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th class="text-center">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($feedbacks)): ?>
                                <?php foreach($feedbacks as $fb): ?>
                                <tr>
                                    <td><span class="text-muted"><?= $fb->id ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="student-avatar"><?= strtoupper(substr($fb->student_name, 0, 2)) ?></div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= $fb->student_name ?></div>
                                                <small class="text-muted">ID: <?= $fb->student_id_code ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge-event">Event ID: <?= $fb->event_id ?? 'N/A' ?></span></td>
                                    <td>
                                        <div class="rating-stars">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="<?= $i <= $fb->rating ? 'fas' : 'far' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </td>
                                    <td><p class="m-0 small text-muted text-truncate" style="max-width: 200px;" title="<?= $fb->comment ?>"><?= $fb->comment ?></p></td>
                                    <td class="text-center">
                                        <button class="action-btn btn-v" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="action-btn btn-d" title="Delete"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="opacity-25 mb-3">
                                            <i class="fas fa-comments-slash fa-4x"></i>
                                        </div>
                                        <h5 class="text-muted fw-bold">No feedback found.</h5>
                                        <p class="text-muted small">Students haven't submitted any reviews yet.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <footer class="mt-auto">
            <?= view('layouts/faculty_footer') ?>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();

    // Basic Search Filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#feedbackTable tbody tr');
        
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
</body>
</html>