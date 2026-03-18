<?= view('layouts/student_header') ?>
<main class="main-content py-5">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= session()->getFlashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <?php if (isset($event) && !empty($event)): ?>
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <img src="<?= !empty($event['event_image']) ? base_url('uploads/events/' . $event['event_image']) : 'https://via.placeholder.com/400x200' ?>" class="img-fluid rounded-4 mb-3" style="height: 200px; width: 100%; object-fit: cover;">
                        <h3 class="fw-bold"><?= esc($event['event_name']) ?></h3>
                        <p class="text-muted small"><?= esc($event['details'] ?? '') ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-3">
                            <span>Fee: <strong class="<?= (($event['amount'] ?? 0) > 0) ? 'text-danger' : 'text-success' ?>">
                                <?= (($event['amount'] ?? 0) > 0) ? '₹' . number_format($event['amount'], 2) : 'FREE' ?>
                            </strong></span>
                            <span>Date: <strong><?= isset($event['event_date']) ? date('d M, Y', strtotime($event['event_date'])) : 'TBA' ?></strong></span>
                        </div>

                        <?php if(($event['amount'] ?? 0) > 0): ?>
                            <div class="text-center mt-auto border-top pt-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=YOUR_UPI@okicici&am=<?= $event['amount'] ?>" class="img-fluid border p-2 rounded shadow-sm">
                                <p class="small text-muted mt-2 mb-0">Scan to Pay Fee</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold mb-4">Registration Details</h5>
                        <form action="<?= base_url('student/submit_event') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                            <input type="hidden" name="amount" value="<?= $event['amount'] ?? 0 ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" class="form-control bg-light" value="<?= session()->get('username') ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Roll No</label>
                                    <input type="text" name="student_roll" class="form-control" placeholder="Enter Roll Number" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">WhatsApp Number</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="10 Digit Number" pattern="[0-9]{10}" required>
                                </div>

                                <?php if(($event['amount'] ?? 0) > 0): ?>
                                    <div class="col-md-12">
                                        <label class="form-label text-danger fw-bold">Transaction ID (Required)</label>
                                        <input type="text" name="transaction_id" class="form-control border-danger" placeholder="Paste Transaction Reference Number" required>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 mt-4 rounded-3 fw-bold shadow-sm">
                                CONFIRM <?= (($event['amount'] ?? 0) > 0) ? 'REGISTRATION' : 'FREE JOINING' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 mt-4 overflow-hidden">
            <div class="p-4 border-bottom bg-white"><h5 class="fw-bold m-0">My Participation History</h5></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Event Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($history)): foreach($history as $h): ?>
                        <tr>
                            <td class="ps-4">
                                <strong><?= esc($h['event_name']) ?></strong><br>
                                <small class="text-muted">TXN: <?= esc($h['transaction_id'] ?? 'N/A') ?></small>
                            </td>
                            <td>₹<?= number_format($h['amount'] ?? 0, 2) ?></td>
                            <td><span class="badge rounded-pill bg-<?= ($h['status'] == 'approved') ? 'success' : 'warning' ?>"><?= strtoupper($h['status'] ?? 'PENDING') ?></span></td>
                            <td><?= isset($h['created_at']) ? date('d M, Y', strtotime($h['created_at'])) : 'N/A' ?></td>
                        </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="4" class="text-center py-4">No registrations yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?= view('layouts/student_footer') ?>