<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $password  bcrypt hash — never store plaintext
 * @property Role $role
 * @property ?string $avatar
 */
class User extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    /** Never leak the hash when serializing a user. */
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'role' => Role::class,
        ];
    }

    public function fullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function avatarUrl(): string
    {
        return $this->avatar
            ? url('uploads/avatars/' . $this->avatar)
            : url('img/avatar-default.svg');
    }

    public static function findByEmail(string $email): ?self
    {
        return self::where('email', $email)->first();
    }
}
