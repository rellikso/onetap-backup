<?php

namespace App\Models;

use App\Observers\PageBlockItemsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Traits\Translatable;

#[ObservedBy([PageBlockItemsObserver::class])]
class PageBlockItems extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['title', 'content'];
}
