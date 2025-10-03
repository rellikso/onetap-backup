<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteServices extends Model
{
    use HasFactory;

    protected $fillable = ['site_id', 'additional_service_id'];
}
