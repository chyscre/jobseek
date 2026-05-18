<?php if (!empty($errors)) : ?>
    <?php foreach ($errors as $error) : ?>
        <div class="alert alert-error">
            <i class="fa fa-exclamation-circle" style="margin-top:2px; flex-shrink:0;"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
