<?= loadPartial('head') ?>
<?= loadPartial('navbar') ?>

<div class="listings-search-strip">
    <div class="listings-strip-inner">
        <h1 class="listings-strip-title">
            <?php if (!empty($keywords) || !empty($location)): ?>
                Results
                <?php if (!empty($keywords)): ?>for "<strong><?= htmlspecialchars($keywords) ?></strong>"<?php endif; ?>
                <?php if (!empty($location)): ?>in <strong><?= htmlspecialchars($location) ?></strong><?php endif; ?>
            <?php else: ?>
                All Jobs
            <?php endif; ?>
        </h1>

        <form method="GET" action="/listings/search" class="search-bar listings-search-bar-hero">
            <div class="search-field">
                <i class="fa fa-magnifying-glass"></i>
                <input id="listings-keywords" type="text" name="keywords"
                    placeholder="Job title, keywords or company"
                    value="<?= htmlspecialchars($keywords ?? '') ?>"
                    autocomplete="off" />
            </div>
            <div class="search-field" style="border-right:none;">
                <i class="fa fa-location-dot"></i>
                <input type="text" name="location"
                    placeholder="City or region"
                    value="<?= htmlspecialchars($location ?? '') ?>" />
            </div>
            <button type="submit">
                <i class="fa fa-search"></i> Search Jobs
            </button>
        </form>
    </div>
</div>

<?php
$suggestions = $titleSuggestions ?? [];
if (empty($suggestions)) {
    $suggestions = ['Software Engineer', 'Project Manager', 'Nurse', 'Accountant', 'Designer'];
}
$suggestionsJson = json_encode(array_values($suggestions), JSON_HEX_TAG | JSON_HEX_APOS);
?>
<script>
(function () {
    var input = document.getElementById('listings-keywords');
    if (!input || input.value !== '') return;

    var phrases = <?= $suggestionsJson ?>;
    if (!phrases.length) return;

    var phraseIndex = 0;
    var charIndex   = 0;
    var TYPE_SPEED  = 72;
    var PAUSE_AFTER = 2000;

    function typeTick() {
        if (input.value !== '') return;
        var current = phrases[phraseIndex];
        charIndex++;
        input.placeholder = current.slice(0, charIndex);
        if (charIndex < current.length) {
            setTimeout(typeTick, TYPE_SPEED);
        } else {
            setTimeout(nextPhrase, PAUSE_AFTER);
        }
    }

    function nextPhrase() {
        if (input.value !== '') return;
        phraseIndex = (phraseIndex + 1) % phrases.length;
        charIndex   = 0;
        input.placeholder = '';
        setTimeout(typeTick, 300);
    }

    setTimeout(typeTick, 900);
    input.addEventListener('focus', function () { input.placeholder = ''; });
    input.addEventListener('blur',  function () {
        if (input.value === '') {
            charIndex   = 0;
            phraseIndex = (phraseIndex + 1) % phrases.length;
            setTimeout(typeTick, 600);
        }
    });
})();
</script>

<section style="padding: 2rem 0 0;">
    <div class="container mx-auto px-4">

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

        <?php if (empty($listings)) : ?>
            <div class="empty-state">
                <i class="fa fa-folder-open"></i>
                <p>No jobs found</p>
                <p>Try different keywords or broaden your location.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= loadPartial('bottom-banner') ?>
<?= loadPartial('footer') ?>
