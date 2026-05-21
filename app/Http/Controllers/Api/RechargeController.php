<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RechargeRequest;
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceProviderPrice;
use App\Services\RechargeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RechargeController extends Controller
{
    private $rechargeService;

    public function __construct()
    {
        $this->rechargeService = new RechargeService();
    }

    public function recharge(RechargeRequest $request)
    {
        $user = Auth::user();
        $service = Service::findOrFail($request->input('service_id'));
        $providerPrice = ServiceProviderPrice::where('service_id', $service->id)
                                   ->where('provider_id', $request->input('provider_id'))
                                   ->where('status', 'active')
                                   ->first();

        if (!$providerPrice) {
            return response()->json(['error' => 'Service price not available'], 404);
        }

        $result = $this->rechargeService->executeRecharge(
            $user,
            $service,
            $providerPrice,
            $request->input('target_account'),
            $request->input('amount', 1)
        );

        return response()->json([
            'success' => true,
            'order_id' => $result['order_id'],
            'final_price' => $result['final_price'],
            'balance_after' => $result['balance_after'],
            'status' => $result['status']
        ]);
    }
}