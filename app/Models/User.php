<?php

namespace App\Models;

use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

#[ObservedBy([UserObserver::class])]
class User extends \TCG\Voyager\Models\User
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'tg_id',
        'tg_nick',
        'two_factor_code',
        'two_factor_expires_at',
        'subscribed',
        'referral_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'two_factor_code' => 'hashed',
    ];

    public function generateTwoFactorCode($twoFactorCode = null)
    {
        if (!$twoFactorCode) {
            $twoFactorCode = rand(10000000, 99999999);  // Generate a random code
        }

        $this->timestamps = false;  // Prevent updating the 'updated_at' column
        $this->two_factor_code = Hash::make($twoFactorCode);  // Generate a random code
        $this->two_factor_expires_at = now()->addMinutes(setting('site.password_validity_term'));  // Set expiration time
        $this->save();
    }

    public function articles(): HasMany
    {
        return  $this->hasMany(BlogArticles::class, 'user_id', 'id');
    }

    public function sites(): HasManyThrough
    {
        return  $this->hasManyThrough(Sites::class, UserSites::class, 'user_id', 'id', 'id', 'site_id');
    }
}
