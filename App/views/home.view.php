<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>
<?= loadPartial('showcase-search'); ?>
<?= loadPartial('top-banner'); ?>

<!-- Recent Job Listings -->
<section style="padding: 2.5rem 0 0;">
    <div class="container mx-auto px-4">

        <div class="section-header">
            <h2 class="section-title">Recent Jobs</h2>
            <a href="/listings" class="show-all-link">
                View all jobs <i class="fa fa-arrow-right" style="font-size:0.75rem;"></i>
            </a>
        </div>

        <?= loadPartial('message') ?>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.25rem; margin-bottom:2rem;">
            <?php foreach ($listings as $listing) : ?>
                <div class="job-card">
                    <div class="job-card-body">
                        <h3 class="job-card-title"><?= htmlspecialchars($listing->title) ?></h3>

                        <?php if (!empty($listing->company)) : ?>
                            <div class="job-card-company">
                                <i class="fa fa-building"></i>
                                <?= htmlspecialchars($listing->company) ?>
                            </div>
                        <?php endif; ?>

                        <p class="job-card-desc"><?= htmlspecialchars($listing->description) ?></p>

                        <?php if (!empty($listing->tags)) : ?>
                            <div class="job-card-tags">
                                <?php foreach (array_slice(explode(',', $listing->tags), 0, 3) as $tag) : ?>
                                    <span class="job-tag"><?= htmlspecialchars(trim($tag)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="job-card-meta">
                            <span class="meta-pill">
                                <i class="fa fa-location-dot"></i>
                                <?= htmlspecialchars($listing->city) ?>, <?= htmlspecialchars($listing->state) ?>
                            </span>
                            <span class="meta-pill">
                                <i class="fa fa-money-bill-wave"></i>
                                <?= formatSalary($listing->salary) ?>
                            </span>
                            <span class="badge-local">Local</span>
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <a href="/listings/<?= $listing->id ?>" class="btn-details">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; padding-bottom:1rem;">
            <a href="/listings" class="show-all-link">
                <i class="fa fa-th-large" style="font-size:0.8rem;"></i> Browse All Jobs
            </a>
        </div>
    </div>
</section>

<?= loadPartial('bottom-banner'); ?>
<?= loadPartial('footer'); ?>
