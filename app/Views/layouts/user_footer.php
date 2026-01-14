<footer class="py-5" style="background: #FFFFFF; border-top: 1px solid #f0f0f0; margin-top: 50px;">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4" style="color: var(--deep-blue); max-width: 400px;">Our Goal is to Wow You With Every Event</h2>
                <div class="d-flex flex-column flex-md-row gap-2 mt-4">
                    <input type="email" class="form-control rounded-pill px-4" placeholder="Enter your email address" style="max-width: 300px; background: #f8fafc;">
                    <button class="btn btn-tech px-4 shadow-sm">Subscribe</button>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing: 1px;">Events</h6>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">University Seminars</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Research Workshops</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Global Conferences</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted">Tech Summits</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-6">
                <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing: 1px;">Contact Info</h6>
                <p class="text-muted small mb-2">72 University St, Suite 305,<br>Mumbai, MH 400001</p>
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        <i class="fas fa-phone-alt text-white small"></i>
                    </div>
                    <span class="fw-bold small">+91 (180) 567-8990</span>
                </div>
                <a href="mailto:contact@educonfpro.com" class="text-muted small">contact@educonfpro.com</a>
            </div>
        </div>

        <div class="pt-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="text-muted small mb-3 mb-md-0">© 2025 EduConfPro. All Rights Reserved.</p>
            
            <div class="d-flex gap-3 align-items-center">
                <a href="javascript:void(0)" onclick="openApp()" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                    <i class="fab fa-google-play me-1"></i> Get the App
                </a>
                <div class="social-icons d-flex gap-3 ms-3">
                    <a href="#" class="text-muted"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // App Redirection: App hai toh open, nahi toh Playstore
    function openApp() {
        const playStoreUrl = "https://play.google.com/store/apps/details?id=com.educonfpro.app";
        const appUri = "educonfpro://open";
        let start = Date.now();
        window.location.href = appUri;
        setTimeout(() => {
            if (Date.now() - start < 1500) window.location.href = playStoreUrl;
        }, 1000);
    }
</script>
</body>
</html>