<?php use Framework\Session; ?>

<?php if (Session::has('user')): ?>
<div class="topright-bar">
    <span class="topright-welcome">
        <i class="fa fa-circle-user"></i>
        Welcome, <strong><?= htmlspecialchars(Session::get('user')['name'] ?? 'there') ?></strong>
    </span>
    <a href="/listings/create" class="topright-post-btn">
        <i class="fa fa-plus"></i> Post a Job
    </a>
</div>
<?php endif; ?>

<nav class="sidenav" id="sidenav">

    <div class="sidenav-top">
        <button class="sidenav-toggle" id="sidenav-toggle" title="Toggle menu" aria-label="Toggle menu">
            <i class="fa fa-bars sidenav-icon-open"></i>
            <i class="fa fa-angles-left sidenav-icon-close"></i>
        </button>
        <a href="/" class="sidenav-logo-link">
            <div class="sidenav-logo-icon">
                <i class="fa fa-briefcase"></i>
            </div>
            <span class="sidenav-logo-text">Job<span>Seek</span></span>
        </a>
    </div>

    <div class="sidenav-divider"></div>

    <a href="/" class="sidenav-item">
        <i class="fa fa-house"></i>
        <span class="sidenav-label">Home</span>
    </a>

    <a href="/listings" class="sidenav-item">
        <i class="fa fa-magnifying-glass"></i>
        <span class="sidenav-label">Browse Jobs</span>
    </a>

    <?php if (Session::has('user')): ?>

        <a href="/listings/create" class="sidenav-item">
            <i class="fa fa-plus"></i>
            <span class="sidenav-label">Post a Job</span>
        </a>

    <?php else: ?>

        <div class="sidenav-user-wrap" id="sidenav-auth-wrap">
            <button class="sidenav-item sidenav-item-btn"
                    onclick="document.getElementById('sidenav-auth-wrap').classList.toggle('open')">
                <i class="fa fa-right-to-bracket"></i>
                <span class="sidenav-label">Sign In</span>
            </button>
            <div class="sidenav-dropdown">
                <a href="/auth/login" class="sidenav-dropdown-item">
                    <i class="fa fa-right-to-bracket"></i> Sign In
                </a>
                <a href="/auth/register" class="sidenav-dropdown-item">
                    <i class="fa fa-user-plus"></i> Register
                </a>
            </div>
        </div>

    <?php endif; ?>

    <div class="sidenav-spacer"></div>

    <?php if (Session::has('user')): ?>
        <div class="sidenav-user-wrap" id="sidenav-profile-wrap">

            <button class="sidenav-item sidenav-item-btn sidenav-profile-collapsed"
                    id="sidenav-profile-btn">
                <i class="fa fa-circle-user"></i>
            </button>

            <div class="sidenav-profile-row">
                <span class="sidenav-profile-name">
                    <i class="fa fa-circle-user"></i>
                    <?= htmlspecialchars(Session::get('user')['name'] ?? 'Account') ?>
                </span>
                <form method="POST" action="/auth/logout" style="margin:0;">
                    <button type="submit" class="sidenav-signout-btn" title="Sign Out">
                        <i class="fa fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>

        </div>
        <div style="height:12px; flex-shrink:0;"></div>
    <?php endif; ?>

</nav>

<script>
(function () {
    var nav         = document.getElementById('sidenav');
    var toggle      = document.getElementById('sidenav-toggle');
    var profileBtn  = document.getElementById('sidenav-profile-btn');
    var profileWrap = document.getElementById('sidenav-profile-wrap');
    var EXPANDED_W  = 220;
    var COLLAPSED_W = 60;

    function expand() {
        nav.classList.add('sidenav-expanded');
        document.body.style.paddingLeft = EXPANDED_W + 'px';
    }
    function collapse() {
        nav.classList.remove('sidenav-expanded');
        document.body.style.paddingLeft = COLLAPSED_W + 'px';
    }

    // Always start collapsed
    collapse();
    localStorage.removeItem('sidenav_open');

    // Toggle button: open/close
    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        if (nav.classList.contains('sidenav-expanded')) {
            collapse();
            if (profileWrap) profileWrap.classList.remove('open');
        } else {
            expand();
        }
    });

    // Profile button: expand nav AND open profile row
    if (profileBtn && profileWrap) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            expand();
            profileWrap.classList.add('open');
        });
    }

    // Close sub-dropdowns (auth) when clicking outside
    document.addEventListener('click', function (e) {
        var authWrap = document.getElementById('sidenav-auth-wrap');
        if (authWrap && !authWrap.contains(e.target)) {
            authWrap.classList.remove('open');
        }
    });
})();
</script>
