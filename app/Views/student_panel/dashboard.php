<?= view('layouts/student_header') ?>

<div class="container-fluid px-4">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back, John Doe!</p>
        </div>
        <div class="header-actions">
            <a href="<?= base_url('events') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Browse Events
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                <div class="stat-content">
                    <h3 class="stat-number">12</h3>
                    <p class="stat-label">Total Registrations</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="bi bi-award"></i></div>
                <div class="stat-content">
                    <h3 class="stat-number">5</h3>
                    <p class="stat-label">Certificates Earned</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-content">
                    <h3 class="stat-number">3</h3>
                    <p class="stat-label">Upcoming Events</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-info">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div class="stat-content">
                    <h3 class="stat-number">7</h3>
                    <p class="stat-label">Events Completed</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Upcoming Events -->
        <div class="col-lg-8 mb-4">
            <div class="content-card">
                <div class="card-header-custom">
                    <h5 class="card-title-custom">
                        <i class="bi bi-calendar3"></i> Upcoming Events
                    </h5>
                    <a href="<?= base_url('events') ?>" class="view-all-link">View All</a>
                </div>

                <div class="card-body-custom">
                    <?php
                    $events = [
                        [
                            'name' => 'Tech Summit 2024',
                            'date' => '2024-01-15',
                            'time' => '10:00 AM',
                            'venue' => 'Main Auditorium',
                            'status' => 'Registered'
                        ],
                        [
                            'name' => 'Cultural Fest',
                            'date' => '2024-01-20',
                            'time' => '09:00 AM',
                            'venue' => 'Open Ground',
                            'status' => 'Pending'
                        ],
                        [
                            'name' => 'Workshop: AI Basics',
                            'date' => '2024-01-25',
                            'time' => '02:00 PM',
                            'venue' => 'Lab 101',
                            'status' => 'Registered'
                        ],
                    ];
                    ?>

                    <?php foreach ($events as $event): ?>
                    <div class="event-item">
                        <div class="event-date-box">
                            <span class="event-day"><?= date('d', strtotime($event['date'])) ?></span>
                            <span class="event-month"><?= date('M', strtotime($event['date'])) ?></span>
                        </div>

                        <div class="event-details">
                            <h6 class="event-name"><?= esc($event['name']) ?></h6>
                            <p class="event-info">
                                <span><i class="bi bi-clock"></i> <?= esc($event['time']) ?></span>
                                <span><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></span>
                            </p>
                        </div>

                        <span class="status-badge status-<?= strtolower($event['status']) ?>">
                            <?= esc($event['status']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4 mb-4">
            <div class="content-card">
                <div class="card-header-custom">
                    <h5 class="card-title-custom">
                        <i class="bi bi-activity"></i> Recent Activity
                    </h5>
                </div>

                <div class="card-body-custom">
                    <div class="activity-timeline">

                        <div class="activity-item">
                            <div class="activity-icon bg-success">
                                <i class="bi bi-check"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Registered for Tech Summit</p>
                                <span class="activity-time">2 hours ago</span>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon bg-primary">
                                <i class="bi bi-download"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Downloaded certificate</p>
                                <span class="activity-time">Yesterday</span>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon bg-warning">
                                <i class="bi bi-star"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Completed AI Workshop</p>
                                <span class="activity-time">3 days ago</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= view('layouts/student_footer') ?>