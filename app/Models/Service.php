<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'category_id', 'name_ar', 'name_en', 'code',
        'service_type', 'input_type', 'description',
        'min_amount', 'max_amount', 'status',
        'margin_customer', 'margin_agent', 'margin_wholesaler',
    ];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function providerPrices()
    {
        return $this->hasMany(ServiceProviderPrice::class, 'service_id');
    }
}