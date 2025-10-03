<?php

namespace App\Models;

use App\Observers\PageBlocksObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use TCG\Voyager\Traits\Translatable;

#[ObservedBy([PageBlocksObserver::class])]
class PageBlocks extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['title', 'content'];

    public function pageBlocksItems(): HasMany
    {
        return  $this->hasMany(PageBlockItems::class, 'page_block_id', 'id');
    }
}
