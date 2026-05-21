<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function createWallet($user, $currency = 'YER', $initialBalance = 0.00)
    {
        return Wallet::create([
            'user_id' => $user->id,
            'currency_code' => $currency,
            'balance' => $initialBalance,
        ]);
    }

    public function deposit(Wallet $wallet, float $amount, string $currency, string $type, string $description = null)
    {
        DB::transaction(function () use ($wallet, $amount, $currency, $type, $description) {
            $wallet->increment('balance', $amount);
            $wallet->transactions()->create([
                'amount' => $amount,
                'currency' => $currency,
                'type' => $type,
                'balance_before' => $wallet->balance - $amount,
                'balance_after' => $wallet->balance,
                'reference_no' => 'DEPOSIT_'.uniqid(),
                'notes' => $description,
                'status' => 'completed',
            ]);
        });
    }

    public function withdraw(Wallet $wallet, float $amount, string $currency, string $type, string $description = null)
    {
        if ($wallet->balance < $amount) {
            return false;
        }

        DB::transaction(function () use ($wallet, $amount, $currency, $type, $description) {
            $wallet->decrement('balance', $amount);
            $wallet->transactions()->create([
                'amount' => $amount,
                'currency' => $currency,
                'type' => $type,
                'balance_before' => $wallet->balance + $amount,
                'balance_after' => $wallet->balance,
                'reference_no' => 'WITHDRAW_'.uniqid(),
                'notes' => $description,
                'status' => 'completed',
            ]);
        });

        return true;
    }
}