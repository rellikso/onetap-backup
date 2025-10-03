<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Withdrawals extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'amount', 'currency_id', 'withdrawal_method_id', 'card_number', 'card_holder_name'];

    public function currency(): HasOne
    {
        return  $this->hasOne(Currencies::class, 'id', 'currency_id');
    }
}
