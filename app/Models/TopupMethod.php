<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupMethod extends Model
{
    protected $table = 'topup_methods';

    protected $fillable = [
        'name_ar', 'name_en', 'code', 'type',
        'account_name', 'account_number', 'instructions', 'status',
    ];
}