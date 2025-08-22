<!-- Error message -->
<?php if (!empty($errors)): ?>
    <div class="message bg-red-100 p-3 my-3">
        <?= implode('<br>', $errors) ?>
    </div>
<?php endif; ?>