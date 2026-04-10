<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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
        ];
    }

    public function scopeNotManager($query)
    {
        return $query->where('role', '!=', UserRole::MANAGER->value);
    }

    public function scopeManager($query)
    {
        return $query->where('role', UserRole::MANAGER->value);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_user');
    }

    public function isUser(): bool
    {
        return $this->role === UserRole::USER->value;
    }

    public function isManager(): bool
    {
        return $this->role === UserRole::MANAGER->value;
    }

    public function getNameAttribute($value)
    {
        return ucwords(strtolower($value));
    }

    public function getEmailAttribute($value)
    {
        return strtolower($value);
    }
}
