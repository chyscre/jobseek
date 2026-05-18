<?= loadPartial('head') ?>
<?= loadPartial('navbar') ?>

<div class="form-page">
    <div class="form-card" style="max-width:640px;">

        <div class="form-icon-wrap">
            <div class="form-icon"><i class="fa fa-pen-to-square"></i></div>
        </div>
        <h2 class="form-card-title">Edit Listing</h2>
        <p class="form-subtitle">Update the details for this job listing.</p>

        <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>

        <form method="POST" action="/listings/<?= $listing->id ?>">
            <input type="hidden" name="_method" value="PUT">

            <div class="form-section-label">Job Information</div>

            <div class="form-group">
                <label for="title">Job Title</label>
                <div class="input-wrap">
                    <i class="fa fa-heading input-icon"></i>
                    <input type="text" id="title" name="title" class="form-control"
                        value="<?= htmlspecialchars($listing->title ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea id="description" name="description" class="form-control"
                    style="min-height:110px;"><?= htmlspecialchars($listing->description ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="salary">Annual Salary</label>
                <div class="input-wrap">
                    <i class="fa fa-dollar-sign input-icon"></i>
                    <input type="text" id="salary" name="salary" class="form-control"
                        value="<?= htmlspecialchars($listing->salary ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="requirements">Requirements</label>
                <textarea id="requirements" name="requirements" class="form-control"><?= htmlspecialchars($listing->requirements ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="benefits">Benefits</label>
                <textarea id="benefits" name="benefits" class="form-control"><?= htmlspecialchars($listing->benefits ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="tags">Tags <span style="font-weight:400; color:#9ca3af; font-size:0.78rem;">(comma-separated)</span></label>
                <div class="input-wrap">
                    <i class="fa fa-tags input-icon"></i>
                    <input type="text" id="tags" name="tags" class="form-control"
                        value="<?= htmlspecialchars($listing->tags ?? '') ?>" />
                </div>
            </div>

            <div class="form-section-label">Company &amp; Location</div>

            <div class="form-group">
                <label for="company">Company Name</label>
                <div class="input-wrap">
                    <i class="fa fa-building input-icon"></i>
                    <input type="text" id="company" name="company" class="form-control"
                        value="<?= htmlspecialchars($listing->company ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="address">Street Address</label>
                <div class="input-wrap">
                    <i class="fa fa-map-pin input-icon"></i>
                    <input type="text" id="address" name="address" class="form-control"
                        value="<?= htmlspecialchars($listing->address ?? '') ?>" />
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label for="city">City</label>
                    <div class="input-wrap">
                        <i class="fa fa-city input-icon"></i>
                        <input type="text" id="city" name="city" class="form-control"
                            value="<?= htmlspecialchars($listing->city ?? '') ?>" />
                    </div>
                </div>
                <div class="form-group">
                    <label for="state">State / Region</label>
                    <input type="text" id="state" name="state" class="form-control"
                        value="<?= htmlspecialchars($listing->state ?? '') ?>" />
                </div>
            </div>

            <div class="form-section-label">Contact Details</div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="input-wrap">
                    <i class="fa fa-phone input-icon"></i>
                    <input type="text" id="phone" name="phone" class="form-control"
                        value="<?= htmlspecialchars($listing->phone ?? '') ?>" />
                </div>
            </div>

            <div class="form-group">
                <label for="email">Application Email</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($listing->email ?? '') ?>" />
                </div>
            </div>

            <button type="submit" class="btn-primary" style="margin-top:1.25rem;">
                <i class="fa fa-floppy-disk"></i> Save Changes
            </button>
            <a href="/listings/<?= $listing->id ?>" class="btn-secondary">
                <i class="fa fa-xmark"></i> Cancel
            </a>
        </form>
    </div>
</div>

<?= loadPartial('footer') ?>
