<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTopup extends Model
{
    protected $table = 'wallet_topups';

    protected $fillable = [
        'user_id', 'wallet_id', 'topup_method_id', 'request_no',
        'amount', 'sender_name', 'sender_account', 'transfer_reference',
        'receipt_image', 'status', 'reviewed_by',
        'reviewed_at', 'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function method()
    {
        return $this->belongsTo(TopupMethod::class, 'topup_method_id');
    }
}