<?= view('layouts/user_header') ?> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-color: #0061ff;
        --secondary-color: #6033ee;
    }
    .contact-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 100px 0;
        color: white;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
    }
    .info-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    .info-card:hover {
        transform: translateY(-10px);
    }
    .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(0, 97, 255, 0.1);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 24px;
        margin-bottom: 20px;
    }
    .contact-form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .map-container {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        height: 100%;
        min-height: 400px;
    }
    .btn-send {
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-send:hover {
        box-shadow: 0 5px 15px rgba(0, 97, 255, 0.4);
        transform: scale(1.05);
    }
</style>

<section class="contact-header text-center animate__animated animate__fadeIn">
    <div class="container">
        <h1 class="display-3 fw-bold">Get In Touch</h1>
        <p class="lead">Have questions? We're here to help and answer any question you might have.</p>
    </div>
</section>

<section class="py-5 mt-n5">
    <div class="container">
        <div class="row g-4 mb-5 text-center">
            <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card info-card p-4">
                    <div class="icon-box mx-auto"><i class="bi bi-geo-alt"></i></div>
                    <h5>Our Location</h5>
                    <p class="text-muted">Bardoli Surat India</p>
                </div>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="card info-card p-4">
                    <div class="icon-box mx-auto"><i class="bi bi-envelope"></i></div>
                    <h5>Email Us</h5>
                    <p class="text-muted">Support@educonfpro.com<br>info@university.edu</p>
                </div>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="card info-card p-4">
                    <div class="icon-box mx-auto"><i class="bi bi-telephone"></i></div>
                    <h5>Call Us</h5>
                    <p class="text-muted">+91 98765 43210<br>011-2345678</p>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-6 animate__animated animate__fadeInLeft">
                <div class="card contact-form-card p-4 p-md-5">
                    <h3 class="fw-bold mb-4">Send us a Message</h3>
                    <form action="<?= base_url('user/submit-contact') ?>" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Name</label>
                                <input type="text" name="name" class="form-control bg-light border-0 p-3" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light border-0 p-3" placeholder="name@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" name="subject" class="form-control bg-light border-0 p-3" placeholder="How can we help?" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea name="message" class="form-control bg-light border-0 p-3" rows="5" placeholder="Your message here..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-send w-100">Send Message <i class="bi bi-send ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6 animate__animated animate__fadeInRight">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3719.143431635391!2d72.8204646149354!3d21.21102558589719!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04e604f810145%3A0x6b44a70659a8508e!2sSurat%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('layouts/user_footer') ?>