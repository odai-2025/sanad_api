<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceProviderPrice;
use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Illuminate\Support\Facades\DB;

class RechargeService
{
    protected $walletService;

    public function __construct()
    {
        $this->walletService = new WalletService();
    }

    public function executeRecharge($user, $service, $providerPrice, $targetAccount, $amount)
    {
        $wallet = $user->wallets()
                       ->where('currency_code', 'YER')
                       ->first();

        if (!$wallet) {
            throw new \Exception('Wallet not found');
        }

        $marginField = 'margin_'.$user->role;
        $margin = $service->getAttribute($marginField) ?? 0.00;

        $base = $providerPrice->buy_price;
        $finalPrice = $base * (1 + $margin / 100);
        $finalPrice = round($finalPrice, 2);

        if ($wallet->balance < $finalPrice) {
            throw new \Exception('Insufficient balance');
        }

        DB::beginTransaction();

        try {
            $this->walletService->withdraw($wallet, $finalPrice, 'YER', 'debit', 'Recharge order for service ' . $service->name_en);

            $walletTransaction = WalletTransaction::where('wallet_id', $wallet->id)
                                           ->where('reference_no', 'LIKE', 'WITHDRAW_%')
                                           ->latest()
                                           ->first();

            $order = Order::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'provider_id' => $providerPrice->provider_id,
                'order_no' => 'ORD_' . uniqid(),
                'target_account' => $targetAccount,
                'customer_name' => $user->first_name . ' ' . $user->last_name,
                'amount' => $amount,
                'cost' => $providerPrice->buy_price,
                'profit' => $finalPrice - $providerPrice->buy_price,
                'currency_code' => $providerPrice->currency_code,
                'status' => 'pending',
                'wallet_transaction_id' => $walletTransaction->id ?? null,
                'commission_role' => $user->role,
            ]);

            DB::commit();

            return [
                'order_id' => $order->id,
                'final_price' => $finalPrice,
                'balance_after' => $wallet->balance,
                'status' => $order->status,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}