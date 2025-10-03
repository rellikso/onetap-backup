<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cards extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_number',
        'exp_month',
        'exp_year',
        'cvv',
        'user_id',
        'main',
    ];
}
