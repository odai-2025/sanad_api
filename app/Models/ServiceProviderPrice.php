<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceProviderPrice extends Model
{
    protected $table = 'service_provider_prices';

    protected $fillable = [
        'service_id', 'provider_id', 'provider_service_code',
        'buy_price', 'sell_price', 'profit_amount',
        'fixed_fee', 'percentage_fee', 'currency_code',
        'min_qty', 'max_qty', 'status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }
}