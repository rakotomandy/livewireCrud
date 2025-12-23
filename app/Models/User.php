<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /**
     * Provide access to the model factory in static analysis.
     * `HasFactory` enables `User::factory()` for creating test instances.
     */
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     * Columns listed here can be set via methods like `create()` or `fill()`.
     * Keeping this list minimal reduces accidental mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Attributes that should be hidden when the model is serialized
     * (e.g. converted to arrays or JSON). This prevents sensitive data
     * such as passwords and two-factor secrets from being exposed.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Attribute casting rules. These tell Eloquent how to cast values
     * when reading from / writing to the database.
     * - `email_verified_at` becomes a Carbon `datetime` instance
     * - `password` uses Laravel's `hashed` cast to automatically hash values
     *
     * Return type uses a method to keep strong typing compatible with static analysis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Return the user's initials derived from their `name` attribute.
     * Useful for avatars or compact display. This implementation takes
     * at most the first two words and returns their first letters.
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
