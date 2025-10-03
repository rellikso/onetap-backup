<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable;

class VideoCategories extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['name'];
}
