<?= $this->include('layouts/user_header') ?>

<style>
    :root {
        --glass: rgba(255, 255, 255, 0.85);
        --accent: #0046FF;
    }
    body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }

    .registration-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 50px auto;
    }

    .form-label { font-weight: 700; color: #001F72; font-size: 0.9rem; }
    
    .input-pill {
        border-radius: 100px;
        padding: 12px 20px;
        border: 2px solid #e2e8f0;
        transition: 0.3s;
    }
    .input-pill:focus {
        border-color: var(--accent);
        box-shadow: 0 0 15px rgba(0, 70, 255, 0.1);
    }

    .payment-box {
        background: #f8fafc;
        border-radius: 20px;
        padding: 20px;
        border: 2px dashed #cbd5e1;
    }

    .btn-secure-seat {
        background: linear-gradient(45deg, #0046FF, #00C8FF);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 100px;
        width: 100%;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.4s;
    }
    .btn-secure-seat:hover {
        transform: scale(1.03);
        box-shadow: 0 15px 30px rgba(0, 70, 255, 0.3);
    }
</style>

<div class="container">
    <div class="registration-card animate__animated animate__zoomIn">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #001F72;">Secure Your <span style="color: #00C8FF;">Digital Spot</span></h2>
            <p class="text-muted">Event: <strong><?= $event_title ?></strong></p>
        </div>

        <form action="<?= base_url('user/submit_registration') ?>" method="POST" id="regForm">
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-user me-2"></i> Full Name (as per Certificate)</label>
                <input type="text" name="full_name" class="form-control input-pill" placeholder="Enter your full name" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-id-card me-2"></i> University ID / Roll Number</label>
                <input type="text" name="user_id" class="form-control input-pill" placeholder="Registration ID" required>
            </div>

            <div class="mb-4">
                <label class="form-label"><i class="fas fa-laptop me-2"></i> Attendance Mode</label>
                <div class="payment-box">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" checked disabled>
                        <label class="form-check-label fw-bold">Online Mode (Google Meet/Zoom)</label>
                    </div>
                </div>
            </div>

            <?php if($is_paid): ?>
            <div class="mb-4 animate__animated animate__fadeIn">
                <label class="form-label"><i class="fas fa-credit-card me-2"></i> Registration Fee: ₹499</label>
                <div class="payment-box text-center">
                    <p class="small text-muted mb-2">Scan & Pay via any UPI App</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=YOUR_UPI_ID@okaxis&pn=EduConfPro&am=499" class="mb-3" style="border-radius: 10px;">
                    <input type="text" name="transaction_id" class="form-control input-pill text-center" placeholder="Enter Transaction ID (UTR)" required>
                </div>
            </div>
            <?php else: ?>
                <div class="alert alert-success border-0 rounded-4 p-3 mb-4">
                    <i class="fas fa-gift me-2"></i> This is a **Free Event** for you!
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-secure-seat">
                Confirm & Secure My Seat <i class="fas fa-lock ms-2"></i>
            </button>
        </form>
    </div>
</div>

<?= $this->include('layouts/user_footer') ?>