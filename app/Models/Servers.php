<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servers extends Model
{
    use HasFactory;

    protected $fillable = [
        'enabled',
    ];

    public function sites(): HasMany
    {
        return $this->hasMany(Sites::class, 'server_id', 'id');
    }
}
