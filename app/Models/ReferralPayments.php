<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReferralPayments extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'referral_id', 'tariff_id', 'order_id', 'status', 'amount'];

    public function referral(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'referral_id');
    }

    public function tariff(): HasOne
    {
        return $this->hasOne(Tariffs::class, 'id', 'tariff_id');
    }
}
