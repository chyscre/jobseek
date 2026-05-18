<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>

<div class="form-page" style="display:flex; align-items:center; justify-content:center;">
    <div class="form-card" style="max-width:420px;">

        <div class="form-icon-wrap">
            <div class="form-icon"><i class="fa fa-right-to-bracket"></i></div>
        </div>
        <h2 class="form-card-title">Welcome back</h2>
        <p class="form-subtitle">Sign in to your JobSeek account</p>

        <?= loadPartial('errors', ['errors' => $errors ?? []]); ?>

        <form method="POST" action="/auth/login">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                        placeholder="you@example.com" autocomplete="email" />
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Enter your password" autocomplete="current-password" />
                </div>
            </div>
            <button type="submit" class="btn-primary" style="margin-top:0.85rem;">
                <i class="fa fa-right-to-bracket"></i> Sign In
            </button>
        </form>

        <p class="form-footer-text">
            Don't have an account? <a href="/auth/register">Create one</a>
        </p>
    </div>
</div>

<?= loadPartial('footer'); ?>
