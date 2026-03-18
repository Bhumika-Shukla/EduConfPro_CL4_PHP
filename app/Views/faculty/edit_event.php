<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event | EduConf Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded-4 shadow-sm" style="max-width: 800px;">
        <h4 class="fw-bold mb-4 text-primary">Edit Event Details</h4>
        <form action="<?= base_url('faculty/update_event/'.$event->id) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">CATEGORY</label>
                    <select name="category" class="form-select bg-light border-0 p-3" required>
                        <option value="conference" <?= ($event->category == 'conference') ? 'selected' : '' ?>>Conference</option>
                        <option value="workshop" <?= ($event->category == 'workshop') ? 'selected' : '' ?>>Workshop</option>
                        <option value="webinar" <?= ($event->category == 'webinar') ? 'selected' : '' ?>>Webinar</option>
                        <option value="seminar" <?= ($event->category == 'seminar') ? 'selected' : '' ?>>Seminar</option>
                        <option value="tech summit" <?= ($event->category == 'tech summit') ? 'selected' : '' ?>>Tech Summit</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">TIME STATUS</label>
                    <select name="status" class="form-select bg-light border-0 p-3" required>
                        <option value="upcoming" <?= ($event->status == 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                        <option value="ongoing" <?= ($event->status == 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
                        <option value="past" <?= ($event->status == 'past') ? 'selected' : '' ?>>Past</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-bold">EVENT NAME</label>
                    <input type="text" name="event_name" value="<?= $event->event_name ?>" class="form-control bg-light border-0 p-3" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">DATE</label>
                    <input type="date" name="event_date" value="<?= $event->event_date ?>" class="form-control bg-light border-0 p-3" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">TIME</label>
                    <input type="time" name="event_time" value="<?= $event->event_time ?>" class="form-control bg-light border-0 p-3" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-bold">CURRENT BANNER</label><br>
                    <img src="<?= base_url('uploads/events/'.$event->event_image) ?>" width="100" class="rounded mb-2">
                    <input type="file" name="event_image" class="form-control bg-light border-0 p-2">
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-bold">DETAILS</label>
                    <textarea name="details" class="form-control bg-light border-0 p-3" rows="3"><?= $event->details ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">UPDATE CHANGES</button>
                <a href="<?= base_url('faculty/events') ?>" class="btn btn-light w-100 py-3 fw-bold rounded-pill">CANCEL</a>
            </div>
        </form>
    </div>
</body>
</html>