<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>

<section style="padding: 5rem 1rem; text-align:center; min-height:calc(100vh - 200px); display:flex; align-items:center; justify-content:center;">
    <div style="max-width:480px; margin:0 auto;">
        <div style="font-size:5rem; font-weight:900; color:#dde3ea; line-height:1; margin-bottom:0.5rem;">
            <?= htmlspecialchars($status) ?>
        </div>
        <h2 style="font-size:1.4rem; font-weight:700; color:#1a1a2e; margin-bottom:0.75rem;">
            <?= $status == 404 ? 'Page Not Found' : 'Something Went Wrong' ?>
        </h2>
        <p style="font-size:0.95rem; color:#5a6a7a; margin-bottom:2rem; line-height:1.6;">
            <?= htmlspecialchars($message) ?>
        </p>
        <a href="/" style="display:inline-flex; align-items:center; gap:8px; padding:11px 24px; background:#0d6efd; color:#fff !important; border-radius:6px; font-size:0.9rem; font-weight:600; text-decoration:none; transition:background 0.2s;">
            <i class="fa fa-home"></i> Back to Home
        </a>
    </div>
</section>

<?= loadPartial('footer'); ?>
