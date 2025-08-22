<?php
use Framework\Session;

$successMessage = Session::getFlashMessage('success_message');
$errorMessage = Session::getFlashMessage('error_message');
?>

<!-- Flash success message -->
<?php if ($successMessage): ?>
    <div class="message bg-green-100 p-3 my-3">
        <?= $successMessage ?>
    </div>
    <?php Session::clearFlashMessage('success_message'); ?>
<?php endif; ?>

<!-- Flash error message -->
<?php if ($errorMessage): ?>
    <div class="message bg-red-100 p-3 my-3">
        <?= $errorMessage ?>
    </div>
    <?php Session::clearFlashMessage('error_message'); ?>
<?php endif; ?>