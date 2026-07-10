<section class="hero">
    <h1>SkeletonMvcPhp</h1>
    <p>A minimal, modern PHP MVC boilerplate — routing, Eloquent ORM, authentication,
       validation and CSRF protection in a codebase you can read in an hour.</p>
    <p>
        <a class="button" href="<?= url('/register') ?>">Get started</a>
    </p>
</section>

<section class="features">
    <article>
        <h2>Explicit routing</h2>
        <p>Declare routes in <code>routes/web.php</code>, with <code>{param}</code> placeholders.</p>
    </article>
    <article>
        <h2>Eloquent ORM</h2>
        <p>The same ORM as Laravel: <code>User::where('role', 'admin')->get()</code> — no raw SQL.</p>
    </article>
    <article>
        <h2>Secure by default</h2>
        <p>Bcrypt password hashing, CSRF tokens, escaped output and MIME-checked uploads.</p>
    </article>
</section>
