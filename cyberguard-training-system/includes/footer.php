<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3><i class="fas fa-shield-halved"></i> <?= e(getSetting('site_name', SITE_NAME)) ?></h3>
                <p><?= e(getSetting('site_description', '')) ?></p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
                    <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                    <li><a href="<?= BASE_URL ?>/certificate-verify.php">Verify Certificate</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> <?= e(getSetting('contact_email', '')) ?></p>
                <p><i class="fas fa-phone"></i> <?= e(getSetting('contact_phone', '')) ?></p>
                <p><i class="fas fa-location-dot"></i> <?= e(getSetting('contact_address', '')) ?></p>
            </div>
            <div class="footer-social">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="<?= e(getSetting('social_facebook', '#')) ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="<?= e(getSetting('social_twitter', '#')) ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="<?= e(getSetting('social_linkedin', '#')) ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?= e(getSetting('footer_text', '© 2026 CyberGuard Training System')) ?></p>
        </div>
    </div>
</footer>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
