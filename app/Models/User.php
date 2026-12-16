<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'avatar', 'role_id', 'business_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'role_id' => 'integer',
        ];
    }

    // Runs automatically when a user is saved.
    protected static function booted(): void
    {
        // New user: make a slug from the name.
        static::creating(function ($user) {
            if ($user->slug == null) {
                $user->slug = User::makeSlug($user->name, null);
            }
        });

        // Name changed: make a new slug from the new name.
        static::updating(function ($user) {
            if ($user->isDirty('name')) {
                $user->slug = User::makeSlug($user->name, $user->id);
            }
        });
    }

    // $userId is the user we are updating, so they don't clash with their own slug.
    public static function makeSlug($name, $userId)
    {
        $slug = Str::slug($name);
        $number = 2;

        while (User::where('slug', $slug)->where('id', '!=', $userId)->exists()) {
            $slug = Str::slug($name) . '-' . $number;
            $number++;
        }

        return $slug;
    }

    // Use the slug in the URL instead of the id: /users/elliot-anderson
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Link to the profile picture. No picture? Show the default one.
    public function avatarUrl()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return asset('images/default.png');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role_id === Role::ADMIN;
    }

    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Pivot table: badge_user.
    public function badges()
    {
        return $this->belongsToMany(Badge::class)->withPivot('earned_at')->withTimestamps();
    }

    // Pivot table: challenge_user.
    public function challenges()
    {
        return $this->belongsToMany(Challenge::class)->withPivot('progress', 'completed_at', 'donation_id');
    }
}
