<h1>My profile</h1>

<form method="post" action="<?= url('/profile') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row">
        <div>
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" value="<?= e($old['first_name'] ?? $user->first_name) ?>" required>
            <?php if (isset($errors['first_name'])): ?><p class="error"><?= e($errors['first_name']) ?></p><?php endif; ?>
        </div>
        <div>
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" value="<?= e($old['last_name'] ?? $user->last_name) ?>" required>
            <?php if (isset($errors['last_name'])): ?><p class="error"><?= e($errors['last_name']) ?></p><?php endif; ?>
        </div>
    </div>

    <label for="avatar">Change avatar (jpg, png or webp, max 2 MB)</label>
    <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp">

    <fieldset>
        <legend>Change password (optional)</legend>

        <label for="current_password">Current password</label>
        <input type="password" id="current_password" name="current_password">
        <?php if (isset($errors['current_password'])): ?><p class="error"><?= e($errors['current_password']) ?></p><?php endif; ?>

        <label for="new_password">New password (min. 8 characters)</label>
        <input type="password" id="new_password" name="new_password">
        <?php if (isset($errors['new_password'])): ?><p class="error"><?= e($errors['new_password']) ?></p><?php endif; ?>

        <label for="new_password_confirmation">Confirm new password</label>
        <input type="password" id="new_password_confirmation" name="new_password_confirmation">
        <?php if (isset($errors['new_password_confirmation'])): ?><p class="error"><?= e($errors['new_password_confirmation']) ?></p><?php endif; ?>
    </fieldset>

    <button type="submit">Save changes</button>
</form>
