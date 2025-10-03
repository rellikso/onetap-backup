<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlugRedirects extends Model
{
    use HasFactory;

    protected $fillable = ['model_type', 'model_id', 'locale', 'old_slug'];
}
