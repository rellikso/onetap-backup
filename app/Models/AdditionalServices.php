<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use TCG\Voyager\Traits\Translatable;

class AdditionalServices extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['name'];

    public function currency(): HasOne
    {
        return  $this->hasOne(Currencies::class, 'id', 'currency_id');
    }

    public function additionalServiceType(): HasOne
    {
        return  $this->hasOne(AdditionalServiceTypes::class, 'id', 'additional_service_type_id');
    }
}
