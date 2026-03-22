<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',

        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function setRole(UserRole $role): void
    {
        $this->role = $role;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPER_ADMIN;
    }

    private function resolveRole(): UserRole
    {
        return $this->role instanceof UserRole
            ? $this->role
            : UserRole::from($this->role);
    }

    public function isAdmin(): bool
    {
        // return $this->role === UserRole::ADMIN;
        // return $this->role === UserRole::ADMIN->value;
        // return UserRole::from($this->role) === UserRole::ADMIN;

        // return $this->role instanceof UserRole
        //     ? $this->role === UserRole::ADMIN
        //     : UserRole::from($this->role) === UserRole::ADMIN;

        return $this->resolveRole() === UserRole::ADMIN;
    }

    public function isEditor(): bool
    {
        return $this->role === UserRole::EDITOR;
    }

    public function isBasic(): bool
    {
        return $this->role === UserRole::BASIC;
    }
}
