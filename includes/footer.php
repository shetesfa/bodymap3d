<?php // includes/footer.php ?>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-logo">🧬 BodyMap <span>3D</span></div>
                <p>An interactive human anatomy learning platform with 3D models, voice narration, educational games, and quizzes for students of all ages.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php"><i class="fas fa-chevron-right"></i> About Anatomy</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php"><i class="fas fa-chevron-right"></i> 3D Learning Center</a></li>
                    <li><a href="<?= SITE_URL ?>/games.php"><i class="fas fa-chevron-right"></i> Game Zone</a></li>
                    <li><a href="<?= SITE_URL ?>/quiz.php"><i class="fas fa-chevron-right"></i> Quiz Zone</a></li>
                    <li><a href="<?= SITE_URL ?>/dashboard.php"><i class="fas fa-chevron-right"></i> Dashboard</a></li>
                    <li><a href="<?= SITE_URL ?>/built.php"><i class="fas fa-chevron-right"></i> How I Built This</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Body Systems</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=skin"><i class="fas fa-chevron-right"></i> Skin System</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=skeletal"><i class="fas fa-chevron-right"></i> Skeletal System</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=circulatory"><i class="fas fa-chevron-right"></i> Circulatory System</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=respiratory"><i class="fas fa-chevron-right"></i> Respiratory System</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=digestive"><i class="fas fa-chevron-right"></i> Digestive System</a></li>
                    <li><a href="<?= SITE_URL ?>/learn.php?system=nervous"><i class="fas fa-chevron-right"></i> Nervous System</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact Info</h4>
                <p><i class="fas fa-envelope"></i> info@bodymap3d.com</p>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-map-marker-alt"></i> Science Education Dept.</p>
                <div class="footer-tech">
                    <h4>Built With</h4>
                    <div class="tech-badges">
                        <span>PHP</span><span>MySQL</span><span>Three.js</span>
                        <span>JavaScript</span><span>CSS3</span><span>HTML5</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> BodyMap 3D. All Rights Reserved. Built for Educational Purposes.</p>
        </div>
    </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
