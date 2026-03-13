</div> <!-- end .content-wrapper -->

<footer class="site-footer">
    <div class="container">

        <div class="footer-grid">

            <!-- Brand -->
            <div class="footer-brand reveal-base">
                <a href="index.php" class="footer-logo">
                    <i class="fas fa-cross"></i>
                    <div>
                        NEW HOPE
                        <span>Adventist Academy</span>
                    </div>
                </a>
                <p>Committed to fostering a community of lifelong learners, ethical leaders, and faithful servants of God.</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Academics -->
            <div class="footer-links reveal-base" style="transition-delay: 0.1s;">
                <h4>Academics</h4>
                <ul>
                    <li><a href="#">Pre-Primary</a></li>
                    <li><a href="#">Primary School</a></li>
                    <li><a href="#">Secondary School</a></li>
                    <li><a href="#">Library</a></li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="footer-links reveal-base" style="transition-delay: 0.2s;">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#admissions">Admissions Info</a></li>
                    <li><a href="#">School Calendar</a></li>
                    <li><a href="#">Pathfinders Club</a></li>
                    <li><a href="#">Parent Portal</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-contact reveal-base" style="transition-delay: 0.3s;">
                <h4>Contact Us</h4>
                <ul>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Nyamata, Bugesera, Rwanda</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+250788000000">+250 788 000 000</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:info@newhopeacademy.rw">info@newhopeacademy.rw</a>
                    </li>
                </ul>
                <a href="#admissions" class="btn-solid" style="margin-top: 25px; padding: 12px 28px; font-size: 0.9rem; display: inline-block;">Apply Now</a>
            </div>

        </div>

        <!-- Bottom bar -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> New Hope Adventist Academy. All Rights Reserved.</p>
            <p>Built with <i class="fas fa-heart" style="color: var(--yellow);"></i> by <strong>Levi Gatimu Ngugi</strong></p>
        </div>

    </div>
</footer>

<script src="assets/js/script.js"></script>
<script>
    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('navLinks');

    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        navLinks.classList.toggle('open');
    });

    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('open');
            navLinks.classList.remove('open');
        });
    });
</script>
</body>
</html>