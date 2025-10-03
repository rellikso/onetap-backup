<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use TCG\Voyager\Traits\Translatable;

class Tariffs extends Model
{
    use HasFactory;
    use Translatable;

    /**
     * The table translatable fields.
     *
     * @var array
     */
    protected $translatable = ['name', 'description', 'thankyou_header', 'thankyou_mobile_header', 'thankyou_site_access'];

    public function currency(): HasOne
    {
        return  $this->hasOne(Currencies::class, 'id', 'currency_id');
    }

    public function promos(): HasMany
    {
        return $this->hasMany(TariffPromos::class, 'tariff_id', 'id');
    }
}
