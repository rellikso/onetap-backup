<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = ['site_id', 'tariff_id', 'service_id', 'payment_method_id', 'subtotal', 'total', 'currency_id', 'order_status_id', 'card_id'];

    public function services(): HasManyThrough
    {
        return  $this->hasManyThrough(AdditionalServices::class, OrderServices::class, 'order_id', 'id', 'id', 'additional_service_id');
    }

    public function site(): BelongsTo
    {
        return  $this->belongsTo(Sites::class, 'site_id', 'id', 'id');
    }

    public function tariff(): HasOne
    {
        return  $this->hasOne(Tariffs::class, 'id', 'tariff_id');
    }

    public function service(): HasOne
    {
        return  $this->hasOne(Services::class, 'id', 'service_id');
    }

    public function paymentMethod(): HasOne
    {
        return  $this->hasOne(PaymentMethods::class, 'id', 'payment_method_id');
    }

    public function currency(): HasOne
    {
        return  $this->hasOne(Currencies::class, 'id', 'currency_id');
    }

    public function orderStatus(): HasOne
    {
        return  $this->hasOne(OrderStatuses::class, 'id', 'order_status_id');
    }
}
