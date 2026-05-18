<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>

<section style="padding: 2rem 0 0;">
    <div class="container mx-auto px-4" style="max-width: 820px;">

        <?= loadPartial('message') ?>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap; gap:0.75rem;">
            <a href="/listings" class="btn-back">
                <i class="fa fa-arrow-left"></i> Back to Jobs
            </a>
            <?php if (Framework\Authorization::isOwner($listing->user_id)) : ?>
                <div style="display:flex; gap:8px;">
                    <a href="/listings/edit/<?= $listing->id ?>" class="btn-edit">
                        <i class="fa fa-pen"></i> Edit
                    </a>
                    <form method="POST" onsubmit="return confirm('Delete this listing?');" style="margin:0;">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn-delete">
                            <i class="fa fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div class="jd-header-card">
            <div class="jd-accent-bar"></div>

            <div class="jd-header-body">
                <div class="jd-title-row">
                    <div class="jd-company-avatar">
                        <i class="fa fa-building"></i>
                    </div>
                    <div>
                        <h1 class="jd-title"><?= htmlspecialchars($listing->title) ?></h1>
                        <?php if (!empty($listing->company)) : ?>
                            <div class="jd-company-name">
                                <?= htmlspecialchars($listing->company) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="jd-pills-row">
                    <span class="jd-pill jd-pill-blue">
                        <i class="fa fa-location-dot"></i>
                        <?= htmlspecialchars($listing->city) ?>, <?= htmlspecialchars($listing->state) ?>
                    </span>
                    <span class="jd-pill jd-pill-green">
                        <i class="fa fa-money-bill-wave"></i>
                        <?= formatSalary($listing->salary) ?>
                    </span>
                    <?php if (!empty($listing->phone)) : ?>
                    <span class="jd-pill jd-pill-gray">
                        <i class="fa fa-phone"></i>
                        <?= htmlspecialchars($listing->phone) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($listing->address)) : ?>
                    <span class="jd-pill jd-pill-gray">
                        <i class="fa fa-map-pin"></i>
                        <?= htmlspecialchars($listing->address) ?>
                    </span>
                    <?php endif; ?>
                    <span class="jd-pill jd-pill-amber">
                        <i class="fa fa-circle-check"></i> Local
                    </span>
                </div>

                <?php if (!empty($listing->tags)) : ?>
                    <div class="jd-tags-row">
                        <?php foreach (explode(',', $listing->tags) as $tag) : ?>
                            <span class="job-tag"><?= htmlspecialchars(trim($tag)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="jd-layout">

            <div class="jd-main">

                <div class="jd-section-card">
                    <h3 class="detail-section-title">About the Role</h3>
                    <p class="jd-body-text"><?= nl2br(htmlspecialchars($listing->description)) ?></p>
                </div>

                <?php if (!empty($listing->requirements)) : ?>
                <div class="jd-section-card">
                    <h3 class="detail-section-title">Requirements</h3>
                    <p class="jd-body-text"><?= nl2br(htmlspecialchars($listing->requirements)) ?></p>
                </div>
                <?php endif; ?>

                <?php if (!empty($listing->benefits)) : ?>
                <div class="jd-section-card">
                    <h3 class="detail-section-title">Benefits</h3>
                    <p class="jd-body-text"><?= nl2br(htmlspecialchars($listing->benefits)) ?></p>
                </div>
                <?php endif; ?>

            </div>

            <div class="jd-sidebar">
                <div class="jd-apply-card">
                    <div class="jd-apply-icon">
                        <i class="fa fa-paper-plane"></i>
                    </div>
                    <h3 style="font-size:1rem; font-weight:700; color:var(--text-dark); margin-bottom:0.4rem;">Ready to apply?</h3>
                    <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.55; margin-bottom:1.1rem;">
                        Send your resume to<br>
                        <strong style="color:var(--text-dark); word-break:break-all;"><?= htmlspecialchars($listing->email) ?></strong>
                    </p>
                    <p style="font-size:0.75rem; color:var(--text-faint); margin-bottom:1.25rem;">
                        Subject: <em>"Job Application"</em>
                    </p>
                    <a href="mailto:<?= htmlspecialchars($listing->email) ?>" class="btn-apply">
                        <i class="fa fa-paper-plane"></i> Apply Now
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?= loadPartial('bottom-banner'); ?>
<?= loadPartial('footer'); ?>
