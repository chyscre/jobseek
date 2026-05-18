<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>

<div class="form-page" style="display:flex; align-items:center; justify-content:center;">
    <div class="form-card" style="max-width:460px;">

        <div class="form-icon-wrap">
            <div class="form-icon"><i class="fa fa-user-plus"></i></div>
        </div>
        <h2 class="form-card-title">Create an account</h2>
        <p class="form-subtitle">Join JobSeek and find your next opportunity</p>

        <?= loadPartial('errors', ['errors' => $errors ?? []]); ?>

        <form method="POST" action="/auth/register">
            <div class="form-group">
                <label for="name">Full Name</label>
                <div class="input-wrap">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" id="name" name="name" class="form-control"
                        placeholder="Jane Smith"
                        value="<?= htmlspecialchars($user['name'] ?? '') ?>" autocomplete="name" />
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                        placeholder="you@example.com"
                        value="<?= htmlspecialchars($user['email'] ?? '') ?>" autocomplete="email" />
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label for="city">City</label>
                    <div class="input-wrap">
                        <i class="fa fa-city input-icon"></i>
                        <input type="text" id="city" name="city" class="form-control"
                            placeholder="Auckland"
                            value="<?= htmlspecialchars($user['city'] ?? '') ?>" />
                    </div>
                </div>
                <div class="form-group">
                    <label for="state">State / Region</label>
                    <input type="text" id="state" name="state" class="form-control"
                        placeholder="Auckland"
                        value="<?= htmlspecialchars($user['state'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Create a strong password" autocomplete="new-password" />
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                        placeholder="Repeat your password" autocomplete="new-password" />
                </div>
            </div>

            <button type="submit" class="btn-primary" style="margin-top:0.85rem;">
                <i class="fa fa-circle-check"></i> Create Account
            </button>
        </form>

        <p class="form-footer-text">
            Already have an account? <a href="/auth/login">Sign in</a>
        </p>
    </div>
</div>

<?= loadPartial('footer'); ?>
