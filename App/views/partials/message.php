<!-- Flash success message -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="message bg-green-100 p-3 my-3">
        <?= $_SESSION['success_message'] ?>
    </div>
    <?php unset($_SESSION['success_message']); // Clear the message after displaying it ?>
<?php endif; ?>

<!-- Flash error message -->
<?php if (isset($_SESSION['error_message'])): ?>
    <div class="message bg-red-100 p-3 my-3">
        <?= $_SESSION['error_message'] ?>
    </div>
    <?php unset($_SESSION['error_message']); // Clear the message after displaying it ?>
<?php endif; ?>