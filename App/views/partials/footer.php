<footer class="site-footer">
    <div class="footer-row">
        <div class="footer-logo">
            <div class="footer-logo-icon">
                <i class="fa fa-briefcase"></i>
            </div>
            <div class="footer-brand-name">Job<span>Seek</span></div>
        </div>

        <nav class="footer-nav">
            <a href="/">Home</a>
            <a href="/listings/create">Post a Job</a>
            <?php use Framework\Session; ?>
            <?php if (!Session::has('user')): ?>
                <a href="/auth/login">Sign In</a>
            <?php endif; ?>
            <span class="footer-copy">&copy; <?= date('Y') ?> JobSeek</span>
        </nav>
    </div>
</footer>
</div>
</body>
</html>
