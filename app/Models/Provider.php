<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $table = 'providers';

    protected $fillable = [
        'name', 'code', 'api_base_url', 'api_key',
        'status', 'priority',
    ];

    public function servicePrices()
    {
        return $this->hasMany(ServiceProviderPrice::class, 'provider_id');
    }
}