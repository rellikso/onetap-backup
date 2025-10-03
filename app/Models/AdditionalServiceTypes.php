<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use TCG\Voyager\Traits\Translatable;

class AdditionalServiceTypes extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['name'];

    public function additionalServices(): HasMany
    {
        return  $this->hasMany(AdditionalServices::class, 'additional_service_type_id', 'id');
    }
}
