<?php

declare(strict_types=1);

namespace App\Core;

use App\Enums\Role;
use App\Models\User;

class Auth
{
    private const SESSION_KEY = 'auth_user_id';

    private static ?User $user = null;

    public static function login(User $user): void
    {
        Session::regenerate();
        Session::set(self::SESSION_KEY, $user->id);
        self::$user = $user;
    }

    public static function logout(): void
    {
        self::$user = null;
        Session::destroy();
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * The authenticated user, loaded once per request. Only the id lives
     * in the session — never the password hash or a stale user row.
     */
    public static function user(): ?User
    {
        if (self::$user === null && Session::has(self::SESSION_KEY)) {
            self::$user = User::find(Session::get(self::SESSION_KEY));
        }

        return self::$user;
    }

    public static function isAdmin(): bool
    {
        return self::user()?->role === Role::Admin;
    }

    /**
     * Route guard: redirect to login when not authenticated.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Response::redirect('/login');
        }
    }

    /**
     * Route guard: show 403 when the user is not an admin.
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            (new \App\Controllers\ErrorController())->forbidden();
            exit;
        }
    }
}
