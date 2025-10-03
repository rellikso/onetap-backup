<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Sites extends Model
{
    use HasFactory;

    protected $fillable = [
        'domain',
        'server_id',
        'service_id',
        'industry_id',
        'expires_at',
        'tg_channel_url',
        'google_play_url',
        'app_store_url',
        'direct_app_url',
    ];

    public function services(): HasManyThrough
    {
        return  $this->hasManyThrough(AdditionalServices::class, SiteServices::class, 'site_id', 'id', 'id', 'additional_service_id');
    }

    public function industry(): HasOne
    {
        return  $this->hasOne(SiteIndustries::class, 'id', 'industry_id');
    }

    public function orders(): HasMany
    {
        return  $this->hasMany(Orders::class, 'site_id', 'id');
    }

    public function server(): BelongsTo
    {
        return  $this->belongsTo(Servers::class, 'server_id', 'id');
    }

    public function user(): HasOneThrough
    {
        return  $this->hasOneThrough(User::class, UserSites::class, 'site_id', 'id', 'id', 'user_id');
    }
}
