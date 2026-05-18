<?= loadPartial('head') ?>
<?= loadPartial('navbar') ?>

<div class="form-page">
    <div class="form-card" style="max-width:640px;">

        <div class="form-icon-wrap">
            <div class="form-icon"><i class="fa fa-briefcase"></i></div>
        </div>
        <h2 class="form-card-title">Post a Job</h2>
        <p class="form-subtitle">Fill in the details below to publish your listing.</p>

        <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>

        <form method="POST" action="/listings">

            <div class="form-section-label">Job Information</div>

            <div class="form-group">
                <label for="title">Job Title</label>
                <div class="input-wrap">
                    <i class="fa fa-heading input-icon"></i>
                    <input type="text" id="title" name="title" class="form-control"
                        placeholder="e.g. Senior Software Engineer"
                        value="<?= htmlspecialchars($listing['title'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea id="description" name="description" class="form-control"
                    placeholder="Describe the role, responsibilities and what you're looking for..."
                    style="min-height:110px;"><?= htmlspecialchars($listing['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="salary">Annual Salary</label>
                <div class="input-wrap">
                    <i class="fa fa-dollar-sign input-icon"></i>
                    <input type="text" id="salary" name="salary" class="form-control"
                        placeholder="e.g. 80000"
                        value="<?= htmlspecialchars($listing['salary'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="requirements">Requirements</label>
                <textarea id="requirements" name="requirements" class="form-control"
                    placeholder="List the key skills and qualifications required..."><?= htmlspecialchars($listing['requirements'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="benefits">Benefits</label>
                <textarea id="benefits" name="benefits" class="form-control"
                    placeholder="e.g. Health insurance, flexible hours, remote work..."><?= htmlspecialchars($listing['benefits'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="tags">Tags <span style="font-weight:400; color:#9ca3af; font-size:0.78rem;">(comma-separated)</span></label>
                <div class="input-wrap">
                    <i class="fa fa-tags input-icon"></i>
                    <input type="text" id="tags" name="tags" class="form-control"
                        placeholder="e.g. PHP, Remote, Full-time"
                        value="<?= htmlspecialchars($listing['tags'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-section-label">Company &amp; Location</div>

            <div class="form-group">
                <label for="company">Company Name</label>
                <div class="input-wrap">
                    <i class="fa fa-building input-icon"></i>
                    <input type="text" id="company" name="company" class="form-control"
                        placeholder="Your company name"
                        value="<?= htmlspecialchars($listing['company'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="address">Street Address</label>
                <div class="input-wrap">
                    <i class="fa fa-map-pin input-icon"></i>
                    <input type="text" id="address" name="address" class="form-control"
                        placeholder="123 Main Street"
                        value="<?= htmlspecialchars($listing['address'] ?? '') ?>" />
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label for="city">City</label>
                    <div class="input-wrap">
                        <i class="fa fa-city input-icon"></i>
                        <input type="text" id="city" name="city" class="form-control"
                            placeholder="Auckland"
                            value="<?= htmlspecialchars($listing['city'] ?? '') ?>" />
                    </div>
                </div>
                <div class="form-group">
                    <label for="state">State / Region</label>
                    <input type="text" id="state" name="state" class="form-control"
                        placeholder="Auckland"
                        value="<?= htmlspecialchars($listing['state'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-section-label">Contact Details</div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="input-wrap">
                    <i class="fa fa-phone input-icon"></i>
                    <input type="text" id="phone" name="phone" class="form-control"
                        placeholder="+64 9 000 0000"
                        value="<?= htmlspecialchars($listing['phone'] ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="email">Application Email</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                        placeholder="jobs@yourcompany.com"
                        value="<?= htmlspecialchars($listing['email'] ?? '') ?>" />
                </div>
            </div>

            <button type="submit" class="btn-primary" style="margin-top:1.25rem;">
                <i class="fa fa-circle-check"></i> Publish Listing
            </button>
            <a href="/" class="btn-secondary">
                <i class="fa fa-xmark"></i> Cancel
            </a>
        </form>
    </div>
</div>

<?= loadPartial('footer') ?>
