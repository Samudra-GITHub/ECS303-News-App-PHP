<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <div class="footer-logo"><?= e(SITE_NAME) ?></div>
                <p class="footer-text"><?= e(SITE_TAGLINE) ?>. Clear reporting on the stories that shape our world, from campus to continent.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h5>Sections</h5>
                <ul class="list-unstyled">
                    <?php foreach (get_categories() as $navSlug => $navName): ?>
                        <li><a href="<?= e(category_url($navSlug)) ?>"><?= e($navName) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Company</h5>
                <ul class="list-unstyled">
                    <li><a href="about.php">About us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Advertise</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Help</h5>
                <ul class="list-unstyled">
                    <li><a href="#">Privacy policy</a></li>
                    <li><a href="#">Terms of use</a></li>
                    <li><a href="#">Corrections</a></li>
                    <li><a href="admin/login.php">Admin login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. A student project for ECS303 Web Technologies.</span>
            <a href="#top">Back to top &uarr;</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
