<article class="profile">
    <img src="<?= e($user->avatarUrl()) ?>" alt="" class="avatar avatar-lg">
    <h1><?= e($user->fullName()) ?></h1>
    <p class="muted"><?= e($user->email) ?></p>
    <span class="badge"><?= e($user->role->label()) ?></span>
    <p class="muted">Member since <?= e($user->created_at?->format('F j, Y') ?? '—') ?></p>
</article>

<p><a href="<?= url('/users') ?>">&larr; Back to users</a></p>
