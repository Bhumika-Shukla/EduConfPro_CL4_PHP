<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --royal-blue: #0052cc;
        --deep-blue: #071e3d;
        --neon-blue: #00d2ff;
    }
    .btn-tech {
        background: linear-gradient(45deg, var(--royal-blue), var(--neon-blue));
        color: white;
        border: none;
        border-radius: 10px;
        transition: 0.3s;
    }
    .btn-tech:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 82, 204, 0.4);
        color: white;
    }
    .form-control:focus {
        box-shadow: none;
        border: 1px solid var(--royal-blue);
    }
</style>

<div class="auth-wrapper d-flex align-items-center justify-content-center py-5" style="min-height: 100vh; background: #f4f7fe;">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="register-card p-4 shadow-lg border-0" style="background: #fff; border-radius: 20px;">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: var(--deep-blue);">Join <span style="color: var(--royal-blue);">Us</span></h3>
                        <p class="text-muted small">Fill all mandatory fields</p>
                    </div>

                    <form onsubmit="event.preventDefault(); validateForm();">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name <span style="color: red;">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2" 
                                   placeholder="Enter Name" 
                                   oninput="this.value = this.value.replace(/[0-9]/g, '')" 
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address <span style="color: red;">*</span></label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-2" 
                                   placeholder="example@gmail.com" 
                                   oninput="this.value = this.value.replace(/^[0-9]/g, '')"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone Number <span style="color: red;">*</span></label>
                            <input type="text" id="phone" name="phone" class="form-control bg-light border-0 py-2" 
                                   placeholder="Phone number must be 10 digits" 
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^[^6-9]/g, '')" 
                                   maxlength="10" 
                                   pattern="[6-9]{1}[0-9]{9}"
                                   title="Phone number must be 10 digits and start with 6, 7, 8, or 9"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">University <span style="color: red;">*</span></label>
                            <input type="text" name="university" class="form-control bg-light border-0 py-2" 
                                   placeholder="University Name"
                                   oninput="this.value = this.value.replace(/[0-9]/g, '').replace(/^[ ]/g, '')"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password <span style="color: red;">*</span></label>
                            <input type="password" name="password" class="form-control bg-light border-0 py-2" 
                                   minlength="8" placeholder="Min 8 characters" required>
                        </div>

                        <button type="submit" class="btn btn-tech w-100 py-3 d-flex align-items-center justify-content-center shadow">
                            CREATE ACCOUNT <i class="fas fa-user-plus ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0 small text-muted">Already have an account? 
                            <a href="<?= site_url('auth/login') ?>" class="fw-bold text-decoration-none" style="color: var(--royal-blue);">Login here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    AOS.init();

    function validateForm() {
        const phone = document.getElementById('phone').value;
        if (phone.length !== 10) {
            alert('Phone number must be exactly 10 digits.');
            return false;
        }
        alert('Registration Successful!');
        window.location.href = '<?= site_url('auth/login') ?>';
    }
</script>