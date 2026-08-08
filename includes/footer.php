</main> <!-- End Main Content -->

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?php echo SITE_URL; ?>/index.php" class="brand-logo">
                    <div class="logo-icon"><i class="fas fa-play"></i></div>
                    <span class="logo-text">Movie<span>Hub</span></span>
                </a>
                <p class="brand-desc">
                    MovieHub is a modern streaming template showcasing authorized open video embeds with responsive players, high definition media, multi-language streaming, and dynamic server switching.
                </p>
                <div class="social-links">
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Discord"><i class="fab fa-discord"></i></a>
                    <a href="#" aria-label="Telegram"><i class="fab fa-telegram"></i></a>
                    <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=home">Home Catalog</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=search">Advanced Search</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=action">Action Movies</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=tv-series">TV Series</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=category&slug=anime">Anime Collection</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>User Account</h4>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=login">Member Sign In</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=register">Create Account</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=favorites">My Watchlist</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/index.php?page=history">Watch History</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <h4>Stay Updated</h4>
                <p>Subscribe for updates on new HD movie releases and trending TV series.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Subscribed successfully!');">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> MovieHub. Designed for authorized embed video playback.</p>
            <div class="legal-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">DMCA Notice</a>
            </div>
        </div>
    </div>
</footer>

<!-- JavaScript Assets -->
<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
