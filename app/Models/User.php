<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
// use App\Models\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser,HasAppAuthentication
{

    /** @use HasFactory<UserFactory> */
    use InteractsWithAppAuthentication;
    // use InteractsWithAppAuthenticationRecovery;
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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

        public function canAccessPanel(Panel $panel): bool
        {
            return match ($panel->getId()) {
                'admin' => $this->role === 'admin',
                'officer' => $this->role === 'officer',
                default => false,
            };
        }
        public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url;
    }
    public function requiresMfa(): bool
{
    return in_array($this->role, [
        'admin',
        'officer',
    ]);
}
public function createdPolls(): HasMany
{
    return $this->hasMany(Poll::class, 'created_by');
}

public function pollRespondents(): HasMany
{
    return $this->hasMany(CreatePollRespondents::class);
}

public function votes(): HasMany
{
    return $this->hasMany(Vote::class);
}

public function surveyAnswers(): HasMany
{
    return $this->hasMany(SurveyAnswers::class);
}

}
