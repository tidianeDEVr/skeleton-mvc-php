<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\FileUploader;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Directory of all users — the CRUD "read" example of this boilerplate.
     */
    public function index(Request $request): void
    {
        Auth::requireLogin();

        $this->render('users/index', [
            'users' => User::orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function show(Request $request, string $id): void
    {
        Auth::requireLogin();

        $user = User::find($id);

        if ($user === null) {
            (new ErrorController())->notFound();
            return;
        }

        $this->render('users/show', ['user' => $user]);
    }

    public function editProfile(Request $request): void
    {
        Auth::requireLogin();

        $this->render('users/profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        $data = $request->body();

        $this->validator->validate($data, [
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
        ]);

        // changing the password is optional, but requires the current one
        if (($data['new_password'] ?? '') !== '') {
            if (!password_verify($data['current_password'] ?? '', $user->password)) {
                $this->validator->addError('current_password', 'Your current password is incorrect.');
            }
            $this->validator->validate($data, ['new_password' => 'min:8|confirmed']);
        }

        if (!$this->validator->passes()) {
            $this->failValidation('/profile', $data);
        }

        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];

        if (($data['new_password'] ?? '') !== '') {
            $user->password = password_hash($data['new_password'], PASSWORD_DEFAULT);
        }

        if ($file = $request->file('avatar')) {
            if ($avatar = FileUploader::storeImage($file, 'uploads/avatars')) {
                $user->avatar = $avatar;
            }
        }

        $user->save();

        Session::flash('success', 'Profile updated.');
        Response::redirect('/profile');
    }
}
