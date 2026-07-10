<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\FileUploader;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Enums\Role;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        $this->render('auth/login', layout: 'auth');
    }

    public function login(Request $request): void
    {
        $data = $request->body();

        if (!$this->validator->validate($data, [
            'email' => 'required|email',
            'password' => 'required',
        ])) {
            $this->failValidation('/login', $data);
        }

        $user = User::findByEmail($data['email']);

        // password_verify against the bcrypt hash — same generic error whether
        // the email or the password is wrong, so accounts can't be enumerated
        if ($user === null || !password_verify($data['password'], $user->password)) {
            $this->validator->addError('email', 'These credentials do not match our records.');
            $this->failValidation('/login', $data);
        }

        Auth::login($user);
        Response::redirect('/users');
    }

    public function showRegister(Request $request): void
    {
        $this->render('auth/register', layout: 'auth');
    }

    public function register(Request $request): void
    {
        $data = $request->body();

        $this->validator->validate($data, [
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|max:190',
            'password' => 'required|min:8|confirmed',
        ]);

        if (User::findByEmail($data['email'] ?? '') !== null) {
            $this->validator->addError('email', 'This email is already registered.');
        }

        if (!$this->validator->passes()) {
            $this->failValidation('/register', $data);
        }

        $avatar = null;
        if ($file = $request->file('avatar')) {
            $avatar = FileUploader::storeImage($file, 'uploads/avatars');
        }

        User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => Role::User,
            'avatar' => $avatar,
        ]);

        Session::flash('success', 'Account created. You can now sign in.');
        Response::redirect('/login');
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        Response::redirect('/login');
    }
}
