<h1>Users</h1>

<?php if ($users->isEmpty()): ?>
    <p class="muted">No users yet.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($users as $user): ?>
            <article class="card">
                <img src="<?= e($user->avatarUrl()) ?>" alt="" class="avatar">
                <h2><a href="<?= url('/users/' . $user->id) ?>"><?= e($user->fullName()) ?></a></h2>
                <p class="muted"><?= e($user->email) ?></p>
                <span class="badge"><?= e($user->role->label()) ?></span>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
