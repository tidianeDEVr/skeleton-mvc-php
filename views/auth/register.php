<h1>Create an account</h1>

<form method="post" action="<?= url('/register') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row">
        <div>
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" value="<?= e($old['first_name'] ?? '') ?>" required>
            <?php if (isset($errors['first_name'])): ?><p class="error"><?= e($errors['first_name']) ?></p><?php endif; ?>
        </div>
        <div>
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" name="last_name" value="<?= e($old['last_name'] ?? '') ?>" required>
            <?php if (isset($errors['last_name'])): ?><p class="error"><?= e($errors['last_name']) ?></p><?php endif; ?>
        </div>
    </div>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
    <?php if (isset($errors['email'])): ?><p class="error"><?= e($errors['email']) ?></p><?php endif; ?>

    <label for="password">Password (min. 8 characters)</label>
    <input type="password" id="password" name="password" required>
    <?php if (isset($errors['password'])): ?><p class="error"><?= e($errors['password']) ?></p><?php endif; ?>

    <label for="password_confirmation">Confirm password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" required>
    <?php if (isset($errors['password_confirmation'])): ?><p class="error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>

    <label for="avatar">Avatar (optional — jpg, png or webp, max 2 MB)</label>
    <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp">

    <button type="submit">Register</button>
</form>

<p class="muted">Already registered? <a href="<?= url('/login') ?>">Sign in</a></p>
