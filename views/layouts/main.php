<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SkeletonMvcPhp') ?></title>
    <link rel="stylesheet" href="<?= url('css/app.css') ?>">
</head>
<body>
<header class="navbar">
    <a class="brand" href="<?= url('/') ?>">Skeleton<span>MVC</span></a>
    <nav>
        <?php if (\App\Core\Auth::check()): ?>
            <a href="<?= url('/users') ?>">Users</a>
            <a href="<?= url('/profile') ?>">My profile</a>
            <form method="post" action="<?= url('/logout') ?>" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="link">Log out (<?= e(\App\Core\Auth::user()->first_name) ?>)</button>
            </form>
        <?php else: ?>
            <a href="<?= url('/login') ?>">Sign in</a>
            <a href="<?= url('/register') ?>">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php if (!empty($success)): ?>
        <p class="alert alert-success"><?= e($success) ?></p>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="footer">
    SkeletonMvcPhp — a minimal PHP MVC boilerplate.
</footer>
</body>
</html>
