<h1>Sign in</h1>

<form method="post" action="<?= url('/login') ?>">
    <?= csrf_field() ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
    <?php if (isset($errors['email'])): ?><p class="error"><?= e($errors['email']) ?></p><?php endif; ?>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <?php if (isset($errors['password'])): ?><p class="error"><?= e($errors['password']) ?></p><?php endif; ?>

    <button type="submit">Sign in</button>
</form>

<p class="muted">No account yet? <a href="<?= url('/register') ?>">Register</a></p>
