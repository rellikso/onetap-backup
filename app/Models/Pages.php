<?php

namespace App\Models;

use App\Observers\PagesObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use TCG\Voyager\Traits\Translatable;

#[ObservedBy([PagesObserver::class])]
class Pages extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['slug', 'display_name_title', 'meta_title', 'meta_description', 'meta_keywords'];

    public function pageBlocks(): HasMany
    {
        return  $this->hasMany(PageBlocks::class, 'page_id', 'id');
    }
}
