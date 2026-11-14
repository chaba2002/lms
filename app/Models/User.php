<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'phone', 'password', 'status'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
     protected $hidden = [
        'password', 'remember_token',
        'two_factor_secret', 'two_factor_recovery_codes',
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
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function hasVerifiedPhone(): bool
    {
        return $this->phone_verified_at !== null;
    }

    public function homePath(): string
    {
        if ($this->hasAnyRole(['super-admin', 'admin'])) return '/admin';
        if ($this->hasRole('instructor')) return '/instructor';
        if (! $this->hasVerifiedPhone()) return '/phone/verify';
        return '/student';
    }

        public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

        public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin']);
    }

        public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
