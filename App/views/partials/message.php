<?php
use Framework\Session;

$successMessage = Session::getFlashMessage('success_message');
$errorMessage   = Session::getFlashMessage('error_message');
?>

<?php if ($successMessage) : ?>
    <div class="alert alert-success">
        <i class="fa fa-check-circle" style="margin-top:2px; flex-shrink:0;"></i>
        <span><?= htmlspecialchars($successMessage) ?></span>
    </div>
<?php endif; ?>

<?php if ($errorMessage) : ?>
    <div class="alert alert-error">
        <i class="fa fa-exclamation-circle" style="margin-top:2px; flex-shrink:0;"></i>
        <span><?= htmlspecialchars($errorMessage) ?></span>
    </div>
<?php endif; ?>
