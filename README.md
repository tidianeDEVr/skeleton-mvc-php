# SkeletonMvcPhp

A minimal, modern PHP MVC boilerplate. The whole "framework" lives in [`src/Core`](src/Core) —
about 500 lines you can read in an hour — while the ORM is [Eloquent](https://laravel.com/docs/eloquent)
(the same one Laravel uses), pulled in as a standalone package.

Built for learning and for small apps: no magic, no code generation, every request
traceable from `public/index.php` to the view.

## Features

- **PHP 8.2+** — typed properties, enums, `match`, first-class callable syntax
- **Explicit routing** — declare routes in `routes/web.php`, with `{param}` placeholders
- **Eloquent ORM** — models, query builder, timestamps, casts... no raw SQL
- **Authentication** — bcrypt password hashing (`password_hash` / `password_verify`), session id regeneration on login, only the user id stored in session
- **Security by default** — CSRF tokens on every POST, output escaping helper `e()`, MIME-checked randomized file uploads, credentials in `.env`
- **Validation** — small rule-based validator (`required|email|min:8|confirmed`) with flashed errors and old input
- **Zero-magic views** — plain PHP templates with layouts, no template engine to learn

## Requirements

- PHP >= 8.2 (with `pdo_mysql` and `fileinfo` extensions)
- Composer
- MySQL or MariaDB

## Getting started

```bash
composer create-project tidiane/skeleton-mvc-php my-app
cd my-app

# 1. Configure your environment
cp .env.example .env        # then edit DB_* credentials

# 2. Create the database and load the schema
mysql -u root -e "CREATE DATABASE skeleton_mvc CHARACTER SET utf8mb4"
mysql -u root skeleton_mvc < database/schema.sql

# 3. Run the development server
composer serve              # http://localhost:8000
```

## Project structure

```
public/           Web root — the ONLY folder exposed by the web server
  index.php       Front controller: env, session, Eloquent, router
routes/
  web.php         Route declarations
src/
  Core/           The micro-framework (router, request, session, auth, validator...)
  Controllers/    Your controllers
  Models/         Eloquent models
  Enums/          PHP enums (Role, ...)
  helpers.php     Global helpers: e(), url(), csrf_field()...
views/
  layouts/        Page layouts (main, auth)
  ...             One folder per controller
database/
  schema.sql      SQL schema
```

## How a request flows

1. `public/index.php` loads `.env`, starts the session, boots Eloquent and the router.
2. `Router::dispatch()` validates the CSRF token on POST, matches the path against
   `routes/web.php` and calls your controller method with the `Request` (plus any
   `{param}` route parameters).
3. The controller validates input, talks to Eloquent models, then either redirects
   or calls `$this->render('folder/view', [...])`.
4. `render()` executes the view, injects `$errors` / `$old` / `$success` flash data,
   and wraps the result in a layout.

## Adding a feature (example: articles)

```php
// routes/web.php
$router->get('/articles', [ArticleController::class, 'index']);
$router->get('/articles/{id}', [ArticleController::class, 'show']);

// src/Models/Article.php
class Article extends Model
{
    protected $fillable = ['title', 'body', 'user_id'];
}

// src/Controllers/ArticleController.php
public function index(Request $request): void
{
    $this->render('articles/index', [
        'articles' => Article::orderBy('created_at', 'desc')->get(),
    ]);
}
```

## Security notes

- Passwords are hashed with `password_hash(..., PASSWORD_DEFAULT)` — never stored or compared in plaintext.
- Every `<form method="post">` must include `<?= csrf_field() ?>`; the router rejects POSTs with a missing/invalid token (HTTP 419).
- Escape **every** dynamic value in views with `e($value)`.
- Uploads are validated by real MIME type (`finfo`), size-capped and stored under a random name.
- `.env` is git-ignored; commit `.env.example` only.

## License

MIT — see [licence.txt](licence.txt).
