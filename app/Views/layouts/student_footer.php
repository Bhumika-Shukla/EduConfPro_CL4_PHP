    </main>
    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="container-fluid px-4">

            <!-- Footer Top -->
            <div class="footer-top">
                <div class="row">

                    <!-- About -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-logo">
                            <div class="footer-logo-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="footer-logo-text">
                                EventHub
                                <span>College Events</span>
                            </div>
                        </div>

                        <p class="footer-description">
                            A smart platform to explore, register, and manage college events seamlessly.
                        </p>

                        <div class="footer-social">
                            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="footer-heading">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="<?= base_url('dashboard') ?>"><i class="bi bi-chevron-right"></i> Dashboard</a>
                            </li>
                            <li><a href="<?= base_url('events') ?>"><i class="bi bi-chevron-right"></i> Events</a></li>
                            <li><a href="<?= base_url('registrations') ?>"><i class="bi bi-chevron-right"></i>
                                    Registrations</a></li>
                            <li><a href="<?= base_url('certificates') ?>"><i class="bi bi-chevron-right"></i>
                                    Certificates</a></li>
                            <li><a href="<?= base_url('gallery') ?>"><i class="bi bi-chevron-right"></i> Gallery</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Resources -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="footer-heading">Resources</h5>
                        <ul class="footer-links">
                            <li><a href="<?= base_url('about') ?>"><i class="bi bi-chevron-right"></i> About Us</a></li>
                            <li><a href="<?= base_url('faq') ?>"><i class="bi bi-chevron-right"></i> FAQs</a></li>
                            <li><a href="<?= base_url('support') ?>"><i class="bi bi-chevron-right"></i> Support</a>
                            </li>
                            <li><a href="<?= base_url('privacy-policy') ?>"><i class="bi bi-chevron-right"></i> Privacy
                                    Policy</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="col-lg-4 col-md-6">
                        <h5 class="footer-heading">Contact Us</h5>

                        <div class="footer-contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <strong>Address</strong><br>
                                123 College Road, City - 123456
                            </div>
                        </div>

                        <div class="footer-contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <strong>Email</strong><br>
                                info@college.edu
                            </div>
                        </div>

                        <div class="footer-contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <strong>Phone</strong><br>
                                +91 12345 67890
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-copyright">
                    © <?= date('Y') ?>
                    <a href="<?= base_url('/') ?>">EventHub</a>. All Rights Reserved.
                </div>

                <div class="footer-bottom-links">
                    <a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a>
                    <a href="<?= base_url('terms') ?>">Terms & Conditions</a>
                </div>
            </div>

        </div>
    </footer>

    <!-- ================= JS ================= -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?= base_url('assets/js/student.js') ?>"></script>

    </body>

    </html>