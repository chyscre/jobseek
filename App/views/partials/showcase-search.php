<section class="showcase">
    <div class="overlay"></div>
    <div class="showcase-content">
        <h2>Find Your Next Career Move</h2>
        <p class="hero-sub">Thousands of jobs from top employers — search, apply, succeed.</p>

        <form method="GET" action="/listings/search" class="search-bar">
            <div class="search-field">
                <i class="fa fa-magnifying-glass"></i>
                <input
                    id="hero-keywords"
                    type="text"
                    name="keywords"
                    placeholder="Job title, keywords or company"
                    value="<?= htmlspecialchars($_GET['keywords'] ?? '') ?>"
                    autocomplete="off" />
            </div>
            <div class="search-field" style="border-right:none;">
                <i class="fa fa-location-dot"></i>
                <input
                    type="text"
                    name="location"
                    placeholder="City or region"
                    value="<?= htmlspecialchars($_GET['location'] ?? '') ?>" />
            </div>
            <button type="submit">
                <i class="fa fa-search"></i> Search Jobs
            </button>
        </form>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong><i class="fa fa-briefcase"></i></strong>
                <span>New jobs posted daily</span>
            </div>
            <div class="hero-stat">
                <strong><i class="fa fa-building"></i></strong>
                <span>Top companies hiring</span>
            </div>
            <div class="hero-stat">
                <strong><i class="fa fa-bolt"></i></strong>
                <span>Apply in minutes</span>
            </div>
        </div>
    </div>
</section>

<?php
$suggestions = $titleSuggestions ?? [];
if (empty($suggestions)) {
    $suggestions = ['Software Engineer', 'Project Manager', 'Nurse', 'Accountant', 'Designer'];
}
$suggestionsJson = json_encode(array_values($suggestions), JSON_HEX_TAG | JSON_HEX_APOS);
?>
<script>
(function () {
    var input = document.getElementById('hero-keywords');
    if (!input) return;

    var phrases = <?= $suggestionsJson ?>;
    if (!phrases.length) return;

    var phraseIndex = 0;
    var charIndex   = 0;
    var TYPE_SPEED  = 72;    // ms per character typed
    var PAUSE_AFTER = 2000;  // ms to hold the full phrase before moving on

    function typeTick() {
        if (input.value !== '') return;

        var current = phrases[phraseIndex];
        charIndex++;
        input.placeholder = current.slice(0, charIndex);

        if (charIndex < current.length) {
            setTimeout(typeTick, TYPE_SPEED);
        } else {
            // Finished typing — pause, then jump straight to next phrase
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

    // Start after a short delay
    setTimeout(typeTick, 900);

    // Pause while focused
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
